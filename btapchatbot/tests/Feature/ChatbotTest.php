<?php

namespace Tests\Feature;

use App\Services\GeminiService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;
use Mockery;
use Tests\TestCase;

class ChatbotTest extends TestCase
{
    use RefreshDatabase;

    public function test_chatbot_page_loads_successfully(): void
    {
        $response = $this->get(route('chatbot'));

        $response->assertStatus(200);
        $response->assertSee('Trợ lý ảo');
        $response->assertSee('Cuộc trò chuyện mới');
        $response->assertSee('Xin chào! Mình có thể giúp gì cho bạn?');
        $response->assertSee('csrf-token');
    }

    public function test_floating_chat_bubble_widget_is_present_on_product_pages(): void
    {
        $response = $this->get(route('products.index'));

        $response->assertStatus(200);
        $response->assertSee('ai-chat-widget');
        $response->assertSee('ai-bubble-btn');
        $response->assertSee('csrf-token');
    }

    public function test_send_validates_required_message(): void
    {
        $response = $this->postJson(route('chatbot.send'), [
            'message' => '',
        ]);

        $response->assertStatus(422);
        $response->assertJsonValidationErrors(['message']);
        $this->assertEquals('Bạn chưa nhập câu hỏi.', $response->json('errors.message.0'));
    }

    public function test_send_validates_max_length_message(): void
    {
        $response = $this->postJson(route('chatbot.send'), [
            'message' => str_repeat('a', 1001),
        ]);

        $response->assertStatus(422);
        $response->assertJsonValidationErrors(['message']);
        $this->assertEquals('Câu hỏi tối đa 1000 ký tự.', $response->json('errors.message.0'));
    }

    public function test_send_calls_gemini_service_and_returns_reply(): void
    {
        $geminiMock = Mockery::mock(GeminiService::class);
        $geminiMock->shouldReceive('chat')
            ->once()
            ->with([], 'Xin chào, bạn là ai?')
            ->andReturn('Chào bạn! Mình là trợ lý ảo hỗ trợ quản lý sản phẩm.');

        $this->app->instance(GeminiService::class, $geminiMock);

        $response = $this->postJson(route('chatbot.send'), [
            'message' => 'Xin chào, bạn là ai?',
        ]);

        $response->assertStatus(200);
        $response->assertJson([
            'reply' => 'Chào bạn! Mình là trợ lý ảo hỗ trợ quản lý sản phẩm.',
        ]);

        $this->assertEquals([
            ['role' => 'user', 'text' => 'Xin chào, bạn là ai?'],
            ['role' => 'model', 'text' => 'Chào bạn! Mình là trợ lý ảo hỗ trợ quản lý sản phẩm.'],
        ], session('chat_history'));
    }

    public function test_send_maintains_and_caps_chat_history_at_ten_turns(): void
    {
        $initialHistory = [];
        for ($i = 1; $i <= 10; $i++) {
            $initialHistory[] = ['role' => 'user', 'text' => "Question {$i}"];
        }
        session(['chat_history' => $initialHistory]);

        $geminiMock = Mockery::mock(GeminiService::class);
        $geminiMock->shouldReceive('chat')
            ->once()
            ->andReturn('Answer new');

        $this->app->instance(GeminiService::class, $geminiMock);

        $response = $this->postJson(route('chatbot.send'), [
            'message' => 'Question new',
        ]);

        $response->assertStatus(200);
        $updatedHistory = session('chat_history');
        $this->assertCount(10, $updatedHistory);
        $this->assertEquals('Answer new', end($updatedHistory)['text']);
    }

    public function test_send_handles_runtime_exception_with_503(): void
    {
        $geminiMock = Mockery::mock(GeminiService::class);
        $geminiMock->shouldReceive('chat')
            ->once()
            ->andThrow(new \RuntimeException('Không kết nối được tới trợ lý AI, bạn thử lại sau nhé.'));

        $this->app->instance(GeminiService::class, $geminiMock);

        $response = $this->postJson(route('chatbot.send'), [
            'message' => 'Lỗi kết nối',
        ]);

        $response->assertStatus(503);
        $response->assertJson([
            'reply' => 'Không kết nối được tới trợ lý AI, bạn thử lại sau nhé.',
        ]);
    }

    public function test_reset_clears_chat_history_in_session(): void
    {
        session(['chat_history' => [
            ['role' => 'user', 'text' => 'Hello'],
            ['role' => 'model', 'text' => 'Hi'],
        ]]);

        $response = $this->postJson(route('chatbot.reset'));

        $response->assertStatus(200);
        $response->assertJson(['ok' => true]);
        $this->assertNull(session('chat_history'));
    }

    public function test_gemini_service_chat_sends_correct_http_payload_and_parses_response(): void
    {
        config([
            'services.gemini.key' => 'fake-api-key',
            'services.gemini.model' => 'gemini-flash-latest',
        ]);

        Http::fake([
            'https://generativelanguage.googleapis.com/*' => Http::response([
                'candidates' => [
                    [
                        'content' => [
                            'parts' => [
                                ['text' => 'Chào bạn! Mình có thể giúp gì cho bạn?'],
                            ],
                            'role' => 'model',
                        ],
                    ],
                ],
            ], 200),
        ]);

        $service = new GeminiService;
        $history = [
            ['role' => 'user', 'text' => 'Chào bạn'],
            ['role' => 'model', 'text' => 'Chào bạn, mình là trợ lý ảo'],
        ];

        $reply = $service->chat($history, 'Bạn có laptop không?');

        $this->assertEquals('Chào bạn! Mình có thể giúp gì cho bạn?', $reply);

        Http::assertSent(function ($request) {
            $data = $request->data();

            return $request->hasHeader('x-goog-api-key', 'fake-api-key')
                && isset($data['system_instruction'])
                && count($data['contents']) === 3
                && $data['contents'][2]['parts'][0]['text'] === 'Bạn có laptop không?';
        });
    }

    public function test_gemini_service_handles_rate_limiting_429(): void
    {
        config([
            'services.gemini.key' => 'fake-api-key',
            'services.gemini.model' => 'gemini-flash-latest',
        ]);

        Http::fake([
            'https://generativelanguage.googleapis.com/v1beta/models/*' => Http::response([], 429),
        ]);

        $service = new GeminiService;

        $this->expectException(\RuntimeException::class);
        $this->expectExceptionMessage('Trợ lý đang quá tải, bạn đợi một phút rồi hỏi lại nhé.');

        $service->chat([], 'Test 429');
    }

    public function test_gemini_service_throws_exception_when_api_key_is_missing(): void
    {
        config([
            'services.gemini.key' => null,
        ]);

        $service = new GeminiService;

        $this->expectException(\RuntimeException::class);
        $this->expectExceptionMessage('Chưa cấu hình GEMINI_API_KEY trong file .env');

        $service->chat([], 'Xin chào');
    }
}
