<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\InstallmentApplication;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use App\Models\StudentVerification;
use App\Models\TradeInRequest;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class StaffPortalTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;

    private User $staff;

    private User $customer;

    protected function setUp(): void
    {
        parent::setUp();

        $this->admin = User::factory()->create(['role' => 'admin']);
        $this->staff = User::factory()->create(['role' => 'staff', 'name' => 'Nhân viên Kiểm thử']);
        $this->customer = User::factory()->create(['role' => 'user']);
    }

    public function test_guests_and_customers_cannot_access_staff_portal(): void
    {
        $this->get(route('staff.dashboard'))->assertRedirect(route('login'));

        $this->actingAs($this->customer)
            ->get(route('staff.dashboard'))
            ->assertRedirect(route('products.index'))
            ->assertSessionHas('error');
    }

    public function test_staff_cannot_access_admin_only_routes(): void
    {
        foreach (['/admin/customers', '/admin/statistics', '/admin/categories'] as $url) {
            $this->actingAs($this->staff)
                ->get($url)
                ->assertRedirect('/products');
        }
    }

    public function test_staff_login_and_dashboard_redirect_to_staff_portal(): void
    {
        $loginResponse = $this->post('/login', [
            'email' => $this->staff->email,
            'password' => 'password',
        ]);

        $this->assertAuthenticatedAs($this->staff);
        $loginResponse->assertRedirect(route('staff.dashboard', absolute: false));

        $this->actingAs($this->staff)
            ->get('/dashboard')
            ->assertRedirect(route('staff.dashboard'));
    }

    public function test_staff_and_admin_can_view_all_staff_portal_tabs(): void
    {
        $category = Category::create(['name' => 'Đồng hồ thông minh']);
        Product::create([
            'name' => 'COROS Pace 4 Pro',
            'category_id' => $category->id,
            'price' => 6500000,
            'stock' => 0,
        ]);

        foreach (['orders', 'inventory', 'services', 'pos'] as $tab) {
            $response = $this->actingAs($this->staff)->get(route('staff.dashboard', ['tab' => $tab]));
            $response->assertStatus(200);
            $response->assertSee('Cổng làm việc Nhân viên');
            $response->assertDontSee('title="Xem giỏ hàng"', false);
        }

        // Inventory tab highlights out-of-stock products
        $inventoryResponse = $this->actingAs($this->staff)->get(route('staff.dashboard', ['tab' => 'inventory']));
        $inventoryResponse->assertSee('COROS Pace 4 Pro');
        $inventoryResponse->assertSee('Sản phẩm hết hàng');

        // Admin can also view staff portal
        $this->actingAs($this->admin)
            ->get(route('staff.dashboard'))
            ->assertStatus(200)
            ->assertSee('Cổng làm việc Nhân viên');
    }

    public function test_staff_can_view_and_update_order_status(): void
    {
        $product = Product::create([
            'name' => 'iPhone 16 Pro',
            'price' => 28990000,
            'stock' => 5,
        ]);

        $order = Order::create([
            'order_code' => 'DH-STAFF01',
            'customer_name' => 'Trần Văn Khách',
            'customer_phone' => '0912345678',
            'shipping_address' => '123 Lê Lợi, Quận 1, TP.HCM',
            'total_amount' => 28990000,
            'status' => 'pending',
            'stock_deducted' => true,
        ]);

        OrderItem::create([
            'order_id' => $order->id,
            'product_id' => $product->id,
            'product_name' => $product->name,
            'price' => 28990000,
            'quantity' => 1,
            'total_price' => 28990000,
        ]);

        $this->actingAs($this->staff)
            ->get(route('staff.orders.show', $order))
            ->assertStatus(200)
            ->assertSee('DH-STAFF01');

        $this->actingAs($this->staff)
            ->patch(route('staff.orders.updateStatus', $order), ['status' => 'completed'])
            ->assertRedirect();

        $this->assertEquals('completed', $order->fresh()->status);
        $this->assertEquals(5, $product->fresh()->stock);
    }

    public function test_staff_can_restock_and_update_product_inventory(): void
    {
        $product = Product::create([
            'name' => 'AirPods Pro 2',
            'price' => 5490000,
            'stock' => 0,
        ]);

        // Quick +5 restock
        $this->actingAs($this->staff)
            ->patch(route('staff.products.updateStock', $product), ['add_stock' => 5])
            ->assertRedirect(route('staff.dashboard', ['tab' => 'inventory']));

        $this->assertEquals(5, $product->fresh()->stock);

        // Set exact stock
        $this->actingAs($this->staff)
            ->patch(route('staff.products.updateStock', $product), ['stock' => 12])
            ->assertRedirect(route('staff.dashboard', ['tab' => 'inventory']));

        $this->assertEquals(12, $product->fresh()->stock);
    }

    public function test_staff_can_create_pos_order_and_deduct_stock_safely(): void
    {
        $product = Product::create([
            'name' => 'MacBook Air M3',
            'price' => 26990000,
            'stock' => 2,
        ]);

        // Attempting to buy more than stock fails cleanly
        $this->actingAs($this->staff)
            ->post(route('staff.orders.quick-create'), [
                'product_id' => $product->id,
                'quantity' => 5,
                'customer_name' => 'Lê Khách Quầy',
                'customer_phone' => '0987654321',
                'shipping_address' => 'Nhận tại cửa hàng LYThin Store',
                'payment_method' => 'cod',
                'status' => 'completed',
            ])
            ->assertRedirect(route('staff.dashboard', ['tab' => 'pos']))
            ->assertSessionHas('error');

        $this->assertEquals(2, $product->fresh()->stock);

        // Buying remaining 2 units succeeds and sets stock = 0
        $this->actingAs($this->staff)
            ->post(route('staff.orders.quick-create'), [
                'product_id' => $product->id,
                'quantity' => 2,
                'customer_name' => 'Lê Khách Quầy',
                'customer_phone' => '0987654321',
                'shipping_address' => 'Nhận tại cửa hàng LYThin Store',
                'payment_method' => 'banking',
                'status' => 'completed',
                'note' => 'Xuất hóa đơn công ty',
            ])
            ->assertRedirect(route('staff.dashboard', ['tab' => 'orders']))
            ->assertSessionHas('success');

        $this->assertEquals(0, $product->fresh()->stock);

        $order = Order::where('customer_phone', '0987654321')->first();
        $this->assertNotNull($order);
        $this->assertTrue((bool) $order->stock_deducted);
        $this->assertEquals('completed', $order->status);
        $this->assertEquals(53980000, (int) $order->total_amount);
    }

    public function test_staff_can_update_customer_service_requests(): void
    {
        $tradeIn = TradeInRequest::create([
            'request_code' => 'TC-STF01',
            'customer_name' => 'Nguyễn Thu Cũ',
            'customer_phone' => '0912345678',
            'device_category' => 'phone',
            'device_name' => 'iPhone 13 Pro',
            'condition_grade' => 'grade_1',
            'estimated_value' => 12000000,
            'subsidy_amount' => 2000000,
            'total_trade_in_credit' => 14000000,
            'status' => 'appraised',
        ]);

        $student = StudentVerification::create([
            'verification_code' => 'SV-STF01',
            'full_name' => 'Trần Sinh Viên',
            'email' => 'sv@hust.edu.vn',
            'phone' => '0988776655',
            'school_name' => 'Đại học Bách Khoa',
            'student_id_code' => '20231234',
            'graduation_year' => 2027,
            'discount_percent' => 10,
            'status' => 'pending',
        ]);

        $installment = InstallmentApplication::create([
            'application_code' => 'TG-STF01',
            'customer_name' => 'Phạm Trả Góp',
            'customer_phone' => '0909111222',
            'installment_type' => 'credit_card',
            'bank_name' => 'VPBank',
            'term_months' => 6,
            'prepay_percent' => 20,
            'product_price' => 20000000,
            'prepay_amount' => 4000000,
            'loan_amount' => 16000000,
            'monthly_amount' => 2666667,
            'cashback_amount' => 500000,
            'status' => 'pending',
        ]);

        $this->actingAs($this->staff)
            ->patch(route('staff.services.trade-in.status', $tradeIn), ['status' => 'approved'])
            ->assertRedirect(route('staff.dashboard', ['tab' => 'services']));
        $this->assertEquals('approved', $tradeIn->fresh()->status);

        $this->actingAs($this->staff)
            ->patch(route('staff.services.s-student.status', $student), ['status' => 'approved'])
            ->assertRedirect(route('staff.dashboard', ['tab' => 'services']));
        $this->assertEquals('approved', $student->fresh()->status);
        $this->assertNotNull($student->fresh()->verified_at);

        $this->actingAs($this->staff)
            ->patch(route('staff.services.installment.status', $installment), ['status' => 'approved'])
            ->assertRedirect(route('staff.dashboard', ['tab' => 'services']));
        $this->assertEquals('approved', $installment->fresh()->status);
    }
}
