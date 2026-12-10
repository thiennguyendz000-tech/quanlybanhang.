@extends('layouts.app')

@section('title', 'Đơn hàng của tôi')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-4 sm:py-6">
    <!-- Header: Breadcrumb & Title (Dòng chữ ngang rộng rãi) -->
    <div class="mb-5">
        <p class="text-xs text-slate-500 mb-1">
            <a href="{{ route('dashboard') }}" class="hover:text-indigo-600 transition">Trang chủ</a> 
            <span class="mx-1 text-slate-400">/</span> 
            <span class="text-slate-800 font-semibold">Đơn hàng của tôi</span>
        </p>
        <h1 class="text-2xl font-bold text-slate-900">Đơn hàng của tôi</h1>
        <p class="text-sm text-slate-500 mt-1">Theo dõi tiến độ giao hàng, chi tiết sản phẩm và xem lại biên nhận hóa đơn mua hàng</p>
    </div>

    <!-- Status Tabs & Search Bar (Gọn gàng trong thanh toolbar) -->
    @php
        $currentStatus = request('status', 'all');
    @endphp
    <div class="bg-white p-3 rounded-xl border border-slate-200/80 shadow-xs mb-5 flex flex-col md:flex-row md:items-center justify-between gap-3">
        <!-- Filter Tabs -->
        <div class="flex items-center gap-1.5 flex-wrap">
            <a href="{{ route('user.orders', array_merge(request()->except('status', 'page'), ['status' => 'all'])) }}"
               class="px-3 py-1.5 rounded-lg text-xs font-semibold transition inline-flex items-center gap-1.5 {{ ($currentStatus === 'all' || !$currentStatus) ? 'bg-indigo-600 text-white shadow-2xs' : 'bg-slate-50 hover:bg-slate-100 text-slate-700 border border-slate-200/80' }}">
                <span>Tất cả</span>
                <span class="px-1.5 py-0.2 rounded-full text-[10px] {{ ($currentStatus === 'all' || !$currentStatus) ? 'bg-indigo-700 text-white' : 'bg-slate-200 text-slate-700' }}">{{ $counts['all'] }}</span>
            </a>
            <a href="{{ route('user.orders', array_merge(request()->except('status', 'page'), ['status' => 'pending'])) }}"
               class="px-3 py-1.5 rounded-lg text-xs font-semibold transition inline-flex items-center gap-1.5 {{ $currentStatus === 'pending' ? 'bg-amber-500 text-white shadow-2xs' : 'bg-slate-50 hover:bg-slate-100 text-slate-700 border border-slate-200/80' }}">
                <span>Chờ xử lý</span>
                <span class="px-1.5 py-0.2 rounded-full text-[10px] {{ $currentStatus === 'pending' ? 'bg-amber-600 text-white' : 'bg-amber-100 text-amber-700' }}">{{ $counts['pending'] }}</span>
            </a>
            <a href="{{ route('user.orders', array_merge(request()->except('status', 'page'), ['status' => 'processing'])) }}"
               class="px-3 py-1.5 rounded-lg text-xs font-semibold transition inline-flex items-center gap-1.5 {{ $currentStatus === 'processing' ? 'bg-blue-600 text-white shadow-2xs' : 'bg-slate-50 hover:bg-slate-100 text-slate-700 border border-slate-200/80' }}">
                <span>Đang giao hàng</span>
                <span class="px-1.5 py-0.2 rounded-full text-[10px] {{ $currentStatus === 'processing' ? 'bg-blue-700 text-white' : 'bg-blue-100 text-blue-700' }}">{{ $counts['processing'] }}</span>
            </a>
            <a href="{{ route('user.orders', array_merge(request()->except('status', 'page'), ['status' => 'completed'])) }}"
               class="px-3 py-1.5 rounded-lg text-xs font-semibold transition inline-flex items-center gap-1.5 {{ $currentStatus === 'completed' ? 'bg-emerald-600 text-white shadow-2xs' : 'bg-slate-50 hover:bg-slate-100 text-slate-700 border border-slate-200/80' }}">
                <span>Đã hoàn tất</span>
                <span class="px-1.5 py-0.2 rounded-full text-[10px] {{ $currentStatus === 'completed' ? 'bg-emerald-700 text-white' : 'bg-emerald-100 text-emerald-700' }}">{{ $counts['completed'] }}</span>
            </a>
            <a href="{{ route('user.orders', array_merge(request()->except('status', 'page'), ['status' => 'cancelled'])) }}"
               class="px-3 py-1.5 rounded-lg text-xs font-semibold transition inline-flex items-center gap-1.5 {{ $currentStatus === 'cancelled' ? 'bg-rose-600 text-white shadow-2xs' : 'bg-slate-50 hover:bg-slate-100 text-slate-700 border border-slate-200/80' }}">
                <span>Đã hủy</span>
                <span class="px-1.5 py-0.2 rounded-full text-[10px] {{ $currentStatus === 'cancelled' ? 'bg-rose-700 text-white' : 'bg-rose-100 text-rose-700' }}">{{ $counts['cancelled'] }}</span>
            </a>
        </div>

        <!-- Search Input -->
        <div style="width: 260px; max-width: 100%;">
            <form method="GET" action="{{ route('user.orders') }}" class="relative">
                @if(request('status'))
                    <input type="hidden" name="status" value="{{ request('status') }}">
                @endif
                <span class="absolute inset-y-0 left-0 flex items-center pl-3 pointer-events-none text-slate-400">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                    </svg>
                </span>
                <input type="text" 
                       name="search" 
                       value="{{ request('search') }}" 
                       placeholder="Tìm mã đơn (#DH...)..." 
                       class="w-full pl-9 pr-8 py-1.5 bg-slate-50 hover:bg-white focus:bg-white border border-slate-200 rounded-lg text-xs focus:outline-none focus:border-indigo-500 shadow-xs transition">
                @if(request('search'))
                    <a href="{{ route('user.orders', request()->except('search')) }}" class="absolute inset-y-0 right-0 flex items-center pr-2.5 text-slate-400 hover:text-slate-600" title="Xóa từ khóa">
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                        </svg>
                    </a>
                @endif
            </form>
        </div>
    </div>

    <!-- Orders List -->
    @if($orders->isEmpty())
        <div class="bg-white rounded-xl border border-slate-200/80 p-8 text-center shadow-xs">
            <div class="w-12 h-12 bg-slate-100 text-slate-400 rounded-full flex items-center justify-center mx-auto mb-3">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"/>
                </svg>
            </div>
            <h3 class="text-sm font-bold text-slate-800 mb-1">Chưa có đơn hàng nào</h3>
            <p class="text-xs text-slate-500 mb-4">Bạn chưa có đơn hàng nào trong mục này. Hãy chọn mua các sản phẩm yêu thích ngay nhé!</p>
            <a href="{{ route('products.index') }}" class="inline-flex items-center gap-1.5 px-3 py-1.5 bg-indigo-600 hover:bg-indigo-700 text-white rounded-lg text-xs font-semibold shadow-2xs transition">
                <span>Khám phá sản phẩm ngay</span>
                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"/>
                </svg>
            </a>
        </div>
    @else
        <div class="space-y-4">
            @foreach($orders as $order)
                <div class="bg-white rounded-xl border border-slate-200/80 overflow-hidden shadow-2xs hover:shadow-sm transition-all duration-200">
                    <!-- Order Card Header -->
                    <div class="bg-slate-50/80 px-4 py-2.5 border-b border-slate-100 flex flex-wrap items-center justify-between gap-2.5">
                        <div class="flex items-center gap-2.5">
                            <span class="font-bold text-xs text-slate-900 tracking-wide">#{{ $order->order_code }}</span>
                            <span class="text-slate-300">•</span>
                            <span class="text-[11px] text-slate-500 flex items-center gap-1">
                                <svg class="w-3 h-3 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                                </svg>
                                {{ $order->created_at->format('d/m/Y H:i') }}
                            </span>
                        </div>

                        <!-- Status Badge -->
                        <div>
                            @if($order->status === 'pending')
                                <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-md text-[11px] font-semibold bg-amber-50 text-amber-700 border border-amber-200">
                                    <span class="w-1.5 h-1.5 rounded-full bg-amber-500"></span>
                                    Chờ xử lý
                                </span>
                            @elseif($order->status === 'processing')
                                <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-md text-[11px] font-semibold bg-blue-50 text-blue-700 border border-blue-200">
                                    <span class="w-1.5 h-1.5 rounded-full bg-blue-500 animate-pulse"></span>
                                    Đang giao hàng
                                </span>
                            @elseif($order->status === 'completed')
                                <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-md text-[11px] font-semibold bg-emerald-50 text-emerald-700 border border-emerald-200">
                                    <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>
                                    Đã hoàn tất
                                </span>
                            @else
                                <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-md text-[11px] font-semibold bg-rose-50 text-rose-700 border border-rose-200">
                                    <span class="w-1.5 h-1.5 rounded-full bg-rose-500"></span>
                                    Đã hủy
                                </span>
                            @endif
                        </div>
                    </div>

                    <!-- Order Card Body: Items -->
                    <div class="px-4 py-3 divide-y divide-slate-100">
                        @foreach($order->items as $item)
                            <div class="py-2.5 first:pt-0 last:pb-0 flex items-center justify-between gap-3">
                                <div class="flex items-center gap-3 min-w-0">
                                    @if(!empty($item->product?->image))
                                        <img src="{{ $item->product->image }}" alt="{{ $item->product_name }}" class="w-11 h-11 object-cover rounded-lg border border-slate-200/80 shrink-0">
                                    @else
                                        <div class="w-11 h-11 bg-slate-100 text-slate-400 rounded-lg flex items-center justify-center shrink-0 border border-slate-200/80 text-xs font-bold">
                                            
                                        </div>
                                    @endif
                                    <div class="min-w-0">
                                        <h4 class="text-xs font-bold text-slate-900 truncate">{{ $item->product_name }}</h4>
                                        <p class="text-[11px] text-slate-500 mt-0.5">
                                            {{ number_format($item->price, 0, ',', '.') }} ₫ &times; <span class="font-semibold text-slate-700">{{ $item->quantity }}</span>
                                        </p>
                                    </div>
                                </div>
                                <div class="text-right shrink-0">
                                    <span class="text-xs font-bold text-slate-900">
                                        {{ number_format($item->total_price, 0, ',', '.') }} ₫
                                    </span>
                                </div>
                            </div>
                        @endforeach
                    </div>

                    <!-- Order Card Footer -->
                    <div class="bg-slate-50/50 px-4 py-3 border-t border-slate-100 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                        <div class="text-[11px] text-slate-600 space-y-0.5">
                            <p><span class="font-medium text-slate-700">Người nhận:</span> {{ $order->customer_name }} ({{ $order->customer_phone }})</p>
                            <p class="truncate max-w-md"><span class="font-medium text-slate-700">Địa chỉ:</span> {{ $order->shipping_address }}</p>
                            <p>
                                <span class="font-medium text-slate-700">Hình thức:</span>
                                @if($order->payment_method === 'banking')
                                    <span class="text-indigo-600 font-semibold">Chuyển khoản (QR Code)</span>
                                @elseif($order->payment_method === 'momo')
                                    <span class="text-pink-600 font-semibold">Ví MoMo</span>
                                @elseif($order->payment_method === 'vnpay')
                                    <span class="text-blue-600 font-semibold">Cổng VNPAY</span>
                                @else
                                    <span class="text-emerald-700 font-semibold">Tiền mặt (COD)</span>
                                @endif
                            </p>
                        </div>

                        <div class="flex items-center justify-between sm:justify-end gap-4 shrink-0 pt-2 sm:pt-0 border-t sm:border-t-0 border-slate-200/60">
                            <div class="text-right">
                                <span class="text-[10px] text-slate-400 block uppercase tracking-wider">Tổng thanh toán</span>
                                <span class="text-sm font-extrabold text-indigo-600">
                                    {{ number_format($order->total_amount, 0, ',', '.') }} ₫
                                </span>
                            </div>

                            <a href="{{ route('user.orders.show', $order->id) }}" 
                               class="inline-flex items-center gap-1.5 px-3 py-1.5 bg-slate-900 hover:bg-indigo-600 text-white rounded-lg text-xs font-semibold shadow-2xs transition-all duration-200">
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                                </svg>
                                <span>Chi tiết đơn</span>
                            </a>
                        </div>
                    </div>
                </div>
            @endforeach

            <!-- Pagination -->
            @if($orders->hasPages())
                <div class="mt-5">
                    {{ $orders->links() }}
                </div>
            @endif
        </div>
    @endif
</div>
@endsection
