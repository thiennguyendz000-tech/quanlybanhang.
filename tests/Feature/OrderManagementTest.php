<?php

namespace Tests\Feature;

use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class OrderManagementTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;

    private User $user;

    protected function setUp(): void
    {
        parent::setUp();

        $this->admin = User::factory()->create([
            'role' => 'admin',
        ]);

        $this->user = User::factory()->create([
            'role' => 'user',
        ]);
    }

    public function test_non_admin_cannot_access_orders(): void
    {
        $response = $this->actingAs($this->user)->get('/admin/orders');
        $response->assertRedirect('/products');

        $responseLegacy = $this->actingAs($this->user)->get('/orders');
        $responseLegacy->assertRedirect('/products');
    }

    public function test_unauthenticated_user_is_redirected_to_login(): void
    {
        $response = $this->get('/admin/orders');
        $response->assertRedirect('/login');
    }

    public function test_admin_can_view_orders_list(): void
    {
        $order = Order::create([
            'order_code' => 'DH-TEST001',
            'customer_name' => 'Nguyễn Văn Test',
            'customer_phone' => '0901234567',
            'customer_email' => 'test@example.com',
            'shipping_address' => '123 Đường Test, Hà Nội',
            'total_amount' => 5000000,
            'status' => 'pending',
        ]);

        $response = $this->actingAs($this->admin)->get('/admin/orders');
        $response->assertStatus(200);
        $response->assertSee('DH-TEST001');
        $response->assertSee('Nguyễn Văn Test');
        $response->assertSee('Chờ xử lý');

        $responseLegacy = $this->actingAs($this->admin)->get('/orders');
        $responseLegacy->assertStatus(200);
        $responseLegacy->assertSee('DH-TEST001');
    }

    public function test_admin_can_update_order_status(): void
    {
        $order = Order::create([
            'order_code' => 'DH-TEST002',
            'customer_name' => 'Trần Thị Test',
            'total_amount' => 10000000,
            'status' => 'pending',
        ]);

        // pending -> processing
        $response = $this->actingAs($this->admin)->patch("/admin/orders/{$order->id}/status", [
            'status' => 'processing',
        ]);
        $response->assertRedirect();
        $this->assertEquals('processing', $order->fresh()->status);

        // processing -> completed
        $response2 = $this->actingAs($this->admin)->patch("/admin/orders/{$order->id}/status", [
            'status' => 'completed',
        ]);
        $response2->assertRedirect();
        $this->assertEquals('completed', $order->fresh()->status);

        // completed -> cancelled
        $response3 = $this->actingAs($this->admin)->patch("/admin/orders/{$order->id}/status", [
            'status' => 'cancelled',
        ]);
        $response3->assertRedirect();
        $this->assertEquals('cancelled', $order->fresh()->status);
    }

    public function test_admin_can_view_order_details_with_products(): void
    {
        $product = Product::create([
            'name' => 'Sản phẩm Test Pro',
            'price' => 2500000,
            'stock' => 10,
            'description' => 'Mô tả test',
        ]);

        $order = Order::create([
            'order_code' => 'DH-TEST003',
            'customer_name' => 'Lê Test',
            'customer_phone' => '0988776655',
            'customer_email' => 'letest@example.com',
            'shipping_address' => 'Số 99 Phố Huế, Hà Nội',
            'total_amount' => 5000000,
            'status' => 'processing',
        ]);

        OrderItem::create([
            'order_id' => $order->id,
            'product_id' => $product->id,
            'product_name' => $product->name,
            'price' => 2500000,
            'quantity' => 2,
            'total_price' => 5000000,
        ]);

        $response = $this->actingAs($this->admin)->get("/admin/orders/{$order->id}");
        $response->assertStatus(200);
        $response->assertSee('DH-TEST003');
        $response->assertSee('Sản phẩm Test Pro');
        $response->assertSee('Lê Test');
        $response->assertSee('Đang giao');
    }

    public function test_admin_orders_page_contains_status_tabs_and_event_listener(): void
    {
        $order = Order::create([
            'order_code' => 'DH-TABS001',
            'customer_name' => 'Khách Hàng Tab',
            'total_amount' => 1200000,
            'status' => 'pending',
        ]);

        $response = $this->actingAs($this->admin)->get('/admin/orders');
        $response->assertStatus(200);
        $response->assertSee('data-status="pending"', false);
        $response->assertSee('data-status-vn="cho_xu_ly"', false);
        $response->assertSee('order-status-tab');
        $response->assertSee('order-row');
        $response->assertSee("tab.addEventListener('click'", false);
    }

    public function test_admin_can_filter_orders_by_status_pending_and_alias(): void
    {
        $pendingOrder = Order::create([
            'order_code' => 'DH-PENDING',
            'customer_name' => 'Khách Đang Chờ',
            'total_amount' => 1000000,
            'status' => 'pending',
        ]);

        $completedOrder = Order::create([
            'order_code' => 'DH-COMPLETED',
            'customer_name' => 'Khách Đã Xong',
            'total_amount' => 2000000,
            'status' => 'completed',
        ]);

        // 1. Filter bằng 'pending'
        $response = $this->actingAs($this->admin)->get('/admin/orders?status=pending');
        $response->assertStatus(200);
        $response->assertSee('DH-PENDING');
        $response->assertDontSee('DH-COMPLETED');

        // 2. Filter bằng alias 'cho_xu_ly'
        $responseAlias = $this->actingAs($this->admin)->get('/admin/orders?status=cho_xu_ly');
        $responseAlias->assertStatus(200);
        $responseAlias->assertSee('DH-PENDING');
        $responseAlias->assertDontSee('DH-COMPLETED');
    }

    public function test_admin_orders_page_contains_search_form_elements_and_event_listeners(): void
    {
        $response = $this->actingAs($this->admin)->get('/admin/orders');
        $response->assertStatus(200);
        $response->assertSee('id="order-search-form"', false);
        $response->assertSee('id="order-search-input"', false);
        $response->assertSee('id="order-search-btn"', false);
        $response->assertSee('placeholder="Tìm theo mã đơn (#DH-...), tên khách, SĐT hoặc email..."', false);
        $response->assertSee("searchForm?.addEventListener('submit'", false);
        $response->assertSee("searchInput?.addEventListener('keydown'", false);
        $response->assertSee("searchBtn?.addEventListener('click'", false);
    }

    public function test_admin_can_search_orders_by_order_code_without_and_with_hash(): void
    {
        Order::create([
            'order_code' => 'DH-SEARCH01',
            'customer_name' => 'Khách Mã Đơn 1',
            'total_amount' => 1500000,
            'status' => 'pending',
        ]);

        Order::create([
            'order_code' => 'DH-SEARCH02',
            'customer_name' => 'Khách Mã Đơn 2',
            'total_amount' => 2500000,
            'status' => 'completed',
        ]);

        // 1. Tìm không có dấu #
        $response1 = $this->actingAs($this->admin)->get('/admin/orders?search=DH-SEARCH01');
        $response1->assertStatus(200);
        $response1->assertSee('DH-SEARCH01');
        $response1->assertDontSee('DH-SEARCH02');

        // 2. Tìm có dấu # (#DH-SEARCH01)
        $response2 = $this->actingAs($this->admin)->get('/admin/orders?search=%23DH-SEARCH01');
        $response2->assertStatus(200);
        $response2->assertSee('DH-SEARCH01');
        $response2->assertDontSee('DH-SEARCH02');
    }

    public function test_admin_can_search_orders_by_customer_name(): void
    {
        Order::create([
            'order_code' => 'DH-NAME01',
            'customer_name' => 'Nguyễn Văn Tìm Kiếm',
            'total_amount' => 1000000,
            'status' => 'pending',
        ]);

        Order::create([
            'order_code' => 'DH-NAME02',
            'customer_name' => 'Trần Thị Người Khác',
            'total_amount' => 2000000,
            'status' => 'completed',
        ]);

        $response = $this->actingAs($this->admin)->get('/admin/orders?search=Nguyễn+Văn+Tìm+Kiếm');
        $response->assertStatus(200);
        $response->assertSee('DH-NAME01');
        $response->assertDontSee('DH-NAME02');
    }

    public function test_admin_can_search_orders_by_customer_phone(): void
    {
        Order::create([
            'order_code' => 'DH-PHONE01',
            'customer_name' => 'Khách Điện Thoại 1',
            'customer_phone' => '0912999888',
            'total_amount' => 1000000,
            'status' => 'pending',
        ]);

        Order::create([
            'order_code' => 'DH-PHONE02',
            'customer_name' => 'Khách Điện Thoại 2',
            'customer_phone' => '0987111222',
            'total_amount' => 2000000,
            'status' => 'completed',
        ]);

        $response = $this->actingAs($this->admin)->get('/admin/orders?search=0912999888');
        $response->assertStatus(200);
        $response->assertSee('DH-PHONE01');
        $response->assertDontSee('DH-PHONE02');
    }

    public function test_admin_can_search_orders_by_customer_email(): void
    {
        Order::create([
            'order_code' => 'DH-EMAIL01',
            'customer_name' => 'Khách Email 1',
            'customer_email' => 'timkiem@domaintest.com',
            'total_amount' => 1000000,
            'status' => 'pending',
        ]);

        Order::create([
            'order_code' => 'DH-EMAIL02',
            'customer_name' => 'Khách Email 2',
            'customer_email' => 'khac@domaintest.com',
            'total_amount' => 2000000,
            'status' => 'completed',
        ]);

        $response = $this->actingAs($this->admin)->get('/admin/orders?search=timkiem@domaintest.com');
        $response->assertStatus(200);
        $response->assertSee('DH-EMAIL01');
        $response->assertDontSee('DH-EMAIL02');
    }

    public function test_admin_can_search_orders_combined_with_status_filter(): void
    {
        Order::create([
            'order_code' => 'DH-COMBINED01',
            'customer_name' => 'Cường Tìm Kiếm',
            'total_amount' => 1000000,
            'status' => 'pending',
        ]);

        Order::create([
            'order_code' => 'DH-COMBINED02',
            'customer_name' => 'Cường Tìm Kiếm',
            'total_amount' => 2000000,
            'status' => 'completed',
        ]);

        $response = $this->actingAs($this->admin)->get('/admin/orders?status=pending&search=Cường');
        $response->assertStatus(200);
        $response->assertSee('DH-COMBINED01');
        $response->assertDontSee('DH-COMBINED02');
    }

    public function test_can_update_order_status_via_patch_api_endpoint(): void
    {
        $order = Order::create([
            'order_code' => 'DH-API-STATUS',
            'customer_name' => 'Khách Hàng API',
            'total_amount' => 5000000,
            'status' => 'pending',
        ]);

        $response = $this->patchJson("/api/orders/{$order->id}/status", [
            'status' => 'processing',
        ]);

        $response->assertStatus(200)
            ->assertJson([
                'success' => true,
                'message' => 'Cập nhật trạng thái thành công',
            ])
            ->assertJsonStructure([
                'success',
                'message',
                'order',
                'counts' => [
                    'all',
                    'pending',
                    'processing',
                    'completed',
                    'cancelled',
                ],
            ]);

        $this->assertEquals('processing', $order->fresh()->status);
    }

    public function test_cannot_update_order_status_with_invalid_status_via_api(): void
    {
        $order = Order::create([
            'order_code' => 'DH-API-INVALID',
            'customer_name' => 'Khách Hàng API Sai',
            'total_amount' => 2000000,
            'status' => 'pending',
        ]);

        $response = $this->patchJson("/api/orders/{$order->id}/status", [
            'status' => 'invalid_status_val',
        ]);

        $response->assertStatus(422)
            ->assertJsonValidationErrors(['status']);

        $this->assertEquals('pending', $order->fresh()->status);
    }

    public function test_orders_index_view_contains_status_select_dropdowns_and_toast_elements(): void
    {
        Order::create([
            'order_code' => 'DH-SELECT01',
            'customer_name' => 'Khách Dòng 1',
            'total_amount' => 1000000,
            'status' => 'pending',
        ]);

        Order::create([
            'order_code' => 'DH-SELECT02',
            'customer_name' => 'Khách Dòng 2',
            'total_amount' => 2000000,
            'status' => 'completed',
        ]);

        $response = $this->actingAs($this->admin)->get('/admin/orders');
        $response->assertStatus(200);

        // Kiểm tra tất cả các dòng đều hiển thị dropdown <select>
        $response->assertSee('order-status-select');
        $response->assertSee('data-original-status="pending"', false);
        $response->assertSee('data-original-status="completed"', false);

        // Kiểm tra phần tử Toast và Alert thông báo
        $response->assertSee('id="order-toast-container"', false);
        $response->assertSee('id="order-status-alert"', false);
        $response->assertSee('Cập nhật trạng thái thành công');

        // Kiểm tra script gọi API PATCH /api/orders/:id/status
        $response->assertSee('/api/orders/', false);
        $response->assertSee('showToast', false);
    }

    public function test_admin_can_view_complete_order_details_including_shipping_products_and_payment_summary(): void
    {
        $product = Product::create([
            'name' => 'Bàn phím cơ Custom Gaming',
            'price' => 3200000,
            'stock' => 15,
            'description' => 'Bàn phím gõ êm',
        ]);

        $order = Order::create([
            'order_code' => 'DH-DETAIL-FULL',
            'customer_name' => 'Nguyễn Thị Chi Tiết',
            'customer_phone' => '0912888999',
            'customer_email' => 'chitiet@example.com',
            'shipping_address' => 'Số 10 Phố Tràng Tiền, Hoàn Kiếm, Hà Nội',
            'note' => 'Giao hàng cẩn thận dễ vỡ',
            'total_amount' => 6430000,
            'shipping_fee' => 30000,
            'payment_method' => 'COD',
            'status' => 'processing',
        ]);

        OrderItem::create([
            'order_id' => $order->id,
            'product_id' => $product->id,
            'product_name' => $product->name,
            'price' => 3200000,
            'quantity' => 2,
            'total_price' => 6400000,
        ]);

        $response = $this->actingAs($this->admin)->get("/admin/orders/{$order->id}");
        $response->assertStatus(200);

        // 1. Thông tin giao hàng
        $response->assertSee('1. Thông tin giao hàng');
        $response->assertSee('Nguyễn Thị Chi Tiết');
        $response->assertSee('0912888999');
        $response->assertSee('chitiet@example.com');
        $response->assertSee('Số 10 Phố Tràng Tiền, Hoàn Kiếm, Hà Nội');
        $response->assertSee('Giao hàng cẩn thận dễ vỡ');

        // 2. Danh sách sản phẩm đã đặt
        $response->assertSee('2. Danh sách sản phẩm đã đặt');
        $response->assertSee('Bàn phím cơ Custom Gaming');
        $response->assertSee('3.200.000');
        $response->assertSee('x2');
        $response->assertSee('6.400.000');

        // 3. Tổng kết thanh toán
        $response->assertSee('3. Tổng kết thanh toán');
        $response->assertSee('Tổng tiền hàng');
        $response->assertSee('Phí vận chuyển');
        $response->assertSee('30.000');
        $response->assertSee('Phương thức thanh toán');
        $response->assertSee('COD (Thanh toán khi nhận hàng)');
        $response->assertSee('Tổng thanh toán');
        $response->assertSee('6.430.000');
    }

    public function test_api_returns_complete_order_details_for_modal_quick_view(): void
    {
        $product = Product::create([
            'name' => 'Màn hình 4K Gaming',
            'price' => 8500000,
            'stock' => 5,
        ]);

        $order = Order::create([
            'order_code' => 'DH-MODAL-API',
            'customer_name' => 'Trần Văn Modal',
            'customer_phone' => '0909555666',
            'customer_email' => 'modal@example.com',
            'shipping_address' => 'Tầng 12 Landmark 81, TP.HCM',
            'note' => 'Bọc xốp kỹ',
            'total_amount' => 8500000,
            'shipping_fee' => 0,
            'payment_method' => 'Chuyển khoản',
            'status' => 'completed',
        ]);

        OrderItem::create([
            'order_id' => $order->id,
            'product_id' => $product->id,
            'product_name' => $product->name,
            'price' => 8500000,
            'quantity' => 1,
            'total_price' => 8500000,
        ]);

        $response = $this->getJson("/api/orders/{$order->id}");
        $response->assertStatus(200)
            ->assertJson([
                'success' => true,
                'data' => [
                    'order_code' => 'DH-MODAL-API',
                    'customer_name' => 'Trần Văn Modal',
                    'customer_phone' => '0909555666',
                    'customer_email' => 'modal@example.com',
                    'shipping_address' => 'Tầng 12 Landmark 81, TP.HCM',
                    'note' => 'Bọc xốp kỹ',
                    'total_amount' => '8500000.00',
                    'payment_method_text' => 'Chuyển khoản',
                ],
            ]);
    }

    public function test_order_index_page_contains_delete_confirmation_modal(): void
    {
        $order = Order::create([
            'order_code' => 'DH-MODAL-DEL',
            'customer_name' => 'Nguyễn Xóa Test',
            'total_amount' => 500000,
            'status' => 'pending',
        ]);

        $response = $this->actingAs($this->admin)->get('/admin/orders');
        $response->assertStatus(200);

        // Modal xác nhận xóa
        $response->assertSee('id="order-delete-modal"', false);
        $response->assertSee('Bạn có chắc chắn muốn xóa/hủy đơn hàng', false);
        $response->assertSee('id="delete-modal-order-code"', false);
        $response->assertSee('openDeleteOrderModal', false);
        $response->assertSee('executeDeleteOrder', false);
    }

    public function test_can_delete_order_via_api_and_it_transitions_to_cancelled(): void
    {
        $order = Order::create([
            'order_code' => 'DH-DEL-API',
            'customer_name' => 'Khách Hàng API',
            'total_amount' => 1200000,
            'status' => 'pending',
        ]);

        $response = $this->deleteJson("/api/orders/{$order->id}");
        $response->assertStatus(200)
            ->assertJson([
                'success' => true,
                'action' => 'cancelled',
            ]);

        $this->assertEquals('cancelled', $order->fresh()->status);
    }

    public function test_auto_deduct_stock_when_status_changes_to_processing_and_completed(): void
    {
        $product = Product::create([
            'name' => 'Bàn phím cơ Auto Deduct',
            'price' => 1500000,
            'stock' => 10,
        ]);

        $order = Order::create([
            'order_code' => 'DH-STOCK-01',
            'customer_name' => 'Khách Trừ Kho',
            'total_amount' => 3000000,
            'status' => 'pending',
        ]);

        OrderItem::create([
            'order_id' => $order->id,
            'product_id' => $product->id,
            'product_name' => $product->name,
            'price' => 1500000,
            'quantity' => 2,
            'total_price' => 3000000,
        ]);

        // Ban đầu pending -> tồn kho vẫn giữ nguyên 10
        $this->assertEquals(10, $product->fresh()->stock);
        $this->assertFalse((bool) $order->fresh()->stock_deducted);

        // 1. Chuyển sang "processing" (Đang giao) -> Tự động trừ 2 còn 8
        $response1 = $this->patchJson("/api/orders/{$order->id}/status", [
            'status' => 'processing',
        ]);
        $response1->assertStatus(200);

        $this->assertEquals('processing', $order->fresh()->status);
        $this->assertTrue((bool) $order->fresh()->stock_deducted);
        $this->assertEquals(8, $product->fresh()->stock);

        // 2. Chuyển tiếp từ "processing" sang "completed" (Hoàn tất) -> KHÔNG trừ lần 2, vẫn còn 8
        $response2 = $this->patchJson("/api/orders/{$order->id}/status", [
            'status' => 'completed',
        ]);
        $response2->assertStatus(200);

        $this->assertEquals('completed', $order->fresh()->status);
        $this->assertTrue((bool) $order->fresh()->stock_deducted);
        $this->assertEquals(8, $product->fresh()->stock);
    }

    public function test_auto_restore_stock_when_order_is_cancelled(): void
    {
        $product = Product::create([
            'name' => 'Tai nghe Auto Restore',
            'price' => 2000000,
            'stock' => 10,
        ]);

        $order = Order::create([
            'order_code' => 'DH-STOCK-RESTORE',
            'customer_name' => 'Khách Hoàn Kho',
            'total_amount' => 4000000,
            'status' => 'pending',
        ]);

        OrderItem::create([
            'order_id' => $order->id,
            'product_id' => $product->id,
            'product_name' => $product->name,
            'price' => 2000000,
            'quantity' => 2,
            'total_price' => 4000000,
        ]);

        // Đơn hàng chuyển sang 'processing' -> tồn kho bị trừ: 10 - 2 = 8
        $order->update(['status' => 'processing']);
        $this->assertEquals(8, $product->fresh()->stock);
        $this->assertTrue((bool) $order->fresh()->stock_deducted);

        // Đơn hàng chuyển sang 'cancelled' (Hủy) -> tồn kho tự động cộng trả lại: 8 + 2 = 10
        $response = $this->patchJson("/api/orders/{$order->id}/status", [
            'status' => 'cancelled',
        ]);
        $response->assertStatus(200);

        $this->assertEquals('cancelled', $order->fresh()->status);
        $this->assertFalse((bool) $order->fresh()->stock_deducted);
        $this->assertEquals(10, $product->fresh()->stock);
    }

    public function test_delete_api_restores_stock_if_order_was_deducted(): void
    {
        $product = Product::create([
            'name' => 'Chuột Gaming Delete Test',
            'price' => 800000,
            'stock' => 15,
        ]);

        $order = Order::create([
            'order_code' => 'DH-STOCK-DEL',
            'customer_name' => 'Khách Xóa Hoàn Kho',
            'total_amount' => 2400000,
            'status' => 'pending',
        ]);

        OrderItem::create([
            'order_id' => $order->id,
            'product_id' => $product->id,
            'product_name' => $product->name,
            'price' => 800000,
            'quantity' => 3,
            'total_price' => 2400000,
        ]);

        // Chuyển sang completed -> tồn kho trừ 3 còn 12
        $order->update(['status' => 'completed']);
        $this->assertEquals(12, $product->fresh()->stock);

        // Bấm Xóa qua DELETE /api/orders/:id -> Chuyển sang cancelled và hoàn lại 3 thành 15
        $response = $this->deleteJson("/api/orders/{$order->id}");
        $response->assertStatus(200);

        $this->assertEquals('cancelled', $order->fresh()->status);
        $this->assertEquals(15, $product->fresh()->stock);
    }

    public function test_pending_order_cancelled_does_not_artificially_increase_stock(): void
    {
        $product = Product::create([
            'name' => 'Loa Bluetooth Khách Hủy Ngay',
            'price' => 500000,
            'stock' => 5,
        ]);

        $order = Order::create([
            'order_code' => 'DH-CANCEL-PENDING',
            'customer_name' => 'Khách Hủy Ngay',
            'total_amount' => 500000,
            'status' => 'pending',
        ]);

        OrderItem::create([
            'order_id' => $order->id,
            'product_id' => $product->id,
            'product_name' => $product->name,
            'price' => 500000,
            'quantity' => 1,
            'total_price' => 500000,
        ]);

        // Đơn hàng pending bị hủy thẳng -> Tồn kho không được tăng khống (vẫn giữ nguyên 5)
        $this->patchJson("/api/orders/{$order->id}/status", [
            'status' => 'cancelled',
        ]);

        $this->assertEquals(5, $product->fresh()->stock);
    }

    public function test_permanent_delete_order_with_force_parameter(): void
    {
        $order = Order::create([
            'order_code' => 'DH-PERM-DEL',
            'customer_name' => 'Khách Xóa Vĩnh Viễn',
            'total_amount' => 900000,
            'status' => 'pending',
        ]);

        $response = $this->deleteJson("/api/orders/{$order->id}?force=true");
        $response->assertStatus(200)
            ->assertJson([
                'success' => true,
                'action' => 'deleted',
            ]);

        $this->assertDatabaseMissing('orders', ['id' => $order->id]);
    }
}
