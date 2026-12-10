@extends('layouts.app') 

@section('title', 'Chi tiết sản phẩm: ' . $product->name) 

@section('content') 
@php
    $galleryUrls = $product->gallery_urls;
    $profile = $product->display_profile;
    $defaultColorObj = collect($profile['colors'])->firstWhere('key', $profile['default_color']) ?? $profile['colors'][0];
    $defaultOptionObj = collect($profile['options'])->firstWhere('key', $profile['default_option']) ?? $profile['options'][0];
@endphp
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-2">
    <!-- Breadcrumb --> 
    <p class="text-xs text-slate-500 mb-6"> 
        <a href="{{ route('products.index') }}" class="hover:text-indigo-600">Trang chủ</a> 
        <span class="mx-1">/</span> 
        <a href="{{ route('products.index') }}" class="hover:text-indigo-600">Sản phẩm</a> 
        @if ($product->category)
            <span class="mx-1">/</span> 
            <a href="{{ route('products.index', ['category_id' => $product->category->id]) }}" class="hover:text-indigo-600">
                {{ $product->category->name }}
            </a>
        @endif
        <span class="mx-1">/</span> 
        <span class="text-slate-800 font-medium truncate max-w-xs inline-block align-bottom">{{ $product->name }}</span> 
    </p> 

    <!-- Success / Error Toast Notification -->
    <div id="cartToast" class="hidden mb-6 p-4 rounded-2xl text-sm font-semibold flex items-center justify-between shadow-sm transition-all duration-300">
        <div class="flex items-center gap-3">
            <div id="toastIcon" class="w-8 h-8 rounded-xl flex items-center justify-center shrink-0"></div>
            <span id="toastMessage"></span>
        </div>
        <div class="flex items-center gap-3">
            <a href="{{ route('cart.index') }}" class="text-xs underline font-bold">Xem giỏ hàng &rarr;</a>
            <button type="button" onclick="hideToast()" class="text-gray-400 hover:text-gray-600 cursor-pointer">&times;</button>
        </div>
    </div>

    <!-- MAIN PRODUCT DETAIL SECTION (2 COLUMNS) -->
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start mb-10">
        <!-- 1. CỘT TRÁI: HÌNH ẢNH PHÓNG TO CỦA SẢN PHẨM (5 CỘT) -->
        <div class="lg:col-span-5 bg-white rounded-3xl p-6 border border-gray-200 shadow-xs relative flex flex-col items-center">
            <!-- Badges góc trên -->
            <div class="w-full flex items-center justify-between mb-4">
                @if ($product->category)
                    <a href="{{ route('products.index', ['category_id' => $product->category->id]) }}" class="inline-flex items-center px-3 py-1 rounded-full text-xs font-bold bg-indigo-50 text-indigo-700 border border-indigo-200 hover:bg-indigo-100 transition">
                        {{ $product->category->name }}
                    </a>
                @else
                    <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-semibold bg-gray-100 text-gray-500">
                        Chưa phân loại
                    </span>
                @endif

                <span class="text-xs font-bold text-gray-400 bg-gray-50 px-2.5 py-1 rounded-lg border border-gray-200">
                    Mã SP: #{{ $product->id }}
                </span>
            </div>

            <!-- Vùng hiển thị ảnh lớn với tính năng phóng to (Zoom Lightbox) -->
            <div class="relative w-full aspect-square rounded-2xl overflow-hidden bg-gray-50 border border-gray-100 flex items-center justify-center group cursor-pointer" onclick="openImageLightbox()">
                <img id="mainProductImage" 
                     src="{{ $galleryUrls[0] ?? $product->image_url }}" 
                     alt="{{ $product->name }}" 
                     class="w-full h-full object-contain p-4 {{ $product->stock <= 0 ? 'opacity-55 grayscale-[35%]' : 'group-hover:scale-105' }} transition-transform duration-500"
                     onerror="this.onerror=null; this.src='https://images.unsplash.com/photo-1526170375885-4d8ecf77b99f?w=800&auto=format&fit=crop&q=80';">

                @if ($product->stock <= 0)
                    <div class="absolute inset-0 bg-slate-900/35 flex items-center justify-center p-4 pointer-events-none z-10">
                        <span class="px-5 py-2.5 rounded-2xl bg-[#d70018] text-white text-sm sm:text-base font-black uppercase tracking-wide shadow-xl border border-white/25">
                            Sản phẩm hết hàng
                        </span>
                    </div>
                @endif

                <span id="mainImageCounter" class="absolute bottom-3 right-3 z-20 px-2.5 py-1 rounded-full bg-slate-900/70 text-white text-[11px] font-semibold backdrop-blur-xs">
                    1 / {{ count($galleryUrls) }}
                </span>

                <!-- Overlay gợi ý phóng to ảnh -->
                <div class="absolute inset-0 bg-black/25 opacity-0 group-hover:opacity-100 transition-opacity flex items-center justify-center">
                    <span class="inline-flex items-center gap-2 px-4 py-2 bg-white/95 text-gray-900 text-xs font-bold rounded-xl shadow-lg backdrop-blur-xs">
                        <svg class="w-4 h-4 text-[#d70018]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0zM10 7v6m3-3H7"/>
                        </svg>
                        Phóng to hình ảnh
                    </span>
                </div>
            </div>

            <!-- Dải Thumbnail 3 hình ảnh chi tiết của sản phẩm -->
            <div class="flex items-center justify-center gap-2.5 mt-3 w-full">
                @foreach ($galleryUrls as $idx => $imgUrl)
                    <button type="button"
                            onclick="selectProductImage({{ $idx }})"
                            data-gallery-index="{{ $idx }}"
                            class="product-thumb-btn w-16 h-16 rounded-xl p-1 bg-white shadow-xs overflow-hidden transition focus:outline-none cursor-pointer {{ $idx === 0 ? 'border-2 border-[#d70018] opacity-100' : 'border border-slate-200 hover:border-[#d70018] opacity-75 hover:opacity-100' }}"
                            title="Xem ảnh {{ $idx + 1 }}">
                        <img src="{{ $imgUrl }}" alt="{{ $product->name }} - Ảnh {{ $idx + 1 }}" class="w-full h-full object-contain rounded-lg" onerror="this.onerror=null; this.src='https://images.unsplash.com/photo-1526170375885-4d8ecf77b99f?w=200';">
                    </button>
                @endforeach
            </div>

            <!-- Nút bấm phóng to ảnh phụ trợ -->
            <div class="mt-3 flex items-center justify-between w-full text-xs text-gray-500">
                <button type="button" onclick="openImageLightbox()" class="inline-flex items-center gap-1.5 text-[#d70018] hover:text-red-800 font-semibold cursor-pointer">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 8V4m0 0h4M4 4l5 5m11-1V4m0 0h-4m4 0l-5 5M4 16v4m0 0h4m-4 0l5-5m11 5l-5-5m5 5v-4m0 4h-4"/>
                    </svg>
                    Xem ảnh kích thước đầy đủ
                </button>
                <span class="text-gray-400">Hình ảnh sản phẩm thực tế</span>
            </div>
        </div>

        <!-- 2. CỘT PHẢI: THÔNG TIN CHI TIẾT & TƯƠNG TÁC MUA HÀNG (7 CỘT) -->
        <div class="lg:col-span-7 bg-white rounded-3xl p-6 sm:p-8 border border-gray-200 shadow-xs flex flex-col justify-between">
            <div>
                <!-- Tên sản phẩm -->
                <h1 class="text-2xl sm:text-3xl font-black text-gray-900 tracking-tight leading-snug">
                    {{ $product->name }}
                </h1>

                <!-- Thông tin tình trạng và ngày tạo -->
                <div class="flex flex-wrap items-center gap-4 mt-3 pb-5 border-b border-gray-100 text-xs">
                    <!-- Trạng thái kho -->
                    @if ($product->stock > 0) 
                        <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full font-bold bg-green-100 text-green-700 border border-green-200" style="background-color: #DCFCE7; color: #15803D; border-color: #BBF7D0;"> 
                            <span class="w-2 h-2 rounded-full animate-pulse" style="background-color: #15803D;"></span> 
                            Còn hàng ({{ $product->stock }} sản phẩm có sẵn) 
                        </span> 
                    @else 
                        <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full font-bold bg-red-100 text-red-700 border border-red-200" style="background-color: #FEE2E2; color: #B91C1C; border-color: #FECACA;"> 
                            <span class="w-2 h-2 rounded-full" style="background-color: #B91C1C;"></span> 
                            Sản phẩm hết hàng (Tạm thời ngưng nhận đơn)
                        </span> 
                    @endif 

                    <span class="text-gray-400">|</span>
                    <span class="text-gray-500">Thương hiệu: <strong class="text-slate-700">{{ $profile['brand'] }}</strong></span>
                    <span class="text-gray-400">|</span>
                    <span class="text-indigo-600 font-medium">{{ $profile['warranty'] }}</span>
                </div>

                <!-- Khối Giá bán (VNĐ - Phong cách Apple Store / iPoint) -->
                <div class="my-4 p-5 rounded-2xl bg-gradient-to-r from-red-50/60 via-slate-50 to-white border border-red-100">
                    <div class="text-xs font-bold uppercase tracking-wider text-slate-400 mb-1">Giá bán đặc biệt:</div>
                    <div class="flex items-baseline gap-3 flex-wrap">
                        <span class="text-3xl sm:text-4xl font-black text-[#d70018] tracking-tight">
                            {{ number_format($product->price, 0, ',', '.') }} ₫
                        </span>
                        <span class="text-sm font-semibold text-slate-400 line-through">
                            {{ number_format($product->price * 1.15, 0, ',', '.') }} ₫
                        </span>
                        <span class="text-xs font-black text-[#d70018] bg-red-100 px-2 py-0.5 rounded-full">
                            -15% Giảm
                        </span>
                        <span class="text-[11px] font-semibold text-emerald-700 bg-emerald-100/80 px-2 py-0.5 rounded-full">
                            Đã gồm VAT
                        </span>
                    </div>
                    <div class="mt-2 text-xs text-slate-500 flex items-center gap-2">
                        <svg class="w-4 h-4 text-emerald-600 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                        </svg>
                        <span>Miễn phí vận chuyển toàn quốc • Tặng gói bảo hành VIP 12 tháng</span>
                    </div>
                </div>

                <!-- Lựa chọn Màu sắc đúng theo dòng sản phẩm -->
                <div class="mb-4" x-data="{ selectedColor: @js($defaultColorObj['key']), selectedColorLabel: @js($defaultColorObj['label']) }">
                    <span class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-2">
                        Màu sắc: <span class="text-[#d70018] normal-case font-semibold" x-text="selectedColorLabel"></span>
                    </span>
                    <div class="flex flex-wrap items-center gap-2.5">
                        @foreach ($profile['colors'] as $cIdx => $colorItem)
                            <button type="button"
                                    @click="selectedColor = @js($colorItem['key']); selectedColorLabel = @js($colorItem['label']); selectProductImage({{ $cIdx % max(1, count($galleryUrls)) }}); document.getElementById('specSelectedColor') && (document.getElementById('specSelectedColor').textContent = @js($colorItem['label']));"
                                    class="flex items-center gap-2 p-1.5 pr-3 rounded-xl border transition cursor-pointer"
                                    :class="selectedColor === @js($colorItem['key']) ? 'border-[#d70018] bg-red-50/40 text-[#d70018] font-bold shadow-xs' : 'border-slate-200 text-slate-600 hover:border-slate-300'">
                                <span class="w-5 h-5 rounded-full shadow-inner border border-black/15 shrink-0" style="background-color: {{ $colorItem['hex'] }};"></span>
                                <span class="text-xs whitespace-nowrap">{{ $colorItem['label'] }}</span>
                            </button>
                        @endforeach
                    </div>
                </div>

                <!-- Lựa chọn phiên bản / cấu hình phù hợp đúng với sản phẩm -->
                <div class="mb-5" x-data="{ selectedCap: @js($defaultOptionObj['key']), selectedCapLabel: @js($defaultOptionObj['label']) }">
                    <span class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-2">
                        {{ $profile['option_label'] }}: <span class="text-[#d70018] normal-case font-semibold" x-text="selectedCapLabel"></span>
                    </span>
                    <div class="grid grid-cols-2 sm:grid-cols-{{ min(4, max(2, count($profile['options']))) }} gap-2">
                        @foreach ($profile['options'] as $opt)
                            <button type="button"
                                    @click="selectedCap = @js($opt['key']); selectedCapLabel = @js($opt['label']); document.getElementById('specSelectedOption') && (document.getElementById('specSelectedOption').textContent = @js($opt['label']));"
                                    class="py-2 px-3 rounded-xl border text-center transition cursor-pointer"
                                    :class="selectedCap === @js($opt['key']) ? 'border-[#d70018] bg-red-50 text-[#d70018] font-bold shadow-xs' : 'border-slate-200 text-slate-700 hover:bg-slate-50 font-semibold'">
                                <span class="block text-xs">{{ $opt['label'] }}</span>
                                <span class="block text-[10px] font-normal" :class="selectedCap === @js($opt['key']) ? 'text-red-500 font-medium' : 'text-slate-400'">{{ $opt['sub'] }}</span>
                            </button>
                        @endforeach
                    </div>
                </div>

                <!-- TƯƠNG TÁC MUA HÀNG (PURCHASE INTERACTION) -->
                <div class="py-5 border-t border-b border-gray-100">
                    @if ($product->stock > 0)
                        <form id="purchaseForm" action="{{ route('cart.add', $product->id) }}" method="POST" class="space-y-5">
                            @csrf
                            <input type="hidden" name="buy_now" id="buyNowInput" value="0">

                            <!-- Ô chọn số lượng mua (1, 2, 3...) -->
                            <div>
                                <label for="quantityInput" class="block text-xs font-bold text-gray-700 uppercase tracking-wider mb-2">
                                    Chọn số lượng mua:
                                </label>
                                <div class="flex items-center gap-4">
                                    <div class="inline-flex items-center border-2 border-gray-200 rounded-2xl overflow-hidden bg-white shadow-xs focus-within:border-indigo-500 transition">
                                        <!-- Nút giảm -->
                                        <button type="button" 
                                                onclick="decreaseQuantity()" 
                                                class="w-11 h-11 flex items-center justify-center text-gray-600 hover:text-indigo-600 hover:bg-gray-100 transition active:bg-gray-200 cursor-pointer font-bold text-lg"
                                                title="Giảm số lượng">
                                            &minus;
                                        </button>

                                        <!-- Ô nhập số lượng (1, 2, 3...) -->
                                        <input type="number" 
                                               name="quantity" 
                                               id="quantityInput" 
                                               value="1" 
                                               min="1" 
                                               max="{{ $product->stock }}" 
                                               onchange="validateQuantity(this)"
                                               class="w-16 h-11 text-center border-0 text-base font-extrabold text-gray-900 focus:ring-0 p-0"
                                               required>

                                        <!-- Nút tăng -->
                                        <button type="button" 
                                                onclick="increaseQuantity({{ $product->stock }})" 
                                                class="w-11 h-11 flex items-center justify-center text-gray-600 hover:text-indigo-600 hover:bg-gray-100 transition active:bg-gray-200 cursor-pointer font-bold text-lg"
                                                title="Tăng số lượng">
                                            &#43;
                                        </button>
                                    </div>

                                    <div class="text-xs text-gray-500">
                                        Tồn kho: <span class="font-bold text-gray-800">{{ $product->stock }}</span> sản phẩm
                                    </div>
                                </div>
                            </div>

                            <!-- Nhóm nút hành động: "Mua ngay", "Thêm vào giỏ", "So sánh" -->
                            <div class="space-y-2.5 pt-2">
                                <div class="grid grid-cols-1 sm:grid-cols-12 gap-2.5">
                                    <!-- 1. Nút "Mua ngay" (Chuyển thẳng tới trang Checkout/Đặt hàng) -->
                                    <button type="button" 
                                            id="btnBuyNow"
                                            onclick="handleBuyNowSubmit(event)" 
                                            class="sm:col-span-8 w-full inline-flex items-center justify-center gap-2 px-6 py-3.5 bg-[#d70018] hover:bg-red-700 active:bg-red-800 text-white rounded-2xl font-black text-sm shadow-md hover:shadow-lg transition cursor-pointer">
                                        <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"/>
                                        </svg>
                                        <span>MUA NGAY (Giao tận nơi hoặc nhận tại shop)</span>
                                    </button>

                                    <!-- 2. Nút "Thêm vào giỏ hàng" -->
                                    <button type="button" 
                                            id="btnAddToCart"
                                            onclick="handleAddToCartSubmit(event)" 
                                            class="sm:col-span-4 w-full inline-flex items-center justify-center gap-1.5 px-3 py-3.5 bg-red-50 hover:bg-red-100 active:bg-red-200 text-[#d70018] border-2 border-red-200 hover:border-red-300 rounded-2xl font-bold text-xs sm:text-sm shadow-xs transition cursor-pointer">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                                        </svg>
                                        <span>Thêm vào giỏ</span>
                                    </button>
                                </div>
                            </div>
                        </form>
                    @else
                        <!-- Hết hàng -->
                        <div class="space-y-3">
                            <div class="p-4 rounded-2xl bg-red-100 border border-red-200 text-red-700 text-sm flex items-center gap-3" style="background-color: #FEE2E2; color: #B91C1C; border-color: #FECACA;">
                                <svg class="w-6 h-6 shrink-0" style="color: #B91C1C;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                </svg>
                                <div>
                                    <div class="font-extrabold text-base">Sản phẩm hết hàng</div>
                                    <div class="text-xs mt-0.5" style="color: #B91C1C;">Hết hàng — Sản phẩm hiện đang tạm hết hàng! Vui lòng quay lại sau hoặc liên hệ bộ phận hỗ trợ để đặt trước sản phẩm.</div>
                                </div>
                            </div>
                            <button type="button" disabled class="w-full inline-flex items-center justify-center gap-2 px-6 py-3.5 bg-slate-200 text-slate-500 rounded-2xl font-black text-sm cursor-not-allowed">
                                <span>SẢN PHẨM HẾT HÀNG</span>
                            </button>
                        </div>
                    @endif
                </div>

                <!-- 3 Thẻ phương thức nhận hàng -->
                <div class="grid grid-cols-1 sm:grid-cols-3 gap-2.5 mt-4">
                    <div class="p-3 rounded-2xl border border-slate-200 bg-slate-50/50 flex flex-col justify-between">
                        <div class="w-8 h-8 rounded-xl bg-emerald-50 text-emerald-600 flex items-center justify-center mb-2">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.9" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M13 10V3L4 14h7v7l9-11h-7z"/></svg>
                        </div>
                        <div>
                            <div class="text-xs font-bold text-slate-800">Giao hỏa tốc 2h</div>
                            <div class="text-[10px] text-slate-400">Nội thành HN & TP.HCM</div>
                        </div>
                        <div class="text-[10px] font-bold text-emerald-600 mt-1">Miễn phí 100%</div>
                    </div>
                    <div class="p-3 rounded-2xl border border-slate-200 bg-slate-50/50 flex flex-col justify-between">
                        <div class="w-8 h-8 rounded-xl bg-red-50 text-[#d70018] flex items-center justify-center mb-2">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.9" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/></svg>
                        </div>
                        <div>
                            <div class="text-xs font-bold text-slate-800">Nhận tại cửa hàng</div>
                            <div class="text-[10px] text-slate-400">Có tại 120 chi nhánh</div>
                        </div>
                        <div class="text-[10px] font-bold text-[#d70018] mt-1">Giữ hàng 48h</div>
                    </div>
                    <div class="p-3 rounded-2xl border border-slate-200 bg-slate-50/50 flex flex-col justify-between">
                        <div class="w-8 h-8 rounded-xl bg-blue-50 text-blue-600 flex items-center justify-center mb-2">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.9" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/></svg>
                        </div>
                        <div>
                            <div class="text-xs font-bold text-slate-800">Giao hàng toàn quốc</div>
                            <div class="text-[10px] text-slate-400">1 - 2 ngày làm việc</div>
                        </div>
                        <div class="text-[10px] font-bold text-blue-600 mt-1">Kiểm tra khi nhận</div>
                    </div>
                </div>

                <!-- 4 Thẻ Cam kết dịch vụ bán hàng -->
                <div class="grid grid-cols-2 sm:grid-cols-4 gap-2.5 mt-4 pt-3 border-t border-slate-100">
                    <div class="flex items-center gap-2 p-2 rounded-xl bg-slate-50 text-[11px] text-slate-700">
                        <div class="w-7 h-7 rounded-lg bg-red-50 text-[#d70018] flex items-center justify-center shrink-0">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.9" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/></svg>
                        </div>
                        <div class="leading-tight">
                            <span class="block font-bold">Bảo hành</span>
                            <span class="text-[9.5px] text-slate-400">Chính hãng 1-1</span>
                        </div>
                    </div>
                    <a href="{{ route('trade-in.index', ['target_product_id' => $product->id]) }}" class="flex items-center gap-2 p-2 rounded-xl bg-slate-50 hover:bg-amber-50/70 border border-transparent hover:border-amber-200 text-[11px] text-slate-700 transition">
                        <div class="w-7 h-7 rounded-lg bg-amber-50 text-amber-600 flex items-center justify-center shrink-0">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.9" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/></svg>
                        </div>
                        <div class="leading-tight">
                            <span class="block font-bold">Thu cũ đổi mới</span>
                            <span class="text-[9.5px] text-amber-700 font-semibold">Định giá trợ 5 Triệu &rarr;</span>
                        </div>
                    </a>
                    <a href="{{ route('s-student.index') }}" class="flex items-center gap-2 p-2 rounded-xl bg-slate-50 hover:bg-orange-50/70 border border-transparent hover:border-orange-200 text-[11px] text-slate-700 transition">
                        <div class="w-7 h-7 rounded-lg bg-orange-50 text-orange-600 flex items-center justify-center shrink-0">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.9" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 14l9-5-9-5-9 5 9 5zm0 0l6.16-3.422a12.083 12.083 0 01.665 6.479A11.952 11.952 0 0012 20.055a11.952 11.952 0 00-6.824-2.998 12.078 12.078 0 01.665-6.479L12 14z"/></svg>
                        </div>
                        <div class="leading-tight">
                            <span class="block font-bold">S-Student Deal</span>
                            <span class="text-[9.5px] text-orange-700 font-semibold">Giảm thêm 10% &rarr;</span>
                        </div>
                    </a>
                    <a href="{{ route('installment.index', ['product_id' => $product->id]) }}" class="flex items-center gap-2 p-2 rounded-xl bg-slate-50 hover:bg-emerald-50/70 border border-transparent hover:border-emerald-200 text-[11px] text-slate-700 transition">
                        <div class="w-7 h-7 rounded-lg bg-emerald-50 text-emerald-600 flex items-center justify-center shrink-0">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.9" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"/></svg>
                        </div>
                        <div class="leading-tight">
                            <span class="block font-bold">Trả góp 0%</span>
                            <span class="text-[9.5px] text-emerald-700 font-semibold">Hoàn đến 2 Triệu &rarr;</span>
                        </div>
                    </a>
                </div>
            </div>

            <!-- Thanh điều hướng chân trang & Quyền Admin -->
            <div class="mt-8 pt-5 border-t border-gray-100 flex items-center justify-between">
                <a href="{{ route('products.index') }}" class="inline-flex items-center gap-1.5 text-sm font-bold text-indigo-600 hover:text-indigo-800 transition">
                    &larr; <span>Xem thêm các sản phẩm khác</span>
                </a>

                {{-- Admin Quick Edit / Delete Buttons --}}
                @if (auth()->check() && auth()->user()->role === 'admin')
                    <div class="flex items-center gap-2">
                        <a href="{{ route('products.edit', $product->id) }}" class="px-3.5 py-1.5 bg-amber-50 hover:bg-amber-100 text-amber-700 border border-amber-200 text-xs font-bold rounded-xl transition">
                            Sửa sản phẩm
                        </a>
                        <form action="{{ route('products.destroy', $product->id) }}" method="POST" onsubmit="return confirm('Bạn có chắc chắn muốn xóa sản phẩm này không?');" class="inline">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="px-3.5 py-1.5 bg-rose-50 hover:bg-rose-100 text-rose-700 border border-rose-200 text-xs font-bold rounded-xl transition cursor-pointer">
                                Xóa
                            </button>
                        </form>
                    </div>
                @endif
            </div>
        </div>
    </div>

    <!-- 3. BÀI VIẾT MÔ TẢ CHI TIẾT SẢN PHẨM (DETAILED DESCRIPTION) -->
    <div class="bg-white rounded-3xl p-6 sm:p-10 border border-gray-200 shadow-xs mb-10">
        <div class="flex items-center gap-3 pb-4 mb-6 border-b border-gray-100">
            <div class="w-10 h-10 rounded-2xl bg-indigo-50 text-indigo-600 flex items-center justify-center shrink-0">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                </svg>
            </div>
            <div>
                <h2 class="text-xl font-extrabold text-gray-900 tracking-tight">Bài viết mô tả chi tiết sản phẩm</h2>
                <p class="text-xs text-gray-500">Thông tin kỹ thuật, đặc điểm nổi bật và chính sách sử dụng sản phẩm.</p>
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8">
            <!-- Nội dung bài viết mô tả (8 cột) -->
            <div class="lg:col-span-8 prose prose-indigo max-w-none text-gray-700 text-sm leading-relaxed space-y-4">
                @if ($product->description)
                    <div class="whitespace-pre-line text-base text-gray-800 leading-relaxed font-normal">
                        {{ $product->description }}
                    </div>
                @else
                    <div class="py-8 text-center text-gray-400 italic">
                        Chưa có bài viết mô tả chi tiết cho sản phẩm này. Thông tin đang được ban quản trị cập nhật sớm nhất.
                    </div>
                @endif

                <!-- Tiện ích tính năng bổ sung đúng theo sản phẩm -->
                <div class="mt-6 p-5 rounded-2xl bg-gray-50 border border-gray-200/80 space-y-3">
                    <h3 class="font-bold text-gray-900 text-sm">Điểm nổi bật của sản phẩm:</h3>
                    <ul class="list-disc list-inside space-y-1.5 text-xs text-gray-600">
                        @foreach ($profile['highlights'] as $hl)
                            <li>{{ $hl }}</li>
                        @endforeach
                    </ul>
                </div>
            </div>

            <!-- Bảng thông số tóm tắt (4 cột) -->
            <div class="lg:col-span-4">
                <div class="bg-gray-50 rounded-2xl p-5 border border-gray-200 space-y-3">
                    <h3 class="font-bold text-gray-900 text-sm pb-2 border-b border-gray-200">Thông tin thông số</h3>
                    
                    <div class="space-y-2.5 text-xs">
                        <div class="flex justify-between gap-2 py-1 border-b border-gray-200/60">
                            <span class="text-gray-500 font-medium">Mã sản phẩm:</span>
                            <span class="font-bold text-gray-900">#{{ $product->id }}</span>
                        </div>
                        <div class="flex justify-between gap-2 py-1 border-b border-gray-200/60">
                            <span class="text-gray-500 font-medium">Thương hiệu:</span>
                            <span class="font-bold text-gray-900">{{ $profile['brand'] }}</span>
                        </div>
                        <div class="flex justify-between gap-2 py-1 border-b border-gray-200/60">
                            <span class="text-gray-500 font-medium">Danh mục:</span>
                            <span class="font-bold text-indigo-600 text-right">{{ $product->category?->name ?? 'Chưa phân loại' }}</span>
                        </div>
                        <div class="flex justify-between gap-2 py-1 border-b border-gray-200/60">
                            <span class="text-gray-500 font-medium">Tình trạng:</span>
                            <span class="font-semibold text-gray-800 text-right">{{ $profile['condition'] }}</span>
                        </div>
                        <div class="flex justify-between gap-2 py-1 border-b border-gray-200/60">
                            <span class="text-gray-500 font-medium">Màu đang chọn:</span>
                            <span id="specSelectedColor" class="font-bold text-gray-900 text-right">{{ $defaultColorObj['label'] }}</span>
                        </div>
                        <div class="flex justify-between gap-2 py-1 border-b border-gray-200/60">
                            <span class="text-gray-500 font-medium">Phiên bản:</span>
                            <span id="specSelectedOption" class="font-bold text-gray-900 text-right">{{ $defaultOptionObj['label'] }}</span>
                        </div>
                        <div class="flex justify-between gap-2 py-1 border-b border-gray-200/60">
                            <span class="text-gray-500 font-medium">Tồn kho hiện có:</span>
                            @if ($product->stock > 0)
                                <span class="font-bold text-gray-900">{{ number_format($product->stock) }} sản phẩm</span>
                            @else
                                <span class="font-bold text-red-600">Sản phẩm hết hàng</span>
                            @endif
                        </div>
                        <div class="flex justify-between gap-2 py-1">
                            <span class="text-gray-500 font-medium">Đơn giá:</span>
                            <span class="font-bold text-[#d70018]">{{ number_format($product->price, 0, ',', '.') }} ₫</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- 4. SẢN PHẨM TƯƠNG TỰ / LIÊN QUAN (RELATED PRODUCTS) -->
    @if(isset($relatedProducts) && $relatedProducts->count() > 0)
        <div class="mb-12">
            <div class="flex items-center justify-between mb-5">
                <div>
                    <h3 class="text-xl font-extrabold text-gray-900 tracking-tight">Sản phẩm liên quan cùng danh mục</h3>
                    <p class="text-xs text-gray-500 mt-0.5">Khám phá các sản phẩm tương tự đang được quan tâm.</p>
                </div>
                <a href="{{ route('products.index') }}" class="text-xs font-bold text-indigo-600 hover:text-indigo-800">
                    Xem tất cả &rarr;
                </a>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-4 gap-5">
                @foreach ($relatedProducts as $rel)
                    @php $relOutOfStock = (int) $rel->stock <= 0; @endphp
                    <div class="bg-white rounded-2xl border border-gray-200 hover:border-indigo-300 shadow-xs hover:shadow-lg transition-all duration-300 overflow-hidden flex flex-col justify-between group">
                        <div>
                            <div class="relative w-full aspect-square bg-gray-50 overflow-hidden">
                                <a href="{{ route('products.show', $rel->id) }}">
                                    <img src="{{ $rel->image_url }}" alt="{{ $rel->name }}" class="w-full h-full object-cover {{ $relOutOfStock ? 'opacity-55 grayscale-[40%]' : 'group-hover:scale-105' }} transition-transform duration-300" onerror="this.onerror=null; this.src='https://images.unsplash.com/photo-1526170375885-4d8ecf77b99f?w=300&auto=format&fit=crop&q=80';">
                                </a>
                                @if ($relOutOfStock)
                                    <div class="absolute inset-0 bg-slate-900/35 flex items-center justify-center p-2 pointer-events-none z-10">
                                        <span class="px-3 py-1 rounded-lg bg-[#d70018] text-white text-[11px] font-extrabold uppercase tracking-wide shadow-md">
                                            Sản phẩm hết hàng
                                        </span>
                                    </div>
                                @endif
                                @if ($rel->category)
                                    <span class="absolute top-2.5 left-2.5 z-20 text-[10px] font-bold bg-white/95 text-indigo-700 px-2 py-0.5 rounded-md shadow-xs">
                                        {{ $rel->category->name }}
                                    </span>
                                @endif
                            </div>
                            <div class="p-3.5">
                                <h4 class="font-bold text-gray-900 text-xs line-clamp-2 group-hover:text-indigo-600 transition min-h-[2rem]">
                                    <a href="{{ route('products.show', $rel->id) }}">{{ $rel->name }}</a>
                                </h4>
                                <div class="flex items-center justify-between gap-2 mt-2">
                                    <div class="text-sm font-black text-indigo-600">
                                        {{ number_format($rel->price, 0, ',', '.') }} ₫
                                    </div>
                                    @if ($relOutOfStock)
                                        <span class="text-[10px] font-bold text-red-700 bg-red-50 border border-red-200 px-1.5 py-0.5 rounded-md shrink-0">
                                            Sản phẩm hết hàng
                                        </span>
                                    @endif
                                </div>
                            </div>
                        </div>
                        <div class="p-3.5 pt-0">
                            <a href="{{ route('products.show', $rel->id) }}" class="w-full inline-flex items-center justify-center py-1.5 bg-gray-100 hover:bg-indigo-50 text-gray-700 hover:text-indigo-700 rounded-xl text-xs font-bold transition">
                                Xem chi tiết
                            </a>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    @endif
</div>

<!-- 5. MODAL LIGHTBOX PHÓNG TO HÌNH ẢNH SẢN PHẨM -->
<div id="imageLightboxModal" 
     onclick="if(event.target === this) closeImageLightbox()" 
     class="fixed inset-0 z-50 overflow-y-auto bg-black/85 backdrop-blur-md flex items-center justify-center p-4 hidden" 
     aria-modal="true" 
     role="dialog">
    <div class="relative max-w-4xl w-full flex flex-col items-center">
        <!-- Nút đóng Lightbox -->
        <button type="button" 
                onclick="closeImageLightbox()" 
                class="absolute -top-12 right-0 text-white/80 hover:text-white p-2 rounded-xl bg-white/10 hover:bg-white/20 transition cursor-pointer"
                title="Đóng phóng to (Esc)">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
            </svg>
        </button>

        <!-- Khung ảnh phóng to kèm nút chuyển ảnh -->
        <div class="relative bg-white rounded-3xl p-3 shadow-2xl max-h-[85vh] flex items-center justify-center overflow-hidden">
            @if (count($galleryUrls) > 1)
                <button type="button" onclick="stepProductImage(-1)" class="absolute left-3 top-1/2 -translate-y-1/2 w-10 h-10 rounded-full bg-slate-900/70 hover:bg-slate-900 text-white flex items-center justify-center shadow-lg cursor-pointer transition" title="Ảnh trước">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7"/></svg>
                </button>
            @endif
            <img id="lightboxImage" 
                 src="{{ $galleryUrls[0] ?? $product->image_url }}" 
                 alt="{{ $product->name }}" 
                 class="max-h-[80vh] w-auto max-w-full object-contain rounded-2xl"
                 onerror="this.onerror=null; this.src='https://images.unsplash.com/photo-1526170375885-4d8ecf77b99f?w=1200&auto=format&fit=crop&q=80';">
            @if (count($galleryUrls) > 1)
                <button type="button" onclick="stepProductImage(1)" class="absolute right-3 top-1/2 -translate-y-1/2 w-10 h-10 rounded-full bg-slate-900/70 hover:bg-slate-900 text-white flex items-center justify-center shadow-lg cursor-pointer transition" title="Ảnh tiếp theo">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/></svg>
                </button>
            @endif
        </div>

        <!-- Chú thích ảnh -->
        <div class="mt-4 text-center text-white/90 text-sm font-semibold">
            {{ $product->name }} &bull; {{ number_format($product->price, 0, ',', '.') }} ₫ &bull; <span id="lightboxCounter">1 / {{ count($galleryUrls) }}</span>
        </div>
    </div>
</div>
@endsection 

@push('scripts')
<script>
    // 1. Tương tác tăng giảm ô chọn số lượng
    function increaseQuantity(maxStock) {
        const input = document.getElementById('quantityInput');
        if (!input) return;
        let val = parseInt(input.value) || 1;
        if (val < maxStock) {
            input.value = val + 1;
        } else {
            alert(`Sản phẩm này chỉ còn sẵn tối đa ${maxStock} sản phẩm trong kho!`);
        }
    }

    function decreaseQuantity() {
        const input = document.getElementById('quantityInput');
        if (!input) return;
        let val = parseInt(input.value) || 1;
        if (val > 1) {
            input.value = val - 1;
        }
    }

    function validateQuantity(input) {
        let val = parseInt(input.value) || 1;
        const max = parseInt(input.getAttribute('max')) || 1;
        if (val < 1) val = 1;
        if (val > max) {
            alert(`Sản phẩm này chỉ còn sẵn tối đa ${max} sản phẩm trong kho!`);
            val = max;
        }
        input.value = val;
    }

    // 2. Lưu sản phẩm vào LocalStorage cho khách hàng (Client-side offline sync)
    function saveProductToLocalStorage(productId, productName, productPrice, productImage, quantity) {
        try {
            let localCart = JSON.parse(localStorage.getItem('cart') || '{}');
            const pId = String(productId);
            const qty = parseInt(quantity) || 1;

            if (localCart[pId]) {
                localCart[pId].quantity = (parseInt(localCart[pId].quantity) || 0) + qty;
            } else {
                localCart[pId] = {
                    id: pId,
                    name: productName,
                    price: parseFloat(productPrice),
                    image: productImage,
                    quantity: qty
                };
            }

            localStorage.setItem('cart', JSON.stringify(localCart));
            console.log('Synchronized to LocalStorage cart successfully:', localCart);
        } catch(err) {
            console.warn('LocalStorage error:', err);
        }
    }

    // 3. Xử lý nút "Thêm vào giỏ hàng"
    async function handleAddToCartSubmit(e) {
        e.preventDefault();
        const form = document.getElementById('purchaseForm');
        const quantityInput = document.getElementById('quantityInput');
        const quantity = parseInt(quantityInput?.value) || 1;
        const btn = document.getElementById('btnAddToCart');

        // Lưu vào LocalStorage
        saveProductToLocalStorage(
            '{{ $product->id }}',
            '{{ addslashes($product->name) }}',
            '{{ $product->price }}',
            '{{ $product->image_url }}',
            quantity
        );

        // Gửi request API / Form thêm vào giỏ hàng
        if (btn) btn.disabled = true;
        
        try {
            const formData = new FormData(form);
            formData.set('buy_now', '0');

            const response = await fetch(form.action, {
                method: 'POST',
                headers: {
                    'Accept': 'application/json',
                    'X-Requested-With': 'XMLHttpRequest',
                },
                body: formData
            });

            const data = await response.json();

            if (response.ok && data.success) {
                showToast(`Đã thêm ${quantity} sản phẩm vào giỏ hàng thành công!`, 'success');
                // Cập nhật badge giỏ hàng nổi nếu có
                updateFloatingCartBadge(data.total_quantity);
            } else {
                showToast(data.message || 'Có lỗi xảy ra khi thêm vào giỏ hàng.', 'error');
            }
        } catch(err) {
            // Fallback: nếu lỗi fetch thì submit form truyền thống
            form.submit();
        } finally {
            if (btn) btn.disabled = false;
        }
    }

    // 4. Xử lý nút "Mua ngay" (Chuyển thẳng tới trang Checkout / Giỏ hàng)
    function handleBuyNowSubmit(e) {
        e.preventDefault();
        const form = document.getElementById('purchaseForm');
        const quantityInput = document.getElementById('quantityInput');
        const quantity = parseInt(quantityInput?.value) || 1;

        // Lưu vào LocalStorage
        saveProductToLocalStorage(
            '{{ $product->id }}',
            '{{ addslashes($product->name) }}',
            '{{ $product->price }}',
            '{{ $product->image_url }}',
            quantity
        );

        // Đặt buy_now = 1 và submit form trực tiếp đến /cart
        const buyNowInput = document.getElementById('buyNowInput');
        if (buyNowInput) {
            buyNowInput.value = '1';
        }

        form.submit();
    }

    // 5. Toast thông báo phản hồi người dùng
    function showToast(message, type) {
        const toast = document.getElementById('cartToast');
        const msgEl = document.getElementById('toastMessage');
        const iconEl = document.getElementById('toastIcon');

        if (!toast || !msgEl || !iconEl) return;

        msgEl.textContent = message;

        if (type === 'success') {
            toast.className = 'mb-6 p-4 rounded-2xl text-sm font-semibold flex items-center justify-between shadow-sm bg-emerald-50 border border-emerald-200 text-emerald-800';
            iconEl.className = 'w-8 h-8 rounded-xl bg-emerald-100 text-emerald-600 flex items-center justify-center shrink-0';
            iconEl.innerHTML = `<svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>`;
        } else {
            toast.className = 'mb-6 p-4 rounded-2xl text-sm font-semibold flex items-center justify-between shadow-sm bg-rose-50 border border-rose-200 text-rose-800';
            iconEl.className = 'w-8 h-8 rounded-xl bg-rose-100 text-rose-600 flex items-center justify-center shrink-0';
            iconEl.innerHTML = `<svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>`;
        }

        toast.classList.remove('hidden');

        setTimeout(() => {
            hideToast();
        }, 5000);
    }

    function hideToast() {
        const toast = document.getElementById('cartToast');
        if (toast) toast.classList.add('hidden');
    }

    function updateFloatingCartBadge(count) {
        if (typeof count !== 'number' && !count) return;
        const displayVal = count > 99 ? '99+' : String(count);
        document.querySelectorAll('[data-cart-badge]').forEach(el => {
            el.textContent = displayVal;
            if (count > 0) {
                el.classList.remove('hidden');
                if (el.style.display === 'none') {
                    el.style.display = 'inline-flex';
                }
            } else {
                el.classList.add('hidden');
                if (el.style.display) {
                    el.style.display = 'none';
                }
            }
        });
    }

    // 6. Chuyển đổi bộ sưu tập 2-3 hình ảnh & Lightbox phóng to ảnh sản phẩm
    const productGalleryUrls = @json($galleryUrls);
    let currentGalleryIndex = 0;

    function selectProductImage(index) {
        if (!productGalleryUrls.length) return;
        const normalized = ((index % productGalleryUrls.length) + productGalleryUrls.length) % productGalleryUrls.length;
        currentGalleryIndex = normalized;
        const targetUrl = productGalleryUrls[normalized];

        const mainImg = document.getElementById('mainProductImage');
        const lightboxImg = document.getElementById('lightboxImage');
        const mainCounter = document.getElementById('mainImageCounter');
        const lightboxCounter = document.getElementById('lightboxCounter');

        if (mainImg) mainImg.src = targetUrl;
        if (lightboxImg) lightboxImg.src = targetUrl;
        if (mainCounter) mainCounter.textContent = `${normalized + 1} / ${productGalleryUrls.length}`;
        if (lightboxCounter) lightboxCounter.textContent = `${normalized + 1} / ${productGalleryUrls.length}`;

        document.querySelectorAll('.product-thumb-btn').forEach(btn => {
            const btnIdx = parseInt(btn.getAttribute('data-gallery-index'), 10);
            if (btnIdx === normalized) {
                btn.className = 'product-thumb-btn w-16 h-16 rounded-xl p-1 bg-white shadow-xs overflow-hidden transition focus:outline-none cursor-pointer border-2 border-[#d70018] opacity-100';
            } else {
                btn.className = 'product-thumb-btn w-16 h-16 rounded-xl p-1 bg-white shadow-xs overflow-hidden transition focus:outline-none cursor-pointer border border-slate-200 hover:border-[#d70018] opacity-75 hover:opacity-100';
            }
        });
    }

    function stepProductImage(delta) {
        selectProductImage(currentGalleryIndex + delta);
    }

    function openImageLightbox() {
        const modal = document.getElementById('imageLightboxModal');
        if (modal) {
            selectProductImage(currentGalleryIndex);
            modal.classList.remove('hidden');
            document.body.style.overflow = 'hidden';
        }
    }

    function closeImageLightbox() {
        const modal = document.getElementById('imageLightboxModal');
        if (modal) {
            modal.classList.add('hidden');
            document.body.style.overflow = '';
        }
    }

    document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape') {
            closeImageLightbox();
        } else if (e.key === 'ArrowRight') {
            const modal = document.getElementById('imageLightboxModal');
            if (modal && !modal.classList.contains('hidden')) stepProductImage(1);
        } else if (e.key === 'ArrowLeft') {
            const modal = document.getElementById('imageLightboxModal');
            if (modal && !modal.classList.contains('hidden')) stepProductImage(-1);
        }
    });
</script>
@endpush
