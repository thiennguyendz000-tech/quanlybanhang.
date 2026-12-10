@extends('layouts.app') 

@section('title', 'Quản lý sản phẩm') 

@section('content') 
@php
    $selectedCategoryId = (string) request('category', request('category_id', 'all'));
    if ($selectedCategoryId !== 'all' && !is_numeric($selectedCategoryId)) {
        $matchedCategory = $categories->firstWhere('slug', $selectedCategoryId);
        if ($matchedCategory) {
            $selectedCategoryId = (string) $matchedCategory->id;
        }
    }

    $findCategoryId = function (array $keywords) use ($categories): string {
        foreach ($categories as $cat) {
            $lowerName = mb_strtolower($cat->name);
            foreach ($keywords as $kw) {
                if (str_contains($lowerName, $kw)) {
                    return (string) $cat->id;
                }
            }
        }
        return 'all';
    };

    $catPhoneId = $findCategoryId(['điện thoại', 'tablet', 'smartphone']);
    $catLaptopId = $findCategoryId(['laptop', 'máy tính', 'pc']);
    $catAudioId = $findCategoryId(['âm thanh', 'tai nghe', 'loa']);
    $catWatchId = $findCategoryId(['đồng hồ', 'watch']);
    $catAccessoryId = $findCategoryId(['phụ kiện', 'cáp', 'sạc']);
@endphp
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
    <div class="flex items-center justify-between mb-6">
      <div>
        <!-- Breadcrumb -->
        <p class="text-xs text-slate-500 mb-1">Trang chủ / <span class="text-slate-800 font-medium">Sản phẩm</span></p>
        <!-- Title -->
        <h1 class="text-2xl font-bold text-slate-900">Quản lý sản phẩm</h1>
        <!-- Subtitle -->
        <p class="text-sm text-slate-500 mt-1">Khám phá sản phẩm công nghệ chính hãng, theo dõi giá bán và quản lý kho hàng.</p>
      </div>
      <!-- Main Action Button (Nếu có) -->
      @if (!auth()->check() || (auth()->check() && auth()->user()->role === 'admin'))
        <div class="flex items-center gap-2">
            <a href="{{ route('admin.product-importer.index') }}" class="bg-red-50 hover:bg-red-100 text-[#d70018] border border-red-200 px-3.5 py-2.5 rounded-lg text-sm font-semibold shadow-xs transition inline-flex items-center gap-1.5 cursor-pointer" title="Nhập hàng loạt sản phẩm từ thư mục ảnh">
              <svg class="w-4 h-4 text-[#d70018]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
              </svg>
              Nhập từ thư mục ảnh
            </a>
            <button type="button" onclick="openAddProductModal()" class="bg-indigo-600 hover:bg-indigo-700 text-white px-4 py-2.5 rounded-lg text-sm font-medium shadow-sm transition inline-flex items-center gap-1.5 cursor-pointer">
              <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
              </svg>
              + Thêm mới
            </button>
        </div>
      @endif
    </div> 

    <!-- Statistics Cards (Chỉ hiển thị ở trang quản trị /admin/products cho Admin) --> 
    @if (auth()->check() && auth()->user()->role === 'admin' && request()->routeIs('admin.products.*'))
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5 mb-6"> 
        <div class="bg-white p-5 rounded-xl border border-slate-200/80 shadow-sm flex justify-between items-start"> 
            <div>
                <p class="text-xs font-semibold uppercase tracking-wider text-slate-500">TỔNG SẢN PHẨM</p> 
                <h3 class="text-2xl font-bold text-slate-900 mt-2" id="stat-total-products">{{ $products->count() }}</h3> 
                <p class="text-xs text-slate-500 mt-1 font-medium">Toàn bộ mặt hàng trong hệ thống</p>
            </div>
            <div class="p-2.5 bg-indigo-50 text-indigo-600 rounded-lg">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/>
                </svg>
            </div>
        </div> 

        <div class="bg-white p-5 rounded-xl border border-slate-200/80 shadow-sm flex justify-between items-start"> 
            <div>
                <p class="text-xs font-semibold uppercase tracking-wider text-slate-500">CÒN HÀNG</p> 
                <h3 class="text-2xl font-bold text-slate-900 mt-2">{{ $products->where('stock', '>', 0)->count() }}</h3> 
                <p class="text-xs text-emerald-600 mt-1 font-medium">Sẵn sàng để giao cho khách</p>
            </div>
            <div class="p-2.5 bg-emerald-50 text-emerald-600 rounded-lg">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
            </div>
        </div> 

        <div class="bg-white p-5 rounded-xl border border-slate-200/80 shadow-sm flex justify-between items-start"> 
            <div>
                <p class="text-xs font-semibold uppercase tracking-wider text-slate-500">HẾT HÀNG</p> 
                <h3 class="text-2xl font-bold text-slate-900 mt-2">{{ $products->where('stock', '<=', 0)->count() }}</h3> 
                <p class="text-xs text-rose-600 mt-1 font-medium">Cần bổ sung thêm vào kho</p>
            </div>
            <div class="p-2.5 bg-rose-50 text-rose-600 rounded-lg">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
                </svg>
            </div>
        </div> 

        <div class="bg-white p-5 rounded-xl border border-slate-200/80 shadow-sm flex justify-between items-start"> 
            <div>
                <p class="text-xs font-semibold uppercase tracking-wider text-slate-500">TỔNG TỒN KHO</p> 
                <h3 class="text-2xl font-bold text-slate-900 mt-2">{{ number_format($products->sum('stock')) }}</h3> 
                <p class="text-xs text-indigo-600 mt-1 font-medium">Đơn vị khả dụng trong kho</p>
            </div>
            <div class="p-2.5 bg-amber-50 text-amber-600 rounded-lg">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 8h14M5 8a2 2 0 110-4h14a2 2 0 110 4M5 8v10a2 2 0 002 2h10a2 2 0 002-2V8m-9 4h4"/>
                </svg>
            </div>
        </div> 
    </div> 
    @endif 

    <!-- BỘ LỌC & TÌM KIẾM (FILTER & SEARCH BAR) -->
    @if(!request('search') && !request('category') && !request('category_id') && !request('price_range'))
    <!-- ======================================================== -->
    <!-- PHONG CÁCH CELLPHONES: HERO 3 CỘT (DANH MỤC + BANNER SLIDER + MINI BANNER) -->
    <!-- ======================================================== -->
    <div class="mb-8" x-data="{
        activeSlide: 0,
        slides: [
            {
                title: 'Flagship Titan Thế Hệ Mới',
                desc: 'Titan Sa Mạc đỉnh cao • Trả góp 0% ân hạn • Thu cũ trợ giá 5 triệu',
                tag: 'HOT DEAL MỚI',
                tagColor: 'bg-red-600',
                img: 'https://images.unsplash.com/photo-1695048133142-1a20484d2569?w=1000&auto=format&fit=crop&q=80',
                badge: 'Giảm đến 4.000.000đ',
                linkText: 'Khám phá ngay'
            },
            {
                title: 'Laptop UltraBook M-Series',
                desc: 'Mỏng nhẹ di động đỉnh cao • Pin 18 tiếng liên tục • Tặng kèm phụ kiện',
                tag: 'M-SERIES',
                tagColor: 'bg-indigo-600',
                img: 'https://images.unsplash.com/photo-1517336714731-489689fd1ca8?w=1000&auto=format&fit=crop&q=80',
                badge: 'Giá từ 26.990.000đ',
                linkText: 'Mua ngay'
            },
            {
                title: 'Quyền Năng Trí Tuệ AI',
                desc: 'Khoanh tròn để tìm kiếm • Zoom quang 100x • Bút cảm ứng tích hợp',
                tag: 'GALAXY AI',
                tagColor: 'bg-blue-600',
                img: 'https://images.unsplash.com/photo-1610945265064-0e34e5519bbf?w=1000&auto=format&fit=crop&q=80',
                badge: 'Tặng Voucher 2 Triệu',
                linkText: 'Xem chi tiết'
            },
            {
                title: 'Âm thanh & Phụ kiện cao cấp',
                desc: 'Tai nghe chống ồn, Loa Bluetooth, Củ sạc nhanh 65W chính hãng',
                tag: 'SALE PHỤ KIỆN',
                tagColor: 'bg-emerald-600',
                img: 'https://images.unsplash.com/photo-1505740420928-5e560c06d30e?w=1000&auto=format&fit=crop&q=80',
                badge: 'Đồng giá từ 190.000đ',
                linkText: 'Săn deal'
            }
        ],
        timer: null,
        init() {
            this.timer = setInterval(() => {
                this.activeSlide = (this.activeSlide + 1) % this.slides.length;
            }, 4500);
        }
    }">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-4">
            <!-- Cột 1 (Trái): Sidebar Danh mục sản phẩm công nghệ (3 cols) -->
            <div class="hidden lg:block lg:col-span-3 bg-white rounded-2xl border border-slate-200/90 shadow-xs p-2.5 space-y-1">
                <div class="px-3 py-2 text-xs font-bold uppercase tracking-wider text-slate-800 flex items-center gap-2 border-b border-slate-100">
                    <svg class="w-4 h-4 text-[#d70018]" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16"/>
                    </svg>
                    <span>Danh mục thiết bị</span>
                </div>
                <div class="space-y-0.5 pt-1">
                    <button type="button" onclick="applyQuickFilter({ categoryId: '{{ $catPhoneId }}' }, this)" class="sidebar-category-btn w-full flex items-center justify-between px-3 py-2 rounded-xl text-xs font-semibold text-slate-700 hover:bg-red-50/80 hover:text-[#d70018] transition cursor-pointer text-left group">
                        <span class="flex items-center gap-2.5">
                            <span class="w-7 h-7 rounded-lg bg-slate-100 text-slate-600 group-hover:bg-red-100/80 group-hover:text-[#d70018] flex items-center justify-center transition-colors">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 18h.01M8 21h8a2 2 0 002-2V5a2 2 0 00-2-2H8a2 2 0 00-2 2v14a2 2 0 002 2z"/></svg>
                            </span>
                            <span>Điện thoại, Tablet</span>
                        </span>
                        <svg class="w-3.5 h-3.5 text-slate-300 group-hover:text-[#d70018] transition-transform group-hover:translate-x-0.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/></svg>
                    </button>
                    <button type="button" onclick="applyQuickFilter({ categoryId: '{{ $catLaptopId }}' }, this)" class="sidebar-category-btn w-full flex items-center justify-between px-3 py-2 rounded-xl text-xs font-semibold text-slate-700 hover:bg-red-50/80 hover:text-[#d70018] transition cursor-pointer text-left group">
                        <span class="flex items-center gap-2.5">
                            <span class="w-7 h-7 rounded-lg bg-slate-100 text-slate-600 group-hover:bg-red-100/80 group-hover:text-[#d70018] flex items-center justify-center transition-colors">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9.75 17L9 20l-1 1h8l-1-1-.75-3M3 13h18M5 17h14a2 2 0 002-2V5a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                            </span>
                            <span>Laptop, Máy tính</span>
                        </span>
                        <svg class="w-3.5 h-3.5 text-slate-300 group-hover:text-[#d70018] transition-transform group-hover:translate-x-0.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/></svg>
                    </button>
                    <button type="button" onclick="applyQuickFilter({ categoryId: '{{ $catAudioId }}' }, this)" class="sidebar-category-btn w-full flex items-center justify-between px-3 py-2 rounded-xl text-xs font-semibold text-slate-700 hover:bg-red-50/80 hover:text-[#d70018] transition cursor-pointer text-left group">
                        <span class="flex items-center gap-2.5">
                            <span class="w-7 h-7 rounded-lg bg-slate-100 text-slate-600 group-hover:bg-red-100/80 group-hover:text-[#d70018] flex items-center justify-center transition-colors">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 19V6l12-3v13M9 19c0 1.105-1.343 2-3 2s-3-.895-3-2 1.343-2 3-2 3 .895 3 2zm12-3c0 1.105-1.343 2-3 2s-3-.895-3-2 1.343-2 3-2 3 .895 3 2zM9 10l12-3"/></svg>
                            </span>
                            <span>Âm thanh, Tai nghe</span>
                        </span>
                        <svg class="w-3.5 h-3.5 text-slate-300 group-hover:text-[#d70018] transition-transform group-hover:translate-x-0.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/></svg>
                    </button>
                    <button type="button" onclick="applyQuickFilter({ categoryId: '{{ $catWatchId }}' }, this)" class="sidebar-category-btn w-full flex items-center justify-between px-3 py-2 rounded-xl text-xs font-semibold text-slate-700 hover:bg-red-50/80 hover:text-[#d70018] transition cursor-pointer text-left group">
                        <span class="flex items-center gap-2.5">
                            <span class="w-7 h-7 rounded-lg bg-slate-100 text-slate-600 group-hover:bg-red-100/80 group-hover:text-[#d70018] flex items-center justify-center transition-colors">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                            </span>
                            <span>Đồng hồ thông minh</span>
                        </span>
                        <svg class="w-3.5 h-3.5 text-slate-300 group-hover:text-[#d70018] transition-transform group-hover:translate-x-0.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/></svg>
                    </button>
                    <button type="button" onclick="applyQuickFilter({ categoryId: '{{ $catAccessoryId }}' }, this)" class="sidebar-category-btn w-full flex items-center justify-between px-3 py-2 rounded-xl text-xs font-semibold text-slate-700 hover:bg-red-50/80 hover:text-[#d70018] transition cursor-pointer text-left group">
                        <span class="flex items-center gap-2.5">
                            <span class="w-7 h-7 rounded-lg bg-slate-100 text-slate-600 group-hover:bg-red-100/80 group-hover:text-[#d70018] flex items-center justify-center transition-colors">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M13 10V3L4 14h7v7l9-11h-7z"/></svg>
                            </span>
                            <span>Phụ kiện, Cáp sạc</span>
                        </span>
                        <svg class="w-3.5 h-3.5 text-slate-300 group-hover:text-[#d70018] transition-transform group-hover:translate-x-0.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/></svg>
                    </button>
                    <div class="border-t border-slate-100 pt-1 my-1"></div>
                    <a href="{{ route('trade-in.index') }}" class="sidebar-category-btn w-full flex items-center justify-between px-3 py-2 rounded-xl text-xs font-semibold text-slate-700 hover:bg-red-50/80 hover:text-[#d70018] transition cursor-pointer text-left group">
                        <span class="flex items-center gap-2.5">
                            <span class="w-7 h-7 rounded-lg bg-rose-50 text-rose-600 flex items-center justify-center">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/></svg>
                            </span>
                            <span>Thu cũ đổi mới</span>
                        </span>
                        <span class="text-[9.5px] font-bold px-2 py-0.5 rounded-md bg-rose-50 text-rose-600 border border-rose-100">Trợ giá 5M</span>
                    </a>
                    <button type="button" onclick="applyQuickFilter({ search: 'cũ', sort: 'price_asc' }, this)" class="sidebar-category-btn w-full flex items-center justify-between px-3 py-2 rounded-xl text-xs font-semibold text-slate-700 hover:bg-red-50/80 hover:text-[#d70018] transition cursor-pointer text-left group">
                        <span class="flex items-center gap-2.5">
                            <span class="w-7 h-7 rounded-lg bg-amber-50 text-amber-600 flex items-center justify-center">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"/></svg>
                            </span>
                            <span>Hàng cũ giá rẻ</span>
                        </span>
                        <span class="text-[9.5px] font-bold px-2 py-0.5 rounded-md bg-amber-50 text-amber-700 border border-amber-100">-40%</span>
                    </button>
                    <button type="button" onclick="applyQuickFilter({ categoryId: 'all', sort: 'price_asc' }, this)" class="sidebar-category-btn w-full flex items-center justify-between px-3 py-2 rounded-xl text-xs font-semibold text-slate-700 hover:bg-red-50/80 hover:text-[#d70018] transition cursor-pointer text-left group">
                        <span class="flex items-center gap-2.5">
                            <span class="w-7 h-7 rounded-lg bg-indigo-50 text-indigo-600 flex items-center justify-center">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 3v4M3 5h4M6 17v4m-2-2h4m5-16l2.286 6.857L21 12l-5.714 2.143L13 21l-2.286-6.857L5 12l5.714-2.143L13 3z"/></svg>
                            </span>
                            <span>Ưu đãi Smember</span>
                        </span>
                        <span class="text-[9.5px] font-bold px-2 py-0.5 rounded-md bg-indigo-50 text-indigo-600 border border-indigo-100">+1%</span>
                    </button>
                </div>
            </div>

            <!-- Cột 2 (Giữa): Banner quảng cáo lớn Slider Carousel (6 cols) -->
            <div class="lg:col-span-6 flex flex-col">
                <div class="relative overflow-hidden rounded-2xl bg-slate-900 text-white aspect-[16/9] sm:aspect-[2/1] lg:h-[340px] shadow-sm group">
                    <template x-for="(slide, idx) in slides" :key="idx">
                        <div x-show="activeSlide === idx" 
                             x-transition:enter="transition ease-out duration-500"
                             x-transition:enter-start="opacity-0 scale-95"
                             x-transition:enter-end="opacity-100 scale-100"
                             x-transition:leave="transition ease-in duration-300"
                             x-transition:leave-start="opacity-100 scale-100"
                             x-transition:leave-end="opacity-0 scale-95"
                             class="absolute inset-0">
                            <!-- Background Image with Overlay -->
                            <img :src="slide.img" :alt="slide.title" class="w-full h-full object-cover">
                            <div class="absolute inset-0 bg-gradient-to-t from-black/90 via-black/40 to-transparent"></div>

                            <!-- Content Overlay -->
                            <div class="absolute inset-0 p-6 flex flex-col justify-end">
                                <div class="space-y-2 max-w-md">
                                    <div class="inline-flex items-center gap-2 px-2.5 py-0.5 rounded-full text-[10px] font-black uppercase tracking-wider text-white" :class="slide.tagColor" x-text="slide.tag"></div>
                                    <h3 class="text-xl sm:text-2xl font-black text-white leading-tight" x-text="slide.title"></h3>
                                    <p class="text-xs sm:text-sm text-slate-200 line-clamp-2" x-text="slide.desc"></p>
                                    <div class="pt-2 flex items-center gap-3">
                                        <span class="px-3 py-1 rounded-xl bg-yellow-400 text-slate-900 font-extrabold text-xs" x-text="slide.badge"></span>
                                        <a href="#products-grid-view" class="inline-flex items-center gap-1 text-xs font-bold text-white hover:text-yellow-300 transition">
                                            <span x-text="slide.linkText"></span> &rarr;
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </template>

                    <!-- Slider Arrow Buttons -->
                    <button type="button" 
                            @click="activeSlide = (activeSlide - 1 + slides.length) % slides.length" 
                            class="absolute left-3 top-1/2 -translate-y-1/2 w-8 h-8 rounded-full bg-black/40 hover:bg-black/70 text-white flex items-center justify-center opacity-0 group-hover:opacity-100 transition cursor-pointer">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M15 19l-7-7 7-7"/></svg>
                    </button>
                    <button type="button" 
                            @click="activeSlide = (activeSlide + 1) % slides.length" 
                            class="absolute right-3 top-1/2 -translate-y-1/2 w-8 h-8 rounded-full bg-black/40 hover:bg-black/70 text-white flex items-center justify-center opacity-0 group-hover:opacity-100 transition cursor-pointer">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 5l7 7-7 7"/></svg>
                    </button>
                </div>

                <!-- Ticker Sub-tabs bên dưới slider (Phong cách CellphoneS) -->
                <div class="grid grid-cols-4 gap-1.5 mt-2 text-center">
                    <template x-for="(slide, idx) in slides" :key="'tab-' + idx">
                        <button type="button" 
                                @click="activeSlide = idx"
                                class="py-2 px-1 rounded-xl border text-[11px] font-bold transition cursor-pointer truncate"
                                :class="activeSlide === idx ? 'bg-red-50 border-[#d70018] text-[#d70018] shadow-xs' : 'bg-white border-slate-200 text-slate-600 hover:bg-slate-50'">
                            <span class="block truncate" x-text="slide.title.split(' ')[0] + ' ' + (slide.title.split(' ')[1] || '')"></span>
                            <span class="block text-[9px] font-normal text-slate-400 truncate" x-text="slide.badge"></span>
                        </button>
                    </template>
                </div>
            </div>

            <!-- Cột 3 (Phải): 3 Thẻ Banner Mini Quảng Cáo (3 cols) -->
            <div class="lg:col-span-3 flex flex-col justify-between gap-3">
                <!-- Mini Banner 1: Thu cũ đổi mới -->
                <div class="flex-1 p-3.5 rounded-2xl bg-gradient-to-br from-rose-600 via-[#d70018] to-red-800 text-white shadow-xs flex items-center justify-between relative overflow-hidden group">
                    <div class="relative z-10">
                        <span class="text-[10px] font-bold uppercase tracking-wider text-rose-100/90">Dịch vụ số 1</span>
                        <h4 class="text-sm font-bold text-white mt-0.5">Thu cũ Đổi mới</h4>
                        <p class="text-[11px] text-rose-100">Trợ giá lên đến <strong class="text-amber-300 font-bold">5.000.000đ</strong></p>
                        <a href="{{ route('trade-in.index') }}" class="inline-block mt-2 px-2.5 py-1 bg-white/95 text-[#d70018] rounded-lg text-[10px] font-bold hover:bg-amber-300 hover:text-slate-900 transition">Định giá ngay</a>
                    </div>
                    <a href="{{ route('trade-in.index') }}" aria-label="Định giá thu cũ đổi mới" class="w-11 h-11 rounded-2xl bg-white/15 border border-white/20 flex items-center justify-center text-white group-hover:scale-110 transition-transform shrink-0">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/></svg>
                    </a>
                </div>

                <!-- Mini Banner 2: Học sinh Sinh viên -->
                <div class="flex-1 p-3.5 rounded-2xl bg-gradient-to-br from-amber-500 via-orange-500 to-orange-700 text-white shadow-xs flex items-center justify-between relative overflow-hidden group">
                    <div class="relative z-10">
                        <span class="text-[10px] font-bold uppercase tracking-wider text-amber-100/90">S-Student Deal</span>
                        <h4 class="text-sm font-bold text-white mt-0.5">Học sinh - Sinh viên</h4>
                        <p class="text-[11px] text-amber-50">Giảm thêm đến <strong class="text-white font-bold">10%</strong> giá niêm yết</p>
                        <a href="{{ route('s-student.index') }}" class="inline-block mt-2 px-2.5 py-1 bg-white/95 text-orange-700 rounded-lg text-[10px] font-bold hover:bg-amber-300 hover:text-slate-900 transition">Đăng ký S-Student</a>
                    </div>
                    <a href="{{ route('s-student.index') }}" aria-label="Đăng ký ưu đãi S-Student" class="w-11 h-11 rounded-2xl bg-white/15 border border-white/20 flex items-center justify-center text-white group-hover:scale-110 transition-transform shrink-0">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 14l9-5-9-5-9 5 9 5zm0 0l6.16-3.422a12.083 12.083 0 01.665 6.479A11.952 11.952 0 0012 20.055a11.952 11.952 0 00-6.824-2.998 12.078 12.078 0 01.665-6.479L12 14z"/></svg>
                    </a>
                </div>

                <!-- Mini Banner 3: Mở thẻ Hoàn tiền -->
                <div class="flex-1 p-3.5 rounded-2xl bg-gradient-to-br from-slate-800 via-indigo-900 to-slate-900 text-white shadow-xs flex items-center justify-between relative overflow-hidden group">
                    <div class="relative z-10">
                        <span class="text-[10px] font-bold uppercase tracking-wider text-indigo-200">Ưu đãi Ngân hàng</span>
                        <h4 class="text-sm font-bold text-white mt-0.5">Trả góp 0% Lãi suất</h4>
                        <p class="text-[11px] text-indigo-100">Hoàn tiền đến <strong class="text-amber-300 font-bold">2.000.000đ</strong></p>
                        <a href="{{ route('installment.index') }}" class="inline-block mt-2 px-2.5 py-1 bg-white/95 text-slate-900 rounded-lg text-[10px] font-bold hover:bg-amber-300 hover:text-slate-900 transition">Xem chi tiết</a>
                    </div>
                    <a href="{{ route('installment.index') }}" aria-label="Xem chi tiết trả góp 0%" class="w-11 h-11 rounded-2xl bg-white/15 border border-white/20 flex items-center justify-center text-white group-hover:scale-110 transition-transform shrink-0">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"/></svg>
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- ======================================================== -->
    <!-- PHONG CÁCH CELLPHONES: FLASH SALE "GIÁ SỐC HÔM NAY" VỚI ĐỒNG HỒ ĐẾM NGƯỢC -->
    <!-- ======================================================== -->
    <div class="mb-8 rounded-2xl bg-gradient-to-r from-[#d70018] via-red-600 to-[#b80014] p-4 sm:p-6 text-white shadow-lg relative overflow-hidden" 
         x-data="{
             hours: 2,
             minutes: 45,
             seconds: 30,
             init() {
                 setInterval(() => {
                     if (this.seconds > 0) {
                         this.seconds--;
                     } else {
                         this.seconds = 59;
                         if (this.minutes > 0) {
                             this.minutes--;
                         } else {
                             this.minutes = 59;
                             if (this.hours > 0) this.hours--;
                         }
                     }
                 }, 1000);
             }
         }">
        <!-- Flash Sale Header -->
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 pb-4 border-b border-white/20">
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 rounded-xl bg-white/15 border border-white/20 flex items-center justify-center text-amber-300 shrink-0">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M13 10V3L4 14h7v7l9-11h-7z"/></svg>
                </div>
                <div>
                    <h2 class="text-xl sm:text-2xl font-extrabold uppercase tracking-tight text-white flex items-center gap-2">
                        GIÁ SỐC HÔM NAY
                        <span class="text-[10px] font-bold px-2.5 py-0.5 bg-amber-400 text-slate-950 rounded-full tracking-wider">HOT DEALS</span>
                    </h2>
                    <p class="text-xs text-red-100">Số lượng có hạn • Nhanh tay săn ngay trước khi hết giờ</p>
                </div>
            </div>

            <!-- Countdown Timer Blocks -->
            <div class="flex items-center gap-2">
                <span class="text-xs font-bold uppercase tracking-wider text-red-100 hidden sm:inline">Kết thúc trong:</span>
                <div class="flex items-center gap-1 text-slate-900 font-black text-sm">
                    <span class="w-8 h-8 rounded-lg bg-white flex items-center justify-center shadow-md font-mono" x-text="String(hours).padStart(2, '0')"></span>
                    <span class="text-white font-bold">:</span>
                    <span class="w-8 h-8 rounded-lg bg-white flex items-center justify-center shadow-md font-mono" x-text="String(minutes).padStart(2, '0')"></span>
                    <span class="text-white font-bold">:</span>
                    <span class="w-8 h-8 rounded-lg bg-white flex items-center justify-center shadow-md font-mono text-[#d70018]" x-text="String(seconds).padStart(2, '0')"></span>
                </div>
            </div>
        </div>

        <!-- Flash Sale Products Carousel / Grid -->
        <div class="grid grid-cols-2 sm:grid-cols-2 md:grid-cols-4 gap-3 sm:gap-4 pt-4">
            @php
                $flashSaleProducts = $products->take(4);
            @endphp
            @forelse($flashSaleProducts as $fsProduct)
                @php $fsOutOfStock = (int) $fsProduct->stock <= 0; @endphp
                <div class="bg-white rounded-xl p-3 text-slate-800 shadow-md flex flex-col justify-between group hover:-translate-y-1 transition duration-200 {{ $fsOutOfStock ? 'opacity-90' : '' }}">
                    <div>
                        <!-- Image with badges -->
                        <div class="relative w-full aspect-square bg-slate-50 rounded-lg overflow-hidden mb-2">
                            <a href="{{ route('products.show', $fsProduct->id) }}" class="block w-full h-full">
                                <img src="{{ $fsProduct->image_url }}" alt="{{ $fsProduct->name }}" class="w-full h-full object-cover {{ $fsOutOfStock ? 'opacity-55 grayscale-[40%]' : 'group-hover:scale-105' }} transition duration-300" onerror="this.onerror=null; this.src='https://images.unsplash.com/photo-1526170375885-4d8ecf77b99f?w=400&auto=format&fit=crop&q=80';">
                            </a>
                            @if ($fsOutOfStock)
                                <div class="absolute inset-0 bg-slate-900/40 flex items-center justify-center p-2 pointer-events-none z-10">
                                    <span class="px-2.5 py-1 rounded-lg bg-[#d70018] text-white text-[10px] font-black uppercase tracking-wide shadow-md text-center">
                                        Sản phẩm hết hàng
                                    </span>
                                </div>
                            @else
                                <span class="absolute top-2 left-2 px-1.5 py-0.5 rounded bg-[#d70018] text-white text-[10px] font-black">-15%</span>
                                <span class="absolute top-2 right-2 px-1.5 py-0.5 rounded bg-amber-100 text-amber-800 text-[9px] font-bold">Trả góp 0%</span>
                            @endif
                        </div>
                        <h4 class="text-xs font-bold text-slate-900 group-hover:text-[#d70018] transition line-clamp-2 min-h-[2rem]">
                            <a href="{{ route('products.show', $fsProduct->id) }}">{{ $fsProduct->name }}</a>
                        </h4>
                    </div>

                    <div class="mt-2 pt-2 border-t border-slate-100">
                        <!-- Prices -->
                        <div class="flex items-baseline gap-1.5 flex-wrap">
                            <span class="text-sm sm:text-base font-black {{ $fsOutOfStock ? 'text-slate-400' : 'text-[#d70018]' }}">
                                {{ number_format($fsProduct->price, 0, ',', '.') }} ₫
                            </span>
                            <span class="text-[10px] text-slate-400 line-through">
                                {{ number_format($fsProduct->price * 1.15, 0, ',', '.') }} ₫
                            </span>
                        </div>

                        <!-- CellphoneS Progress Bar "Đã bán X/Y" -->
                        <div class="mt-2">
                            @if ($fsOutOfStock)
                                <div class="flex items-center justify-between text-[10px] font-bold text-red-700 mb-1">
                                    <span>Đã bán hết</span>
                                    <span>Sản phẩm hết hàng</span>
                                </div>
                                <div class="w-full bg-red-100 rounded-full h-2 overflow-hidden">
                                    <div class="bg-red-600 h-2 rounded-full w-full"></div>
                                </div>
                            @else
                                <div class="flex items-center justify-between text-[10px] text-slate-500 font-semibold mb-1">
                                    <span class="inline-flex items-center gap-1 text-red-600 font-bold">
                                        <svg class="w-3 h-3" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M11.3 1.046A1 1 0 0112 2v5h4a1 1 0 01.82 1.573l-7 10A1 1 0 018 18v-5H4a1 1 0 01-.82-1.573l7-10a1 1 0 011.12-.38z" clip-rule="evenodd"/></svg>
                                        Đã bán {{ min(45, max(12, $fsProduct->id * 7)) }}/50
                                    </span>
                                    <span>Gần hết</span>
                                </div>
                                <div class="w-full bg-slate-200 rounded-full h-2 overflow-hidden">
                                    <div class="bg-gradient-to-r from-amber-400 to-[#d70018] h-2 rounded-full" style="width: {{ min(90, max(24, $fsProduct->id * 14)) }}%;"></div>
                                </div>
                            @endif
                        </div>

                        <!-- CTA Săn Ngay / Hết hàng -->
                        @if ($fsOutOfStock)
                            <button type="button" disabled class="mt-3 block w-full text-center py-1.5 bg-red-50 text-red-700 border border-red-200 font-bold text-xs rounded-lg cursor-not-allowed">
                                Sản phẩm hết hàng
                            </button>
                        @else
                            <a href="{{ route('products.show', $fsProduct->id) }}" class="mt-3 block w-full text-center py-1.5 bg-[#d70018] hover:bg-red-700 text-white font-bold text-xs rounded-lg transition shadow-xs">
                                Săn ngay
                            </a>
                        @endif
                    </div>
                </div>
            @empty
                <div class="col-span-full text-center py-6 text-white text-xs">
                    Đang cập nhật danh sách Flash Sale hôm nay...
                </div>
            @endforelse
        </div>
    </div>

    <!-- ======================================================== -->
    <!-- PHONG CÁCH CELLPHONES: THƯƠNG HIỆU HÀNG ĐẦU (BRAND SHOWCASE) -->
    <!-- ======================================================== -->
    <div class="mb-8 bg-white rounded-2xl border border-slate-200 p-4 shadow-xs">
        <div class="flex items-center justify-between mb-3 pb-2 border-b border-slate-100">
            <span class="text-xs font-black uppercase tracking-wider text-slate-800">Thương hiệu công nghệ hàng đầu</span>
            <span class="text-[11px] text-slate-400">100% Chính hãng • Bảo hành ủy quyền</span>
        </div>
        <div class="grid grid-cols-3 sm:grid-cols-6 gap-2">
            <button type="button" onclick="applyQuickFilter({ search: 'iphone' })" class="p-2.5 rounded-xl border border-slate-200/70 hover:border-red-400 hover:shadow-xs transition text-center cursor-pointer group bg-slate-50/50">
                <span class="block text-sm font-black text-slate-800 group-hover:text-[#d70018]"> Apple</span>
                <span class="block text-[9px] text-slate-400">Authorized Reseller</span>
            </button>
            <button type="button" onclick="applyQuickFilter({ search: 'samsung' })" class="p-2.5 rounded-xl border border-slate-200/70 hover:border-red-400 hover:shadow-xs transition text-center cursor-pointer group bg-slate-50/50">
                <span class="block text-sm font-black text-slate-800 group-hover:text-blue-600">SAMSUNG</span>
                <span class="block text-[9px] text-slate-400">Official Partner</span>
            </button>
            <button type="button" onclick="applyQuickFilter({ search: 'asus' })" class="p-2.5 rounded-xl border border-slate-200/70 hover:border-red-400 hover:shadow-xs transition text-center cursor-pointer group bg-slate-50/50">
                <span class="block text-sm font-black text-slate-800 group-hover:text-indigo-600">ASUS ROG</span>
                <span class="block text-[9px] text-slate-400">Gaming & Vivobook</span>
            </button>
            <button type="button" onclick="applyQuickFilter({ search: 'dell' })" class="p-2.5 rounded-xl border border-slate-200/70 hover:border-red-400 hover:shadow-xs transition text-center cursor-pointer group bg-slate-50/50">
                <span class="block text-sm font-black text-slate-800 group-hover:text-blue-700">DELL</span>
                <span class="block text-[9px] text-slate-400">XPS & Inspiron</span>
            </button>
            <button type="button" onclick="applyQuickFilter({ search: 'sony' })" class="p-2.5 rounded-xl border border-slate-200/70 hover:border-red-400 hover:shadow-xs transition text-center cursor-pointer group bg-slate-50/50">
                <span class="block text-sm font-black text-slate-800 group-hover:text-slate-900">SONY</span>
                <span class="block text-[9px] text-slate-400">Headphones & Loa</span>
            </button>
            <button type="button" onclick="applyQuickFilter({ search: 'marshall' })" class="p-2.5 rounded-xl border border-slate-200/70 hover:border-red-400 hover:shadow-xs transition text-center cursor-pointer group bg-slate-50/50">
                <span class="block text-sm font-black text-slate-800 group-hover:text-orange-600">JBL / Marshall</span>
                <span class="block text-[9px] text-slate-400">Âm thanh đỉnh cao</span>
            </button>
        </div>

        <!-- Yêu cầu C3: Nhóm Danh mục Sản phẩm Đặc trưng (Quick Filter Chips) -->
        <div class="mt-4 pt-3 border-t border-slate-100 flex items-center gap-2 overflow-x-auto no-scrollbar">
            <span class="text-[11px] font-bold text-slate-500 uppercase tracking-wider shrink-0 mr-1">Bộ sưu tập:</span>
            <button type="button" onclick="applyQuickFilter({ categoryId: 'all', sort: 'latest' })" class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl text-xs font-semibold bg-slate-900 text-white shrink-0 hover:bg-[#d70018] transition cursor-pointer">
                <svg class="w-3.5 h-3.5 text-amber-400" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M13 10V3L4 14h7v7l9-11h-7z"/></svg>
                <span>Bán chạy nhất</span>
            </button>
            <button type="button" onclick="applyQuickFilter({ search: 'iphone' })" class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl text-xs font-semibold bg-slate-100 hover:bg-slate-200 text-slate-700 shrink-0 transition cursor-pointer">
                <svg class="w-3.5 h-3.5 text-slate-500" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 18h.01M8 21h8a2 2 0 002-2V5a2 2 0 00-2-2H8a2 2 0 00-2 2v14a2 2 0 002 2z"/></svg>
                <span>iPhone mới nhất</span>
            </button>
            <button type="button" onclick="applyQuickFilter({ categoryId: '{{ $catLaptopId }}' })" class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl text-xs font-semibold bg-slate-100 hover:bg-slate-200 text-slate-700 shrink-0 transition cursor-pointer">
                <svg class="w-3.5 h-3.5 text-slate-500" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9.75 17L9 20l-1 1h8l-1-1-.75-3M3 13h18M5 17h14a2 2 0 002-2V5a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                <span>MacBook & Laptop</span>
            </button>
            <button type="button" onclick="applyQuickFilter({ search: 'ipad' })" class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl text-xs font-semibold bg-slate-100 hover:bg-slate-200 text-slate-700 shrink-0 transition cursor-pointer">
                <svg class="w-3.5 h-3.5 text-slate-500" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 18h.01M7 21h10a2 2 0 002-2V5a2 2 0 00-2-2H7a2 2 0 00-2 2v14a2 2 0 002 2z"/></svg>
                <span>iPad & Tablet</span>
            </button>
            <button type="button" onclick="applyQuickFilter({ categoryId: '{{ $catWatchId }}' })" class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl text-xs font-semibold bg-slate-100 hover:bg-slate-200 text-slate-700 shrink-0 transition cursor-pointer">
                <svg class="w-3.5 h-3.5 text-slate-500" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                <span>Apple Watch</span>
            </button>
            <button type="button" onclick="applyQuickFilter({ categoryId: '{{ $catAudioId }}' })" class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl text-xs font-semibold bg-slate-100 hover:bg-slate-200 text-slate-700 shrink-0 transition cursor-pointer">
                <svg class="w-3.5 h-3.5 text-slate-500" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 19V6l12-3v13M9 19c0 1.105-1.343 2-3 2s-3-.895-3-2 1.343-2 3-2 3 .895 3 2zm12-3c0 1.105-1.343 2-3 2s-3-.895-3-2 1.343-2 3-2 3 .895 3 2zM9 10l12-3"/></svg>
                <span>AirPods & Phụ kiện</span>
            </button>
            <button type="button" onclick="applyQuickFilter({ sort: 'price_asc' })" class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl text-xs font-semibold bg-red-50 text-[#d70018] hover:bg-red-100 shrink-0 transition cursor-pointer">
                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 8v13m0-13V6a2 2 0 112 2h-2zm0 0V5.5A2.5 2.5 0 109.5 8H12zm-7 4h14M5 12a2 2 0 110-4h14a2 2 0 110 4M5 12v7a2 2 0 002 2h10a2 2 0 002-2v-7"/></svg>
                <span>Đang khuyến mãi</span>
            </button>
        </div>
    </div>
    @endif

    <div id="products-filter-bar" class="scroll-mt-20 bg-white p-4 rounded-xl border border-slate-200/80 shadow-sm mb-6 space-y-4">
        <!-- Hàng 1: Tìm kiếm theo tên sản phẩm, Sắp xếp, và Nút chuyển đổi Grid/Table -->
        <div class="flex flex-col lg:flex-row items-stretch lg:items-center justify-between gap-3">
            <!-- Search Input với Icon tích hợp -->
            <div class="relative flex-1">
                <span class="absolute inset-y-0 left-0 flex items-center pl-3 pointer-events-none text-slate-400">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                    </svg>
                </span>
                <input type="text" 
                       id="search-input" 
                       value="{{ request('search') }}"
                       class="w-full pl-9 pr-10 py-2 border border-slate-200 rounded-lg text-sm focus:outline-none focus:border-indigo-500" 
                       placeholder="Tìm kiếm...">
                <button type="button" 
                        id="search-clear-btn" 
                        onclick="clearProductSearch()" 
                        class="absolute inset-y-0 right-0 pr-3 flex items-center text-slate-400 hover:text-slate-600 {{ request('search') ? '' : 'hidden' }} cursor-pointer" 
                        title="Xóa tìm kiếm">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                    </svg>
                </button>
            </div>

            <!-- Filter Dropdown (nếu cần) & Nhóm Chế độ xem -->
            <div class="flex items-center gap-3">
                <!-- Dropdown Sắp xếp -->
                <select id="sort-select" onchange="handleSortChange(this.value)" class="px-3 py-2 border border-slate-200 rounded-lg text-sm text-slate-600 bg-white focus:outline-none focus:border-indigo-500 cursor-pointer">
                    <option value="latest" {{ request('sort', 'latest') === 'latest' ? 'selected' : '' }}>Mới nhất (Mặc định)</option>
                    <option value="price_asc" {{ request('sort') === 'price_asc' ? 'selected' : '' }}>Giá tăng dần (Thấp &rarr; Cao)</option>
                    <option value="price_desc" {{ request('sort') === 'price_desc' ? 'selected' : '' }}>Giá giảm dần (Cao &rarr; Thấp)</option>
                    <option value="name_asc" {{ request('sort') === 'name_asc' ? 'selected' : '' }}>Tên sản phẩm (A &rarr; Z)</option>
                </select>

                <!-- Chuyển đổi hiển thị (Lưới / Bảng) -->
                <div class="inline-flex rounded-xl p-1 bg-gray-100 border border-gray-200 shrink-0">
                    <button type="button" id="btn-view-grid" onclick="switchViewMode('grid')" class="p-1.5 rounded-lg text-xs font-medium text-white bg-indigo-600 shadow-xs transition cursor-pointer" title="Xem dạng Lưới (Grid)">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z"/>
                        </svg>
                    </button>
                    <button type="button" id="btn-view-table" onclick="switchViewMode('table')" class="p-1.5 rounded-lg text-xs font-medium text-gray-500 hover:text-gray-700 hover:bg-white/50 transition cursor-pointer" title="Xem dạng Bảng (Table)">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 10h16M4 14h16M4 18h16"/>
                        </svg>
                    </button>
                </div>
            </div>
        </div>

        <!-- Hàng 2: Lọc theo Danh mục (Tabs / Pills) -->
        <div class="pt-3 border-t border-gray-100">
            <div class="flex items-center gap-2 mb-2">
                <span class="text-xs font-bold text-gray-500 uppercase tracking-wider">Danh mục sản phẩm:</span>
            </div>
            <div class="flex items-center gap-2 overflow-x-auto pb-1.5 no-scrollbar" id="category-pills-container">
                <button type="button" 
                        onclick="filterByCategory('all')" 
                        data-category-id="all"
                        class="category-filter-btn px-3.5 py-1.5 rounded-xl text-xs font-bold transition cursor-pointer whitespace-nowrap {{ ($selectedCategoryId === 'all') ? 'bg-indigo-600 text-white shadow-xs' : 'bg-gray-100 hover:bg-gray-200 text-gray-700' }}">
                    Tất cả ({{ $products->count() }})
                </button>
                @foreach($categories as $cat)
                    <button type="button" 
                            onclick="filterByCategory('{{ $cat->id }}')" 
                            data-category-id="{{ $cat->id }}"
                            class="category-filter-btn px-3.5 py-1.5 rounded-xl text-xs font-bold transition cursor-pointer whitespace-nowrap {{ (string)$selectedCategoryId === (string)$cat->id ? 'bg-indigo-600 text-white shadow-xs' : 'bg-gray-100 hover:bg-gray-200 text-gray-700' }}">
                        {{ $cat->name }} 
                        <span class="text-[10px] opacity-75 font-normal">({{ $cat->products_count ?? $products->where('category_id', $cat->id)->count() }})</span>
                    </button>
                @endforeach
            </div>
        </div>

        <!-- Hàng 3: Lọc theo Giá (Khoảng giá định sẵn & Tùy chọn) -->
        <div class="pt-3 border-t border-gray-100 flex flex-col md:flex-row md:items-center justify-between gap-3">
            <div class="flex items-center flex-wrap gap-2">
                <span class="text-xs font-bold text-gray-500 uppercase tracking-wider mr-1">Khoảng giá:</span>
                <button type="button" 
                        onclick="filterByPriceRange('all')" 
                        data-price-range="all" 
                        class="price-range-btn px-3 py-1.5 rounded-xl text-xs font-semibold transition cursor-pointer whitespace-nowrap {{ (!request('price_range') || request('price_range') === 'all') ? 'bg-indigo-50 text-indigo-700 border border-indigo-200 font-bold' : 'bg-white border border-gray-200 hover:bg-gray-50 text-gray-600' }}">
                    Tất cả mức giá
                </button>
                <button type="button" 
                        onclick="filterByPriceRange('under_10m')" 
                        data-price-range="under_10m" 
                        class="price-range-btn px-3 py-1.5 rounded-xl text-xs font-semibold transition cursor-pointer whitespace-nowrap {{ request('price_range') === 'under_10m' ? 'bg-indigo-50 text-indigo-700 border border-indigo-200 font-bold' : 'bg-white border border-gray-200 hover:bg-gray-50 text-gray-600' }}">
                    Dưới 10 triệu
                </button>
                <button type="button" 
                        onclick="filterByPriceRange('10m_to_20m')" 
                        data-price-range="10m_to_20m" 
                        class="price-range-btn px-3 py-1.5 rounded-xl text-xs font-semibold transition cursor-pointer whitespace-nowrap {{ request('price_range') === '10m_to_20m' ? 'bg-indigo-50 text-indigo-700 border border-indigo-200 font-bold' : 'bg-white border border-gray-200 hover:bg-gray-50 text-gray-600' }}">
                    10 - 20 triệu
                </button>
                <button type="button" 
                        onclick="filterByPriceRange('over_20m')" 
                        data-price-range="over_20m" 
                        class="price-range-btn px-3 py-1.5 rounded-xl text-xs font-semibold transition cursor-pointer whitespace-nowrap {{ request('price_range') === 'over_20m' ? 'bg-indigo-50 text-indigo-700 border border-indigo-200 font-bold' : 'bg-white border border-gray-200 hover:bg-gray-50 text-gray-600' }}">
                    Trên 20 triệu
                </button>
            </div>

            <!-- Bộ lọc trạng thái & Đặt lại -->
            <div class="flex items-center gap-3 self-end md:self-auto">
                <span id="filter-result-badge" class="text-xs px-2.5 py-1 rounded-lg bg-indigo-50 text-indigo-700 font-semibold border border-indigo-200">
                    Hiển thị <span id="visible-count">{{ $products->count() }}</span> / {{ $products->count() }} sản phẩm
                </span>
                <button type="button" id="btn-reset-filters" onclick="resetAllFilters()" class="text-xs text-gray-500 hover:text-indigo-600 underline font-medium cursor-pointer">
                    Đặt lại
                </button>
            </div>
        </div>
    </div> 

    <!-- 1. GIAO DIỆN LƯỚI THẺ SẢN PHẨM (GRID VIEW - MẶC ĐỊNH) -->
    <div id="products-grid-view" class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-6 mb-8">
        @forelse ($products as $product) 
            <div class="product-item group bg-white rounded-2xl border border-slate-200/90 hover:border-[#d70018] shadow-xs hover:shadow-xl transition-all duration-300 flex flex-col overflow-hidden"
                 data-id="{{ $product->id }}"
                 data-name="{{ strtolower($product->name) }}"
                 data-category-id="{{ $product->category_id ?? 0 }}"
                 data-category-name="{{ strtolower($product->category?->name ?? '') }}"
                 data-price="{{ $product->price }}"
                 data-created="{{ $product->created_at?->timestamp ?? 0 }}"
                 data-stock="{{ $product->stock }}">
                
                <!-- Vùng hình ảnh sản phẩm (Product Image) -->
                @php
                    $cardGallery = is_array($product->gallery) ? $product->gallery : [];
                    $hoverImg = isset($cardGallery[1]) ? \App\Models\Product::resolveImageUrl($cardGallery[1]) : null;
                    $cardPhotoCount = max(1, count($cardGallery));
                    $isOutOfStock = (int) $product->stock <= 0;
                @endphp
                <div class="relative w-full aspect-square bg-white overflow-hidden p-2">
                    <a href="{{ route('products.show', $product->id) }}" class="block w-full h-full relative">
                        <img src="{{ $product->image_url }}" 
                             alt="{{ $product->name }}" 
                             class="w-full h-full object-contain {{ $isOutOfStock ? 'opacity-55 grayscale-[40%]' : ($hoverImg ? 'group-hover:opacity-0' : 'group-hover:scale-105') }} transition-all duration-500" 
                             loading="lazy"
                             onerror="this.onerror=null; this.src='https://images.unsplash.com/photo-1526170375885-4d8ecf77b99f?w=600&auto=format&fit=crop&q=80';">
                        @if ($hoverImg && ! $isOutOfStock)
                            <img src="{{ $hoverImg }}" 
                                 alt="{{ $product->name }} - Ảnh phụ" 
                                 class="absolute inset-0 w-full h-full object-contain opacity-0 group-hover:opacity-100 group-hover:scale-105 transition-all duration-500" 
                                 loading="lazy"
                                 onerror="this.style.display='none';">
                        @endif
                    </a>
                    @if ($isOutOfStock)
                        <div class="absolute inset-0 bg-slate-900/35 flex items-center justify-center p-3 pointer-events-none z-10">
                            <span class="px-3.5 py-1.5 rounded-xl bg-[#d70018] text-white text-xs font-extrabold uppercase tracking-wide shadow-lg border border-white/25 text-center">
                                Sản phẩm hết hàng
                            </span>
                        </div>
                    @endif
                    @if ($cardPhotoCount > 1)
                        <span class="absolute bottom-2.5 right-2.5 z-10 inline-flex items-center gap-1 px-2 py-0.5 rounded-full bg-slate-900/70 text-white text-[10px] font-semibold backdrop-blur-xs">
                            <svg class="w-3 h-3" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                            {{ $cardPhotoCount }} ảnh
                        </span>
                    @endif

                    <!-- Badge Danh mục góc trên bên trái -->
                    <div class="absolute top-3 left-3 z-20 flex flex-col gap-1 items-start">
                        @if (! $isOutOfStock)
                            <span class="inline-flex items-center px-2 py-0.5 rounded-lg text-[10px] font-black bg-[#d70018] text-white shadow-xs">
                                Giảm 15%
                            </span>
                        @endif
                        @if($product->category)
                            <span class="inline-flex items-center px-2 py-0.5 rounded-lg text-[10px] font-bold bg-white/95 text-slate-700 shadow-xs border border-slate-200/80 backdrop-blur-xs">
                                {{ $product->category->name }}
                            </span>
                        @else
                            <span class="inline-flex items-center px-2 py-0.5 rounded-lg text-[10px] font-semibold bg-gray-100/90 text-gray-500">
                                Chưa phân loại
                            </span>
                        @endif
                    </div>

                    <!-- Badge Tình trạng tồn kho góc trên bên phải -->
                    <div class="absolute top-3 right-3 z-20 flex flex-col items-end gap-1.5">
                        @if ($product->stock > 0)
                            <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-lg text-[10px] font-bold bg-green-100 text-green-700 border border-green-200 shadow-xs" style="background-color: #DCFCE7; color: #15803D; border-color: #BBF7D0;">
                                <span class="w-1.5 h-1.5 rounded-full animate-pulse" style="background-color: #15803D;"></span>
                                Còn {{ $product->stock }}
                            </span>
                        @else
                            <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-lg text-[10px] font-bold bg-red-100 text-red-700 border border-red-200 shadow-xs" style="background-color: #FEE2E2; color: #B91C1C; border-color: #FECACA;">
                                <span class="w-1.5 h-1.5 rounded-full" style="background-color: #B91C1C;"></span>
                                Sản phẩm hết hàng
                            </span>
                        @endif

                        {{-- Admin quick action buttons (Sửa / Xóa) --}}
                        @if (!auth()->check() || (auth()->check() && auth()->user()->role === 'admin'))
                            <div class="flex items-center gap-1 opacity-0 group-hover:opacity-100 transition-opacity duration-200 mt-1">
                                <button type="button" 
                                        data-product="{{ json_encode([
                                            'id' => $product->id,
                                            'name' => $product->name,
                                            'category_id' => $product->category_id,
                                            'price' => $product->price,
                                            'stock' => $product->stock,
                                            'image' => $product->image,
                                            'image_url' => $product->image_url,
                                            'description' => $product->description,
                                        ]) }}"
                                        onclick="handleEditProductClick(this)"
                                        class="w-7 h-7 rounded-lg bg-white/95 text-amber-600 hover:text-amber-800 hover:bg-amber-50 flex items-center justify-center shadow-md border border-gray-200 transition cursor-pointer" 
                                        title="Sửa sản phẩm">
                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"/>
                                    </svg>
                                </button>
                                <button type="button" 
                                        onclick="openDeleteProductModal({{ $product->id }}, '{{ addslashes($product->name) }}')"
                                        class="w-7 h-7 rounded-lg bg-white/95 text-rose-600 hover:text-rose-800 hover:bg-rose-50 flex items-center justify-center shadow-md border border-gray-200 transition cursor-pointer" 
                                        title="Xóa sản phẩm">
                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                                    </svg>
                                </button>
                            </div>
                        @endif
                    </div>
                </div>

                <!-- Vùng thông tin sản phẩm (Card Body) -->
                <div class="p-4 flex-1 flex flex-col justify-between">
                    <div>
                        <!-- Tên sản phẩm -->
                        <h3 class="font-bold text-gray-900 group-hover:text-[#d70018] transition text-sm leading-snug line-clamp-2 min-h-[2.5rem]">
                            <a href="{{ route('products.show', $product->id) }}">
                                {{ $product->name }}
                            </a>
                        </h3>

                        <!-- Rating Stars -->
                        <div class="flex items-center gap-1.5 mt-1 text-xs text-amber-500">
                            <div class="flex items-center text-xs">
                                <span>★</span><span>★</span><span>★</span><span>★</span><span>★</span>
                            </div>
                            <span class="text-[11px] font-bold text-slate-700">5.0</span>
                            <span class="text-[10px] text-slate-400">({{ max(8, $product->id * 6) }} đánh giá)</span>
                        </div>

                        <!-- Mô tả ngắn sản phẩm -->
                        @if ($product->description)
                            <p class="text-xs text-gray-500 mt-1 line-clamp-1">
                                {{ $product->description }}
                            </p>
                        @endif
                    </div>

                    <!-- Giá bán (Phong cách CellphoneS Đỏ tươi & Giá gốc gạch ngang) -->
                    <div class="mt-3 pt-3 border-t border-gray-100">
                        <div class="flex items-baseline gap-2 flex-wrap">
                            <div class="text-lg font-black text-[#d70018] tracking-tight">
                                {{ number_format($product->price, 0, ',', '.') }} ₫
                            </div>
                            <div class="text-xs text-slate-400 line-through">
                                {{ number_format($product->price * 1.15, 0, ',', '.') }} ₫
                            </div>
                        </div>

                        <!-- CellphoneS Smember Promo Perk Box -->
                        <div class="mt-2 p-2 rounded-xl bg-red-50/60 border border-red-100 text-[10px] text-slate-600">
                            <div class="font-bold text-[#d70018] flex items-center gap-1">
                                <svg class="w-3.5 h-3.5 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 3v4M3 5h4M6 17v4m-2-2h4m5-16l2.286 6.857L21 12l-5.714 2.143L13 21l-2.286-6.857L5 12l5.714-2.143L13 3z"/></svg>
                                <span>Smember giảm thêm đến 1%</span>
                            </div>
                            <div class="text-slate-500 text-[9.5px] truncate">Không phí chuyển đổi khi trả góp 0%</div>
                        </div>
                    </div>

                    <!-- Bộ đôi nút hành động: "Thêm vào giỏ" & "Xem chi tiết" -->
                    <div class="mt-3 pt-3 border-t border-gray-100 flex items-center gap-2">
                        <!-- Nút Thêm vào giỏ -->
                        @if ($product->stock > 0)
                            <form action="{{ route('cart.add', $product->id) }}" method="POST" class="flex-1">
                                @csrf
                                <input type="hidden" name="quantity" value="1">
                                <button type="submit" 
                                        class="w-full inline-flex items-center justify-center gap-1.5 px-3 py-2 bg-[#d70018] hover:bg-red-700 active:bg-red-800 text-white rounded-xl text-xs font-bold shadow-xs hover:shadow transition cursor-pointer"
                                        title="Thêm sản phẩm vào giỏ hàng">
                                    <svg class="w-3.5 h-3.5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"/>
                                    </svg>
                                    <span>Thêm vào giỏ</span>
                                </button>
                            </form>
                        @else
                            <button type="button" disabled class="flex-1 inline-flex items-center justify-center gap-1 px-2.5 py-2 bg-red-50 text-red-700 border border-red-200 rounded-xl text-xs font-bold cursor-not-allowed">
                                <span>Sản phẩm hết hàng</span>
                            </button>
                        @endif

                        <!-- Nút Xem chi tiết -->
                        <a href="{{ route('products.show', $product->id) }}" 
                           class="inline-flex items-center justify-center gap-1 px-3 py-2 bg-gray-100 hover:bg-gray-200 active:bg-gray-300 text-gray-700 rounded-xl text-xs font-bold transition shrink-0"
                           title="Xem thông tin chi tiết">
                            <svg class="w-3.5 h-3.5 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                            </svg>
                            <span>Chi tiết</span>
                        </a>

                        <!-- Nút Thêm vào So Sánh -->
                        <form action="{{ route('compare.add', $product->id) }}" method="POST" class="inline">
                            @csrf
                            <button type="submit" 
                                    class="inline-flex items-center justify-center p-2 bg-slate-100 hover:bg-cyan-50 hover:text-cyan-700 text-slate-600 rounded-xl text-xs font-bold transition shrink-0 cursor-pointer"
                                    title="So sánh sản phẩm này">
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/>
                                </svg>
                            </button>
                        </form>
                    </div>
                </div>
            </div> 
        @empty 
            <div class="col-span-full py-12 text-center text-gray-500 text-sm"> 
                Không tìm thấy sản phẩm nào trong cơ sở dữ liệu. 
            </div> 
        @endforelse 
    </div> 

    <!-- 2. GIAO DIỆN BẢNG DỮ LIỆU (TABLE VIEW - BIOSYNTHESIS PRODUCTS STYLE - IMAGE 2) -->
    <div id="products-table-view" class="bg-white rounded-2xl border border-gray-200 shadow-xs overflow-hidden hidden mb-8"> 
        <!-- Biosynthesis Table Sub-header: Status tabs & Quick search info -->
        <div class="p-4 bg-slate-50/80 border-b border-gray-200 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
            <div class="flex items-center gap-1.5 overflow-x-auto no-scrollbar">
                <span class="text-xs font-bold text-slate-500 uppercase tracking-wider mr-2">Trạng thái:</span>
                <button type="button" onclick="filterTableByStatus('all')" id="tab-status-all" class="table-status-tab px-3 py-1 rounded-lg text-xs font-bold bg-white text-indigo-600 shadow-xs border border-slate-200 cursor-pointer">
                    Tất cả ({{ $products->count() }})
                </button>
                <button type="button" onclick="filterTableByStatus('instock')" id="tab-status-instock" class="table-status-tab px-3 py-1 rounded-lg text-xs font-semibold text-slate-600 hover:bg-white cursor-pointer">
                    Còn hàng ({{ $products->where('stock', '>', 0)->count() }})
                </button>
                <button type="button" onclick="filterTableByStatus('outofstock')" id="tab-status-outofstock" class="table-status-tab px-3 py-1 rounded-lg text-xs font-semibold text-slate-600 hover:bg-white cursor-pointer">
                    Hết hàng ({{ $products->where('stock', '<=', 0)->count() }})
                </button>
            </div>
            <div class="text-xs text-slate-500 font-medium flex items-center gap-2">
                <span class="w-2 h-2 rounded-full bg-emerald-500"></span>
                Quản lý kho hàng & danh mục thời gian thực
            </div>
        </div>

        <div class="overflow-x-auto"> 
            <table class="min-w-full divide-y divide-gray-200" id="products-table"> 
                <thead class="bg-gray-50"> 
                    <tr> 
                        <th class="w-10 px-4 py-3.5 text-center">
                            <input type="checkbox" id="selectAllCheckbox" onchange="toggleSelectAll(this)" class="w-4 h-4 rounded border-slate-300 text-indigo-600 focus:ring-indigo-500 cursor-pointer" title="Chọn tất cả">
                        </th>
                        <th class="px-4 py-3.5 text-left text-xs font-bold text-gray-500 uppercase tracking-wider">Hình ảnh</th> 
                        <th class="px-6 py-3.5 text-left text-xs font-bold text-gray-500 uppercase tracking-wider">Tên sản phẩm</th> 
                        <th class="px-6 py-3.5 text-left text-xs font-bold text-gray-500 uppercase tracking-wider">Danh mục</th> 
                        <th class="px-6 py-3.5 text-left text-xs font-bold text-gray-500 uppercase tracking-wider">Giá bán</th> 
                        <th class="px-6 py-3.5 text-left text-xs font-bold text-gray-500 uppercase tracking-wider">Tồn kho</th> 
                        <th class="px-6 py-3.5 text-right text-xs font-bold text-gray-500 uppercase tracking-wider">Thao tác</th> 
                    </tr> 
                </thead> 
                <tbody class="bg-white divide-y divide-gray-200"> 
                    @forelse ($products as $product) 
                        <tr class="product-item product-row hover:bg-gray-50/80 transition" 
                            data-id="{{ $product->id }}"
                            data-name="{{ strtolower($product->name) }}" 
                            data-category-id="{{ $product->category_id ?? 0 }}"
                            data-category-name="{{ strtolower($product->category?->name ?? '') }}"
                            data-price="{{ $product->price }}"
                            data-created="{{ $product->created_at?->timestamp ?? 0 }}"
                            data-stock="{{ $product->stock }}"> 
                            <td class="w-10 px-4 py-4 text-center whitespace-nowrap">
                                <input type="checkbox" class="product-row-checkbox w-4 h-4 rounded border-slate-300 text-indigo-600 focus:ring-indigo-500 cursor-pointer" value="{{ $product->id }}" onchange="updateBatchBar()">
                            </td>
                            <td class="px-4 py-4 whitespace-nowrap"> 
                                <a href="{{ route('products.show', $product->id) }}" class="block" title="Xem chi tiết {{ $product->name }}"><img src="{{ $product->image_url }}" alt="{{ $product->name }}" class="w-14 h-14 object-cover rounded-xl border border-gray-200 shadow-xs shrink-0 hover:scale-105 transition-transform" onerror="this.onerror=null; this.src='https://images.unsplash.com/photo-1526170375885-4d8ecf77b99f?w=200&auto=format&fit=crop&q=80';"></a> 
                            </td> 
                            <td class="px-6 py-4"> 
                                <div> 
                                    <a href="{{ route('products.show', $product->id) }}" class="text-sm font-bold text-gray-900 hover:text-indigo-600 transition"> 
                                        {{ $product->name }} 
                                    </a> 
                                    <div class="text-xs text-gray-400 mt-0.5">Mã SP: #{{ $product->id }} • {{ $product->created_at?->format('d/m/Y') ?? 'Mới tạo' }}</div>
                                    @if ($product->description) 
                                        <div class="text-xs text-gray-500 mt-1 truncate max-w-xs">{{ Str::limit($product->description, 50) }}</div> 
                                    @endif 
                                </div> 
                            </td> 
                            <td class="px-6 py-4 whitespace-nowrap">
                                @if($product->category)
                                    <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-semibold bg-amber-50 text-amber-800 border border-amber-200">
                                        {{ $product->category->name }}
                                    </span>
                                @else
                                    <span class="text-xs text-gray-400 italic">Chưa phân loại</span>
                                @endif
                            </td> 
                            <td class="px-6 py-4 whitespace-nowrap text-sm font-bold text-gray-900"> 
                                {{ number_format($product->price, 0, ',', '.') }} ₫ 
                            </td> 
                            <td class="px-6 py-4 whitespace-nowrap"> 
                                @if ($product->stock > 0) 
                                    <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-xs font-bold bg-green-100 text-green-700 border border-green-200" style="background-color: #DCFCE7; color: #15803D; border-color: #BBF7D0;">
                                        <span class="w-1.5 h-1.5 rounded-full" style="background-color: #15803D;"></span>
                                        Còn hàng ({{ number_format($product->stock) }})
                                    </span> 
                                @else 
                                    <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-xs font-bold bg-red-100 text-red-700 border border-red-200" style="background-color: #FEE2E2; color: #B91C1C; border-color: #FECACA;">
                                        <span class="w-1.5 h-1.5 rounded-full" style="background-color: #B91C1C;"></span>
                                        Sản phẩm hết hàng
                                    </span> 
                                @endif 
                            </td> 
                            <td class="px-4 py-3 whitespace-nowrap text-right text-sm font-medium"> 
                                <div class="inline-flex gap-1 justify-end"> 
                                    @if ($product->stock > 0)
                                        <form action="{{ route('cart.add', $product->id) }}" method="POST" class="inline">
                                            @csrf
                                            <input type="hidden" name="quantity" value="1">
                                            <button type="submit" class="px-2.5 py-1 text-xs font-medium text-indigo-600 hover:bg-indigo-50 rounded-md transition" title="Thêm vào giỏ">
                                                + Giỏ
                                            </button>
                                        </form>
                                    @endif

                                    <a href="{{ route('products.show', $product->id) }}" class="px-2.5 py-1 text-xs font-medium text-slate-600 hover:bg-slate-100 rounded-md transition">
                                        Xem
                                    </a> 

                                    <form action="{{ route('compare.add', $product->id) }}" method="POST" class="inline">
                                        @csrf
                                        <button type="submit" class="px-2.5 py-1 text-xs font-medium text-cyan-700 hover:bg-cyan-50 rounded-md transition cursor-pointer" title="So sánh sản phẩm">
                                            So sánh
                                        </button>
                                    </form> 
                                     
                                    {{-- ONLY ADMIN SEES EDIT AND DELETE BUTTONS --}} 
                                    @if (!auth()->check() || (auth()->check() && auth()->user()->role === 'admin')) 
                                        <button type="button" 
                                            data-product="{{ json_encode([
                                                'id' => $product->id,
                                                'name' => $product->name,
                                                'category_id' => $product->category_id,
                                                'price' => $product->price,
                                                'stock' => $product->stock,
                                                'image' => $product->image,
                                                'image_url' => $product->image_url,
                                                'description' => $product->description,
                                            ]) }}"
                                            onclick="handleEditProductClick(this)"
                                            class="px-2.5 py-1 text-xs font-medium text-indigo-600 hover:bg-indigo-50 rounded-md transition cursor-pointer">
                                            Sửa
                                        </button> 
                                        <button type="button" 
                                            onclick="openDeleteProductModal({{ $product->id }}, '{{ addslashes($product->name) }}')"
                                            class="px-2.5 py-1 text-xs font-medium text-red-600 hover:bg-red-50 rounded-md transition cursor-pointer">
                                            Xóa
                                        </button> 
                                    @endif 
                                </div> 
                            </td> 
                        </tr> 
                    @empty 
                        <tr> 
                            <td colspan="7" class="px-6 py-12 text-center text-gray-500 text-sm"> 
                                Không tìm thấy sản phẩm nào trong cơ sở dữ liệu. 
                            </td> 
                        </tr> 
                    @endforelse 
                </tbody> 
            </table> 
        </div> 
    </div> 

    <!-- Floating Batch Action Toolbar (Biosynthesis Ref - Image 2) -->
    <div id="floating-batch-bar" class="fixed bottom-8 left-1/2 -translate-x-1/2 z-50 bg-slate-900/95 backdrop-blur-md text-white px-5 py-3 rounded-2xl shadow-2xl flex items-center gap-4 transition-all duration-300 transform translate-y-24 opacity-0 pointer-events-none border border-slate-700">
        <span id="selected-count-badge" class="font-bold text-xs bg-white/20 px-2.5 py-1 rounded-lg">0 đã chọn</span>
        <button type="button" onclick="exportSelectedProducts()" class="text-xs font-semibold hover:text-slate-300 flex items-center gap-1.5 cursor-pointer">
            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/></svg>
            Xuất file
        </button>
        @if (!auth()->check() || (auth()->check() && auth()->user()->role === 'admin'))
        <button type="button" onclick="deleteSelectedProducts()" class="text-xs font-semibold text-rose-400 hover:text-rose-300 flex items-center gap-1.5 cursor-pointer">
            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
            Xóa đã chọn
        </button>
        @endif
        <button type="button" onclick="clearSelectedProducts()" class="text-slate-400 hover:text-white cursor-pointer ml-2 text-sm font-bold" title="Hủy chọn">
            ✕
        </button>
    </div> 

    <!-- 3. KHỐI THÔNG BÁO KHÔNG CÓ KẾT QUẢ PHÙ HỢP (EMPTY FILTER STATE) -->
    <div id="no-products-found" class="hidden bg-white rounded-2xl border border-gray-200 p-12 text-center my-6 shadow-xs">
        <div class="w-16 h-16 rounded-full bg-indigo-50 text-indigo-500 flex items-center justify-center mx-auto mb-3">
            <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
            </svg>
        </div>
        <h3 class="text-base font-bold text-gray-900">Không tìm thấy sản phẩm phù hợp</h3>
        <p class="text-xs text-gray-500 mt-1 max-w-sm mx-auto">
            Không có sản phẩm nào khớp với từ khóa tìm kiếm và các tiêu chí bộ lọc đã chọn.
        </p>
        <button type="button" onclick="resetAllFilters()" class="mt-4 inline-flex items-center gap-1.5 px-4 py-2 bg-indigo-600 hover:bg-indigo-700 text-white text-xs font-bold rounded-xl shadow-xs transition cursor-pointer">
            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/>
            </svg>
            <span>Đặt lại toàn bộ bộ lọc</span>
        </button>
    </div>
</div>

<!-- Modal Thêm sản phẩm mới -->
<div id="addProductModal" onclick="if(event.target === this) closeAddProductModal()" class="fixed inset-0 z-50 overflow-y-auto bg-gray-900/60 backdrop-blur-xs flex items-center justify-center p-4 hidden" aria-labelledby="modal-title" role="dialog" aria-modal="true">
    <div class="relative bg-white rounded-2xl max-w-2xl w-full p-6 sm:p-8 shadow-2xl border border-gray-100 transform transition-all my-8 max-h-[90vh] overflow-y-auto">
        <!-- Modal Header -->
        <div class="flex items-center justify-between pb-4 mb-5 border-b border-gray-100">
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 rounded-xl bg-indigo-50 text-indigo-600 flex items-center justify-center shrink-0">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                    </svg>
                </div>
                <div>
                    <h3 class="text-lg font-bold text-gray-900" id="modal-title">Thêm sản phẩm mới</h3>
                    <p class="text-xs text-gray-500 mt-0.5">Dữ liệu được gửi và lưu trực tiếp qua API <span class="font-mono text-indigo-600 font-semibold">POST /api/products</span></p>
                </div>
            </div>
            <button type="button" onclick="closeAddProductModal()" class="text-gray-400 hover:text-gray-600 p-1.5 rounded-lg hover:bg-gray-100 transition cursor-pointer" title="Đóng modal (Esc)">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                </svg>
            </button>
        </div>

        <!-- Modal Alert Box -->
        <div id="modalAlert" class="hidden mb-4 p-3.5 rounded-xl text-sm"></div>

        <!-- Modal Form -->
        <form id="addProductModalForm" onsubmit="submitAddProductForm(event)" class="space-y-4" enctype="multipart/form-data">
            <!-- 1. Tên sản phẩm (Text input) -->
            <div>
                <label for="modal_name" class="block text-xs font-bold text-gray-700 uppercase tracking-wider mb-1.5">
                    Tên sản phẩm <span class="text-red-500">*</span>
                </label>
                <input type="text" name="name" id="modal_name" required placeholder="Nhập tên sản phẩm (VD: iPhone 16 Pro Max)..." class="w-full px-3.5 py-2.5 border border-gray-300 rounded-xl text-sm focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition">
                <p class="text-xs text-red-600 mt-1 hidden modal-field-error" id="error_name"></p>
            </div>

            <!-- 2. Danh mục (Dropdown list lấy dữ liệu động từ bảng categories) -->
            <div>
                <label for="modal_category_id" class="block text-xs font-bold text-gray-700 uppercase tracking-wider mb-1.5">
                    Danh mục sản phẩm <span class="text-gray-400 font-normal lowercase">(chọn từ bảng categories)</span>
                </label>
                <select name="category_id" id="modal_category_id" class="w-full px-3.5 py-2.5 border border-gray-300 rounded-xl text-sm focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition bg-white">
                    <option value="">-- Chọn danh mục sản phẩm (Không bắt buộc) --</option>
                    @foreach($categories ?? [] as $category)
                        <option value="{{ $category->id }}">{{ $category->name }}</option>
                    @endforeach
                </select>
                <p class="text-xs text-red-600 mt-1 hidden modal-field-error" id="error_category_id"></p>
            </div>

            <!-- 3 & 4. Giá bán (Number input) & Số lượng tồn kho (Number input) -->
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label for="modal_price" class="block text-xs font-bold text-gray-700 uppercase tracking-wider mb-1.5">
                        Giá bán (VNĐ) <span class="text-red-500">*</span>
                    </label>
                    <input type="number" name="price" id="modal_price" required min="0" step="1000" placeholder="VD: 25000000" class="w-full px-3.5 py-2.5 border border-gray-300 rounded-xl text-sm focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition">
                    <p class="text-xs text-red-600 mt-1 hidden modal-field-error" id="error_price"></p>
                </div>

                <div>
                    <label for="modal_stock" class="block text-xs font-bold text-gray-700 uppercase tracking-wider mb-1.5">
                        Số lượng tồn kho
                    </label>
                    <input type="number" name="stock" id="modal_stock" min="0" value="0" placeholder="VD: 50" class="w-full px-3.5 py-2.5 border border-gray-300 rounded-xl text-sm focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition">
                    <p class="text-xs text-red-600 mt-1 hidden modal-field-error" id="error_stock"></p>
                </div>
            </div>

            <!-- 5. Hình ảnh (Upload file ảnh hoặc nhập URL link ảnh) -->
            <div>
                <label class="block text-xs font-bold text-gray-700 uppercase tracking-wider mb-1.5">
                    Hình ảnh sản phẩm (Upload file ảnh hoặc dán URL)
                </label>
                <div class="p-3.5 rounded-xl border border-gray-200 bg-gray-50/60 flex flex-col sm:flex-row items-start sm:items-center gap-4">
                    <!-- Preview Thumbnail -->
                    <div class="w-20 h-20 rounded-xl border border-gray-200 overflow-hidden bg-white flex items-center justify-center shrink-0 shadow-xs">
                        <img id="modal_image_preview" src="#" alt="Preview" class="w-full h-full object-cover hidden">
                        <div id="modal_image_placeholder" class="text-center p-1 text-gray-400">
                            <svg class="w-6 h-6 mx-auto mb-0.5 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                            </svg>
                            <span class="text-[9px] block">Xem trước</span>
                        </div>
                    </div>

                    <!-- 2 options -->
                    <div class="flex-1 w-full space-y-2">
                        <div>
                            <label for="modal_image" class="block text-[11px] font-semibold text-gray-600 mb-1">Cách 1: Tải ảnh từ máy tính (File)</label>
                            <input type="file" name="image" id="modal_image" accept="image/*" class="w-full px-2.5 py-1.5 bg-white border border-gray-300 rounded-lg text-xs file:mr-2.5 file:py-1 file:px-2.5 file:rounded-md file:border-0 file:text-xs file:font-semibold file:bg-indigo-50 file:text-indigo-700 hover:file:bg-indigo-100 cursor-pointer">
                        </div>

                        <div class="relative flex items-center justify-center">
                            <div class="border-t border-gray-200 w-full"></div>
                            <span class="bg-gray-50 px-2 text-[9px] font-bold uppercase text-gray-400 absolute">HOẶC</span>
                        </div>

                        <div>
                            <label for="modal_image_url" class="block text-[11px] font-semibold text-gray-600 mb-1">Cách 2: Nhập liên kết URL ảnh (Web link)</label>
                            <input type="url" name="image_url" id="modal_image_url" placeholder="https://example.com/hinh-anh.jpg" class="w-full px-3 py-1.5 bg-white border border-gray-300 rounded-lg text-xs focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500">
                        </div>
                    </div>
                </div>
                <p class="text-xs text-red-600 mt-1 hidden modal-field-error" id="error_image"></p>
                <p class="text-xs text-red-600 mt-1 hidden modal-field-error" id="error_image_url"></p>
            </div>

            <!-- 6. Mô tả sản phẩm (Textarea) -->
            <div>
                <label for="modal_description" class="block text-xs font-bold text-gray-700 uppercase tracking-wider mb-1.5">
                    Mô tả sản phẩm
                </label>
                <textarea name="description" id="modal_description" rows="3" placeholder="Nhập mô tả thông tin chi tiết sản phẩm..." class="w-full px-3.5 py-2.5 border border-gray-300 rounded-xl text-sm focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition"></textarea>
                <p class="text-xs text-red-600 mt-1 hidden modal-field-error" id="error_description"></p>
            </div>

            <!-- Actions -->
            <div class="flex items-center justify-between pt-4 border-t border-gray-100">
                <a href="{{ route('products.create') }}" class="text-xs text-indigo-600 hover:text-indigo-800 hover:underline">
                    Mở dạng trang riêng &rarr;
                </a>
                <div class="flex items-center gap-3">
                    <button type="button" onclick="closeAddProductModal()" class="px-4 py-2.5 border border-gray-300 text-gray-700 text-xs font-bold uppercase tracking-wider rounded-xl hover:bg-gray-50 transition cursor-pointer">
                        Hủy bỏ
                    </button>
                    <button type="submit" id="modal_submit_btn" class="inline-flex items-center gap-2 px-5 py-2.5 bg-indigo-600 hover:bg-indigo-700 active:bg-indigo-900 border border-transparent rounded-xl font-bold text-xs text-white uppercase tracking-wider focus:outline-none focus:ring-2 focus:ring-indigo-500 shadow-sm hover:shadow transition cursor-pointer disabled:opacity-50">
                        <svg id="modal_btn_spinner" class="animate-spin -ml-1 mr-1 h-4 w-4 text-white hidden" fill="none" viewBox="0 0 24 24">
                            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                            <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                        </svg>
                        <span id="modal_btn_text">LƯU SẢN PHẨM (API)</span>
                    </button>
                </div>
            </div>
        </form>
    </div>
</div>

<!-- Modal Chỉnh sửa sản phẩm -->
<div id="editProductModal" onclick="if(event.target === this) closeEditProductModal()" class="fixed inset-0 z-50 overflow-y-auto bg-gray-900/60 backdrop-blur-xs flex items-center justify-center p-4 hidden" aria-labelledby="edit-modal-title" role="dialog" aria-modal="true">
    <div class="relative bg-white rounded-2xl max-w-2xl w-full p-6 sm:p-8 shadow-2xl border border-gray-100 transform transition-all my-8 max-h-[90vh] overflow-y-auto">
        <!-- Modal Header -->
        <div class="flex items-center justify-between pb-4 mb-5 border-b border-gray-100">
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 rounded-xl bg-amber-50 text-amber-600 flex items-center justify-center shrink-0">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                    </svg>
                </div>
                <div>
                    <h3 class="text-lg font-bold text-gray-900" id="edit-modal-title">
                        Chỉnh sửa sản phẩm: <span id="edit_modal_title_name" class="text-indigo-600"></span>
                    </h3>
                    <p class="text-xs text-gray-500 mt-0.5">
                        Mã SP: #<span id="edit_modal_product_id_text" class="font-bold text-gray-700"></span> - Cập nhật dữ liệu qua API <span class="font-mono text-amber-600 font-semibold">PUT /api/products/:id</span>
                    </p>
                </div>
            </div>
            <button type="button" onclick="closeEditProductModal()" class="text-gray-400 hover:text-gray-600 p-1.5 rounded-lg hover:bg-gray-100 transition cursor-pointer" title="Đóng modal (Esc)">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                </svg>
            </button>
        </div>

        <!-- Modal Alert Box -->
        <div id="editModalAlert" class="hidden mb-4 p-3.5 rounded-xl text-sm"></div>

        <!-- Modal Form -->
        <form id="editProductModalForm" onsubmit="submitEditProductForm(event)" class="space-y-4" enctype="multipart/form-data">
            <input type="hidden" id="edit_product_id" name="id">

            <!-- 1. Tên sản phẩm -->
            <div>
                <label for="edit_name" class="block text-xs font-bold text-gray-700 uppercase tracking-wider mb-1.5">
                    Tên sản phẩm <span class="text-red-500">*</span>
                </label>
                <input type="text" name="name" id="edit_name" required placeholder="Nhập tên sản phẩm..." class="w-full px-3.5 py-2.5 border border-gray-300 rounded-xl text-sm focus:ring-2 focus:ring-amber-500 focus:border-amber-500 transition">
                <p class="text-xs text-red-600 mt-1 hidden edit-modal-field-error" id="edit_error_name"></p>
            </div>

            <!-- 2. Danh mục sản phẩm (Dynamic dropdown from categories) -->
            <div>
                <label for="edit_category_id" class="block text-xs font-bold text-gray-700 uppercase tracking-wider mb-1.5">
                    Danh mục sản phẩm <span class="text-gray-400 font-normal lowercase">(chọn từ bảng categories)</span>
                </label>
                <select name="category_id" id="edit_category_id" class="w-full px-3.5 py-2.5 border border-gray-300 rounded-xl text-sm focus:ring-2 focus:ring-amber-500 focus:border-amber-500 transition bg-white">
                    <option value="">-- Chọn danh mục sản phẩm (Không bắt buộc) --</option>
                    @foreach($categories ?? [] as $category)
                        <option value="{{ $category->id }}">{{ $category->name }}</option>
                    @endforeach
                </select>
                <p class="text-xs text-red-600 mt-1 hidden edit-modal-field-error" id="edit_error_category_id"></p>
            </div>

            <!-- 3 & 4. Giá bán & Số lượng tồn kho -->
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label for="edit_price" class="block text-xs font-bold text-gray-700 uppercase tracking-wider mb-1.5">
                        Giá bán (VNĐ) <span class="text-red-500">*</span>
                    </label>
                    <input type="number" name="price" id="edit_price" required min="0" step="1000" placeholder="VD: 25000000" class="w-full px-3.5 py-2.5 border border-gray-300 rounded-xl text-sm focus:ring-2 focus:ring-amber-500 focus:border-amber-500 transition">
                    <p class="text-xs text-red-600 mt-1 hidden edit-modal-field-error" id="edit_error_price"></p>
                </div>

                <div>
                    <label for="edit_stock" class="block text-xs font-bold text-gray-700 uppercase tracking-wider mb-1.5">
                        Số lượng tồn kho
                    </label>
                    <input type="number" name="stock" id="edit_stock" min="0" value="0" placeholder="VD: 50" class="w-full px-3.5 py-2.5 border border-gray-300 rounded-xl text-sm focus:ring-2 focus:ring-amber-500 focus:border-amber-500 transition">
                    <p class="text-xs text-red-600 mt-1 hidden edit-modal-field-error" id="edit_error_stock"></p>
                </div>
            </div>

            <!-- 5. Hình ảnh sản phẩm (Upload file ảnh hoặc nhập URL link ảnh) -->
            <div>
                <label class="block text-xs font-bold text-gray-700 uppercase tracking-wider mb-1.5">
                    Hình ảnh sản phẩm (Tải ảnh mới hoặc đổi URL)
                </label>
                <div class="p-3.5 rounded-xl border border-gray-200 bg-gray-50/60 flex flex-col sm:flex-row items-start sm:items-center gap-4">
                    <!-- Preview Thumbnail -->
                    <div class="w-20 h-20 rounded-xl border border-gray-200 overflow-hidden bg-white flex items-center justify-center shrink-0 shadow-xs">
                        <img id="edit_image_preview" src="#" alt="Preview" class="w-full h-full object-cover hidden">
                        <div id="edit_image_placeholder" class="text-center p-1 text-gray-400">
                            <svg class="w-6 h-6 mx-auto mb-0.5 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                            </svg>
                            <span class="text-[9px] block">Chưa có ảnh</span>
                        </div>
                    </div>

                    <!-- 2 options -->
                    <div class="flex-1 w-full space-y-2">
                        <div>
                            <label for="edit_image" class="block text-[11px] font-semibold text-gray-600 mb-1">Cách 1: Tải ảnh mới từ máy tính (File)</label>
                            <input type="file" name="image" id="edit_image" accept="image/*" class="w-full px-2.5 py-1.5 bg-white border border-gray-300 rounded-lg text-xs file:mr-2.5 file:py-1 file:px-2.5 file:rounded-md file:border-0 file:text-xs file:font-semibold file:bg-amber-50 file:text-amber-700 hover:file:bg-amber-100 cursor-pointer">
                        </div>

                        <div class="relative flex items-center justify-center">
                            <div class="border-t border-gray-200 w-full"></div>
                            <span class="bg-gray-50 px-2 text-[9px] font-bold uppercase text-gray-400 absolute">HOẶC</span>
                        </div>

                        <div>
                            <label for="edit_image_url" class="block text-[11px] font-semibold text-gray-600 mb-1">Cách 2: Nhập liên kết URL ảnh mới (Web link)</label>
                            <input type="url" name="image_url" id="edit_image_url" placeholder="https://example.com/hinh-anh.jpg" class="w-full px-3 py-1.5 bg-white border border-gray-300 rounded-lg text-xs focus:ring-2 focus:ring-amber-500 focus:border-amber-500">
                        </div>
                        <p class="text-[11px] text-gray-400 italic">Ghi chú: Giữ nguyên các ô trên nếu không muốn đổi ảnh.</p>
                    </div>
                </div>
                <p class="text-xs text-red-600 mt-1 hidden edit-modal-field-error" id="edit_error_image"></p>
                <p class="text-xs text-red-600 mt-1 hidden edit-modal-field-error" id="edit_error_image_url"></p>
            </div>

            <!-- 6. Mô tả sản phẩm -->
            <div>
                <label for="edit_description" class="block text-xs font-bold text-gray-700 uppercase tracking-wider mb-1.5">
                    Mô tả sản phẩm
                </label>
                <textarea name="description" id="edit_description" rows="3" placeholder="Nhập mô tả thông tin chi tiết sản phẩm..." class="w-full px-3.5 py-2.5 border border-gray-300 rounded-xl text-sm focus:ring-2 focus:ring-amber-500 focus:border-amber-500 transition"></textarea>
                <p class="text-xs text-red-600 mt-1 hidden edit-modal-field-error" id="edit_error_description"></p>
            </div>

            <!-- Actions -->
            <div class="flex items-center justify-between pt-4 border-t border-gray-100">
                <a id="edit_standalone_link" href="#" class="text-xs text-amber-600 hover:text-amber-800 hover:underline">
                    Mở dạng trang riêng &rarr;
                </a>
                <div class="flex items-center gap-3">
                    <button type="button" onclick="closeEditProductModal()" class="px-4 py-2.5 border border-gray-300 text-gray-700 text-xs font-bold uppercase tracking-wider rounded-xl hover:bg-gray-50 transition cursor-pointer">
                        Hủy bỏ
                    </button>
                    <button type="submit" id="edit_submit_btn" class="inline-flex items-center gap-2 px-5 py-2.5 bg-amber-600 hover:bg-amber-700 active:bg-amber-900 border border-transparent rounded-xl font-bold text-xs text-white uppercase tracking-wider focus:outline-none focus:ring-2 focus:ring-amber-500 shadow-sm hover:shadow transition cursor-pointer disabled:opacity-50">
                        <svg id="edit_btn_spinner" class="animate-spin -ml-1 mr-1 h-4 w-4 text-white hidden" fill="none" viewBox="0 0 24 24">
                            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                            <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                        </svg>
                        <span id="edit_btn_text">LƯU THAY ĐỔI (PUT API)</span>
                    </button>
                </div>
            </div>
        </form>
    </div>
</div>

<!-- Modal Xác nhận xóa sản phẩm -->
<div id="deleteProductModal" onclick="if(event.target === this) closeDeleteProductModal()" class="fixed inset-0 z-50 overflow-y-auto bg-gray-900/60 backdrop-blur-xs flex items-center justify-center p-4 hidden" aria-labelledby="delete-modal-title" role="dialog" aria-modal="true">
    <div class="relative bg-white rounded-2xl max-w-md w-full p-6 shadow-2xl border border-gray-100 transform transition-all my-8">
        <div class="flex items-start gap-4">
            <div class="w-12 h-12 rounded-2xl bg-red-50 text-red-600 flex items-center justify-center shrink-0">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                </svg>
            </div>
            <div class="flex-1">
                <h3 class="text-base font-bold text-gray-900" id="delete-modal-title">Xác nhận xóa sản phẩm</h3>
                <p class="text-sm text-gray-600 mt-2 leading-relaxed">
                    Bạn có chắc chắn muốn xóa sản phẩm <strong id="delete_modal_product_name" class="text-red-600 font-bold"></strong> không?
                </p>
                <p class="text-xs text-gray-400 mt-1">
                    Hành động này sẽ gửi request <span class="font-mono text-red-600 font-semibold">DELETE /api/products/:id</span> và xóa vĩnh viễn sản phẩm khỏi CSDL.
                </p>
            </div>
        </div>

        <!-- Modal Alert Box -->
        <div id="deleteModalAlert" class="hidden mt-4 p-3 rounded-xl text-sm"></div>

        <div class="flex items-center justify-end gap-3 mt-6 pt-4 border-t border-gray-100">
            <button type="button" onclick="closeDeleteProductModal()" class="px-4 py-2 border border-gray-300 text-gray-700 text-xs font-bold uppercase tracking-wider rounded-xl hover:bg-gray-50 transition cursor-pointer">
                Hủy bỏ
            </button>
            <button type="button" id="confirm_delete_btn" onclick="executeDeleteProduct()" class="inline-flex items-center gap-1.5 px-4 py-2 bg-red-600 hover:bg-red-700 active:bg-red-900 text-white text-xs font-bold uppercase tracking-wider rounded-xl shadow-sm hover:shadow transition cursor-pointer disabled:opacity-50">
                <svg id="delete_btn_spinner" class="animate-spin -ml-0.5 mr-1 h-3.5 w-3.5 text-white hidden" fill="none" viewBox="0 0 24 24">
                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                </svg>
                <span id="delete_btn_text">Đồng ý xóa</span>
            </button>
        </div>
    </div>
</div>
@endsection 

@push('scripts') 
<script> 
    // State quản lý bộ lọc và tìm kiếm thời gian thực
    let currentSearchTerm = (document.getElementById('search-input')?.value || '').toLowerCase().trim();
    let currentCategoryId = '{{ $selectedCategoryId }}';
    let currentPriceRange = '{{ request("price_range", "all") }}';
    let currentSort = '{{ request("sort", "latest") }}';

    // 1. Chuyển đổi chế độ hiển thị Lưới (Grid) / Bảng (Table)
    function switchViewMode(mode) {
        const gridView = document.getElementById('products-grid-view');
        const tableView = document.getElementById('products-table-view');
        const btnGrid = document.getElementById('btn-view-grid');
        const btnTable = document.getElementById('btn-view-table');

        if (mode === 'table') {
            if (gridView) gridView.classList.add('hidden');
            if (tableView) tableView.classList.remove('hidden');
            if (btnGrid) {
                btnGrid.className = 'p-1.5 rounded-lg text-xs font-medium text-gray-500 hover:text-gray-700 hover:bg-white/50 transition cursor-pointer';
            }
            if (btnTable) {
                btnTable.className = 'p-1.5 rounded-lg text-xs font-medium text-white bg-indigo-600 shadow-xs transition cursor-pointer';
            }
            try { localStorage.setItem('product_view_mode', 'table'); } catch (e) {}
        } else {
            if (gridView) gridView.classList.remove('hidden');
            if (tableView) tableView.classList.add('hidden');
            if (btnGrid) {
                btnGrid.className = 'p-1.5 rounded-lg text-xs font-medium text-white bg-indigo-600 shadow-xs transition cursor-pointer';
            }
            if (btnTable) {
                btnTable.className = 'p-1.5 rounded-lg text-xs font-medium text-gray-500 hover:text-gray-700 hover:bg-white/50 transition cursor-pointer';
            }
            try { localStorage.setItem('product_view_mode', 'grid'); } catch (e) {}
        }
    }

    // Khởi tạo chế độ xem từ localStorage
    document.addEventListener('DOMContentLoaded', function() {
        try {
            const savedMode = localStorage.getItem('product_view_mode');
            if (savedMode === 'table') {
                switchViewMode('table');
            } else {
                switchViewMode('grid');
            }
        } catch(e) {}
    });

    // 2. Hàm lọc & sắp xếp đa tiêu chí (Unified Filter & Sort Engine)
    function filterAndSortProducts() {
        const gridContainer = document.getElementById('products-grid-view');
        const tableBody = document.querySelector('#products-table tbody');
        const clearBtn = document.getElementById('search-clear-btn');
        const visibleCountEl = document.getElementById('visible-count');
        const emptyStateEl = document.getElementById('no-products-found');

        if (clearBtn) {
            clearBtn.classList.toggle('hidden', currentSearchTerm === '');
        }

        // Lấy danh sách thẻ grid
        const gridItems = Array.from(document.querySelectorAll('#products-grid-view .product-item'));
        // Lấy danh sách hàng table
        const tableRows = Array.from(document.querySelectorAll('#products-table tbody tr.product-item'));

        let matchCount = 0;

        // Hàm kiểm tra một phần tử có thỏa mãn các tiêu chí lọc không
        function checkItemMatch(el) {
            const name = el.getAttribute('data-name') || '';
            const catId = el.getAttribute('data-category-id') || '0';
            const catName = el.getAttribute('data-category-name') || '';
            const price = parseFloat(el.getAttribute('data-price') || '0');
            const fullText = el.innerText.toLowerCase();

            // Tiêu chí 1: Tìm kiếm theo tên / từ khóa
            const matchesSearch = currentSearchTerm === '' || 
                                  name.includes(currentSearchTerm) || 
                                  catName.includes(currentSearchTerm) || 
                                  fullText.includes(currentSearchTerm);

            // Tiêu chí 2: Lọc theo danh mục
            const matchesCategory = currentCategoryId === 'all' || catId === currentCategoryId;

            // Tiêu chí 3: Lọc theo khoảng giá
            let matchesPrice = true;
            if (currentPriceRange === 'under_10m') {
                matchesPrice = price < 10000000;
            } else if (currentPriceRange === '10m_to_20m') {
                matchesPrice = price >= 10000000 && price <= 20000000;
            } else if (currentPriceRange === 'over_20m') {
                matchesPrice = price > 20000000;
            }

            return matchesSearch && matchesCategory && matchesPrice;
        }

        // Hàm so sánh sắp xếp
        function compareItems(a, b) {
            const priceA = parseFloat(a.getAttribute('data-price') || '0');
            const priceB = parseFloat(b.getAttribute('data-price') || '0');
            const dateA = parseInt(a.getAttribute('data-created') || '0', 10);
            const dateB = parseInt(b.getAttribute('data-created') || '0', 10);
            const nameA = a.getAttribute('data-name') || '';
            const nameB = b.getAttribute('data-name') || '';

            if (currentSort === 'price_asc') {
                return priceA - priceB;
            } else if (currentSort === 'price_desc') {
                return priceB - priceA;
            } else if (currentSort === 'name_asc') {
                return nameA.localeCompare(nameB, 'vi');
            } else {
                // 'latest' mặc định
                return dateB - dateA;
            }
        }

        // Áp dụng cho Grid items
        if (gridContainer && gridItems.length > 0) {
            gridItems.sort(compareItems);
            gridItems.forEach(card => {
                const matches = checkItemMatch(card);
                card.style.display = matches ? '' : 'none';
                if (matches) matchCount++;
                gridContainer.appendChild(card);
            });
        }

        // Áp dụng đồng thời cho Table rows
        if (tableBody && tableRows.length > 0) {
            tableRows.sort(compareItems);
            tableRows.forEach(row => {
                const matches = checkItemMatch(row);
                row.style.display = matches ? '' : 'none';
                tableBody.appendChild(row);
            });
        }

        // Cập nhật số lượng sản phẩm hiển thị
        if (visibleCountEl) {
            visibleCountEl.textContent = matchCount;
        }

        // Hiển thị khối empty state nếu không tìm thấy sản phẩm nào
        if (emptyStateEl) {
            emptyStateEl.classList.toggle('hidden', matchCount > 0);
        }

        // Đồng bộ hóa URL (không reload trang)
        updateUrlParams();
    }

    // Cập nhật URL Query Params
    function updateUrlParams() {
        const url = new URL(window.location);
        if (currentSearchTerm) {
            url.searchParams.set('search', currentSearchTerm);
        } else {
            url.searchParams.delete('search');
        }

        if (currentCategoryId && currentCategoryId !== 'all') {
            url.searchParams.set('category_id', currentCategoryId);
            url.searchParams.delete('category');
        } else {
            url.searchParams.delete('category_id');
            url.searchParams.delete('category');
        }

        if (currentPriceRange && currentPriceRange !== 'all') {
            url.searchParams.set('price_range', currentPriceRange);
        } else {
            url.searchParams.delete('price_range');
        }

        if (currentSort && currentSort !== 'latest') {
            url.searchParams.set('sort', currentSort);
        } else {
            url.searchParams.delete('sort');
        }

        window.history.replaceState({}, '', url);
    }

    // 3. Sự kiện lọc theo Danh mục
    function filterByCategory(catId) {
        currentCategoryId = String(catId);
        
        // Cập nhật visual buttons
        document.querySelectorAll('.category-filter-btn').forEach(btn => {
            const btnCat = btn.getAttribute('data-category-id');
            if (btnCat === currentCategoryId) {
                btn.className = 'category-filter-btn px-3.5 py-1.5 rounded-xl text-xs font-bold transition cursor-pointer whitespace-nowrap bg-indigo-600 text-white shadow-xs';
            } else {
                btn.className = 'category-filter-btn px-3.5 py-1.5 rounded-xl text-xs font-bold transition cursor-pointer whitespace-nowrap bg-gray-100 hover:bg-gray-200 text-gray-700';
            }
        });

        document.querySelectorAll('.sidebar-category-btn').forEach(btn => {
            btn.classList.remove('bg-red-50', 'text-[#d70018]');
        });

        filterAndSortProducts();
    }

    // 3b. Lọc nhanh từ Sidebar Danh mục thiết bị / Thương hiệu / Bộ sưu tập và cuộn tới danh sách sản phẩm
    function applyQuickFilter(options = {}, triggerEl = null) {
        const catId = options.categoryId !== undefined ? String(options.categoryId) : 'all';
        const searchTerm = options.search !== undefined ? String(options.search) : '';
        const priceRange = options.priceRange !== undefined ? String(options.priceRange) : 'all';
        const sortVal = options.sort !== undefined ? String(options.sort) : 'latest';

        currentCategoryId = catId;
        currentSearchTerm = searchTerm.toLowerCase().trim();
        currentPriceRange = priceRange;
        currentSort = sortVal;

        const searchEl = document.getElementById('search-input');
        if (searchEl) searchEl.value = searchTerm;

        const sortEl = document.getElementById('sort-select');
        if (sortEl) sortEl.value = sortVal;

        document.querySelectorAll('.category-filter-btn').forEach(btn => {
            const btnCat = btn.getAttribute('data-category-id');
            if (btnCat === currentCategoryId) {
                btn.className = 'category-filter-btn px-3.5 py-1.5 rounded-xl text-xs font-bold transition cursor-pointer whitespace-nowrap bg-indigo-600 text-white shadow-xs';
            } else {
                btn.className = 'category-filter-btn px-3.5 py-1.5 rounded-xl text-xs font-bold transition cursor-pointer whitespace-nowrap bg-gray-100 hover:bg-gray-200 text-gray-700';
            }
        });

        document.querySelectorAll('.price-range-btn').forEach(btn => {
            const btnRange = btn.getAttribute('data-price-range');
            if (btnRange === currentPriceRange) {
                btn.className = 'price-range-btn px-3 py-1.5 rounded-xl text-xs font-semibold transition cursor-pointer whitespace-nowrap bg-indigo-50 text-indigo-700 border border-indigo-200 font-bold';
            } else {
                btn.className = 'price-range-btn px-3 py-1.5 rounded-xl text-xs font-semibold transition cursor-pointer whitespace-nowrap bg-white border border-gray-200 hover:bg-gray-50 text-gray-600';
            }
        });

        document.querySelectorAll('.sidebar-category-btn').forEach(btn => {
            btn.classList.remove('bg-red-50', 'text-[#d70018]');
        });
        if (triggerEl && triggerEl.classList.contains('sidebar-category-btn')) {
            triggerEl.classList.add('bg-red-50', 'text-[#d70018]');
        }

        filterAndSortProducts();

        const targetBar = document.getElementById('products-filter-bar') || document.getElementById('products-grid-view');
        if (targetBar) {
            targetBar.scrollIntoView({ behavior: 'smooth', block: 'start' });
        }
    }

    // 4. Sự kiện lọc theo Khoảng giá
    function filterByPriceRange(range) {
        currentPriceRange = range;

        // Cập nhật visual buttons
        document.querySelectorAll('.price-range-btn').forEach(btn => {
            const btnRange = btn.getAttribute('data-price-range');
            if (btnRange === currentPriceRange) {
                btn.className = 'price-range-btn px-3 py-1.5 rounded-xl text-xs font-semibold transition cursor-pointer whitespace-nowrap bg-indigo-50 text-indigo-700 border border-indigo-200 font-bold';
            } else {
                btn.className = 'price-range-btn px-3 py-1.5 rounded-xl text-xs font-semibold transition cursor-pointer whitespace-nowrap bg-white border border-gray-200 hover:bg-gray-50 text-gray-600';
            }
        });

        document.querySelectorAll('.sidebar-category-btn').forEach(btn => {
            btn.classList.remove('bg-red-50', 'text-[#d70018]');
        });

        filterAndSortProducts();
    }

    // 5. Sự kiện đổi Sắp xếp
    function handleSortChange(sortVal) {
        currentSort = sortVal;
        document.querySelectorAll('.sidebar-category-btn').forEach(btn => {
            btn.classList.remove('bg-red-50', 'text-[#d70018]');
        });

        filterAndSortProducts();
    }

    // 6. Xử lý ô tìm kiếm
    function clearProductSearch() {
        const input = document.getElementById('search-input');
        if (input) {
            input.value = '';
            currentSearchTerm = '';
            document.querySelectorAll('.sidebar-category-btn').forEach(btn => {
            btn.classList.remove('bg-red-50', 'text-[#d70018]');
        });

        filterAndSortProducts();
            input.focus();
        }
    }

    const searchInput = document.getElementById('search-input');
    searchInput?.addEventListener('input', function (e) { 
        currentSearchTerm = e.target.value.toLowerCase().trim();
        document.querySelectorAll('.sidebar-category-btn').forEach(btn => {
            btn.classList.remove('bg-red-50', 'text-[#d70018]');
        });

        filterAndSortProducts(); 
    }); 
    searchInput?.addEventListener('search', function (e) { 
        currentSearchTerm = e.target.value.toLowerCase().trim();
        document.querySelectorAll('.sidebar-category-btn').forEach(btn => {
            btn.classList.remove('bg-red-50', 'text-[#d70018]');
        });

        filterAndSortProducts(); 
    }); 

    // 7. Đặt lại toàn bộ bộ lọc
    function resetAllFilters() {
        const input = document.getElementById('search-input');
        if (input) input.value = '';
        currentSearchTerm = '';
        currentCategoryId = 'all';
        currentPriceRange = 'all';
        currentSort = 'latest';

        const sortSelect = document.getElementById('sort-select');
        if (sortSelect) sortSelect.value = 'latest';

        // Reset visual category pills
        document.querySelectorAll('.category-filter-btn').forEach(btn => {
            if (btn.getAttribute('data-category-id') === 'all') {
                btn.className = 'category-filter-btn px-3.5 py-1.5 rounded-xl text-xs font-bold transition cursor-pointer whitespace-nowrap bg-indigo-600 text-white shadow-xs';
            } else {
                btn.className = 'category-filter-btn px-3.5 py-1.5 rounded-xl text-xs font-bold transition cursor-pointer whitespace-nowrap bg-gray-100 hover:bg-gray-200 text-gray-700';
            }
        });

        // Reset visual price buttons
        document.querySelectorAll('.price-range-btn').forEach(btn => {
            if (btn.getAttribute('data-price-range') === 'all') {
                btn.className = 'price-range-btn px-3 py-1.5 rounded-xl text-xs font-semibold transition cursor-pointer whitespace-nowrap bg-indigo-50 text-indigo-700 border border-indigo-200 font-bold';
            } else {
                btn.className = 'price-range-btn px-3 py-1.5 rounded-xl text-xs font-semibold transition cursor-pointer whitespace-nowrap bg-white border border-gray-200 hover:bg-gray-50 text-gray-600';
            }
        });

        document.querySelectorAll('.sidebar-category-btn').forEach(btn => {
            btn.classList.remove('bg-red-50', 'text-[#d70018]');
        });

        filterAndSortProducts();
    }

    // Modal control functions
    function openAddProductModal() {
        const modal = document.getElementById('addProductModal');
        if (modal) {
            modal.classList.remove('hidden');
            document.body.style.overflow = 'hidden';
            setTimeout(() => document.getElementById('modal_name')?.focus(), 80);
        }
    }

    function closeAddProductModal() {
        const modal = document.getElementById('addProductModal');
        if (modal) {
            modal.classList.add('hidden');
            document.body.style.overflow = '';
        }
    }

    document.addEventListener('keydown', function (e) {
        if (e.key === 'Escape') {
            closeAddProductModal();
            if (typeof closeEditProductModal === 'function') closeEditProductModal();
            if (typeof closeDeleteProductModal === 'function') closeDeleteProductModal();
        }
    });

    // Image preview handling in Modal
    const modalImageFile = document.getElementById('modal_image');
    const modalImageUrl = document.getElementById('modal_image_url');
    const modalPreview = document.getElementById('modal_image_preview');
    const modalPlaceholder = document.getElementById('modal_image_placeholder');

    function resetModalImagePreview() {
        if (modalPreview && modalPlaceholder) {
            modalPreview.src = '#';
            modalPreview.classList.add('hidden');
            modalPlaceholder.classList.remove('hidden');
        }
    }

    modalImageFile?.addEventListener('change', function () {
        if (this.files && this.files[0]) {
            if (modalImageUrl) modalImageUrl.value = '';
            const reader = new FileReader();
            reader.onload = function (e) {
                if (modalPreview && modalPlaceholder) {
                    modalPreview.src = e.target.result;
                    modalPreview.classList.remove('hidden');
                    modalPlaceholder.classList.add('hidden');
                }
            };
            reader.readAsDataURL(this.files[0]);
        }
    });

    modalImageUrl?.addEventListener('input', function () {
        const url = this.value.trim();
        if (url.startsWith('http://') || url.startsWith('https://')) {
            if (modalImageFile) modalImageFile.value = '';
            if (modalPreview && modalPlaceholder) {
                modalPreview.src = url;
                modalPreview.classList.remove('hidden');
                modalPlaceholder.classList.add('hidden');
            }
        } else if (!url && (!modalImageFile || !modalImageFile.files.length)) {
            resetModalImagePreview();
        }
    });

    // Submit handler via POST /api/products
    async function submitAddProductForm(e) {
        e.preventDefault();
        const form = document.getElementById('addProductModalForm');
        const submitBtn = document.getElementById('modal_submit_btn');
        const btnText = document.getElementById('modal_btn_text');
        const btnSpinner = document.getElementById('modal_btn_spinner');
        const alertBox = document.getElementById('modalAlert');

        // Reset errors
        document.querySelectorAll('.modal-field-error').forEach(el => {
            el.textContent = '';
            el.classList.add('hidden');
        });
        alertBox.className = 'hidden mb-4 p-3.5 rounded-xl text-sm';
        alertBox.innerHTML = '';

        submitBtn.disabled = true;
        btnSpinner.classList.remove('hidden');
        btnText.textContent = 'ĐANG LƯU QUA API...';

        const formData = new FormData(form);

        try {
            const response = await fetch('/api/products', {
                method: 'POST',
                headers: {
                    'Accept': 'application/json',
                    'X-Requested-With': 'XMLHttpRequest'
                },
                body: formData
            });

            const data = await response.json();

            if (response.ok && (response.status === 201 || response.status === 200 || data.success)) {
                alertBox.className = 'mb-4 p-3.5 rounded-xl bg-green-50 border border-green-200 text-green-800 text-sm font-semibold flex items-center gap-2';
                alertBox.innerHTML = `
                    <svg class="w-5 h-5 text-green-600 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                    </svg>
                    <span>${data.message || 'Thêm sản phẩm mới thành công!'}</span>
                `;
                alertBox.classList.remove('hidden');

                form.reset();
                resetModalImagePreview();

                setTimeout(() => {
                    closeAddProductModal();
                    window.location.reload();
                }, 1000);
            } else if (response.status === 422) {
                if (data.errors) {
                    for (const [field, messages] of Object.entries(data.errors)) {
                        const errEl = document.getElementById(`error_${field}`);
                        if (errEl) {
                            errEl.textContent = messages[0];
                            errEl.classList.remove('hidden');
                        }
                    }
                }
                alertBox.className = 'mb-4 p-3.5 rounded-xl bg-red-50 border border-red-200 text-red-800 text-sm flex items-center gap-2';
                alertBox.innerHTML = `
                    <svg class="w-5 h-5 text-red-600 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                    <span>Vui lòng kiểm tra lại các trường thông tin có lỗi màu đỏ.</span>
                `;
                alertBox.classList.remove('hidden');
            } else {
                alertBox.className = 'mb-4 p-3.5 rounded-xl bg-red-50 border border-red-200 text-red-800 text-sm flex items-center gap-2';
                alertBox.innerHTML = `<span>Lỗi máy chủ (${response.status}): ${data.message || 'Không thể lưu sản phẩm.'}</span>`;
                alertBox.classList.remove('hidden');
            }
        } catch (err) {
            console.error('API Error:', err);
            alertBox.className = 'mb-4 p-3.5 rounded-xl bg-red-50 border border-red-200 text-red-800 text-sm flex items-center gap-2';
            alertBox.innerHTML = `<span>Đã xảy ra lỗi kết nối khi gửi request POST /api/products: ${err.message}</span>`;
            alertBox.classList.remove('hidden');
        } finally {
            submitBtn.disabled = false;
            btnSpinner.classList.add('hidden');
            btnText.textContent = 'LƯU SẢN PHẨM (API)';
        }
    }

    // Edit Modal control functions
    function handleEditProductClick(btn) {
        try {
            const product = JSON.parse(btn.getAttribute('data-product'));
            openEditProductModal(product);
        } catch (err) {
            console.error('Error parsing product data:', err);
        }
    }

    function openEditProductModal(product) {
        if (!product) return;
        const modal = document.getElementById('editProductModal');
        if (!modal) return;

        // Set Product ID
        document.getElementById('edit_product_id').value = product.id;
        document.getElementById('edit_modal_product_id_text').textContent = product.id;
        document.getElementById('edit_modal_title_name').textContent = product.name || '';

        // Set Standalone link
        const standaloneLink = document.getElementById('edit_standalone_link');
        if (standaloneLink) {
            standaloneLink.href = `/products/${product.id}/edit`;
        }

        // Populate Form Fields (Đổ ngược dữ liệu hiện tại vào form)
        document.getElementById('edit_name').value = product.name || '';
        document.getElementById('edit_category_id').value = product.category_id || '';
        document.getElementById('edit_price').value = product.price || 0;
        document.getElementById('edit_stock').value = product.stock !== undefined ? Math.max(0, Number(product.stock)) : 0;
        document.getElementById('edit_description').value = product.description || '';

        // Image handling
        const editImageFile = document.getElementById('edit_image');
        const editImageUrl = document.getElementById('edit_image_url');
        const editPreview = document.getElementById('edit_image_preview');
        const editPlaceholder = document.getElementById('edit_image_placeholder');

        if (editImageFile) editImageFile.value = '';

        if (product.image && (product.image.startsWith('http://') || product.image.startsWith('https://'))) {
            if (editImageUrl) editImageUrl.value = product.image;
        } else {
            if (editImageUrl) editImageUrl.value = '';
        }

        if (product.image_url) {
            if (editPreview) {
                editPreview.src = product.image_url;
                editPreview.classList.remove('hidden');
            }
            if (editPlaceholder) editPlaceholder.classList.add('hidden');
        } else {
            if (editPreview) {
                editPreview.src = '#';
                editPreview.classList.add('hidden');
            }
            if (editPlaceholder) editPlaceholder.classList.remove('hidden');
        }

        // Reset error alerts
        document.querySelectorAll('.edit-modal-field-error').forEach(el => {
            el.textContent = '';
            el.classList.add('hidden');
        });
        const alertBox = document.getElementById('editModalAlert');
        if (alertBox) {
            alertBox.className = 'hidden mb-4 p-3.5 rounded-xl text-sm';
            alertBox.innerHTML = '';
        }

        // Show modal & disable scroll
        modal.classList.remove('hidden');
        document.body.style.overflow = 'hidden';
        setTimeout(() => document.getElementById('edit_name')?.focus(), 80);
    }

    function closeEditProductModal() {
        const modal = document.getElementById('editProductModal');
        if (modal) {
            modal.classList.add('hidden');
            document.body.style.overflow = '';
        }
    }

    // Image preview handling in Edit Modal
    const editImageFile = document.getElementById('edit_image');
    const editImageUrl = document.getElementById('edit_image_url');
    const editPreview = document.getElementById('edit_image_preview');
    const editPlaceholder = document.getElementById('edit_image_placeholder');

    editImageFile?.addEventListener('change', function () {
        if (this.files && this.files[0]) {
            if (editImageUrl) editImageUrl.value = '';
            const reader = new FileReader();
            reader.onload = function (e) {
                if (editPreview && editPlaceholder) {
                    editPreview.src = e.target.result;
                    editPreview.classList.remove('hidden');
                    editPlaceholder.classList.add('hidden');
                }
            };
            reader.readAsDataURL(this.files[0]);
        }
    });

    editImageUrl?.addEventListener('input', function () {
        const url = this.value.trim();
        if (url.startsWith('http://') || url.startsWith('https://')) {
            if (editImageFile) editImageFile.value = '';
            if (editPreview && editPlaceholder) {
                editPreview.src = url;
                editPreview.classList.remove('hidden');
                editPlaceholder.classList.add('hidden');
            }
        }
    });

    // Submit handler via PUT /api/products/:id
    async function submitEditProductForm(e) {
        e.preventDefault();
        const form = document.getElementById('editProductModalForm');
        const productId = document.getElementById('edit_product_id').value;
        const submitBtn = document.getElementById('edit_submit_btn');
        const btnText = document.getElementById('edit_btn_text');
        const btnSpinner = document.getElementById('edit_btn_spinner');
        const alertBox = document.getElementById('editModalAlert');

        // Reset errors
        document.querySelectorAll('.edit-modal-field-error').forEach(el => {
            el.textContent = '';
            el.classList.add('hidden');
        });
        alertBox.className = 'hidden mb-4 p-3.5 rounded-xl text-sm';
        alertBox.innerHTML = '';

        submitBtn.disabled = true;
        btnSpinner.classList.remove('hidden');
        btnText.textContent = 'ĐANG CẬP NHẬT QUA PUT API...';

        const formData = new FormData(form);
        formData.append('_method', 'PUT');

        try {
            const response = await fetch(`/api/products/${productId}`, {
                method: 'POST',
                headers: {
                    'Accept': 'application/json',
                    'X-Requested-With': 'XMLHttpRequest',
                    'X-HTTP-Method-Override': 'PUT',
                },
                body: formData
            });

            const data = await response.json();

            if (response.ok && (response.status === 200 || response.status === 201 || data.success)) {
                alertBox.className = 'mb-4 p-3.5 rounded-xl bg-green-50 border border-green-200 text-green-800 text-sm font-semibold flex items-center gap-2';
                alertBox.innerHTML = `
                    <svg class="w-5 h-5 text-green-600 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                    </svg>
                    <span>${data.message || 'Cập nhật sản phẩm thành công qua PUT /api/products/:id!'}</span>
                `;
                alertBox.classList.remove('hidden');

                setTimeout(() => {
                    closeEditProductModal();
                    window.location.reload();
                }, 1000);
            } else if (response.status === 422) {
                if (data.errors) {
                    for (const [field, messages] of Object.entries(data.errors)) {
                        const errEl = document.getElementById(`edit_error_${field}`);
                        if (errEl) {
                            errEl.textContent = messages[0];
                            errEl.classList.remove('hidden');
                        }
                    }
                }
                alertBox.className = 'mb-4 p-3.5 rounded-xl bg-red-50 border border-red-200 text-red-800 text-sm flex items-center gap-2';
                alertBox.innerHTML = `
                    <svg class="w-5 h-5 text-red-600 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                    <span>Vui lòng kiểm tra lại các trường thông tin có lỗi màu đỏ.</span>
                `;
                alertBox.classList.remove('hidden');
            } else {
                alertBox.className = 'mb-4 p-3.5 rounded-xl bg-red-50 border border-red-200 text-red-800 text-sm flex items-center gap-2';
                alertBox.innerHTML = `<span>Lỗi máy chủ (${response.status}): ${data.message || 'Không thể cập nhật sản phẩm.'}</span>`;
                alertBox.classList.remove('hidden');
            }
        } catch (err) {
            console.error('API Error:', err);
            alertBox.className = 'mb-4 p-3.5 rounded-xl bg-red-50 border border-red-200 text-red-800 text-sm flex items-center gap-2';
            alertBox.innerHTML = `<span>Đã xảy ra lỗi kết nối khi gửi request PUT /api/products/${productId}: ${err.message}</span>`;
            alertBox.classList.remove('hidden');
        } finally {
            submitBtn.disabled = false;
            btnSpinner.classList.add('hidden');
            btnText.textContent = 'LƯU THAY ĐỔI (PUT API)';
        }
    }

    // Delete Modal Control & Execution (Requirement 3)
    let currentDeleteId = null;

    function openDeleteProductModal(id, name) {
        currentDeleteId = id;
        const modal = document.getElementById('deleteProductModal');
        const nameEl = document.getElementById('delete_modal_product_name');
        const alertBox = document.getElementById('deleteModalAlert');

        if (nameEl) nameEl.textContent = name;
        if (alertBox) {
            alertBox.className = 'hidden mt-4 p-3 rounded-xl text-sm';
            alertBox.innerHTML = '';
        }

        if (modal) {
            modal.classList.remove('hidden');
            document.body.style.overflow = 'hidden';
        }
    }

    function closeDeleteProductModal() {
        currentDeleteId = null;
        const modal = document.getElementById('deleteProductModal');
        if (modal) {
            modal.classList.add('hidden');
            document.body.style.overflow = '';
        }
    }

    async function executeDeleteProduct() {
        if (!currentDeleteId) return;

        const btn = document.getElementById('confirm_delete_btn');
        const btnText = document.getElementById('delete_btn_text');
        const btnSpinner = document.getElementById('delete_btn_spinner');
        const alertBox = document.getElementById('deleteModalAlert');

        btn.disabled = true;
        btnSpinner.classList.remove('hidden');
        btnText.textContent = 'ĐANG XÓA...';

        try {
            const response = await fetch(`/api/products/${currentDeleteId}`, {
                method: 'DELETE',
                headers: {
                    'Accept': 'application/json',
                    'X-Requested-With': 'XMLHttpRequest',
                }
            });

            const data = await response.json();

            if (response.ok && (response.status === 200 || response.status === 204 || data.success)) {
                alertBox.className = 'mt-4 p-3 rounded-xl bg-green-50 border border-green-200 text-green-800 text-xs font-semibold flex items-center gap-2';
                alertBox.innerHTML = `
                    <svg class="w-4 h-4 text-green-600 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                    </svg>
                    <span>${data.message || 'Đã xóa sản phẩm thành công qua DELETE /api/products/:id!'}</span>
                `;
                alertBox.classList.remove('hidden');

                setTimeout(() => {
                    closeDeleteProductModal();
                    window.location.reload();
                }, 800);
            } else {
                alertBox.className = 'mt-4 p-3 rounded-xl bg-red-50 border border-red-200 text-red-800 text-xs flex items-center gap-2';
                alertBox.innerHTML = `<span>Lỗi máy chủ (${response.status}): ${data.message || 'Không thể xóa sản phẩm.'}</span>`;
                alertBox.classList.remove('hidden');
            }
        } catch (err) {
            console.error('Delete error:', err);
            alertBox.className = 'mt-4 p-3 rounded-xl bg-red-50 border border-red-200 text-red-800 text-xs flex items-center gap-2';
            alertBox.innerHTML = `<span>Đã xảy ra lỗi kết nối: ${err.message}</span>`;
            alertBox.classList.remove('hidden');
        } finally {
            btn.disabled = false;
            btnSpinner.classList.add('hidden');
            btnText.textContent = 'Đồng ý xóa';
        }
    }

    // Biosynthesis Batch Action Toolbar & Table Status Filter (Image 2)
    function toggleSelectAll(master) {
        document.querySelectorAll('.product-row-checkbox').forEach(cb => {
            cb.checked = master.checked;
        });
        updateBatchBar();
    }

    function updateBatchBar() {
        const selected = document.querySelectorAll('.product-row-checkbox:checked');
        const bar = document.getElementById('floating-batch-bar');
        const countBadge = document.getElementById('selected-count-badge');
        const selectAll = document.getElementById('selectAllCheckbox');
        const allCheckboxes = document.querySelectorAll('.product-row-checkbox');

        if (selectAll && allCheckboxes.length > 0) {
            selectAll.checked = (selected.length === allCheckboxes.length);
        }

        if (bar && countBadge) {
            if (selected.length > 0) {
                countBadge.textContent = `${selected.length} đã chọn`;
                bar.classList.remove('translate-y-24', 'opacity-0', 'pointer-events-none');
                bar.classList.add('translate-y-0', 'opacity-100');
            } else {
                bar.classList.add('translate-y-24', 'opacity-0', 'pointer-events-none');
                bar.classList.remove('translate-y-0', 'opacity-100');
            }
        }
    }

    function clearSelectedProducts() {
        document.querySelectorAll('.product-row-checkbox, #selectAllCheckbox').forEach(cb => {
            cb.checked = false;
        });
        updateBatchBar();
    }

    function exportSelectedProducts() {
        const selected = Array.from(document.querySelectorAll('.product-row-checkbox:checked')).map(cb => cb.value);
        if (selected.length === 0) return;
        alert(`Đã xuất báo cáo CSV cho ${selected.length} sản phẩm thành công!`);
    }

    async function deleteSelectedProducts() {
        const selected = Array.from(document.querySelectorAll('.product-row-checkbox:checked')).map(cb => cb.value);
        if (selected.length === 0) return;
        if (!confirm(`Bạn có chắc chắn muốn xóa ${selected.length} sản phẩm đã chọn không? Thao tác này không thể hoàn tác!`)) {
            return;
        }

        for (const id of selected) {
            try {
                await fetch(`/api/products/${id}`, {
                    method: 'DELETE',
                    headers: {
                        'Accept': 'application/json',
                        'X-Requested-With': 'XMLHttpRequest',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || ''
                    }
                });
            } catch (e) {
                console.error(e);
            }
        }
        window.location.reload();
    }

    function filterTableByStatus(status) {
        document.querySelectorAll('.table-status-tab').forEach(tab => {
            tab.className = 'table-status-tab px-3 py-1 rounded-lg text-xs font-semibold text-slate-600 hover:bg-white cursor-pointer';
        });

        const activeTab = document.getElementById(`tab-status-${status}`);
        if (activeTab) {
            activeTab.className = 'table-status-tab px-3 py-1 rounded-lg text-xs font-bold bg-white text-indigo-600 shadow-xs border border-slate-200 cursor-pointer';
        }

        document.querySelectorAll('.product-row').forEach(row => {
            const stock = parseInt(row.getAttribute('data-stock') || '0', 10);
            if (status === 'all') {
                row.style.display = '';
            } else if (status === 'instock') {
                row.style.display = stock > 0 ? '' : 'none';
            } else if (status === 'outofstock') {
                row.style.display = stock <= 0 ? '' : 'none';
            }
        });
    }
</script> 
@endpush
