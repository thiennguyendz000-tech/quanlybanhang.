@extends('layouts.app')

@section('title', '404 - Không tìm thấy trang | LYThin Store')

@section('content')
<div class="min-h-[60vh] flex items-center justify-center px-4 sm:px-6 lg:px-8 py-12">
    <div class="max-w-md w-full text-center space-y-6 bg-white p-8 sm:p-10 rounded-3xl border border-slate-200/80 shadow-sm">
        <div class="w-20 h-20 rounded-2xl bg-red-50 text-[#d70018] flex items-center justify-center mx-auto shadow-inner">
            <span class="text-3xl font-black">404</span>
        </div>
        
        <div>
            <h1 class="text-2xl font-black text-slate-900 tracking-tight">Trang không tồn tại</h1>
            <p class="text-xs sm:text-sm text-slate-500 mt-2">
                Địa chỉ bạn đang truy cập có thể đã bị di chuyển, đổi tên hoặc tạm thời không khả dụng trên hệ thống LYThin Store.
            </p>
        </div>

        <div class="flex flex-col sm:flex-row items-center justify-center gap-3 pt-2">
            <a href="{{ route('products.index') }}" class="w-full sm:w-auto px-5 py-2.5 bg-[#d70018] hover:bg-red-700 text-white rounded-xl text-xs font-bold shadow-xs transition">
                Về cửa hàng
            </a>
            <a href="{{ route('dashboard') }}" class="w-full sm:w-auto px-5 py-2.5 bg-slate-100 hover:bg-slate-200 text-slate-700 rounded-xl text-xs font-semibold transition">
                Trang chủ
            </a>
        </div>
    </div>
</div>
@endsection
