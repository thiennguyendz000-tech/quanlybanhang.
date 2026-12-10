<?php

use App\Http\Controllers\AdminServiceController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\ChatbotController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\CompareController;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\InstallmentController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\ProductImporterController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\StaffController;
use App\Http\Controllers\StatisticController;
use App\Http\Controllers\StudentDealController;
use App\Http\Controllers\TradeInController;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

// Tuyến mặc định: Điều hướng thẳng người dùng vào danh sách sản phẩm
Route::get('/', function () {
    return redirect()->route('products.index');
});

// 1. NHÓM ROUTE CÔNG KHAI: Khách vãng lai và mọi người dùng đều có quyền xem
Route::get('/products', [ProductController::class, 'index'])
    ->name('products.index');
Route::get('/danh-muc', [CategoryController::class, 'userIndex'])
    ->name('user.categories');

// Tuyến đường Trợ lý ảo AI (Chatbot Gemini)
Route::get('/chatbot', [ChatbotController::class, 'index'])->name('chatbot');
Route::post('/chatbot/send', [ChatbotController::class, 'send'])
    ->middleware('throttle:30,1')
    ->name('chatbot.send');
Route::post('/chatbot/reset', [ChatbotController::class, 'reset'])
    ->name('chatbot.reset');
Route::get('/chatbot/product/{product}', [ChatbotController::class, 'productInfo'])
    ->name('chatbot.product');
Route::post('/chatbot/quick-order', [ChatbotController::class, 'quickOrder'])
    ->name('chatbot.quick-order');

// 2. NHÓM ROUTE QUẢN TRỊ: Bắt buộc đăng nhập ('auth') VÀ phải mang vai trò Admin ('role:admin')
Route::middleware(['auth', 'role:admin'])->group(function () {
    // Hỗ trợ tuyến đường /admin/products theo yêu cầu Đồ án
    Route::get('/admin/products', [ProductController::class, 'index'])->name('admin.products.index');
    Route::get('/admin/products/create', [ProductController::class, 'create'])->name('admin.products.create');
    Route::post('/admin/products', [ProductController::class, 'store'])->name('admin.products.store');
    Route::get('/admin/products/{product}/edit', [ProductController::class, 'edit'])->name('admin.products.edit');
    Route::put('/admin/products/{product}', [ProductController::class, 'update'])->name('admin.products.update');
    Route::delete('/admin/products/{product}', [ProductController::class, 'destroy'])->name('admin.products.destroy');

    // Quản lý sản phẩm (loại trừ index & show đã có ở ngoài)
    Route::resource('products', ProductController::class)->except(['index', 'show']);

    // Hỗ trợ tuyến đường /admin/categories theo yêu cầu Đồ án
    Route::resource('admin/categories', CategoryController::class)->names('admin.categories');
    // Quản lý danh mục
    Route::resource('categories', CategoryController::class);

    // Hỗ trợ tuyến đường /admin/orders theo yêu cầu Đồ án
    Route::get('/admin/orders', [OrderController::class, 'index'])->name('admin.orders.index');
    Route::get('/admin/orders/{order}', [OrderController::class, 'show'])->name('admin.orders.show');
    Route::patch('/admin/orders/{order}/status', [OrderController::class, 'updateStatus'])->name('admin.orders.updateStatus');
    Route::delete('/admin/orders/{order}', [OrderController::class, 'destroy'])->name('admin.orders.destroy');

    // Quản lý đơn hàng
    Route::get('/orders', [OrderController::class, 'index'])->name('orders.index');
    Route::get('/orders/{order}', [OrderController::class, 'show'])->name('orders.show');
    Route::patch('/orders/{order}/status', [OrderController::class, 'updateStatus'])->name('orders.updateStatus');
    Route::delete('/orders/{order}', [OrderController::class, 'destroy'])->name('orders.destroy');

    // Hỗ trợ tuyến đường /admin/customers theo yêu cầu Đồ án
    Route::get('/admin/customers', [CustomerController::class, 'index'])->name('admin.customers.index');
    Route::get('/admin/customers/{customer}', [CustomerController::class, 'show'])->name('admin.customers.show');
    Route::delete('/admin/customers/{customer}', [CustomerController::class, 'destroy'])->name('admin.customers.destroy');

    // Quản lý khách hàng
    Route::get('/customers', [CustomerController::class, 'index'])->name('customers.index');
    Route::get('/customers/{customer}', [CustomerController::class, 'show'])->name('customers.show');
    Route::delete('/customers/{customer}', [CustomerController::class, 'destroy'])->name('customers.destroy');

    // Hỗ trợ tuyến đường /admin/statistics theo yêu cầu Đồ án
    Route::get('/admin/statistics', [StatisticController::class, 'index'])->name('admin.statistics.index');

    // Thống kê báo cáo
    Route::get('/statistics', [StatisticController::class, 'index'])->name('statistics.index');

    // Tuyến đường Nhập sản phẩm tự động từ thư viện ảnh
    Route::get('/admin/product-importer', [ProductImporterController::class, 'index'])->name('admin.product-importer.index');
    Route::post('/admin/product-importer/scan', [ProductImporterController::class, 'scan'])->name('admin.product-importer.scan');
    Route::post('/admin/product-importer/import', [ProductImporterController::class, 'import'])->name('admin.product-importer.import');
    Route::get('/admin/product-importer/preview-image/{filename}', [ProductImporterController::class, 'previewImage'])->name('admin.product-importer.preview-image');

    // Quản lý Dịch vụ & Ưu đãi (Thu cũ Đổi mới, S-Student, Trả góp 0%)
    Route::get('/admin/services', [AdminServiceController::class, 'index'])->name('admin.services.index');
    Route::patch('/admin/services/trade-in/{tradeInRequest}/status', [AdminServiceController::class, 'updateTradeInStatus'])->name('admin.services.trade-in.status');
    Route::patch('/admin/services/s-student/{studentVerification}/status', [AdminServiceController::class, 'updateStudentStatus'])->name('admin.services.s-student.status');
    Route::patch('/admin/services/installment/{installmentApplication}/status', [AdminServiceController::class, 'updateInstallmentStatus'])->name('admin.services.installment.status');

    // Tuyến đường gốc /admin
    Route::get('/admin', function () {
        return redirect()->route('dashboard');
    })->name('admin.dashboard');
});

// 2.1 NHÓM ROUTE NHÂN VIÊN: Dành cho Nhân viên ('staff') và Quản trị viên ('admin')
Route::middleware(['auth', 'role:staff,admin'])->prefix('staff')->name('staff.')->group(function () {
    Route::get('/', [StaffController::class, 'index'])->name('dashboard');
    Route::get('/orders/{order}', [StaffController::class, 'showOrder'])->name('orders.show');
    Route::patch('/orders/{order}/status', [StaffController::class, 'updateOrderStatus'])->name('orders.updateStatus');
    Route::post('/orders/quick-create', [StaffController::class, 'quickCreateOrder'])->name('orders.quick-create');
    Route::patch('/products/{product}/stock', [StaffController::class, 'updateProductStock'])->name('products.updateStock');
    Route::patch('/services/trade-in/{tradeInRequest}/status', [StaffController::class, 'updateTradeInStatus'])->name('services.trade-in.status');
    Route::patch('/services/s-student/{studentVerification}/status', [StaffController::class, 'updateStudentStatus'])->name('services.s-student.status');
    Route::patch('/services/installment/{installmentApplication}/status', [StaffController::class, 'updateInstallmentStatus'])->name('services.installment.status');
});

// 3. ROUTE CHI TIẾT SẢN PHẨM: Đặt bên dưới để tránh xung đột URL
Route::get('/products/{product}', [ProductController::class, 'show'])
    ->name('products.show');

// 4. NHÓM ROUTE GIỎ HÀNG
Route::get('/cart', [CartController::class, 'index'])->name('cart.index');
Route::post('/cart/add/{product}', [CartController::class, 'add'])->name('cart.add');
Route::patch('/cart/update/{product}', [CartController::class, 'update'])->name('cart.update');
Route::delete('/cart/remove/{product}', [CartController::class, 'remove'])->name('cart.remove');
Route::delete('/cart/clear', [CartController::class, 'clear'])->name('cart.clear');

// 4.1 NHÓM ROUTE THANH TOÁN & ĐẶT HÀNG (CHECKOUT)
Route::get('/checkout', [CheckoutController::class, 'index'])->name('checkout.index');
Route::post('/checkout', [CheckoutController::class, 'store'])->name('checkout.store');
Route::get('/checkout/success/{order}', [CheckoutController::class, 'success'])->name('checkout.success');

// 5. NHÓM ROUTE SO SÁNH SẢN PHẨM (COMPARE PRODUCTS)
Route::get('/compare', [CompareController::class, 'index'])->name('compare.index');
Route::post('/compare/add/{product}', [CompareController::class, 'add'])->name('compare.add');
Route::post('/compare/remove/{product}', [CompareController::class, 'remove'])->name('compare.remove');
Route::post('/compare/clear', [CompareController::class, 'clear'])->name('compare.clear');

// 6. NHÓM ROUTE DỊCH VỤ & ƯU ĐÃI (THU CŨ ĐỔI MỚI, S-STUDENT, TRẢ GÓP 0%)
Route::get('/thu-cu-doi-moi', [TradeInController::class, 'index'])->name('trade-in.index');
Route::post('/thu-cu-doi-moi/estimate', [TradeInController::class, 'estimate'])->name('trade-in.estimate');
Route::post('/thu-cu-doi-moi', [TradeInController::class, 'store'])->name('trade-in.store');
Route::post('/thu-cu-doi-moi/{tradeInRequest}/apply', [TradeInController::class, 'applyToCart'])->name('trade-in.apply');
Route::delete('/thu-cu-doi-moi/remove-from-cart', [TradeInController::class, 'removeFromCart'])->name('trade-in.remove-from-cart');

Route::get('/s-student', [StudentDealController::class, 'index'])->name('s-student.index');
Route::post('/s-student', [StudentDealController::class, 'store'])->name('s-student.store');
Route::post('/s-student/apply', [StudentDealController::class, 'applyToCart'])->name('s-student.apply');
Route::delete('/s-student/remove-from-cart', [StudentDealController::class, 'removeFromCart'])->name('s-student.remove-from-cart');

Route::get('/tra-gop', [InstallmentController::class, 'index'])->name('installment.index');
Route::post('/tra-gop', [InstallmentController::class, 'store'])->name('installment.store');
Route::delete('/tra-gop/clear-plan', [InstallmentController::class, 'clearSessionPlan'])->name('installment.clear-plan');

// Route trang thông tin điều khiển (Dashboard) của Breeze
Route::get('/dashboard', function (Request $request) {
    if (auth()->user()?->role === 'staff') {
        return redirect()->route('staff.dashboard');
    }

    if (auth()->user()?->role !== 'admin') {
        return app(ProductController::class)->index($request);
    }

    $totalProducts = Product::count();
    $totalInventoryStock = (int) Product::sum('stock');
    $inStockProducts = Product::where('stock', '>', 0)->count();
    $totalOrders = Order::count();
    $pendingOrders = Order::where('status', 'pending')->count();
    $totalRevenue = Order::where('status', 'completed')->sum('total_amount');
    $totalCustomers = User::where('role', 'user')->count();

    $recentOrders = Order::latest()->take(5)->get();
    $recentProducts = Product::with('category')->latest()->take(5)->get();

    $outOfStockCount = Product::where('stock', '<=', 0)->count();
    $lowStockCount = Product::where('stock', '>', 0)->where('stock', '<=', 5)->count();
    $healthyStockCount = max(0, $totalProducts - $outOfStockCount - $lowStockCount);
    $alertProducts = Product::with('category')
        ->where('stock', '<=', 5)
        ->orderBy('stock')
        ->orderBy('name')
        ->take(5)
        ->get();

    $topSellingProducts = OrderItem::with('product')
        ->selectRaw('product_id, MAX(product_name) as product_name, SUM(quantity) as total_sold, SUM(total_price) as total_sales')
        ->whereHas('order', function ($q) {
            $q->where('status', '!=', 'cancelled');
        })
        ->groupBy('product_id')
        ->orderByDesc('total_sold')
        ->take(5)
        ->get();

    return view('dashboard', compact(
        'totalProducts',
        'totalInventoryStock',
        'inStockProducts',
        'totalOrders',
        'pendingOrders',
        'totalRevenue',
        'totalCustomers',
        'recentOrders',
        'recentProducts',
        'outOfStockCount',
        'lowStockCount',
        'healthyStockCount',
        'alertProducts',
        'topSellingProducts'
    ));
})->middleware(['auth', 'verified'])->name('dashboard');

// Nhóm quản lý hồ sơ cá nhân và đơn hàng của tôi (Người dùng đã đăng nhập)
Route::middleware('auth')->group(function () {
    Route::get('/my-orders', [OrderController::class, 'userOrders'])
        ->name('user.orders');
    Route::get('/my-orders/{order}', [OrderController::class, 'userShow'])
        ->name('user.orders.show');

    Route::get('/profile', [ProfileController::class, 'edit'])
        ->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])
        ->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])
        ->name('profile.destroy');
});

require __DIR__.'/auth.php';
