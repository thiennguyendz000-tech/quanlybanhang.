<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Order;
use App\Models\Product;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CheckoutTest extends TestCase
{
    use RefreshDatabase;

    private function createProduct(array $attributes = []): Product
    {
        $category = Category::firstOrCreate(['name' => 'Thiết bị']);

        return Product::create(array_merge([
            'category_id' => $category->id,
            'name' => 'Bàn phím cơ Keychron',
            'price' => 2500000,
            'stock' => 50,
            'description' => 'Bàn phím cơ Bluetooth',
        ], $attributes));
    }

    public function test_user_is_redirected_to_cart_if_cart_is_empty_when_accessing_checkout(): void
    {
        $response = $this->get(route('checkout.index'));

        $response->assertRedirect(route('cart.index'));
        $response->assertSessionHas('error');
    }

    public function test_user_can_view_checkout_page_with_cart_items(): void
    {
        $product = $this->createProduct();

        $this->withSession([
            'cart' => [
                $product->id => [
                    'id' => $product->id,
                    'name' => $product->name,
                    'price' => (float) $product->price,
                    'image' => null,
                    'quantity' => 2,
                    'stock' => $product->stock,
                ],
            ],
        ]);

        $response = $this->get(route('checkout.index'));

        $response->assertStatus(200);
        $response->assertSee('Thanh toán & Đặt hàng');
        $response->assertSee($product->name);
        $response->assertSee('5.000.000 ₫');
        $response->assertSee('Thanh toán khi nhận hàng (COD)');
        $response->assertSee('Chuyển khoản ngân hàng');
        $response->assertSee('Xác nhận đặt hàng');
    }

    public function test_user_can_submit_order_successfully(): void
    {
        $product = $this->createProduct(['price' => 2000000, 'stock' => 10]);

        $this->withSession([
            'cart' => [
                $product->id => [
                    'id' => $product->id,
                    'name' => $product->name,
                    'price' => (float) $product->price,
                    'image' => null,
                    'quantity' => 3,
                    'stock' => 10,
                ],
            ],
        ]);

        $orderData = [
            'customer_name' => 'Trần Văn Khách',
            'customer_phone' => '0987654321',
            'customer_email' => 'khachhang@example.com',
            'shipping_address' => '456 Lê Lợi, Phường Bến Thành, Quận 1, TP.HCM',
            'payment_method' => 'cod',
            'note' => 'Giao hàng giờ hành chính',
        ];

        $response = $this->post(route('checkout.store'), $orderData);

        $order = Order::where('customer_phone', '0987654321')->first();
        $this->assertNotNull($order);
        $this->assertEquals('Trần Văn Khách', $order->customer_name);
        $this->assertEquals(6000000, (int) $order->total_amount);
        $this->assertEquals('pending', $order->status);
        $this->assertEquals('cod', $order->payment_method);

        // Kiểm tra OrderItem
        $this->assertDatabaseHas('order_items', [
            'order_id' => $order->id,
            'product_id' => $product->id,
            'quantity' => 3,
            'price' => 2000000,
            'total_price' => 6000000,
        ]);

        // Giỏ hàng phải được làm trống sau khi đặt
        $this->assertEmpty(session('cart', []));

        // Phải chuyển hướng đến trang success
        $response->assertRedirect(route('checkout.success', $order->id));
        $response->assertSessionHas('success');
    }

    public function test_user_can_view_checkout_success_page(): void
    {
        $product = $this->createProduct(['price' => 3000000]);

        $order = Order::create([
            'order_code' => 'DH261007TEST',
            'customer_name' => 'Lê Thị Hoa',
            'customer_phone' => '0911223344',
            'customer_email' => 'hoa@example.com',
            'shipping_address' => '789 Nguyễn Huệ, Quận 1, TP.HCM',
            'total_amount' => 3000000,
            'shipping_fee' => 0,
            'payment_method' => 'banking',
            'status' => 'pending',
        ]);

        $order->items()->create([
            'product_id' => $product->id,
            'product_name' => $product->name,
            'price' => 3000000,
            'quantity' => 1,
            'total_price' => 3000000,
        ]);

        $response = $this->get(route('checkout.success', $order->id));

        $response->assertStatus(200);
        $response->assertSee('Đặt hàng thành công!');
        $response->assertSee('DH261007TEST');
        $response->assertSee('Lê Thị Hoa');
        $response->assertSee('0911223344');
        $response->assertSee('3.000.000 ₫');
        $response->assertSee('MB Bank (Quân Đội)');
    }

    public function test_checkout_validation_requires_mandatory_fields(): void
    {
        $product = $this->createProduct();

        $this->withSession([
            'cart' => [
                $product->id => [
                    'id' => $product->id,
                    'name' => $product->name,
                    'price' => (float) $product->price,
                    'image' => null,
                    'quantity' => 1,
                    'stock' => 10,
                ],
            ],
        ]);

        $response = $this->post(route('checkout.store'), []);

        $response->assertSessionHasErrors([
            'customer_name',
            'customer_phone',
            'shipping_address',
            'payment_method',
        ]);
    }

    public function test_buying_out_all_stock_displays_out_of_stock_and_does_not_double_deduct(): void
    {
        $product = $this->createProduct([
            'name' => 'COROS Pace 4 Pro Test',
            'price' => 5990000,
            'stock' => 3,
        ]);

        $this->withSession([
            'cart' => [
                $product->id => [
                    'id' => $product->id,
                    'name' => $product->name,
                    'price' => (float) $product->price,
                    'image' => null,
                    'quantity' => 3,
                    'stock' => 3,
                ],
            ],
        ]);

        $response = $this->post(route('checkout.store'), [
            'customer_name' => 'Nguyễn Văn Mua Hết',
            'customer_phone' => '0987654321',
            'customer_email' => 'muahet@example.com',
            'shipping_address' => '123 Nguyễn Trãi, Quận 5, TP.HCM',
            'payment_method' => 'cod',
        ]);

        $order = Order::where('customer_phone', '0987654321')->first();
        $this->assertNotNull($order);
        $response->assertRedirect(route('checkout.success', $order->id));

        // Stock is now 0 and order is marked stock_deducted = true
        $this->assertEquals(0, $product->fresh()->stock);
        $this->assertTrue((bool) $order->fresh()->stock_deducted);

        // Moving order to processing -> completed must NOT deduct stock a second time
        $order->update(['status' => 'processing']);
        $this->assertEquals(0, $product->fresh()->stock);

        $order->update(['status' => 'completed']);
        $this->assertEquals(0, $product->fresh()->stock);

        // Storefront listing, detail, and compare pages display "Sản phẩm hết hàng"
        $indexResponse = $this->get(route('products.index'));
        $indexResponse->assertStatus(200);
        $indexResponse->assertSee('COROS Pace 4 Pro Test');
        $indexResponse->assertSee('Sản phẩm hết hàng');

        $detailResponse = $this->get(route('products.show', $product->id));
        $detailResponse->assertStatus(200);
        $detailResponse->assertSee('Sản phẩm hết hàng');
        $detailResponse->assertDontSee('id="btnBuyNow"', false);

        $compareResponse = $this->get(route('compare.index', ['ids' => $product->id]));
        $compareResponse->assertStatus(200);
        $compareResponse->assertSee('Sản phẩm hết hàng');
        $compareResponse->assertDontSee('Thêm giỏ hàng');

        // Cancelling the order restores stock back to 3
        $order->update(['status' => 'cancelled']);
        $this->assertEquals(3, $product->fresh()->stock);
        $this->assertFalse((bool) $order->fresh()->stock_deducted);
    }
}
