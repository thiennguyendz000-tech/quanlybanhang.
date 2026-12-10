<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Product;
use App\Services\GeminiService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class ChatbotTest extends TestCase
{
    use RefreshDatabase;

    public function test_chatbot_page_and_bubble_contain_correct_cart_endpoints_and_badges(): void
    {
        $encodedCartAddUrl = json_encode(url('/cart/add'));

        $response = $this->get(route('chatbot'));

        $response->assertStatus(200);
        $response->assertSee('data-cart-badge', false);
        $response->assertSee('updateCartBadges', false);
        $response->assertSee('page-order-drawer', false);
        $response->assertSee('Đặt hàng ngay', false);
        $response->assertSee($encodedCartAddUrl, false);

        $productsPage = $this->get(route('products.index'));
        $productsPage->assertStatus(200);
        $productsPage->assertSee('data-cart-badge', false);
        $productsPage->assertSee('ai-widget-order-drawer', false);
        $productsPage->assertSee('Đặt hàng ngay', false);
        $productsPage->assertSee($encodedCartAddUrl, false);
    }

    public function test_gemini_service_extracts_vietnamese_price_ranges_and_queries_matching_products(): void
    {
        $phoneCategory = Category::create(['name' => 'Điện thoại & Tablet']);
        $laptopCategory = Category::create(['name' => 'Laptop & Máy tính']);

        // Tạo hơn 50 sản phẩm giá cao ở đầu để đảm bảo sản phẩm tầm 10 triệu nằm ngoài top 50 vẫn được tìm thấy
        for ($i = 1; $i <= 55; $i++) {
            Product::create([
                'category_id' => $laptopCategory->id,
                'name' => "Laptop Cao Cấp #{$i}",
                'price' => 45000000 + ($i * 100000),
                'stock' => 5,
            ]);
        }

        $targetPhone = Product::create([
            'category_id' => $phoneCategory->id,
            'name' => 'HONOR 400 Pro 5G',
            'price' => 9500000,
            'stock' => 10,
            'description' => 'Điện thoại tầm trung hiệu năng cao',
        ]);

        $tooExpensivePhone = Product::create([
            'category_id' => $phoneCategory->id,
            'name' => 'iPhone 18 Pro Max 1TB',
            'price' => 42000000,
            'stock' => 8,
        ]);

        $service = app(GeminiService::class);

        // Kiểm tra parser giá
        $approx = $service->extractPriceCriteria('Tư vấn điện thoại tầm giá 10 triệu');
        $this->assertNotNull($approx);
        $this->assertEquals(10000000.0, $approx['target']);

        $range = $service->extractPriceCriteria('Laptop từ 10 đến 15 triệu');
        $this->assertNotNull($range);
        $this->assertEquals(10000000.0, $range['min']);
        $this->assertEquals(15000000.0, $range['max']);

        $under = $service->extractPriceCriteria('Tai nghe dưới 500k');
        $this->assertNotNull($under);
        $this->assertNull($under['min']);
        $this->assertEquals(500000.0, $under['max']);

        // Kiểm tra ngữ cảnh truy vấn DB gửi cho AI phải chứa sản phẩm tầm 10 triệu (dù ID > 55)
        $context = $service->buildProductContext([], 'Tư vấn điện thoại tầm giá 10 triệu');
        $this->assertStringContainsString($targetPhone->name, $context);
        $this->assertStringContainsString('[ID: '.$targetPhone->id.']', $context);
        $this->assertStringNotContainsString($tooExpensivePhone->name, $context);
    }

    public function test_chatbot_send_passes_price_filtered_products_to_gemini_and_handles_add_to_cart_action(): void
    {
        config()->set('services.gemini.key', 'test-gemini-key');
        config()->set('services.gemini.model', 'gemini-3.5-flash-lite');

        $category = Category::create(['name' => 'Điện thoại & Tablet']);
        $product = Product::create([
            'category_id' => $category->id,
            'name' => 'Xiaomi Redmi Note 15 Pro',
            'price' => 8200000,
            'stock' => 6,
            'description' => 'Pin trâu, màn hình AMOLED 120Hz',
        ]);

        Http::fake([
            'generativelanguage.googleapis.com/*' => Http::response([
                'candidates' => [[
                    'content' => [
                        'parts' => [[
                            'text' => "Dạ em đã thêm Xiaomi Redmi Note 15 Pro vào giỏ hàng giúp bạn rồi ạ!\n[Xem chi tiết sản phẩm](".url('/products/'.$product->id).")\n[[ADD_TO_CART:{$product->id}:2]]",
                        ]],
                    ],
                ]],
            ], 200),
        ]);

        $response = $this->postJson(route('chatbot.send'), [
            'message' => 'Thêm 2 chiếc Xiaomi Redmi Note 15 Pro tầm 8 triệu vào giỏ hàng giúp mình',
        ]);

        $response->assertOk()
            ->assertJson([
                'cart_updated' => true,
                'total_quantity' => 2,
            ]);

        $this->assertStringNotContainsString('[[ADD_TO_CART', $response->json('reply'));
        $this->assertEquals(2, session('cart')[$product->id]['quantity']);

        // Xác nhận System Instruction gửi lên Gemini có chứa sản phẩm phù hợp tầm giá 8 triệu
        Http::assertSent(function ($request) use ($product) {
            $systemText = data_get($request->data(), 'system_instruction.parts.0.text', '');

            return str_contains($systemText, $product->name)
                && str_contains($systemText, '8.200.000');
        });
    }

    public function test_chatbot_add_to_cart_action_respects_stock_limit(): void
    {
        config()->set('services.gemini.key', 'test-gemini-key');

        $product = Product::create([
            'name' => 'Tai nghe giới hạn',
            'price' => 1500000,
            'stock' => 1,
        ]);

        Http::fake([
            'generativelanguage.googleapis.com/*' => Http::response([
                'candidates' => [[
                    'content' => [
                        'parts' => [[
                            'text' => "Em thử thêm 3 chiếc vào giỏ nhé.[[ADD_TO_CART:{$product->id}:3]]",
                        ]],
                    ],
                ]],
            ], 200),
        ]);

        $response = $this->postJson(route('chatbot.send'), [
            'message' => 'Thêm 3 tai nghe giới hạn vào giỏ hàng',
        ]);

        $response->assertOk()
            ->assertJson([
                'cart_updated' => false,
                'total_quantity' => 0,
            ]);

        $this->assertStringContainsString('vượt quá số lượng còn sẵn trong kho', $response->json('reply'));
        $this->assertEmpty(session('cart'));
    }

    public function test_chatbot_product_info_and_quick_order_create_order_and_decrement_stock(): void
    {
        $product = Product::create([
            'name' => 'HONOR 400 Pro 5G',
            'price' => 9090000,
            'stock' => 5,
        ]);

        $infoResponse = $this->getJson(route('chatbot.product', $product));
        $infoResponse->assertOk()
            ->assertJson([
                'id' => $product->id,
                'name' => 'HONOR 400 Pro 5G',
                'price' => 9090000.0,
                'stock' => 5,
            ]);

        $orderResponse = $this->postJson(route('chatbot.quick-order'), [
            'product_id' => $product->id,
            'quantity' => 2,
            'customer_name' => 'Nguyễn Văn An',
            'customer_phone' => '0912345678',
            'shipping_address' => '123 Nguyễn Huệ, Quận 1, TP. Hồ Chí Minh',
            'payment_method' => 'cod',
            'note' => 'Đặt từ Chat AI',
        ]);

        $orderResponse->assertOk()
            ->assertJson([
                'success' => true,
                'order' => [
                    'product_name' => 'HONOR 400 Pro 5G',
                    'quantity' => 2,
                    'total_amount' => 18180000.0,
                ],
            ]);

        $this->assertDatabaseHas('orders', [
            'customer_name' => 'Nguyễn Văn An',
            'customer_phone' => '0912345678',
            'total_amount' => 18180000,
            'status' => 'pending',
        ]);

        $this->assertEquals(3, $product->fresh()->stock);
    }

    public function test_chatbot_quick_order_rejects_excessive_quantity_and_handles_open_order_tag(): void
    {
        config()->set('services.gemini.key', 'test-gemini-key');

        $product = Product::create([
            'name' => 'iPhone 16 Pro',
            'price' => 25000000,
            'stock' => 2,
        ]);

        $failOrder = $this->postJson(route('chatbot.quick-order'), [
            'product_id' => $product->id,
            'quantity' => 4,
            'customer_name' => 'Trần Thị Bình',
            'customer_phone' => '0987654321',
            'shipping_address' => '456 Lê Lợi, Quận 1, TP. Hồ Chí Minh',
            'payment_method' => 'cod',
        ]);

        $failOrder->assertStatus(422)
            ->assertJson([
                'success' => false,
            ]);

        $this->assertEquals(2, $product->fresh()->stock);

        Http::fake([
            'generativelanguage.googleapis.com/*' => Http::response([
                'candidates' => [[
                    'content' => [
                        'parts' => [[
                            'text' => "Dạ em mở form đặt hàng cho bạn ngay đây ạ.[[OPEN_ORDER:{$product->id}:2]]",
                        ]],
                    ],
                ]],
            ], 200),
        ]);

        $chatResponse = $this->postJson(route('chatbot.send'), [
            'message' => 'Đặt hàng ngay 2 chiếc iPhone 16 Pro cho mình',
        ]);

        $chatResponse->assertOk()
            ->assertJson([
                'open_order' => [
                    'product_id' => $product->id,
                    'quantity' => 2,
                ],
            ]);

        $this->assertStringNotContainsString('[[OPEN_ORDER', $chatResponse->json('reply'));
    }
}
