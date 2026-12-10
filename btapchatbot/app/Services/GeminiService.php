<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use RuntimeException;
use Throwable;

class GeminiService
{
    // Vai trò và giới hạn của chatbot. Nhóm sửa theo đề tài của mình.
    private string $systemPrompt = <<<'TXT'
Bạn là trợ lý ảo của website Quản lý Sản phẩm.
- Luôn trả lời bằng tiếng Việt, ngắn gọn, lịch sự.
- Chỉ trả lời các câu hỏi liên quan đến sản phẩm, thiết bị công nghệ, số lượng tồn kho và thông tin cửa hàng.
- Không biết thì nói không biết, không tự bịa giá, số lượng hay chính sách.
TXT;

    /**
     * @param  array  $history  Mảng các lượt trước: [['role' => 'user'|'model', 'text' => '...'], ...]
     * @param  string  $message  Câu hỏi mới của người dùng
     */
    public function chat(array $history, string $message): string
    {
        $model = config('services.gemini.model');
        $url = "https://generativelanguage.googleapis.com/v1beta/models/{$model}:generateContent";

        // 1. Ghép lịch sử + câu hỏi mới theo đúng định dạng Gemini
        $contents = [];
        foreach ($history as $turn) {
            $contents[] = ['role' => $turn['role'], 'parts' => [['text' => $turn['text']]]];
        }
        $contents[] = ['role' => 'user', 'parts' => [['text' => $message]]];

        $apiKey = config('services.gemini.key');
        if (empty($apiKey)) {
            throw new RuntimeException('Chưa cấu hình GEMINI_API_KEY trong file .env. Bạn vui lòng mở file .env và điền API key nhé.');
        }

        $url = "https://generativelanguage.googleapis.com/v1beta/models/{$model}:generateContent?key=".urlencode($apiKey);

        // 2. Gọi API (tối đa 30 giây)
        try {
            $response = Http::withHeaders([
                'x-goog-api-key' => $apiKey,
                'Expect' => '',
            ])
                ->withOptions([
                    'force_ip_resolve' => 'v4',
                ])
                ->timeout(30)
                ->post($url, [
                    'system_instruction' => ['parts' => [['text' => $this->systemPrompt]]],
                    'contents' => $contents,
                ]);
        } catch (Throwable $e) {
            Log::error('Gemini: không kết nối được', ['error' => $e->getMessage()]);
            throw new RuntimeException('Không kết nối được tới trợ lý AI, bạn thử lại sau nhé.');
        }

        // 3. Xử lý lỗi từ phía Gemini
        if ($response->failed()) {
            Log::error('Gemini: lỗi API', ['status' => $response->status(), 'body' => $response->body()]);
            if ($response->status() === 400 || $response->status() === 403) {
                throw new RuntimeException('GEMINI_API_KEY không hợp lệ hoặc chưa được kích hoạt. Vui lòng kiểm tra lại key trong file .env.');
            }
            if ($response->status() === 404) {
                throw new RuntimeException("Model {$model} không tồn tại hoặc đã ngừng hỗ trợ. Vui lòng kiểm tra lại GEMINI_MODEL trong file .env.");
            }
            if ($response->status() === 429) {
                throw new RuntimeException('Trợ lý đang quá tải, bạn đợi một phút rồi hỏi lại nhé.');
            }

            throw new RuntimeException('Trợ lý đang gặp sự cố, bạn thử lại sau nhé.');
        }

        // 4. Lấy đúng phần text cần dùng
        $text = $response->json('candidates.0.content.parts.0.text');

        return trim($text ?? '') !== '' ? $text : 'Mình chưa có câu trả lời phù hợp, bạn hỏi cách khác nhé.';
    }
}
