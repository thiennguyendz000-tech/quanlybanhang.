@php
    $navCategories = request()->is('admin/categories*') ? collect() : \App\Models\Category::withCount('products')->orderBy('name')->get();
    $navCartCount = array_sum(array_column(session('cart', []), 'quantity'));
@endphp

<!-- Top Announcement Promo Bar (Luxury Minimalist Bar) -->
<div class="bg-gradient-to-r from-[#8e0010] via-[#a90014] to-[#8e0010] text-white/95 text-[11px] font-medium py-1.5 px-4 border-b border-white/10">
    <div class="max-w-7xl mx-auto flex items-center justify-between gap-4">
        <div class="flex items-center gap-2.5 truncate">
            <span class="inline-flex items-center gap-1.5 bg-white/15 px-2.5 py-0.5 rounded-full text-[10px] uppercase font-bold tracking-wider text-amber-200 shrink-0">
                <span class="w-1.5 h-1.5 rounded-full bg-amber-300 animate-pulse"></span>
                Hot Deal
            </span>
            <span class="inline-flex items-center gap-3 truncate">
                <span class="inline-flex items-center gap-1">
                    <svg class="w-3.5 h-3.5 text-amber-300 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M13 10V3L4 14h7v7l9-11h-7z"/></svg>
                    <strong class="font-semibold text-white">SIÊU SALE CÔNG NGHỆ</strong> - Giảm đến 50%
                </span>
                <span class="hidden sm:inline-flex items-center gap-1 text-white/85">
                    <span class="text-white/30">|</span>
                    <svg class="w-3.5 h-3.5 text-emerald-300 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
                    Miễn phí vận chuyển đơn từ 500.000đ
                </span>
                <span class="hidden lg:inline-flex items-center gap-1 text-white/85">
                    <span class="text-white/30">|</span>
                    <svg class="w-3.5 h-3.5 text-sky-300 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/></svg>
                    1 Đổi 1 trong 30 ngày
                </span>
            </span>
        </div>
        <div class="hidden md:flex items-center gap-3 text-[11px] text-white/90 shrink-0">
            <span class="inline-flex items-center gap-1">
                <svg class="w-3.5 h-3.5 text-amber-300" fill="none" stroke="currentColor" stroke-width="1.9" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                120 cửa hàng
            </span>
            <span class="text-white/30">|</span>
            <a href="tel:18002097" class="inline-flex items-center gap-1 hover:text-amber-200 font-semibold transition">
                <svg class="w-3.5 h-3.5 text-amber-300" fill="none" stroke="currentColor" stroke-width="1.9" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/></svg>
                1800.2097
            </a>
        </div>
    </div>
</div>

<!-- Main Red Navigation Bar -->
<header class="bg-gradient-to-r from-[#c80016] via-[#d70018] to-[#c80016] text-white sticky top-0 z-40 shadow-md" x-data="{ openCategoryMenu: false, mobileMenu: false }">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex items-center justify-between h-16 gap-2 lg:gap-3">
            <!-- 1. Logo Cửa Hàng -->
            <div class="shrink-0 flex items-center">
                <a href="{{ route('products.index') }}" class="flex items-center gap-2.5 py-1 group">
                    <img src="{{ asset('images/logo-icon.png') }}" alt="LYThin Store Logo" class="h-9 w-9 object-contain bg-white rounded-xl p-1 shadow-sm group-hover:scale-105 transition-transform" onerror="this.onerror=null; this.src='https://img.icons8.com/color/96/apple-logo.png';">
                    <div class="hidden sm:block leading-tight">
                        <img src="{{ asset('images/logo.png') }}" alt="LYThin Store" class="h-[22px] w-auto brightness-0 invert" onerror="this.style.display='none'; this.nextElementSibling.style.display='block';">
                        <span class="font-extrabold text-base tracking-tight uppercase text-white leading-none hidden">LYThin<span class="text-amber-300">Store</span></span>
                        <span class="block text-[9px] uppercase tracking-[0.14em] text-white/80 font-medium mt-0.5">Next-Gen Apple Center</span>
                    </div>
                </a>
            </div>

            <!-- 2. Nút Danh mục sản phẩm (Dropdown) -->
            <div class="relative hidden md:block shrink-0">
                <button @click="openCategoryMenu = !openCategoryMenu" 
                        class="inline-flex items-center gap-1.5 px-3 py-2 bg-white/15 hover:bg-white/25 text-white rounded-xl text-xs font-semibold transition backdrop-blur-xs cursor-pointer border border-white/15 whitespace-nowrap">
                    <svg class="w-4 h-4 opacity-90" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16"/>
                    </svg>
                    <span>Danh mục</span>
                    <svg class="w-3.5 h-3.5 opacity-75" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"/>
                    </svg>
                </button>

                <!-- Dropdown Menu Danh mục -->
                <div x-show="openCategoryMenu" 
                     @click.away="openCategoryMenu = false" 
                     x-transition:enter="transition ease-out duration-150"
                     x-transition:enter-start="opacity-0 transform -translate-y-2 scale-95"
                     x-transition:enter-end="opacity-100 transform translate-y-0 scale-100"
                     class="absolute top-full left-0 mt-2 w-64 bg-white text-slate-800 rounded-2xl shadow-2xl border border-slate-200 overflow-hidden z-50 p-2">
                    <div class="text-[11px] font-bold text-slate-400 uppercase tracking-wider px-3 py-1.5">Danh mục nổi bật</div>
                    @forelse($navCategories as $c)
                        <a href="{{ route('products.index', ['category_id' => $c->id]) }}" 
                           @click="openCategoryMenu = false"
                           class="flex items-center justify-between px-3 py-2 rounded-xl text-xs font-semibold text-slate-700 hover:bg-red-50 hover:text-[#d70018] transition">
                            <span class="flex items-center gap-2">
                                <span class="w-1.5 h-1.5 rounded-full bg-[#d70018]"></span>
                                {{ $c->name }}
                            </span>
                            <span class="text-[10px] text-slate-400 font-normal">({{ $c->products_count }})</span>
                        </a>
                    @empty
                        <div class="p-3 text-xs text-slate-400 text-center">Chưa có danh mục</div>
                    @endforelse
                    <div class="border-t border-slate-100 mt-1 pt-1">
                        <a href="{{ route('user.categories') }}" class="block text-center text-xs font-bold text-[#d70018] hover:underline py-1.5">
                            Xem tất cả danh mục &rarr;
                        </a>
                    </div>
                </div>
            </div>

            <!-- 3. Nút Xem toàn bộ sản phẩm -->
            <div class="hidden lg:block shrink-0">
                <a href="{{ route('products.index') }}"
                   class="inline-flex items-center gap-1.5 px-3 py-2 bg-white/15 hover:bg-white/25 text-white rounded-xl text-xs font-semibold transition backdrop-blur-xs border border-white/15 whitespace-nowrap"
                   title="Xem toàn bộ sản phẩm">
                    <svg class="w-4 h-4 text-amber-300 shrink-0" fill="none" stroke="currentColor" stroke-width="1.9" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z"/>
                    </svg>
                    <span>Xem toàn bộ sản phẩm</span>
                </a>
            </div>

            <!-- 4. Thanh Tìm Kiếm Lớn với Live Suggestions Autocomplete -->
            <div class="relative flex-1 min-w-[160px] max-w-lg mx-1" 
                 x-data="{ 
                     searchQuery: '{{ request('search') }}', 
                     showSuggest: false, 
                     results: [], 
                     loading: false,
                     async fetchSuggest() {
                         if (this.searchQuery.trim().length < 2) {
                             this.results = [];
                             this.showSuggest = false;
                             return;
                         }
                         this.loading = true;
                         try {
                             const res = await fetch('/api/products?search=' + encodeURIComponent(this.searchQuery.trim()));
                             if (res.ok) {
                                 const data = await res.json();
                                 this.results = (data.data || data || []).slice(0, 5);
                                 this.showSuggest = true;
                             }
                         } catch(e) {
                             console.error('Error fetching suggestions:', e);
                         } finally {
                             this.loading = false;
                         }
                     }
                 }"
                 @click.away="showSuggest = false">
                <form action="{{ route('products.index') }}" method="GET" class="w-full">
                    <div class="relative w-full">
                        <input type="text" 
                               name="search" 
                               x-model="searchQuery"
                               @input.debounce.300ms="fetchSuggest()"
                               @focus="if(searchQuery.trim().length >= 2) showSuggest = true"
                               placeholder="Tìm iPhone, Laptop, Phụ kiện..." 
                               class="w-full pl-9 pr-14 py-2 rounded-xl bg-white text-slate-900 placeholder:text-slate-400 text-xs sm:text-[13px] font-medium border-0 focus:ring-2 focus:ring-amber-300 focus:outline-none shadow-sm">
                        <span class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-slate-400">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                            </svg>
                        </span>
                        <button type="submit" class="absolute inset-y-1 right-1 px-2.5 bg-[#d70018] hover:bg-red-800 text-white rounded-lg text-[11px] font-bold transition flex items-center justify-center cursor-pointer">
                            <svg class="w-3.5 h-3.5 sm:hidden" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                            </svg>
                            <span class="hidden sm:inline">Tìm</span>
                        </button>
                    </div>
                </form>

                <!-- Search Live Suggestions Dropdown -->
                <div x-show="showSuggest && results.length > 0" 
                     x-transition:enter="transition ease-out duration-150"
                     x-transition:enter-start="opacity-0 translate-y-2"
                     x-transition:enter-end="opacity-100 translate-y-0"
                     class="absolute top-full left-0 right-0 mt-1.5 bg-white rounded-2xl shadow-2xl border border-slate-200 overflow-hidden z-50 p-2 text-slate-800"
                     style="display: none;">
                    <div class="px-3 py-1.5 text-[11px] font-bold text-slate-400 uppercase tracking-wider flex items-center justify-between border-b border-slate-100">
                        <span>Gợi ý sản phẩm nhanh</span>
                        <span x-show="loading" class="text-xs text-[#d70018] animate-spin">⟳</span>
                    </div>
                    <div class="divide-y divide-slate-100 max-h-72 overflow-y-auto">
                        <template x-for="item in results" :key="item.id">
                            <a :href="'/products/' + item.id" class="flex items-center gap-3 p-2 rounded-xl hover:bg-red-50 transition group">
                                <img :src="item.image_url || 'https://images.unsplash.com/photo-1526170375885-4d8ecf77b99f?w=100&auto=format&fit=crop&q=80'" 
                                     :alt="item.name" 
                                     class="w-10 h-10 object-cover rounded-lg border border-slate-200 shrink-0">
                                <div class="flex-1 min-w-0">
                                    <div class="text-xs font-bold text-slate-900 group-hover:text-[#d70018] truncate" x-text="item.name"></div>
                                    <div class="text-[11px] text-slate-400 truncate" x-text="item.category ? item.category.name : 'Chính hãng Apple'"></div>
                                </div>
                                <div class="text-right shrink-0">
                                    <div class="text-xs font-bold text-[#d70018]" x-text="new Intl.NumberFormat('vi-VN').format(item.price) + ' ₫'"></div>
                                    <div class="text-[10px] font-semibold" :class="item.stock > 0 ? 'text-emerald-600' : 'text-red-600'" x-text="item.stock > 0 ? 'Còn hàng' : 'Sản phẩm hết hàng'"></div>
                                </div>
                            </a>
                        </template>
                    </div>
                    <div class="border-t border-slate-100 mt-1 pt-1.5 px-2">
                        <a :href="'/products?search=' + encodeURIComponent(searchQuery)" class="block text-center text-xs font-bold text-[#d70018] hover:underline py-1">
                            Xem tất cả kết quả tìm kiếm &rarr;
                        </a>
                    </div>
                </div>
            </div>

            <!-- 5. Nhóm Action Icons Bên Phải -->
            <div class="flex items-center gap-1.5 shrink-0">
                <!-- Tra cứu đơn hàng -->
                <a href="{{ auth()->check() ? route('user.orders') : route('login') }}" 
                   class="hidden xl:inline-flex items-center gap-1.5 px-2.5 py-2 rounded-xl bg-white/10 hover:bg-white/20 text-white text-xs font-semibold transition border border-white/15 whitespace-nowrap"
                   title="Tra cứu tình trạng đơn hàng">
                    <svg class="w-4 h-4 text-white/90" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>
                    </svg>
                    <span>Đơn hàng</span>
                </a>

                <!-- So sánh sản phẩm -->
                <a href="{{ route('compare.index') }}" 
                   class="hidden xl:inline-flex items-center gap-1.5 px-2.5 py-2 rounded-xl bg-white/10 hover:bg-white/20 text-white text-xs font-semibold transition border border-white/15 whitespace-nowrap"
                   title="So sánh thông số kỹ thuật sản phẩm">
                    <svg class="w-4 h-4 text-white/90" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/>
                    </svg>
                    <span>So sánh</span>
                </a>

                <!-- Trợ lý AI (Gemini Chatbot) -->
                <a href="{{ route('chatbot') }}" 
                   class="hidden sm:inline-flex items-center gap-1.5 px-2.5 py-2 rounded-xl bg-white/10 hover:bg-white/20 text-white text-xs font-semibold transition border border-white/15 whitespace-nowrap"
                   title="Trợ lý ảo AI - Tư vấn sản phẩm 24/7">
                    <svg class="w-4 h-4 text-amber-300" fill="none" stroke="currentColor" stroke-width="1.9" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M5 3v4M3 5h4M6 17v4m-2-2h4m5-16l2.286 6.857L21 12l-5.714 2.143L13 21l-2.286-6.857L5 12l5.714-2.143L13 3z"/>
                    </svg>
                    <span>Trợ lý AI</span>
                </a>

                <!-- Nút Giỏ Hàng Nổi Bật -->
                <a href="{{ route('cart.index') }}" 
                   class="relative inline-flex items-center gap-1.5 px-3 py-2 bg-white text-[#d70018] hover:bg-amber-50 rounded-xl text-xs font-bold transition shadow-sm border border-white whitespace-nowrap group"
                   title="Xem giỏ hàng của bạn">
                    <div class="relative">
                        <svg class="w-4 h-4 text-[#d70018] group-hover:scale-110 transition-transform" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"/>
                        </svg>
                        <span data-cart-badge class="absolute -top-2 -right-2 bg-amber-400 text-slate-950 text-[10px] font-bold rounded-full h-4 min-w-[16px] px-1 flex items-center justify-center shadow-xs {{ $navCartCount > 0 ? '' : 'hidden' }}">
                            {{ $navCartCount > 99 ? '99+' : $navCartCount }}
                        </span>
                    </div>
                    <span class="hidden sm:inline font-bold">Giỏ hàng</span>
                </a>

                <!-- Tài Khoản (Đăng nhập / Đăng ký hoặc Dropdown) -->
                @auth
                    <x-dropdown align="right" width="48">
                        <x-slot name="trigger">
                            <button class="inline-flex items-center gap-1.5 px-2.5 py-1.5 bg-white/15 hover:bg-white/25 text-white rounded-xl text-xs font-semibold transition border border-white/15 cursor-pointer whitespace-nowrap">
                                <div class="w-6 h-6 rounded-lg bg-white text-[#d70018] font-bold flex items-center justify-center text-xs shadow-2xs">
                                    {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
                                </div>
                                <span class="hidden md:inline font-semibold truncate max-w-[90px]">{{ Auth::user()->name }}</span>
                                <svg class="w-3.5 h-3.5 opacity-80" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"/>
                                </svg>
                            </button>
                        </x-slot>

                        <x-slot name="content">
                            <div class="px-4 py-2 border-b border-slate-100 bg-slate-50 text-xs">
                                <span class="block font-bold text-slate-800">{{ Auth::user()->name }}</span>
                                <span class="text-[10px] px-2 py-0.5 rounded-full font-bold uppercase inline-block mt-0.5 
                                    {{ Auth::user()->role === 'admin' ? 'bg-red-100 text-red-700' : (Auth::user()->role === 'staff' ? 'bg-emerald-100 text-emerald-700' : 'bg-blue-100 text-blue-700') }}">
                                    {{ Auth::user()->role === 'admin' ? 'Quản trị viên (Admin)' : (Auth::user()->role === 'staff' ? 'Nhân viên (Staff)' : 'Thành viên (Khách hàng)') }}
                                </span>
                            </div>

                            @if(Auth::user()->role === 'admin')
                                <x-dropdown-link :href="route('dashboard')">
                                    Bảng Quản Trị Hệ Thống
                                </x-dropdown-link>
                                <x-dropdown-link :href="route('staff.dashboard')">
                                    Cổng làm việc Nhân viên
                                </x-dropdown-link>
                                <x-dropdown-link :href="route('admin.products.index')">
                                    Quản lý Sản phẩm
                                </x-dropdown-link>
                                <x-dropdown-link :href="route('admin.product-importer.index')">
                                    Nhập SP từ thư mục ảnh
                                </x-dropdown-link>
                                <x-dropdown-link :href="route('admin.services.index')">
                                    Quản lý Dịch vụ & Ưu đãi
                                </x-dropdown-link>
                                <x-dropdown-link :href="route('orders.index')">
                                    Quản lý Đơn hàng
                                </x-dropdown-link>
                                <x-dropdown-link :href="route('compare.index')">
                                    So sánh sản phẩm
                                </x-dropdown-link>
                            @elseif(Auth::user()->role === 'staff')
                                <x-dropdown-link :href="route('staff.dashboard')">
                                    Cổng làm việc Nhân viên
                                </x-dropdown-link>
                                <x-dropdown-link :href="route('staff.dashboard', ['tab' => 'orders'])">
                                    Xử lý Đơn hàng
                                </x-dropdown-link>
                                <x-dropdown-link :href="route('staff.dashboard', ['tab' => 'inventory'])">
                                    Kiểm kho & Nhập hàng
                                </x-dropdown-link>
                                <x-dropdown-link :href="route('staff.dashboard', ['tab' => 'services'])">
                                    Dịch vụ Khách hàng
                                </x-dropdown-link>
                                <x-dropdown-link :href="route('staff.dashboard', ['tab' => 'pos'])">
                                    Tạo đơn tại quầy (POS)
                                </x-dropdown-link>
                            @else
                                <x-dropdown-link :href="route('user.orders')">
                                    Đơn hàng của tôi
                                </x-dropdown-link>
                                <x-dropdown-link :href="route('trade-in.index')">
                                    Thu cũ Đổi mới (Trợ giá 5M)
                                </x-dropdown-link>
                                <x-dropdown-link :href="route('s-student.index')">
                                    Ưu đãi S-Student (-10%)
                                </x-dropdown-link>
                                <x-dropdown-link :href="route('installment.index')">
                                    Trả góp 0% Ngân hàng
                                </x-dropdown-link>
                                <x-dropdown-link :href="route('compare.index')">
                                    So sánh sản phẩm
                                </x-dropdown-link>
                            @endif

                            <x-dropdown-link :href="route('profile.edit')">
                                Hồ sơ cá nhân
                            </x-dropdown-link>

                            <!-- Authentication -->
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <x-dropdown-link :href="route('logout')"
                                        onclick="event.preventDefault(); this.closest('form').submit();"
                                        class="text-red-600 font-semibold">
                                    Đăng xuất
                                </x-dropdown-link>
                            </form>
                        </x-slot>
                    </x-dropdown>
                @else
                    <div class="flex items-center gap-1 text-xs">
                        <a href="{{ route('login') }}" class="px-2.5 py-1.5 rounded-xl bg-red-700/80 hover:bg-red-800 text-white font-semibold transition border border-red-500/30">
                            Đăng nhập
                        </a>
                        @if (Route::has('register'))
                            <a href="{{ route('register') }}" class="hidden sm:inline-block px-2.5 py-1.5 rounded-xl bg-white/20 hover:bg-white/30 text-white font-semibold transition">
                                Đăng ký
                            </a>
                        @endif
                    </div>
                @endauth

                <!-- Hamburger Button (Mobile) -->
                <button @click="mobileMenu = !mobileMenu" class="md:hidden p-2 rounded-xl text-white hover:bg-red-800 focus:outline-none">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path :class="{'hidden': mobileMenu, 'inline-flex': !mobileMenu }" class="inline-flex" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                        <path :class="{'hidden': !mobileMenu, 'inline-flex': mobileMenu }" class="hidden" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>
        </div>
    </div>



    <!-- Mobile Drawer Menu -->
    <div x-show="mobileMenu" class="md:hidden bg-white text-slate-800 border-b border-slate-200 shadow-xl px-4 py-3 space-y-2">
        <div class="pb-2 border-b border-slate-100">
            <span class="text-xs font-bold text-slate-400 uppercase tracking-wider">Danh mục</span>
            <div class="grid grid-cols-2 gap-2 mt-2">
                @foreach($navCategories->take(6) as $cat)
                    <a href="{{ route('products.index', ['category_id' => $cat->id]) }}" class="px-2.5 py-1.5 rounded-lg bg-slate-50 hover:bg-red-50 text-xs font-semibold text-slate-700 hover:text-[#d70018]">
                        {{ $cat->name }}
                    </a>
                @endforeach
            </div>
        </div>
        <div class="pt-1 space-y-1">
            <x-responsive-nav-link :href="route('products.index')" :active="request()->routeIs('products.index')">
                Trang chủ
            </x-responsive-nav-link>
            <x-responsive-nav-link :href="route('products.index')" :active="request()->routeIs('products.*') || request()->routeIs('admin.products.*')">
                Sản phẩm
            </x-responsive-nav-link>
            @if(auth()->check() && auth()->user()->role === 'admin')
                <x-responsive-nav-link :href="route('categories.index')" :active="request()->routeIs('categories.*') || request()->routeIs('admin.categories.*')">
                    Danh mục
                </x-responsive-nav-link>
                <x-responsive-nav-link :href="route('orders.index')" :active="request()->routeIs('orders.*') || request()->routeIs('admin.orders.*')">
                    Đơn hàng
                </x-responsive-nav-link>
                <x-responsive-nav-link :href="route('customers.index')" :active="request()->routeIs('customers.*') || request()->routeIs('admin.customers.*')">
                    Khách hàng
                </x-responsive-nav-link>
                <x-responsive-nav-link :href="route('statistics.index')" :active="request()->routeIs('statistics.*') || request()->routeIs('admin.statistics.*')">
                    Thống kê
                </x-responsive-nav-link>
                <x-responsive-nav-link :href="route('admin.product-importer.index')" :active="request()->routeIs('admin.product-importer.*')">
                    Nhập SP từ ảnh
                </x-responsive-nav-link>
                <x-responsive-nav-link :href="route('staff.dashboard')" :active="request()->routeIs('staff.*')">
                    Cổng Nhân viên
                </x-responsive-nav-link>
            @elseif(auth()->check() && auth()->user()->role === 'staff')
                <x-responsive-nav-link :href="route('staff.dashboard')" :active="request()->routeIs('staff.*')">
                    Cổng Nhân viên
                </x-responsive-nav-link>
                <x-responsive-nav-link :href="route('staff.dashboard', ['tab' => 'orders'])">
                    Xử lý Đơn hàng
                </x-responsive-nav-link>
                <x-responsive-nav-link :href="route('staff.dashboard', ['tab' => 'inventory'])">
                    Kiểm kho & Nhập hàng
                </x-responsive-nav-link>
                <x-responsive-nav-link :href="route('staff.dashboard', ['tab' => 'pos'])">
                    Tạo đơn tại quầy (POS)
                </x-responsive-nav-link>
            @else
                <x-responsive-nav-link :href="route('user.categories')" :active="request()->routeIs('user.categories*')">
                    Danh mục
                </x-responsive-nav-link>
                <x-responsive-nav-link :href="route('user.orders')" :active="request()->routeIs('user.orders*')">
                    Đơn hàng
                </x-responsive-nav-link>
            @endif
            <x-responsive-nav-link :href="route('cart.index')" :active="request()->routeIs('cart.*')">
                Giỏ hàng {{ ($navCartCount ?? 0) > 0 ? "($navCartCount)" : '' }}
            </x-responsive-nav-link>
            <x-responsive-nav-link :href="route('compare.index')" :active="request()->routeIs('compare.*')">
                So sánh
            </x-responsive-nav-link>
            <x-responsive-nav-link :href="route('trade-in.index')" :active="request()->routeIs('trade-in.*')">
                Thu cũ Đổi mới
            </x-responsive-nav-link>
            <x-responsive-nav-link :href="route('s-student.index')" :active="request()->routeIs('s-student.*')">
                S-Student (-10%)
            </x-responsive-nav-link>
            <x-responsive-nav-link :href="route('installment.index')" :active="request()->routeIs('installment.*')">
                Trả góp 0%
            </x-responsive-nav-link>
            <x-responsive-nav-link :href="route('chatbot')" :active="request()->routeIs('chatbot*')">
                Trợ lý AI
            </x-responsive-nav-link>
        </div>
    </div>
</header>
