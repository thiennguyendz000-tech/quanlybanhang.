<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class LayoutAndUiTest extends TestCase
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

    public function test_admin_does_not_see_floating_cart_button_on_dashboard_or_admin_pages(): void
    {
        // 1. Admin truy cập Trang Chủ (Dashboard)
        $responseDashboard = $this->actingAs($this->admin)->get('/dashboard');
        $responseDashboard->assertStatus(200);
        $responseDashboard->assertDontSee('title="Xem giỏ hàng"', false);

        // 2. Admin truy cập trang sản phẩm
        $responseProducts = $this->actingAs($this->admin)->get('/admin/products');
        $responseProducts->assertStatus(200);
        $responseProducts->assertDontSee('title="Xem giỏ hàng"', false);
    }

    public function test_guest_or_client_sees_floating_cart_button_on_shopping_page(): void
    {
        // Khách vãng lai xem danh sách sản phẩm mua sắm
        $response = $this->get('/products');
        $response->assertStatus(200);
        $response->assertSee('title="Xem giỏ hàng"', false);
        $response->assertSee('Giỏ hàng');
    }

    public function test_product_page_title_is_unified_to_quan_ly_san_pham(): void
    {
        $response = $this->actingAs($this->admin)->get('/admin/products');
        $response->assertStatus(200);
        $response->assertSee('Quản lý sản phẩm');
        $response->assertDontSee('Quản lý danh mục sản phẩm');
    }

    public function test_dashboard_and_statistics_cards_have_high_contrast_colors(): void
    {
        // 1. Trang Chủ Dashboard
        $responseDashboard = $this->actingAs($this->admin)->get('/dashboard');
        $responseDashboard->assertStatus(200);
        $responseDashboard->assertSee('#475569'); // Slate-600
        $responseDashboard->assertSee('#0F172A'); // Slate-900

        // 2. Trang Thống Kê
        $responseStats = $this->actingAs($this->admin)->get('/admin/statistics');
        $responseStats->assertStatus(200);
        $responseStats->assertSee('#475569'); // Slate-600
        $responseStats->assertSee('#0F172A'); // Slate-900
    }

    public function test_theme_color_palette_matches_design_specifications(): void
    {
        // 1. Dashboard page: background Slate-50 (#F8FAFC), Heading Slate-900 (#0F172A), Primary Indigo-600 (#4F46E5)
        $responseDashboard = $this->actingAs($this->admin)->get('/dashboard');
        $responseDashboard->assertStatus(200);
        $responseDashboard->assertSee('bg-slate-50');
        $responseDashboard->assertSee('#4F46E5');
        $responseDashboard->assertSee('#0F172A');

        // 2. Active tab menu uses Indigo-600 (border-indigo-600 and text-indigo-600)
        $responseDashboard->assertSee('border-indigo-600');
        $responseDashboard->assertSee('text-indigo-600');

        // 3. Categories page: "+ Thêm danh mục mới" and "Tìm kiếm" buttons use Indigo-600
        $responseCategories = $this->actingAs($this->admin)->get('/admin/categories');
        $responseCategories->assertStatus(200);
        $responseCategories->assertSee('id="btn-search-category" class="px-5 py-2 bg-indigo-600', false);
        $responseCategories->assertSee('id="btn-open-create-category-modal"', false);
        $responseCategories->assertSee('bg-indigo-600 hover:bg-indigo-700 text-white px-4 py-2.5 rounded-lg text-sm font-medium shadow-sm transition', false);

        // 4. Orders search button uses Indigo-600
        $responseOrders = $this->actingAs($this->admin)->get('/admin/orders');
        $responseOrders->assertStatus(200);
        $responseOrders->assertSee('id="order-search-btn" class="px-5 py-2 bg-indigo-600', false);

        // 5. Customers search button uses Indigo-600
        $responseCustomers = $this->actingAs($this->admin)->get('/admin/customers');
        $responseCustomers->assertStatus(200);
        $responseCustomers->assertSee('class="px-5 py-2 bg-indigo-600 text-white rounded-lg text-sm font-semibold hover:bg-indigo-700 transition shadow-sm"', false);
    }

    public function test_status_badges_color_palette_matches_design_specifications(): void
    {
        $category = Category::create([
            'name' => 'Điện tử',
        ]);

        // 1. Hoàn tất / Còn hàng: Nền #DCFCE7, Chữ đậm #15803D
        $productInStock = Product::create([
            'name' => 'Bàn phím cơ Test',
            'category_id' => $category->id,
            'price' => 1500000,
            'stock' => 15,
        ]);
        $responseProduct = $this->actingAs($this->admin)->get('/products/'.$productInStock->id);
        $responseProduct->assertStatus(200);
        $responseProduct->assertSee('#DCFCE7');
        $responseProduct->assertSee('#15803D');
        $responseProduct->assertSee('Còn hàng');

        // 2. Hủy / Hết hàng: Nền #FEE2E2, Chữ đậm #B91C1C
        $productOutOfStock = Product::create([
            'name' => 'Tai nghe Test',
            'category_id' => $category->id,
            'price' => 500000,
            'stock' => 0,
        ]);
        $responseProductOut = $this->actingAs($this->admin)->get('/products/'.$productOutOfStock->id);
        $responseProductOut->assertStatus(200);
        $responseProductOut->assertSee('#FEE2E2');
        $responseProductOut->assertSee('#B91C1C');
        $responseProductOut->assertSee('Hết hàng');

        // 3. Orders Show: Kiểm tra badge Hoàn tất mang màu #DCFCE7 và #15803D
        $order = Order::create([
            'order_code' => 'DH-UI-TEST01',
            'customer_name' => 'Khách Hàng Test',
            'customer_phone' => '0901234567',
            'customer_email' => 'testui@example.com',
            'shipping_address' => '123 Đường Test UI, TP.HCM',
            'total_amount' => 1500000,
            'user_id' => $this->user->id,
            'status' => 'completed',
        ]);
        $responseOrder = $this->actingAs($this->admin)->get('/admin/orders/'.$order->id);
        $responseOrder->assertStatus(200);
        $responseOrder->assertSee('#DCFCE7');
        $responseOrder->assertSee('#15803D');
        $responseOrder->assertSee('Hoàn tất');

        // 4. Orders Index: Kiểm tra select trạng thái chứa đầy đủ 4 bộ màu quy chuẩn
        $responseOrdersIndex = $this->actingAs($this->admin)->get('/admin/orders');
        $responseOrdersIndex->assertStatus(200);
        $responseOrdersIndex->assertSee('#DCFCE7'); // Hoàn tất / Còn hàng
        $responseOrdersIndex->assertSee('#15803D');
        $responseOrdersIndex->assertSee('#DBEAFE'); // Đang giao / Đang xử lý
        $responseOrdersIndex->assertSee('#1D4ED8');
        $responseOrdersIndex->assertSee('#FEF3C7'); // Chờ xử lý
        $responseOrdersIndex->assertSee('#B45309');
        $responseOrdersIndex->assertSee('#FEE2E2'); // Hủy / Hết hàng
        $responseOrdersIndex->assertSee('#B91C1C');
    }

    public function test_page_headers_conform_to_design_system_specification(): void
    {
        // 1. Quản lý sản phẩm
        $resProducts = $this->actingAs($this->admin)->get('/admin/products');
        $resProducts->assertStatus(200);
        $resProducts->assertSee('flex items-center justify-between mb-6', false);
        $resProducts->assertSee('text-xs text-slate-500 mb-1', false);
        $resProducts->assertSee('Trang chủ / <span class="text-slate-800 font-medium">Sản phẩm</span>', false);
        $resProducts->assertSee('<h1 class="text-2xl font-bold text-slate-900">Quản lý sản phẩm</h1>', false);
        $resProducts->assertSee('bg-indigo-600 hover:bg-indigo-700 text-white px-4 py-2.5 rounded-lg text-sm font-medium shadow-sm transition', false);

        // 2. Quản lý danh mục
        $resCategories = $this->actingAs($this->admin)->get('/admin/categories');
        $resCategories->assertStatus(200);
        $resCategories->assertSee('flex items-center justify-between mb-6', false);
        $resCategories->assertSee('text-xs text-slate-500 mb-1', false);
        $resCategories->assertSee('Trang chủ / <span class="text-slate-800 font-medium">Danh mục</span>', false);
        $resCategories->assertSee('<h1 class="text-2xl font-bold text-slate-900">Quản lý Danh mục</h1>', false);
        $resCategories->assertSee('bg-indigo-600 hover:bg-indigo-700 text-white px-4 py-2.5 rounded-lg text-sm font-medium shadow-sm transition', false);

        // 3. Quản lý đơn hàng
        $resOrders = $this->actingAs($this->admin)->get('/admin/orders');
        $resOrders->assertStatus(200);
        $resOrders->assertSee('flex items-center justify-between mb-6', false);
        $resOrders->assertSee('text-xs text-slate-500 mb-1', false);
        $resOrders->assertSee('Trang chủ / <span class="text-slate-800 font-medium">Đơn hàng</span>', false);
        $resOrders->assertSee('<h1 class="text-2xl font-bold text-slate-900">Quản lý Đơn hàng</h1>', false);

        // 4. Quản lý khách hàng
        $resCustomers = $this->actingAs($this->admin)->get('/admin/customers');
        $resCustomers->assertStatus(200);
        $resCustomers->assertSee('flex items-center justify-between mb-6', false);
        $resCustomers->assertSee('text-xs text-slate-500 mb-1', false);
        $resCustomers->assertSee('Trang chủ / <span class="text-slate-800 font-medium">Khách hàng</span>', false);
        $resCustomers->assertSee('<h1 class="text-2xl font-bold text-slate-900">Quản lý Khách hàng</h1>', false);
    }

    public function test_kpi_statistic_cards_conform_to_design_system_specification(): void
    {
        // 1. Dashboard KPI Cards
        $resDashboard = $this->actingAs($this->admin)->get('/dashboard');
        $resDashboard->assertStatus(200);
        $resDashboard->assertSee('bg-white p-5 rounded-xl border border-slate-200/80 shadow-sm flex justify-between items-start', false);
        $resDashboard->assertSee('text-xs font-semibold uppercase tracking-wider text-slate-500', false);
        $resDashboard->assertSee('p-2.5 bg-indigo-50 text-indigo-600 rounded-lg', false);
        $resDashboard->assertSee('TỔNG DOANH THU');
        $resDashboard->assertSee('TỔNG ĐƠN HÀNG');

        // 2. Products Index Statistics Cards
        $resProducts = $this->actingAs($this->admin)->get('/admin/products');
        $resProducts->assertStatus(200);
        $resProducts->assertSee('bg-white p-5 rounded-xl border border-slate-200/80 shadow-sm flex justify-between items-start', false);
        $resProducts->assertSee('text-xs font-semibold uppercase tracking-wider text-slate-500', false);
        $resProducts->assertSee('TỔNG SẢN PHẨM');
        $resProducts->assertSee('CÒN HÀNG');
        $resProducts->assertSee('HẾT HÀNG');

        // 3. Statistics Index KPI Cards
        $resStats = $this->actingAs($this->admin)->get('/admin/statistics');
        $resStats->assertStatus(200);
        $resStats->assertSee('bg-white p-5 rounded-xl border border-slate-200/80 shadow-sm flex justify-between items-start', false);
        $resStats->assertSee('text-xs font-semibold uppercase tracking-wider text-slate-500', false);
        $resStats->assertSee('TỔNG DOANH THU');
        $resStats->assertSee('TỔNG ĐƠN HÀNG');
        $resStats->assertSee('SẢN PHẨM TỒN KHO');

        // 4. Customers Index KPI Cards
        $resCustomers = $this->actingAs($this->admin)->get('/admin/customers');
        $resCustomers->assertStatus(200);
        $resCustomers->assertSee('bg-white p-5 rounded-xl border border-slate-200/80 shadow-sm flex justify-between items-start', false);
        $resCustomers->assertSee('text-xs font-semibold uppercase tracking-wider text-slate-500', false);
        $resCustomers->assertSee('TỔNG TÀI KHOẢN');
        $resCustomers->assertSee('KHÁCH HÀNG (CUSTOMER)');
        $resCustomers->assertSee('QUẢN TRỊ VIÊN (ADMIN)');
    }

    public function test_search_and_filter_bars_conform_to_design_system_specification(): void
    {
        // 1. Categories Page Search Bar
        $resCategories = $this->actingAs($this->admin)->get('/admin/categories');
        $resCategories->assertStatus(200);
        $resCategories->assertSee('bg-white p-4 rounded-xl border border-slate-200/80 shadow-sm mb-6', false);
        $resCategories->assertSee('text-slate-400', false);
        $resCategories->assertSee('border border-slate-200 rounded-lg text-sm focus:outline-none focus:border-indigo-500', false);

        // 2. Products Page Search & Filter Bar
        $resProducts = $this->actingAs($this->admin)->get('/admin/products');
        $resProducts->assertStatus(200);
        $resProducts->assertSee('bg-white p-4 rounded-xl border border-slate-200/80 shadow-sm mb-6', false);
        $resProducts->assertSee('border border-slate-200 rounded-lg text-sm text-slate-600 bg-white', false);
        $resProducts->assertSee('border border-slate-200 rounded-lg text-sm focus:outline-none focus:border-indigo-500', false);

        // 3. Orders Page Search Bar
        $resOrders = $this->actingAs($this->admin)->get('/admin/orders');
        $resOrders->assertStatus(200);
        $resOrders->assertSee('bg-white p-4 rounded-xl border border-slate-200/80 shadow-sm mb-6', false);
        $resOrders->assertSee('text-slate-400', false);
        $resOrders->assertSee('border border-slate-200 rounded-lg text-sm focus:outline-none focus:border-indigo-500', false);

        // 4. Customers Page Search & Filter Bar
        $resCustomers = $this->actingAs($this->admin)->get('/admin/customers');
        $resCustomers->assertStatus(200);
        $resCustomers->assertSee('bg-white p-4 rounded-xl border border-slate-200/80 shadow-sm mb-6', false);
        $resCustomers->assertSee('border border-slate-200 rounded-lg text-sm text-slate-600 bg-white', false);
        $resCustomers->assertSee('border border-slate-200 rounded-lg text-sm focus:outline-none focus:border-indigo-500', false);
    }

    public function test_table_action_buttons_conform_to_design_system_specification(): void
    {
        $category = Category::create([
            'name' => 'Thời trang công sở',
            'slug' => 'thoi-trang-cong-so',
            'description' => 'Trang phục công sở cao cấp',
        ]);

        $product = Product::create([
            'name' => 'Áo sơ mi nam Oxford',
            'category_id' => $category->id,
            'price' => 450000,
            'stock' => 20,
            'image' => 'https://images.unsplash.com/photo-1602810318383-e386cc2a3ccf',
            'description' => 'Áo sơ mi nam chất liệu oxford cao cấp',
        ]);

        Order::create([
            'order_code' => 'DH-UI-BTN01',
            'customer_name' => 'Nguyễn Văn Nút',
            'customer_phone' => '0912345678',
            'customer_email' => 'nut@example.com',
            'shipping_address' => '456 Lê Lợi, TP.HCM',
            'total_amount' => 450000,
            'user_id' => $this->user->id,
            'status' => 'pending',
        ]);

        // 1. Categories Table: Nút Sửa & Xóa
        $resCategories = $this->actingAs($this->admin)->get('/admin/categories');
        $resCategories->assertStatus(200);
        $resCategories->assertSee('inline-flex gap-1 justify-end', false);
        $resCategories->assertSee('px-2.5 py-1 text-xs font-medium text-indigo-600 hover:bg-indigo-50 rounded-md transition cursor-pointer', false);
        $resCategories->assertSee('px-2.5 py-1 text-xs font-medium text-red-600 hover:bg-red-50 rounded-md transition cursor-pointer', false);

        // 2. Products Table: Nút Xem, Sửa & Xóa
        $resProducts = $this->actingAs($this->admin)->get('/admin/products');
        $resProducts->assertStatus(200);
        $resProducts->assertSee('px-2.5 py-1 text-xs font-medium text-slate-600 hover:bg-slate-100 rounded-md transition', false);
        $resProducts->assertSee('px-2.5 py-1 text-xs font-medium text-indigo-600 hover:bg-indigo-50 rounded-md transition cursor-pointer', false);
        $resProducts->assertSee('px-2.5 py-1 text-xs font-medium text-red-600 hover:bg-red-50 rounded-md transition cursor-pointer', false);

        // 3. Orders Table: Nút Xem & Xóa
        $resOrders = $this->actingAs($this->admin)->get('/admin/orders');
        $resOrders->assertStatus(200);
        $resOrders->assertSee('px-2.5 py-1 text-xs font-medium text-slate-600 hover:bg-slate-100 rounded-md transition', false);
        $resOrders->assertSee('px-2.5 py-1 text-xs font-medium text-red-600 hover:bg-red-50 rounded-md transition cursor-pointer', false);

        // 4. Customers Table: Nút Xem & Xóa
        $resCustomers = $this->actingAs($this->admin)->get('/admin/customers');
        $resCustomers->assertStatus(200);
        $resCustomers->assertSee('px-2.5 py-1 text-xs font-medium text-slate-600 hover:bg-slate-100 rounded-md transition', false);
        $resCustomers->assertSee('px-2.5 py-1 text-xs font-medium text-red-600 hover:bg-red-50 rounded-md transition cursor-pointer', false);

        // 5. Customer Show Orders Table: Nút Xem
        $resCustomerShow = $this->actingAs($this->admin)->get('/admin/customers/'.$this->user->id);
        $resCustomerShow->assertStatus(200);
        $resCustomerShow->assertSee('px-2.5 py-1 text-xs font-medium text-slate-600 hover:bg-slate-100 rounded-md transition', false);
    }

    public function test_application_logo_and_brand_are_displayed_in_navbar_and_guest_page(): void
    {
        // 1. Dashboard navbar displays the new logo image and favicon
        $responseDashboard = $this->actingAs($this->admin)->get('/dashboard');
        $responseDashboard->assertStatus(200);
        $responseDashboard->assertSee('images/logo.png');
        $responseDashboard->assertSee('images/logo-icon.png');
        $responseDashboard->assertDontSee('text-indigo-600">Cửa Hàng</span>', false);

        // 2. Guest login page displays the new logo image
        auth()->logout();
        $responseLogin = $this->get('/login');
        $responseLogin->assertStatus(200);
        $responseLogin->assertSee('images/logo.png');
        $responseLogin->assertSee('alt="LYThin Store"', false);
    }

    public function test_product_comparison_feature_is_available_and_functional(): void
    {
        $category = Category::create(['name' => 'iPhone']);
        $productA = Product::create([
            'name' => 'iPhone 15 Pro Max',
            'price' => 30000000,
            'category_id' => $category->id,
            'stock' => 10,
        ]);
        $productB = Product::create([
            'name' => 'iPhone 15 Pro',
            'price' => 25000000,
            'category_id' => $category->id,
            'stock' => 5,
        ]);

        // 1. Navigation contains "So sánh" link
        $resDashboard = $this->actingAs($this->admin)->get('/dashboard');
        $resDashboard->assertStatus(200);
        $resDashboard->assertSee(route('compare.index'));
        $resDashboard->assertSee('So sánh');

        // 2. Shopping products page has "+ So sánh" button
        $resProducts = $this->get('/products');
        $resProducts->assertStatus(200);
        $resProducts->assertSee('So sánh');

        // 3. User can view empty comparison page
        $resCompareEmpty = $this->get('/compare');
        $resCompareEmpty->assertStatus(200);
        $resCompareEmpty->assertSee('Bắt đầu so sánh sản phẩm');

        // 4. User can compare products via query string
        $resCompareQuery = $this->get('/compare?ids='.$productA->id.','.$productB->id);
        $resCompareQuery->assertStatus(200);
        $resCompareQuery->assertSee($productA->name);
        $resCompareQuery->assertSee($productB->name);
        $resCompareQuery->assertSee('Sản phẩm mốc so sánh');
        $resCompareQuery->assertSee('Tiết kiệm hơn SP 1');

        // 5. User can add product to comparison session
        $resAdd = $this->post(route('compare.add', $productA));
        $resAdd->assertRedirect(route('compare.index', ['ids' => $productA->id]));
        $this->assertEquals([$productA->id], session('compare_products'));

        // 6. User can remove product from comparison session
        $resRemove = $this->post(route('compare.remove', $productA));
        $resRemove->assertRedirect(route('compare.index'));
        $this->assertEmpty(session('compare_products'));
    }

    public function test_admin_and_user_share_same_storefront_interface_as_guest(): void
    {
        // 1. Logo trỏ về trang storefront chung (route('products.index'))
        $resGuest = $this->get('/products');
        $resGuest->assertStatus(200);
        $resGuest->assertSee('Danh mục thiết bị');
        $resGuest->assertSee('Laptop UltraBook M-Series');
        $resGuest->assertSee('href="'.route('products.index').'"', false);

        // 2. User đăng nhập thấy giao diện storefront giống khi chưa đăng nhập (kể cả khi truy cập /dashboard)
        $resUserProducts = $this->actingAs($this->user)->get('/products');
        $resUserProducts->assertStatus(200);
        $resUserProducts->assertSee('Danh mục thiết bị');
        $resUserProducts->assertSee('Laptop UltraBook M-Series');
        $resUserProducts->assertSee('title="Xem giỏ hàng"', false);

        $resUserDash = $this->actingAs($this->user)->get('/dashboard');
        $resUserDash->assertStatus(200);
        $resUserDash->assertSee('Danh mục thiết bị');
        $resUserDash->assertDontSee('Trang chủ Quản trị');

        // 3. Admin trên /products thấy cùng bố cục storefront (không có KPI đẩy banner xuống, có nút giỏ hàng nổi)
        $resAdminProducts = $this->actingAs($this->admin)->get('/products');
        $resAdminProducts->assertStatus(200);
        $resAdminProducts->assertSee('Danh mục thiết bị');
        $resAdminProducts->assertSee('Laptop UltraBook M-Series');
        $resAdminProducts->assertDontSee('stat-total-products', false);
        $resAdminProducts->assertSee('title="Xem giỏ hàng"', false);
    }

    public function test_dashboard_displays_real_inventory_alerts_and_bestsellers_widget(): void
    {
        $category = Category::create(['name' => 'Laptop']);

        $outOfStock = Product::create([
            'name' => 'MacBook Pro Hết Hàng',
            'category_id' => $category->id,
            'price' => 45000000,
            'stock' => 0,
        ]);

        $lowStock = Product::create([
            'name' => 'iPad Air Sắp Hết',
            'category_id' => $category->id,
            'price' => 15000000,
            'stock' => 3,
        ]);

        $order = Order::create([
            'order_code' => 'DH-BEST-01',
            'customer_name' => 'Nguyễn Văn Mua',
            'customer_phone' => '0912345678',
            'shipping_address' => '123 Lê Lợi, Quận 1, TP.HCM',
            'total_amount' => 30000000,
            'status' => 'completed',
        ]);

        OrderItem::create([
            'order_id' => $order->id,
            'product_id' => $lowStock->id,
            'product_name' => $lowStock->name,
            'price' => 15000000,
            'quantity' => 2,
            'total_price' => 30000000,
        ]);

        $response = $this->actingAs($this->admin)->get('/dashboard');

        $response->assertStatus(200);
        $response->assertDontSee('LƯỢT TRUY CẬP (TOTAL VISITOR)');
        $response->assertDontSee('3,247');
        $response->assertSee('CẢNH BÁO TỒN KHO & BÁN CHẠY', false);
        $response->assertSee($outOfStock->name);
        $response->assertSee($lowStock->name);
        $response->assertSee('2 đã bán');
    }
}
