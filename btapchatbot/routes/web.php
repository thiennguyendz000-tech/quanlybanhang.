<?php

use App\Http\Controllers\ChatbotController;
use App\Http\Controllers\ProductController;
use Illuminate\Support\Facades\Route;

// Chuyển hướng khi truy cập trang chủ sang danh sách sản phẩm
Route::get('/', function () {
    return redirect()->route('products.index');
});

// Khai báo trọn bộ 7 route CRUD cho Product
Route::resource('products', ProductController::class);

// Routes cho Chatbot
Route::get('/chatbot', [ChatbotController::class, 'index'])->name('chatbot');

Route::post('/chatbot/send', [ChatbotController::class, 'send'])
    ->middleware('throttle:20,1') // tối đa 20 tin/phút, chống spam
    ->name('chatbot.send');

Route::post('/chatbot/reset', [ChatbotController::class, 'reset'])
    ->name('chatbot.reset');
