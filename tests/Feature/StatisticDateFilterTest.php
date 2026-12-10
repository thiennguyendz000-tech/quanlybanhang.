<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class StatisticDateFilterTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;

    protected function setUp(): void
    {
        parent::setUp();

        $this->admin = User::factory()->create([
            'role' => 'admin',
        ]);
    }

    public function test_admin_can_view_statistics_page_with_default_date_filter(): void
    {
        $response = $this->actingAs($this->admin)->get('/admin/statistics');

        $response->assertStatus(200);
        $response->assertSee('Thống kê');
        $response->assertSee('Hôm nay');
        $response->assertSee('7 ngày qua');
        $response->assertSee('Tháng này');
        $response->assertSee('Năm nay');
        $response->assertSee('Tùy chọn khoảng ngày');
        $response->assertViewHas('range', 'all');
    }

    public function test_admin_can_filter_statistics_for_today(): void
    {
        // Order created today
        $orderToday = Order::create([
            'order_code' => 'DH-TODAY',
            'customer_name' => 'Khách Hôm Nay',
            'customer_phone' => '0901234567',
            'customer_email' => 'today@example.com',
            'shipping_address' => 'Hà Nội',
            'total_amount' => 1000000,
            'status' => 'completed',
        ]);
        $orderToday->timestamps = false;
        $orderToday->created_at = now();
        $orderToday->save();

        // Order created 10 days ago
        $orderOld = Order::create([
            'order_code' => 'DH-OLD',
            'customer_name' => 'Khách Cũ',
            'customer_phone' => '0901234568',
            'customer_email' => 'old@example.com',
            'shipping_address' => 'Đà Nẵng',
            'total_amount' => 5000000,
            'status' => 'completed',
        ]);
        $orderOld->timestamps = false;
        $orderOld->created_at = now()->subDays(10);
        $orderOld->save();

        $response = $this->actingAs($this->admin)->get('/admin/statistics?range=today');

        $response->assertStatus(200);
        $response->assertViewHas('range', 'today');
        $response->assertViewHas('totalRevenue', 1000000.0);
        $response->assertViewHas('totalOrders', 1);
        $response->assertViewHas('chartTitle', 'Biểu đồ Doanh thu Hôm nay');
    }

    public function test_admin_can_filter_statistics_for_last_7_days(): void
    {
        $order1 = Order::create([
            'order_code' => 'DH-7DAYS-1',
            'customer_name' => 'Khách 1',
            'customer_phone' => '0901234567',
            'customer_email' => 'k1@example.com',
            'shipping_address' => 'Hà Nội',
            'total_amount' => 2000000,
            'status' => 'completed',
        ]);
        $order1->timestamps = false;
        $order1->created_at = now()->subDays(2);
        $order1->save();

        $order2 = Order::create([
            'order_code' => 'DH-7DAYS-2',
            'customer_name' => 'Khách 2',
            'customer_phone' => '0901234568',
            'customer_email' => 'k2@example.com',
            'shipping_address' => 'HCM',
            'total_amount' => 3000000,
            'status' => 'completed',
        ]);
        $order2->timestamps = false;
        $order2->created_at = now()->subDays(4);
        $order2->save();

        $orderOld = Order::create([
            'order_code' => 'DH-OLD-2',
            'customer_name' => 'Khách Cũ',
            'customer_phone' => '0901234569',
            'customer_email' => 'old2@example.com',
            'shipping_address' => 'Đà Nẵng',
            'total_amount' => 10000000,
            'status' => 'completed',
        ]);
        $orderOld->timestamps = false;
        $orderOld->created_at = now()->subDays(30);
        $orderOld->save();

        $response = $this->actingAs($this->admin)->get('/admin/statistics?range=7_days');

        $response->assertStatus(200);
        $response->assertViewHas('range', '7_days');
        $response->assertViewHas('totalRevenue', 5000000.0);
        $response->assertViewHas('totalOrders', 2);
        $response->assertViewHas('chartTitle', 'Biểu đồ Doanh thu 7 ngày qua');
    }

    public function test_admin_can_filter_statistics_with_custom_date_range(): void
    {
        $targetDate = Carbon::create(2026, 5, 15, 10, 0, 0);

        $order = Order::create([
            'order_code' => 'DH-CUSTOM',
            'customer_name' => 'Khách Custom',
            'customer_phone' => '0901234567',
            'customer_email' => 'custom@example.com',
            'shipping_address' => 'Hải Phòng',
            'total_amount' => 4500000,
            'status' => 'completed',
        ]);
        $order->timestamps = false;
        $order->created_at = $targetDate;
        $order->save();

        $response = $this->actingAs($this->admin)->get('/admin/statistics?range=custom&from_date=2026-05-01&to_date=2026-05-31');

        $response->assertStatus(200);
        $response->assertViewHas('range', 'custom');
        $response->assertViewHas('totalRevenue', 4500000.0);
        $response->assertViewHas('totalOrders', 1);
    }

    public function test_category_sales_and_order_statuses_recalculate_for_range(): void
    {
        $category = Category::create([
            'name' => 'Điện thoại test',
            'description' => 'Mô tả',
        ]);

        $product = Product::create([
            'category_id' => $category->id,
            'name' => 'iPhone 15 Pro Test',
            'description' => 'Mô tả',
            'price' => 25000000,
            'stock' => 10,
        ]);

        $order = Order::create([
            'order_code' => 'DH-CAT-TEST',
            'customer_name' => 'Người mua',
            'customer_phone' => '0901112223',
            'customer_email' => 'buyer@example.com',
            'shipping_address' => 'Cần Thơ',
            'total_amount' => 25000000,
            'status' => 'completed',
        ]);
        $order->timestamps = false;
        $order->created_at = now()->subDays(1);
        $order->save();

        OrderItem::create([
            'order_id' => $order->id,
            'product_id' => $product->id,
            'product_name' => $product->name,
            'quantity' => 1,
            'unit_price' => 25000000,
            'total_price' => 25000000,
        ]);

        $response = $this->actingAs($this->admin)->get('/admin/statistics?range=7_days');

        $response->assertStatus(200);
        $categorySales = $response->viewData('categorySales');
        $this->assertNotEmpty($categorySales);
        $this->assertEquals(25000000.0, $categorySales->first()['revenue']);
        $this->assertEquals(1, $categorySales->first()['items_sold']);
    }

    public function test_admin_statistics_provides_order_status_stats_and_top_selling_products(): void
    {
        $category = Category::create([
            'name' => 'Công nghệ',
            'description' => 'Mô tả',
        ]);

        $product1 = Product::create([
            'category_id' => $category->id,
            'name' => 'Sản phẩm A',
            'description' => 'Mô tả A',
            'price' => 100000,
            'stock' => 50,
        ]);

        $product2 = Product::create([
            'category_id' => $category->id,
            'name' => 'Sản phẩm B',
            'description' => 'Mô tả B',
            'price' => 200000,
            'stock' => 50,
        ]);

        // Đơn 1: completed, mua 3 sp A
        $order1 = Order::create([
            'order_code' => 'DH-CHART-1',
            'customer_name' => 'Khách 1',
            'total_amount' => 300000,
            'status' => 'completed',
        ]);
        OrderItem::create([
            'order_id' => $order1->id,
            'product_id' => $product1->id,
            'product_name' => $product1->name,
            'price' => 100000,
            'quantity' => 3,
            'total_price' => 300000,
        ]);

        // Đơn 2: processing, mua 1 sp B
        $order2 = Order::create([
            'order_code' => 'DH-CHART-2',
            'customer_name' => 'Khách 2',
            'total_amount' => 200000,
            'status' => 'processing',
        ]);
        OrderItem::create([
            'order_id' => $order2->id,
            'product_id' => $product2->id,
            'product_name' => $product2->name,
            'price' => 200000,
            'quantity' => 1,
            'total_price' => 200000,
        ]);

        $response = $this->actingAs($this->admin)->get('/admin/statistics');

        $response->assertStatus(200);
        $orderStatusStats = $response->viewData('orderStatusStats');
        $this->assertIsArray($orderStatusStats);
        $this->assertCount(4, $orderStatusStats);

        $topProducts10 = $response->viewData('topProducts10');
        $this->assertNotEmpty($topProducts10);
        // Sản phẩm A bán được 3 sp, xếp đầu
        $this->assertEquals('Sản phẩm A', $topProducts10->first()['name']);
        $this->assertEquals(3, $topProducts10->first()['quantity']);

        // Bảng Top 5 Sản phẩm Bán chạy nhất
        $topProductsTable = $response->viewData('topProductsTable');
        $this->assertNotEmpty($topProductsTable);
        $firstItem = $topProductsTable->first();
        $this->assertEquals('Sản phẩm A', $firstItem['name']);
        $this->assertEquals('Công nghệ', $firstItem['category_name']);
        $this->assertEquals(3, $firstItem['quantity']);
        $this->assertEquals(300000.0, $firstItem['revenue']);
        $this->assertNotEmpty($firstItem['image_url']);

        // Bảng Khách hàng mua nhiều nhất
        $topCustomers = $response->viewData('topCustomers');
        $this->assertNotEmpty($topCustomers);
        $firstCustomer = $topCustomers->first();
        $this->assertEquals('Khách 1', $firstCustomer->name);
        $this->assertEquals(300000.0, $firstCustomer->total_spent);
        $this->assertEquals(1, $firstCustomer->orders_count);
    }

    public function test_statistics_api_returns_json_with_correct_structure(): void
    {
        Product::create([
            'name' => 'Sản phẩm Test API',
            'slug' => 'san-pham-test-api',
            'price' => 150000,
            'stock' => 25,
            'status' => 'active',
        ]);

        Order::create([
            'order_code' => 'DH-API-1',
            'customer_name' => 'Khách API',
            'total_amount' => 150000,
            'status' => 'completed',
        ]);

        $response = $this->getJson('/api/statistics');

        $response->assertStatus(200);
        $response->assertJsonStructure([
            'success',
            'message',
            'data' => [
                'range',
                'range_label',
                'total_revenue',
                'total_orders',
                'total_inventory_stock',
                'total_products',
                'total_customers',
                'status_counts' => [
                    'completed',
                    'processing',
                    'pending',
                    'cancelled',
                ],
                'order_status_stats',
                'top_5_products',
                'top_customers',
                'chart_stats',
            ],
        ]);

        $this->assertEquals(150000.0, $response->json('data.total_revenue'));
        $this->assertEquals(1, $response->json('data.total_orders'));
        $this->assertEquals(25, $response->json('data.total_inventory_stock'));
    }
}
