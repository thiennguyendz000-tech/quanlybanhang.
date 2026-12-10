<?php

use App\Http\Controllers\CategoryController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\StatisticController;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| is assigned the "api" middleware group.
|
*/

Route::post('/products', [ProductController::class, 'store'])->name('api.products.store');
Route::get('/products', [ProductController::class, 'index'])->name('api.products.index');
Route::get('/products/{product}', [ProductController::class, 'show'])->name('api.products.show');
Route::match(['put', 'patch', 'post'], '/products/{product}', [ProductController::class, 'update'])->name('api.products.update');
Route::delete('/products/{product}', [ProductController::class, 'destroy'])->name('api.products.destroy');

// API Quản lý Danh mục: GET /api/categories (hỗ trợ tìm kiếm ?search=), POST /api/categories
Route::get('/categories', function (Request $request) {
    $query = Category::withCount(['products', 'products as product_count']);
    if ($request->filled('search')) {
        $search = trim($request->input('search'));
        $query->where(function ($q) use ($search) {
            $q->where('name', 'like', "%{$search}%")
                ->orWhere('description', 'like', "%{$search}%")
                ->orWhere('slug', 'like', "%{$search}%");
        });
    }

    return response()->json([
        'success' => true,
        'data' => $query->latest()->get(),
    ]);
})->name('api.categories.index');
Route::post('/categories', [CategoryController::class, 'store'])->name('api.categories.store');
Route::get('/categories/{category}', [CategoryController::class, 'show'])->name('api.categories.show');
Route::match(['put', 'patch'], '/categories/{category}', [CategoryController::class, 'update'])->name('api.categories.update');
Route::delete('/categories/{category}', [CategoryController::class, 'destroy'])->name('api.categories.destroy');

// API Quản lý Đơn hàng: Cập nhật trạng thái đơn hàng PATCH /api/orders/:id/status
Route::patch('/orders/{order}/status', [OrderController::class, 'updateStatus'])->name('api.orders.updateStatus');
Route::get('/orders', [OrderController::class, 'index'])->name('api.orders.index');
Route::get('/orders/{order}', [OrderController::class, 'show'])->name('api.orders.show');
Route::delete('/orders/{order}', [OrderController::class, 'destroy'])->name('api.orders.destroy');

// API Thống kê Báo cáo: GET /api/statistics
Route::get('/statistics', [StatisticController::class, 'index'])->name('api.statistics.index');
