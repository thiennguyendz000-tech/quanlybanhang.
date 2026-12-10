@extends('layouts.app')

@section('title', '500 - Lỗi máy chủ nội bộ | LYThin Store')

@section('content')
<div class="min-h-[60vh] flex items-center justify-center px-4 sm:px-6 lg:px-8 py-12">
    <div class="max-w-md w-full text-center space-y-6 bg-white p-8 sm:p-10 rounded-3xl border border-slate-200/80 shadow-sm">
        <div class="w-20 h-20 rounded-2xl bg-amber-50 text-amber-600 flex items-center justify-center mx-auto shadow-inner">
            <span class="text-3xl font-black">500</span>
        </div>
        
        <div>
            <h1 class="text-2xl font-black text-slate-900 tracking-tight">Hệ thống đang bảo trì</h1>
            <p class="text-xs sm:text-sm text-slate-500 mt-2">
                Đã xảy ra sự cố kỹ thuật trong quá trình xử lý yêu cầu. Đội ngũ kỹ sư LYThin Store đang khẩn trương khắc phục.
            </p>
        </div>

        <div class="flex flex-col sm:flex-row items-center justify-center gap-3 pt-2">
            <button onclick="window.location.reload()" class="w-full sm:w-auto px-5 py-2.5 bg-indigo-600 hover:bg-indigo-700 text-white rounded-xl text-xs font-bold shadow-xs transition cursor-pointer">
                Tải lại trang
            </button>
            <a href="{{ route('products.index') }}" class="w-full sm:w-auto px-5 py-2.5 bg-slate-100 hover:bg-slate-200 text-slate-700 rounded-xl text-xs font-semibold transition">
                Về cửa hàng
            </a>
        </div>
    </div>
</div>
@endsection
