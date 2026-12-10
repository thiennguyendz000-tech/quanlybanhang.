<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\InstallmentApplication;
use App\Models\Order;
use App\Models\Product;
use App\Models\StudentVerification;
use App\Models\TradeInRequest;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class StoreServicesTest extends TestCase
{
    use RefreshDatabase;

    private function createProduct(array $attributes = []): Product
    {
        $category = Category::firstOrCreate(['name' => 'Điện thoại & Tablet']);

        return Product::create(array_merge([
            'category_id' => $category->id,
            'name' => 'iPhone 16 Pro Max 256GB',
            'price' => 30000000,
            'stock' => 10,
            'description' => 'Sản phẩm chính hãng Apple',
        ], $attributes));
    }

    public function test_products_index_hero_banners_link_to_service_features(): void
    {
        $response = $this->get(route('products.index'));

        $response->assertStatus(200);
        $response->assertSee(route('trade-in.index'), false);
        $response->assertSee('Định giá ngay');
        $response->assertSee(route('s-student.index'), false);
        $response->assertSee('Đăng ký S-Student');
        $response->assertSee(route('installment.index'), false);
        $response->assertSee('Xem chi tiết');
    }

    public function test_trade_in_estimation_and_checkout_integration(): void
    {
        $targetProduct = $this->createProduct(['price' => 30000000, 'stock' => 5]);

        // 1. Trang Thu cũ Đổi mới hiển thị đầy đủ
        $pageRes = $this->get(route('trade-in.index'));
        $pageRes->assertStatus(200);
        $pageRes->assertSee('Thu cũ Đổi mới');

        // 2. API định giá trả về kết quả hợp lệ (trợ giá tối đa 5.000.000đ)
        $estimateRes = $this->postJson(route('trade-in.estimate'), [
            'device_category' => 'phone',
            'device_name' => 'iPhone 15 Pro Max',
            'storage' => '256GB',
            'condition_grade' => 'grade_1',
            'battery_health' => 95,
            'target_product_id' => $targetProduct->id,
        ]);

        $estimateRes->assertStatus(200)
            ->assertJson([
                'success' => true,
            ]);

        $data = $estimateRes->json('data');
        $this->assertGreaterThan(0, $data['estimated_value']);
        $this->assertLessThanOrEqual(5000000, $data['subsidy_amount']);
        $this->assertEquals($data['estimated_value'] + $data['subsidy_amount'], $data['total_credit']);

        // 3. Gửi yêu cầu và áp dụng thẳng vào giỏ hàng
        $storeRes = $this->post(route('trade-in.store'), [
            'customer_name' => 'Nguyễn Văn Thu Cũ',
            'customer_phone' => '0912345678',
            'device_category' => 'phone',
            'device_name' => 'iPhone 15 Pro Max',
            'storage' => '256GB',
            'condition_grade' => 'grade_1',
            'battery_health' => 95,
            'target_product_id' => $targetProduct->id,
            'apply_to_cart' => '1',
        ]);

        $storeRes->assertRedirect(route('cart.index'));
        $tradeIn = TradeInRequest::first();
        $this->assertNotNull($tradeIn);
        $this->assertEquals($tradeIn->id, session('active_trade_in_id'));
        $this->assertArrayHasKey($targetProduct->id, session('cart', []));

        // 4. Đặt hàng có khấu trừ tiền thu cũ đổi mới
        $checkoutRes = $this->post(route('checkout.store'), [
            'customer_name' => 'Nguyễn Văn Thu Cũ',
            'customer_phone' => '0912345678',
            'customer_email' => 'thucu@example.com',
            'shipping_address' => '123 Nguyễn Huệ, Quận 1, TP.HCM',
            'payment_method' => 'cod',
        ]);

        $order = Order::where('customer_phone', '0912345678')->first();
        $this->assertNotNull($order);
        $checkoutRes->assertRedirect(route('checkout.success', $order->id));

        $expectedTotal = max(0, 30000000 - (int) round((float) $tradeIn->total_trade_in_credit));
        $this->assertEquals($expectedTotal, (int) $order->total_amount);
        $this->assertEquals((int) round((float) $tradeIn->total_trade_in_credit), (int) $order->trade_in_credit);
        $this->assertEquals('completed', $tradeIn->fresh()->status);
    }

    public function test_s_student_registration_applies_ten_percent_discount_in_cart_and_checkout(): void
    {
        $product = $this->createProduct(['price' => 20000000, 'stock' => 10]);

        // Thêm sản phẩm vào giỏ
        $this->post(route('cart.add', $product), ['quantity' => 1]);

        // Đăng ký S-Student
        $res = $this->post(route('s-student.store'), [
            'full_name' => 'Trần Sinh Viên',
            'phone' => '0987654321',
            'email' => 'sinhvien@hcmut.edu.vn',
            'school_name' => 'ĐH Bách Khoa TP.HCM',
            'student_id_code' => '2212345',
            'graduation_year' => (int) date('Y') + 2,
            'redirect_to_cart' => '1',
        ]);

        $res->assertRedirect(route('cart.index'));
        $verification = StudentVerification::first();
        $this->assertNotNull($verification);
        $this->assertEquals('approved', $verification->status);

        // Trang giỏ hàng hiển thị giảm giá 10% (2.000.000đ -> còn 18.000.000đ)
        $cartRes = $this->get(route('cart.index'));
        $cartRes->assertStatus(200);
        $cartRes->assertSee('Ưu đãi S-Student (-10%)');
        $cartRes->assertSee('2.000.000 ₫');
        $cartRes->assertSee('18.000.000 ₫');

        // Đặt hàng với ưu đãi S-Student
        $this->post(route('checkout.store'), [
            'customer_name' => 'Trần Sinh Viên',
            'customer_phone' => '0987654321',
            'customer_email' => 'sinhvien@hcmut.edu.vn',
            'shipping_address' => '268 Lý Thường Kiệt, Quận 10, TP.HCM',
            'payment_method' => 'banking',
        ]);

        $order = Order::where('customer_phone', '0987654321')->first();
        $this->assertNotNull($order);
        $this->assertEquals(2000000, (int) $order->discount_amount);
        $this->assertEquals(18000000, (int) $order->total_amount);
    }

    public function test_installment_application_and_checkout_integration(): void
    {
        $product = $this->createProduct(['price' => 24000000, 'stock' => 5]);

        $pageRes = $this->get(route('installment.index', ['product_id' => $product->id]));
        $pageRes->assertStatus(200);
        $pageRes->assertSee('Trả góp 0% Lãi suất');
        $pageRes->assertSee('VPBank');

        // Đăng ký trả góp và chuyển sang thanh toán
        $storeRes = $this->post(route('installment.store'), [
            'product_id' => $product->id,
            'customer_name' => 'Lê Trả Góp',
            'customer_phone' => '0909123456',
            'customer_email' => 'tragop@example.com',
            'installment_type' => 'credit_card',
            'bank_name' => 'VPBank',
            'term_months' => 12,
            'prepay_percent' => 0,
            'proceed_checkout' => '1',
        ]);

        $storeRes->assertRedirect(route('checkout.index'));
        $application = InstallmentApplication::first();
        $this->assertNotNull($application);
        $this->assertEquals(2000000, (int) $application->monthly_amount);
        $this->assertEquals(2000000, (int) $application->cashback_amount);

        // Xác nhận đặt hàng bằng phương thức installment
        $checkoutRes = $this->post(route('checkout.store'), [
            'customer_name' => 'Lê Trả Góp',
            'customer_phone' => '0909123456',
            'customer_email' => 'tragop@example.com',
            'shipping_address' => '789 Cách Mạng Tháng 8, Quận 3, TP.HCM',
            'payment_method' => 'installment',
            'installment_bank' => 'VPBank',
            'installment_term' => 12,
        ]);

        $order = Order::where('customer_phone', '0909123456')->first();
        $this->assertNotNull($order);
        $this->assertEquals('installment', $order->payment_method);
        $this->assertIsArray($order->installment_info);
        $this->assertEquals('VPBank', $order->installment_info['bank_name']);
        $this->assertEquals(12, $order->installment_info['term_months']);

        $successRes = $this->get(route('checkout.success', $order->id));
        $successRes->assertStatus(200);
        $successRes->assertSee('Trả góp 0% Lãi suất');
        $successRes->assertSee('VPBank');
    }

    public function test_admin_can_manage_store_services_while_customer_is_forbidden(): void
    {
        $customer = User::factory()->create(['role' => 'user']);
        $admin = User::factory()->create(['role' => 'admin']);

        $tradeIn = TradeInRequest::create([
            'request_code' => 'TC2611290001',
            'customer_name' => 'Khách A',
            'customer_phone' => '0911111111',
            'device_category' => 'phone',
            'device_name' => 'iPhone 13',
            'condition_grade' => 'grade_1',
            'estimated_value' => 8500000,
            'subsidy_amount' => 1250000,
            'total_trade_in_credit' => 9750000,
            'status' => 'appraised',
        ]);

        $this->actingAs($customer)
            ->get(route('admin.services.index'))
            ->assertRedirect('/products')
            ->assertSessionHas('error');

        $this->actingAs($admin)
            ->get(route('admin.services.index'))
            ->assertStatus(200)
            ->assertSee('#TC2611290001');

        $this->actingAs($admin)
            ->patch(route('admin.services.trade-in.status', $tradeIn), ['status' => 'approved'])
            ->assertRedirect(route('admin.services.index', ['tab' => 'trade-in']));

        $this->assertEquals('approved', $tradeIn->fresh()->status);
    }
}
