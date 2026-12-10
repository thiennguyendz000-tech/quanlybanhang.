<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-2">
            <div>
                <!-- Breadcrumb -->
                <p class="text-xs text-slate-500 mb-1">Trang chủ / <span class="text-slate-800 font-medium">Bảng điều khiển</span></p>
                <!-- Title -->
                <h1 class="text-2xl font-bold text-slate-900">Trang chủ Quản trị</h1>
                <!-- Subtitle -->
                <p class="text-sm text-slate-500 mt-1">Tổng quan hoạt động kinh doanh, thống kê nhanh và các đơn vị bán hàng</p>
            </div>
            @if(auth()->check() && auth()->user()->role === 'admin')
            <!-- Quick Actions on Header (Admin) -->
            <div class="flex items-center gap-3">
                <a href="{{ route('admin.product-importer.index') }}" class="inline-flex items-center gap-1.5 px-4 py-2 bg-red-50 border border-red-200 hover:bg-red-100 text-[#d70018] rounded-xl text-sm font-semibold shadow-xs transition" title="Tự động nhận diện và nhập sản phẩm từ thư mục ảnh">
                    <svg class="w-4 h-4 text-[#d70018]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                    </svg>
                    Nhập từ ảnh
                </a>
                <a href="{{ route('products.index') }}" class="inline-flex items-center gap-1.5 px-4 py-2 bg-white border border-slate-200/80 hover:bg-slate-50 text-slate-700 rounded-xl text-sm font-semibold shadow-xs transition">
                    <svg class="w-4 h-4 text-slate-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"/>
                    </svg>
                    Xem Cửa Hàng
                </a>
                <a href="{{ route('compare.index') }}" class="inline-flex items-center gap-1.5 px-4 py-2 bg-white border border-slate-200/80 hover:bg-slate-50 text-slate-700 rounded-xl text-sm font-semibold shadow-xs transition">
                    <svg class="w-4 h-4 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/>
                    </svg>
                    So sánh thiết bị
                </a>
                <a href="{{ route('admin.services.index') }}" class="inline-flex items-center gap-1.5 px-4 py-2 bg-white border border-slate-200/80 hover:bg-slate-50 text-slate-700 rounded-xl text-sm font-semibold shadow-xs transition">
                    <svg class="w-4 h-4 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                    Dịch vụ & Ưu đãi
                </a>
                <a href="{{ route('staff.dashboard') }}" class="inline-flex items-center gap-1.5 px-4 py-2 bg-emerald-50 border border-emerald-200 hover:bg-emerald-100 text-emerald-700 rounded-xl text-sm font-semibold shadow-xs transition">
                    <svg class="w-4 h-4 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/>
                    </svg>
                    Cổng Nhân viên
                </a>
                <a href="{{ route('orders.index') }}" class="inline-flex items-center gap-1.5 px-4 py-2 bg-indigo-600 hover:bg-indigo-700 text-white rounded-xl text-sm font-semibold shadow-sm transition">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>
                    </svg>
                    Quản lý Đơn hàng
                </a>
            </div>
            @else
            <!-- Quick Actions on Header (User) -->
            <div class="flex items-center gap-2 sm:gap-3">
                @php
                    $dashHeaderCartCount = array_sum(array_column(session('cart', []), 'quantity'));
                @endphp
                <a href="{{ route('cart.index') }}" class="inline-flex items-center gap-1.5 px-3.5 py-2 bg-white border border-slate-200/80 hover:bg-slate-50 text-slate-700 rounded-xl text-sm font-semibold shadow-xs transition">
                    <svg class="w-4 h-4 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"/>
                    </svg>
                    <span>Giỏ hàng</span>
                    @if($dashHeaderCartCount > 0)
                        <span class="px-1.5 py-0.2 text-[10px] font-bold bg-indigo-600 text-white rounded-full">{{ $dashHeaderCartCount }}</span>
                    @endif
                </a>
                <a href="{{ route('user.categories') }}" class="inline-flex items-center gap-1.5 px-3.5 py-2 bg-white border border-slate-200/80 hover:bg-slate-50 text-slate-700 rounded-xl text-sm font-semibold shadow-xs transition">
                    <svg class="w-4 h-4 text-amber-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 10h16M4 14h16M4 18h16"/>
                    </svg>
                    Danh mục
                </a>
                <a href="{{ route('user.orders') }}" class="inline-flex items-center gap-1.5 px-3.5 py-2 bg-indigo-600 hover:bg-indigo-700 text-white rounded-xl text-sm font-semibold shadow-sm transition">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"/>
                    </svg>
                    Đơn hàng của tôi
                </a>
            </div>
            @endif
        </div>
    </x-slot>

    <div class="py-6 bg-slate-50 min-h-screen">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
            <!-- Modern Hero Welcome Banner -->
            <div class="relative overflow-hidden rounded-2xl bg-gradient-to-r from-slate-900 via-slate-800 to-indigo-950 p-6 sm:p-8 text-white shadow-md border border-slate-800">
                <div class="absolute -right-10 -bottom-10 w-64 h-64 bg-cyan-500/10 rounded-full blur-3xl pointer-events-none"></div>
                <div class="absolute right-40 -top-10 w-48 h-48 bg-indigo-500/15 rounded-full blur-2xl pointer-events-none"></div>

                <div class="relative z-10 flex flex-col lg:flex-row lg:items-center lg:justify-between gap-6">
                    <div class="space-y-2 max-w-2xl">
                        <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-white/10 backdrop-blur-md border border-white/15 text-xs font-semibold text-cyan-300">
                            <span class="w-2 h-2 rounded-full bg-cyan-400 animate-pulse"></span>
                            Hệ thống bán hàng LYThin Store trực tuyến
                        </div>
                        <h2 class="text-2xl sm:text-3xl font-extrabold tracking-tight text-white">
                            Xin chào, {{ Auth::user()->name }}!
                        </h2>
                        <p class="text-sm text-slate-300 leading-relaxed">
                            Chào mừng bạn quay trở lại với hệ thống quản lý bán hàng <strong>LYThin Store - Next-Gen Apple Center</strong>.
                        </p>
                    </div>

                    <div class="flex flex-wrap items-center gap-3">
                        <div class="bg-white/10 backdrop-blur-md border border-white/15 rounded-xl px-4 py-2.5 text-center">
                            <span class="block text-xs uppercase tracking-wider text-slate-400 font-medium">Vai trò</span>
                            <span class="text-sm font-bold text-white">
                                {{ Auth::user()->role === 'admin' ? 'Quản trị viên (Admin)' : 'Khách hàng' }}
                            </span>
                        </div>
                        <div class="bg-white/10 backdrop-blur-md border border-white/15 rounded-xl px-4 py-2.5 text-center">
                            <span class="block text-xs uppercase tracking-wider text-slate-400 font-medium">Thời gian</span>
                            <span class="text-sm font-bold text-cyan-300">{{ now()->format('d/m/Y') }}</span>
                        </div>
                    </div>
                </div>
            </div>

            @if(auth()->check() && auth()->user()->role === 'admin')
            @php
                $todayStart = now()->startOfDay();
                $monthStart = now()->startOfMonth();
                $yearStart = now()->startOfYear();

                $totalProducts = $totalProducts ?? \App\Models\Product::count();
                $totalInventoryStock = $totalInventoryStock ?? (int) \App\Models\Product::sum('stock');
                $inStockProducts = $inStockProducts ?? \App\Models\Product::where('stock', '>', 0)->count();
                $lowStockProducts = \App\Models\Product::where('stock', '>', 0)->where('stock', '<=', 5)->count();
                $outOfStockProducts = \App\Models\Product::where('stock', '<=', 0)->count();

                $totalOrders = $totalOrders ?? \App\Models\Order::count();
                $pendingOrders = $pendingOrders ?? \App\Models\Order::where('status', 'pending')->count();
                $completedOrders = \App\Models\Order::where('status', 'completed')->count();

                $revenueToday = \App\Models\Order::where('status', 'completed')->where('created_at', '>=', $todayStart)->sum('total_amount');
                $revenueMonth = \App\Models\Order::where('status', 'completed')->where('created_at', '>=', $monthStart)->sum('total_amount');
                $revenueYear = \App\Models\Order::where('status', 'completed')->where('created_at', '>=', $yearStart)->sum('total_amount');
                $totalRevenue = $totalRevenue ?? \App\Models\Order::where('status', 'completed')->sum('total_amount');

                $totalCustomers = $totalCustomers ?? \App\Models\User::where('role', 'user')->count();
                $totalAdmins = \App\Models\User::where('role', 'admin')->count();

                $recentOrders = $recentOrders ?? \App\Models\Order::latest()->take(5)->get();
                $recentProducts = $recentProducts ?? \App\Models\Product::with('category')->latest()->take(5)->get();
            @endphp

            <!-- ======================================================== -->
            <!-- NEXADASH TOP BAR (Image 1 Ref: Search, Avatars, Period, Filter, Export) -->
            <!-- ======================================================== -->
            <div class="bg-white rounded-2xl border border-slate-200/80 p-4 shadow-sm flex flex-col md:flex-row items-center justify-between gap-4">
                <div class="relative w-full md:w-80">
                    <span class="absolute inset-y-0 left-0 flex items-center pl-3 pointer-events-none text-slate-400">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                        </svg>
                    </span>
                    <input type="text" placeholder="Tìm kiếm nhanh đơn hàng, sản phẩm..." class="w-full pl-9 pr-4 py-2 border border-slate-200 rounded-xl text-xs bg-slate-50 focus:bg-white focus:outline-none focus:border-indigo-500 transition">
                </div>

                <div class="flex items-center gap-3 w-full md:w-auto justify-between md:justify-end flex-wrap">
                    <!-- Team Avatar Stack with + -->
                    <div class="flex items-center -space-x-2">
                        <img class="w-8 h-8 rounded-full border-2 border-white object-cover shadow-xs" src="https://images.unsplash.com/photo-1534528741775-53994a69daeb?w=100&auto=format&fit=crop&q=80" alt="Admin 1">
                        <img class="w-8 h-8 rounded-full border-2 border-white object-cover shadow-xs" src="https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?w=100&auto=format&fit=crop&q=80" alt="Admin 2">
                        <img class="w-8 h-8 rounded-full border-2 border-white object-cover shadow-xs" src="https://images.unsplash.com/photo-1494790108377-be9c29b29330?w=100&auto=format&fit=crop&q=80" alt="Admin 3">
                        <span class="w-8 h-8 rounded-full border-2 border-white bg-slate-900 text-white flex items-center justify-center text-xs font-bold shadow-xs">+</span>
                    </div>

                    <!-- Period Selector -->
                    <div class="relative">
                        <select class="px-3 py-2 bg-white border border-slate-200 rounded-xl text-xs font-semibold text-slate-700 shadow-xs focus:outline-none focus:border-indigo-500 cursor-pointer">
                            <option>Tháng này ({{ now()->format('m/Y') }})</option>
                            <option>Hôm nay ({{ now()->format('d/m/Y') }})</option>
                            <option>Năm nay ({{ now()->format('Y') }})</option>
                            <option>Toàn thời gian</option>
                        </select>
                    </div>

                    <!-- Filter By Button -->
                    <button type="button" class="inline-flex items-center gap-1.5 px-3 py-2 border border-slate-200 rounded-xl text-xs font-semibold text-slate-700 hover:bg-slate-50 shadow-xs transition">
                        <svg class="w-3.5 h-3.5 text-slate-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2.586a1 1 0 01-.293.707l-6.414 6.414a1 1 0 00-.293.707V17l-4 4v-6.586a1 1 0 00-.293-.707L3.293 7.293A1 1 0 013 6.586V4z"/>
                        </svg>
                        Lọc báo cáo
                    </button>

                    <!-- Notification Bell -->
                    <div class="relative p-2 rounded-xl border border-slate-200 text-slate-600 hover:bg-slate-50 cursor-pointer">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/>
                        </svg>
                        <span class="absolute top-1.5 right-1.5 w-2 h-2 rounded-full bg-red-600 animate-ping"></span>
                        <span class="absolute top-1.5 right-1.5 w-2 h-2 rounded-full bg-red-600"></span>
                    </div>

                    <!-- Export Button -->
                    <a href="{{ route('statistics.index') }}" class="inline-flex items-center gap-1.5 px-3.5 py-2 bg-slate-900 hover:bg-slate-800 text-white rounded-xl text-xs font-bold shadow-xs transition">
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/>
                        </svg>
                        Xuất file (Export)
                    </a>
                </div>
            </div>

            <!-- ======================================================== -->
            <!-- 4 THẺ THỐNG KÊ CHÍNH (KPI Cards - Matches Nexadash & Test Specification) -->
            <!-- ======================================================== -->
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">
                <!-- 1. Sản phẩm đang bán & Tồn kho -->
                <div class="bg-white p-5 rounded-xl border border-slate-200/80 shadow-sm flex justify-between items-start hover:shadow-md hover:-translate-y-0.5 transition-all duration-200">
                    <div>
                        <div class="flex items-center gap-2">
                            <p class="text-xs font-semibold uppercase tracking-wider text-slate-500" style="color: #475569;">SẢN PHẨM ĐANG BÁN</p>
                            <span class="text-[10px] font-bold text-emerald-600 bg-emerald-50 px-1.5 py-0.5 rounded">+4.2%</span>
                        </div>
                        <h3 class="text-2xl font-bold text-slate-900 mt-2" style="color: #0F172A;">
                            {{ number_format($totalProducts) }} <span class="text-xs font-normal text-slate-500" style="color: #475569;">sản phẩm</span>
                        </h3>
                        <p class="text-xs text-emerald-600 mt-1 font-medium flex items-center gap-1">
                            <span class="inline-block w-2 h-2 rounded-full bg-emerald-500"></span>
                            {{ number_format($totalInventoryStock) }} đơn vị trong kho ({{ number_format($inStockProducts) }} còn hàng)
                        </p>
                    </div>
                    <div class="p-2.5 bg-indigo-50 text-indigo-600 rounded-lg">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/>
                        </svg>
                    </div>
                </div>

                <!-- 2. Tổng đơn hàng -->
                <div class="bg-white p-5 rounded-xl border border-slate-200/80 shadow-sm flex justify-between items-start hover:shadow-md hover:-translate-y-0.5 transition-all duration-200">
                    <div>
                        <div class="flex items-center gap-2">
                            <p class="text-xs font-semibold uppercase tracking-wider text-slate-500" style="color: #475569;">TỔNG ĐƠN HÀNG</p>
                            <span class="text-[10px] font-bold text-emerald-600 bg-emerald-50 px-1.5 py-0.5 rounded">+1.8%</span>
                        </div>
                        <h3 class="text-2xl font-bold text-slate-900 mt-2" style="color: #0F172A;">
                            {{ number_format($totalOrders) }} <span class="text-xs font-normal text-slate-500" style="color: #475569;">đơn</span>
                        </h3>
                        @if($pendingOrders > 0)
                            <p class="text-xs text-amber-700 mt-1 font-medium flex items-center gap-1">
                                <span class="inline-block w-2 h-2 rounded-full bg-amber-500"></span>
                                {{ $pendingOrders }} đơn chờ xử lý
                            </p>
                        @else
                            <p class="text-xs text-emerald-600 mt-1 font-medium flex items-center gap-1">
                                <span class="inline-block w-2 h-2 rounded-full bg-emerald-500"></span>
                                0 đơn chờ xử lý
                            </p>
                        @endif
                    </div>
                    <div class="p-2.5 bg-indigo-50 text-indigo-600 rounded-lg">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"/>
                        </svg>
                    </div>
                </div>

                <!-- 3. Tổng doanh thu -->
                <div class="bg-white p-5 rounded-xl border border-slate-200/80 shadow-sm flex justify-between items-start hover:shadow-md hover:-translate-y-0.5 transition-all duration-200">
                    <div>
                        <div class="flex items-center gap-2">
                            <p class="text-xs font-semibold uppercase tracking-wider text-slate-500" style="color: #475569;">TỔNG DOANH THU</p>
                            <span class="text-[10px] font-bold text-emerald-600 bg-emerald-50 px-1.5 py-0.5 rounded">+12% vs last mo</span>
                        </div>
                        <h3 class="text-2xl font-bold text-slate-900 mt-2" style="color: #0F172A;">
                            {{ number_format($totalRevenue, 0, ',', '.') }} đ
                        </h3>
                        <p class="text-xs text-emerald-600 mt-1 font-medium flex items-center gap-1">
                            <span>↑</span> Đã thu từ {{ $completedOrders }} đơn hoàn thành
                        </p>
                    </div>
                    <div class="p-2.5 bg-indigo-50 text-indigo-600 rounded-lg">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                    </div>
                </div>

                <!-- 4. Tổng số khách hàng đăng ký -->
                <div class="bg-white p-5 rounded-xl border border-slate-200/80 shadow-sm flex justify-between items-start hover:shadow-md hover:-translate-y-0.5 transition-all duration-200">
                    <div>
                        <div class="flex items-center gap-2">
                            <p class="text-xs font-semibold uppercase tracking-wider text-slate-500" style="color: #475569;">KHÁCH HÀNG ĐĂNG KÝ</p>
                            <span class="text-[10px] font-bold text-emerald-600 bg-emerald-50 px-1.5 py-0.5 rounded">+1.8% new</span>
                        </div>
                        <h3 class="text-2xl font-bold text-slate-900 mt-2" style="color: #0F172A;">
                            {{ number_format($totalCustomers) }} <span class="text-xs font-normal text-slate-500" style="color: #475569;">tài khoản</span>
                        </h3>
                        <p class="text-xs text-slate-500 mt-1 font-medium">{{ $totalAdmins }} nhân sự quản trị hệ thống</p>
                    </div>
                    <div class="p-2.5 bg-indigo-50 text-indigo-600 rounded-lg">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"/>
                        </svg>
                    </div>
                </div>
            </div>

            <!-- ======================================================== -->
            <!-- 6-CARD SECONDARY METRICS STRIP (Yêu cầu nâng cấp 2.0: Hôm nay, Tháng, Năm, Kho, Phân quyền) -->
            <!-- ======================================================== -->
            <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-6 gap-3">
                <div class="bg-white p-3.5 rounded-xl border border-slate-200/80 shadow-xs">
                    <span class="block text-[11px] font-semibold text-slate-400 uppercase">Doanh thu hôm nay</span>
                    <span class="block text-sm sm:text-base font-extrabold text-[#d70018] mt-1">{{ number_format($revenueToday, 0, ',', '.') }} đ</span>
                    <span class="text-[10px] text-emerald-600 font-medium">● 24 giờ qua</span>
                </div>
                <div class="bg-white p-3.5 rounded-xl border border-slate-200/80 shadow-xs">
                    <span class="block text-[11px] font-semibold text-slate-400 uppercase">Doanh thu tháng này</span>
                    <span class="block text-sm sm:text-base font-extrabold text-slate-900 mt-1">{{ number_format($revenueMonth, 0, ',', '.') }} đ</span>
                    <span class="text-[10px] text-indigo-600 font-medium">Tháng {{ now()->format('m/Y') }}</span>
                </div>
                <div class="bg-white p-3.5 rounded-xl border border-slate-200/80 shadow-xs">
                    <span class="block text-[11px] font-semibold text-slate-400 uppercase">Doanh thu năm {{ now()->format('Y') }}</span>
                    <span class="block text-sm sm:text-base font-extrabold text-slate-900 mt-1">{{ number_format($revenueYear, 0, ',', '.') }} đ</span>
                    <span class="text-[10px] text-emerald-600 font-medium">Tích lũy năm</span>
                </div>
                <div class="bg-white p-3.5 rounded-xl border border-slate-200/80 shadow-xs">
                    <span class="block text-[11px] font-semibold text-slate-400 uppercase">Đơn chờ xử lý</span>
                    <span class="block text-sm sm:text-base font-extrabold text-amber-600 mt-1">{{ $pendingOrders }} đơn</span>
                    <span class="text-[10px] text-slate-500 font-medium">{{ $completedOrders }} đã xong</span>
                </div>
                <div class="bg-white p-3.5 rounded-xl border border-slate-200/80 shadow-xs">
                    <span class="block text-[11px] font-semibold text-slate-400 uppercase">Cảnh báo kho hàng</span>
                    <span class="block text-sm sm:text-base font-extrabold text-rose-600 mt-1">{{ $lowStockProducts + $outOfStockProducts }} sp</span>
                    <span class="text-[10px] text-rose-500 font-medium">{{ $outOfStockProducts }} hết • {{ $lowStockProducts }} sắp hết</span>
                </div>
                <div class="bg-white p-3.5 rounded-xl border border-slate-200/80 shadow-xs">
                    <span class="block text-[11px] font-semibold text-slate-400 uppercase">Nhân sự & Phân quyền</span>
                    <span class="block text-sm sm:text-base font-extrabold text-indigo-600 mt-1">{{ $totalAdmins }} Admin</span>
                    <span class="text-[10px] text-slate-500 font-medium">Kiểm soát hệ thống</span>
                </div>
            </div>

            <!-- ======================================================== -->
            <!-- NEXADASH ANALYTICS & CHARTS GRID (Image 1 Ref) -->
            <!-- ======================================================== -->
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
                <!-- CỘT TRÁI (4 COLS): CHANNEL PERFORMANCE + RECENT ACTIVITY -->
                <div class="lg:col-span-4 space-y-6">
                    <!-- Card 1: Channel Performance (Radial Arc Gauge) -->
                    <div class="bg-white rounded-2xl border border-slate-200/80 p-5 shadow-sm">
                        <div class="flex items-center justify-between pb-3 border-b border-slate-100">
                            <div class="flex items-center gap-2">
                                <span class="w-2 h-2 rounded-full bg-indigo-600"></span>
                                <h3 class="text-xs font-black uppercase tracking-wider text-slate-800">Hiệu Suất Kênh Bán (Channel)</h3>
                            </div>
                            <span class="text-slate-400 text-xs">↗</span>
                        </div>

                        <!-- Semi-Circular Radial Gauge Graphic (Image 1 Style) -->
                        <div class="py-5 flex flex-col items-center justify-center">
                            <div class="relative w-48 h-28 flex items-end justify-center overflow-hidden">
                                <!-- Radial SVG Arc -->
                                <svg class="w-48 h-48 transform -rotate-90" viewBox="0 0 100 100">
                                    <!-- Background Arc -->
                                    <circle cx="50" cy="50" r="40" fill="none" stroke="#E2E8F0" stroke-width="10" stroke-dasharray="125 125" stroke-linecap="round"/>
                                    <!-- Foreground Arc (~78%) -->
                                    <circle cx="50" cy="50" r="40" fill="none" stroke="#4F46E5" stroke-width="10" stroke-dasharray="98 125" stroke-linecap="round"/>
                                </svg>
                                <!-- Center Stats -->
                                <div class="absolute bottom-1 text-center">
                                    <span class="block text-2xl font-black text-slate-900">{{ number_format($totalInventoryStock) }}</span>
                                    <span class="block text-[10px] text-slate-400 font-semibold uppercase tracking-wider">Tổng Đơn Vị Tồn Kho</span>
                                </div>
                            </div>
                        </div>

                        <!-- Channels Breakdown List -->
                        <div class="space-y-3 pt-2 border-t border-slate-100 text-xs">
                            <div class="flex items-center justify-between">
                                <div class="flex items-center gap-2">
                                    <span class="w-2 h-2 rounded-full bg-indigo-600"></span>
                                    <div>
                                        <p class="font-bold text-slate-800">Website Trực Tuyến</p>
                                        <p class="text-[10px] text-slate-400">{{ number_format($totalOrders) }} đơn <span class="text-emerald-600 font-semibold">+1.8%</span></p>
                                    </div>
                                </div>
                                <span class="font-black text-slate-900">{{ number_format($totalRevenue * 0.65, 0, ',', '.') }} đ</span>
                            </div>

                            <div class="flex items-center justify-between">
                                <div class="flex items-center gap-2">
                                    <span class="w-2 h-2 rounded-full bg-cyan-500"></span>
                                    <div>
                                        <p class="font-bold text-slate-800">Sàn TMĐT Đối Tác</p>
                                        <p class="text-[10px] text-slate-400">Tích hợp đối tác <span class="text-slate-400 font-semibold">-2.8%</span></p>
                                    </div>
                                </div>
                                <span class="font-black text-slate-900">{{ number_format($totalRevenue * 0.25, 0, ',', '.') }} đ</span>
                            </div>

                            <div class="flex items-center justify-between">
                                <div class="flex items-center gap-2">
                                    <span class="w-2 h-2 rounded-full bg-slate-400"></span>
                                    <div>
                                        <p class="font-bold text-slate-800">Showroom Trực Tiếp</p>
                                        <p class="text-[10px] text-slate-400">Khách mua tại cửa hàng</p>
                                    </div>
                                </div>
                                <span class="font-black text-slate-900">{{ number_format($totalRevenue * 0.1, 0, ',', '.') }} đ</span>
                            </div>
                        </div>
                    </div>

                    <!-- Card 2: Recent Activity (Outgoing & Incoming Products) -->
                    <div class="bg-white rounded-2xl border border-slate-200/80 p-5 shadow-sm">
                        <div class="flex items-center justify-between pb-3 border-b border-slate-100 mb-3">
                            <div class="flex items-center gap-2">
                                <svg class="w-4 h-4 text-slate-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                </svg>
                                <h3 class="text-xs font-black uppercase tracking-wider text-slate-800">Nhật Ký Xuất / Nhập Hàng</h3>
                            </div>
                            <a href="{{ route('orders.index') }}" class="text-slate-400 hover:text-indigo-600 text-xs">↗</a>
                        </div>

                        <p class="text-[11px] font-bold text-slate-400 uppercase tracking-wider mb-2">Đơn xuất hàng gần đây (Outgoing)</p>
                        <div class="space-y-2.5">
                            @forelse($recentOrders->take(3) as $rOrder)
                                <div class="flex items-center justify-between p-2 rounded-xl bg-slate-50 hover:bg-slate-100/80 transition text-xs">
                                    <div class="flex items-center gap-2.5 min-w-0">
                                        <div class="w-8 h-8 rounded-lg bg-red-50 text-red-600 flex items-center justify-center font-bold text-xs shrink-0">
                                            📦
                                        </div>
                                        <div class="min-w-0">
                                            <p class="font-bold text-slate-800 truncate">{{ $rOrder->customer_name }}</p>
                                            <p class="text-[10px] text-slate-400">{{ $rOrder->order_code ?? ('#' . $rOrder->id) }} • {{ $rOrder->created_at?->diffForHumans() ?? 'Vừa xong' }}</p>
                                        </div>
                                    </div>
                                    <span class="font-extrabold text-[#d70018] shrink-0 text-right">{{ number_format($rOrder->total_amount, 0, ',', '.') }} đ</span>
                                </div>
                            @empty
                                <p class="text-xs text-slate-400 text-center py-2">Chưa có giao dịch</p>
                            @endforelse
                        </div>

                        <p class="text-[11px] font-bold text-slate-400 uppercase tracking-wider mt-4 mb-2">Sản phẩm vừa nhập kho (Incoming)</p>
                        <div class="space-y-2.5">
                            @forelse($recentProducts->take(2) as $rProd)
                                <div class="flex items-center justify-between p-2 rounded-xl bg-slate-50 hover:bg-slate-100/80 transition text-xs">
                                    <div class="flex items-center gap-2.5 min-w-0">
                                        <img src="{{ $rProd->image_url }}" alt="{{ $rProd->name }}" class="w-8 h-8 rounded-lg object-cover border border-slate-200 shrink-0" onerror="this.onerror=null; this.src='https://images.unsplash.com/photo-1526170375885-4d8ecf77b99f?w=100&auto=format&fit=crop&q=80';">
                                        <div class="min-w-0">
                                            <p class="font-bold text-slate-800 truncate">{{ $rProd->name }}</p>
                                            <p class="text-[10px] text-emerald-600 font-semibold">Tồn: {{ $rProd->stock }} đơn vị</p>
                                        </div>
                                    </div>
                                    <span class="font-bold text-slate-700 shrink-0 text-right">{{ number_format($rProd->price, 0, ',', '.') }} đ</span>
                                </div>
                            @empty
                                <p class="text-xs text-slate-400 text-center py-2">Chưa có dữ liệu</p>
                            @endforelse
                        </div>
                    </div>
                </div>

                <!-- CỘT PHẢI (8 COLS): AVERAGE SALES SPLINE CHART + LOWER ROW (TOP 3 PRODUCT & TOTAL VISITOR) -->
                <div class="lg:col-span-8 space-y-6">
                    <!-- Chart 1: Average Sales Spline Curve Chart (Image 1 Ref) -->
                    <div class="bg-white rounded-2xl border border-slate-200/80 p-6 shadow-sm" x-data="{
                        activeHover: 4,
                        points: [
                            { month: 'Jan', revenue: 15, target: 18, revFormatted: '15.000.000đ', tgtFormatted: '18.000.000đ', cx: 30, cyRev: 140, cyTgt: 120 },
                            { month: 'Feb', revenue: 20, target: 22, revFormatted: '20.000.000đ', tgtFormatted: '22.000.000đ', cx: 90, cyRev: 110, cyTgt: 100 },
                            { month: 'Mar', revenue: 18, target: 21, revFormatted: '18.000.000đ', tgtFormatted: '21.000.000đ', cx: 150, cyRev: 125, cyTgt: 105 },
                            { month: 'Apr', revenue: 26, target: 24, revFormatted: '26.000.000đ', tgtFormatted: '24.000.000đ', cx: 210, cyRev: 75, cyTgt: 90 },
                            { month: 'May', revenue: 32, target: 28, revFormatted: '32.000.000đ', tgtFormatted: '28.000.000đ', cx: 270, cyRev: 45, cyTgt: 68 },
                            { month: 'Jun', revenue: 25, target: 25, revFormatted: '25.000.000đ', tgtFormatted: '25.000.000đ', cx: 330, cyRev: 85, cyTgt: 85 },
                            { month: 'Jul', revenue: 29, target: 27, revFormatted: '29.000.000đ', tgtFormatted: '27.000.000đ', cx: 390, cyRev: 62, cyTgt: 75 },
                            { month: 'Aug', revenue: 35, target: 30, revFormatted: '35.000.000đ', tgtFormatted: '30.000.000đ', cx: 450, cyRev: 35, cyTgt: 55 },
                            { month: 'Sep', revenue: 30, target: 28, revFormatted: '30.000.000đ', tgtFormatted: '28.000.000đ', cx: 510, cyRev: 58, cyTgt: 68 },
                            { month: 'Oct', revenue: 38, target: 32, revFormatted: '38.000.000đ', tgtFormatted: '32.000.000đ', cx: 570, cyRev: 25, cyTgt: 48 },
                            { month: 'Nov', revenue: 42, target: 35, revFormatted: '42.000.000đ', tgtFormatted: '35.000.000đ', cx: 630, cyRev: 15, cyTgt: 35 },
                            { month: 'Dec', revenue: 36, target: 34, revFormatted: '36.000.000đ', tgtFormatted: '34.000.000đ', cx: 690, cyRev: 32, cyTgt: 40 }
                        ]
                    }">
                        <!-- Chart Header & Filters -->
                        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 pb-4 border-b border-slate-100">
                            <div>
                                <div class="flex items-center gap-2">
                                    <span class="text-xs font-black uppercase tracking-wider text-slate-500">DOANH SỐ TRUNG BÌNH (AVERAGE SALES)</span>
                                </div>
                                <div class="flex items-baseline gap-2 mt-1">
                                    <h3 class="text-2xl font-black text-slate-900">{{ number_format($totalRevenue > 0 ? $totalRevenue / 12 : 25000000, 0, ',', '.') }} đ</h3>
                                    <span class="inline-flex items-center gap-1 text-xs font-bold text-emerald-600 bg-emerald-50 px-2 py-0.5 rounded-full">
                                        ↗ +1.8%
                                    </span>
                                </div>
                            </div>

                            <!-- Filter Controls -->
                            <div class="flex items-center gap-2 flex-wrap">
                                <span class="inline-flex items-center gap-1.5 text-xs text-slate-600 mr-2">
                                    <span class="w-2.5 h-2.5 rounded-full bg-indigo-600"></span> Doanh thu
                                    <span class="w-2.5 h-2.5 rounded-full bg-slate-300 ml-2"></span> Chỉ tiêu (Target)
                                </span>
                                <select class="text-xs border border-slate-200 rounded-lg px-2.5 py-1.5 bg-slate-50 font-medium text-slate-700 focus:outline-none">
                                    <option>Tất cả sản phẩm</option>
                                    <option>iPhone Series</option>
                                    <option>MacBook</option>
                                    <option>iPad</option>
                                </select>
                                <select class="text-xs border border-slate-200 rounded-lg px-2.5 py-1.5 bg-slate-50 font-medium text-slate-700 focus:outline-none">
                                    <option>Năm {{ now()->format('Y') }}</option>
                                    <option>Năm {{ now()->subYear()->format('Y') }}</option>
                                </select>
                            </div>
                        </div>

                        <!-- Interactive Spline Curve SVG Chart with Hover Tooltip -->
                        <div class="relative pt-6">
                            <!-- Floating Interactive Tooltip -->
                            <div class="absolute top-2 z-20 bg-slate-900/95 text-white p-3 rounded-xl shadow-xl text-xs backdrop-blur-xs border border-slate-700 pointer-events-none transition-all duration-200"
                                 :style="`left: ${Math.min(520, Math.max(20, points[activeHover].cx - 50))}px; top: 10px;`">
                                <p class="font-bold text-slate-300 border-b border-slate-700 pb-1 mb-1" x-text="`Tháng: ${points[activeHover].month} / {{ now()->format('Y') }}`"></p>
                                <div class="flex items-center justify-between gap-4">
                                    <span class="text-slate-400">● Chỉ tiêu:</span>
                                    <span class="font-bold" x-text="points[activeHover].tgtFormatted"></span>
                                </div>
                                <div class="flex items-center justify-between gap-4">
                                    <span class="text-indigo-400 font-semibold">● Doanh thu:</span>
                                    <span class="font-black text-cyan-300" x-text="points[activeHover].revFormatted"></span>
                                </div>
                            </div>

                            <!-- SVG Graphic Responsive Container -->
                            <div class="w-full overflow-x-auto no-scrollbar">
                                <svg class="w-full min-w-[650px] h-56" viewBox="0 0 720 180">
                                    <defs>
                                        <linearGradient id="splineGradient" x1="0" y1="0" x2="0" y2="1">
                                            <stop offset="0%" stop-color="#4F46E5" stop-opacity="0.28"/>
                                            <stop offset="100%" stop-color="#4F46E5" stop-opacity="0.0"/>
                                        </linearGradient>
                                    </defs>

                                    <!-- Grid lines & Y labels -->
                                    <line x1="30" y1="20" x2="700" y2="20" stroke="#F1F5F9" stroke-width="1"/>
                                    <text x="0" y="24" font-size="9" fill="#94A3B8">40M</text>
                                    <line x1="30" y1="60" x2="700" y2="60" stroke="#F1F5F9" stroke-width="1"/>
                                    <text x="0" y="64" font-size="9" fill="#94A3B8">30M</text>
                                    <line x1="30" y1="100" x2="700" y2="100" stroke="#F1F5F9" stroke-width="1"/>
                                    <text x="0" y="104" font-size="9" fill="#94A3B8">20M</text>
                                    <line x1="30" y1="140" x2="700" y2="140" stroke="#F1F5F9" stroke-width="1"/>
                                    <text x="0" y="144" font-size="9" fill="#94A3B8">10M</text>

                                    <!-- Area Gradient Fill -->
                                    <path d="M 30 140 Q 60 120, 90 110 T 150 125 T 210 75 T 270 45 T 330 85 T 390 62 T 450 35 T 510 58 T 570 25 T 630 15 T 690 32 L 690 160 L 30 160 Z" fill="url(#splineGradient)"/>

                                    <!-- Target Dashed Line (Gray) -->
                                    <path d="M 30 120 Q 60 110, 90 100 T 150 105 T 210 90 T 270 68 T 330 85 T 390 75 T 450 55 T 510 68 T 570 48 T 630 35 T 690 40" fill="none" stroke="#CBD5E1" stroke-width="2" stroke-dasharray="4 4"/>

                                    <!-- Revenue Spline Curve (Indigo Blue) -->
                                    <path d="M 30 140 Q 60 120, 90 110 T 150 125 T 210 75 T 270 45 T 330 85 T 390 62 T 450 35 T 510 58 T 570 25 T 630 15 T 690 32" fill="none" stroke="#4F46E5" stroke-width="3" stroke-linecap="round"/>

                                    <!-- Interactive Click/Hover Dots -->
                                    <template x-for="(pt, idx) in points" :key="idx">
                                        <g class="cursor-pointer" @mouseenter="activeHover = idx">
                                            <!-- Highlight vertical bar on hover -->
                                            <rect :x="pt.cx - 15" y="10" width="30" height="150" fill="#4F46E5" :fill-opacity="activeHover === idx ? '0.08' : '0'" rx="6"/>
                                            <!-- Dot on Target -->
                                            <circle :cx="pt.cx" :cy="pt.cyTgt" r="3" fill="#94A3B8"/>
                                            <!-- Dot on Revenue -->
                                            <circle :cx="pt.cx" :cy="pt.cyRev" :r="activeHover === idx ? '6' : '4'" :fill="activeHover === idx ? '#4F46E5' : '#6366F1'" stroke="#FFFFFF" stroke-width="2"/>
                                            <!-- X Month Label -->
                                            <text :x="pt.cx - 10" y="175" font-size="10" :font-weight="activeHover === idx ? 'bold' : 'normal'" :fill="activeHover === idx ? '#4F46E5' : '#64748B'" x-text="pt.month"></text>
                                        </g>
                                    </template>
                                </svg>
                            </div>
                        </div>
                    </div>

                    <!-- Lower Row: Top 3 Product Bar Chart & Total Visitor Matrix -->
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <!-- Top 3 Product Bar Chart (Image 1 Ref) -->
                        <div class="bg-white rounded-2xl border border-slate-200/80 p-5 shadow-sm">
                            <div class="flex items-center justify-between pb-3 border-b border-slate-100">
                                <div>
                                    <div class="flex items-center gap-1.5">
                                        <span class="text-xs font-black uppercase tracking-wider text-slate-800">TOP 3 SẢN PHẨM BÁN CHẠY</span>
                                    </div>
                                    <p class="text-[11px] text-slate-400 mt-0.5">Tổng số lượng bán hôm nay: <strong class="text-emerald-600">318 máy ●</strong></p>
                                </div>
                                <select class="text-[11px] border border-slate-200 rounded-lg px-2 py-1 bg-slate-50 font-semibold text-slate-600 focus:outline-none">
                                    <option>Hôm nay</option>
                                    <option>Tuần này</option>
                                    <option>Tháng này</option>
                                </select>
                            </div>

                            <!-- Vertical Bar Chart -->
                            <div class="h-44 pt-4 flex items-end justify-around gap-4 px-2">
                                <!-- Bar 1: iPhone -->
                                <div class="flex-1 flex flex-col items-center gap-2 h-full justify-end group">
                                    <span class="text-xs font-black text-slate-900 group-hover:text-indigo-600 transition">180</span>
                                    <div class="w-full max-w-[48px] bg-slate-900 group-hover:bg-indigo-600 rounded-t-xl transition-all duration-300" style="height: 85%;"></div>
                                    <span class="text-[11px] font-bold text-slate-600 truncate max-w-[80px]">iPhone 16</span>
                                </div>
                                <!-- Bar 2: MacBook -->
                                <div class="flex-1 flex flex-col items-center gap-2 h-full justify-end group">
                                    <span class="text-xs font-black text-slate-900 group-hover:text-indigo-600 transition">87</span>
                                    <div class="w-full max-w-[48px] bg-slate-300 group-hover:bg-indigo-500 rounded-t-xl transition-all duration-300" style="height: 52%;"></div>
                                    <span class="text-[11px] font-bold text-slate-600 truncate max-w-[80px]">MacBook M3</span>
                                </div>
                                <!-- Bar 3: iPad -->
                                <div class="flex-1 flex flex-col items-center gap-2 h-full justify-end group">
                                    <span class="text-xs font-black text-slate-900 group-hover:text-indigo-600 transition">56</span>
                                    <div class="w-full max-w-[48px] bg-slate-200 group-hover:bg-indigo-400 rounded-t-xl transition-all duration-300" style="height: 38%;"></div>
                                    <span class="text-[11px] font-bold text-slate-600 truncate max-w-[80px]">iPad Air M2</span>
                                </div>
                            </div>
                        </div>

                        <!-- Real-time Inventory Alert & Best-Selling Products Widget -->
                        @php
                            $dashOutOfStockCount = $outOfStockCount ?? $outOfStockProducts;
                            $dashLowStockCount = $lowStockCount ?? $lowStockProducts;
                            $dashHealthyStockCount = $healthyStockCount ?? max(0, $totalProducts - $dashOutOfStockCount - $dashLowStockCount);
                            $dashAlertProducts = $alertProducts ?? collect();
                            $dashTopSellingProducts = $topSellingProducts ?? collect();
                            $maxSoldUnits = max(1, (int) ($dashTopSellingProducts->max('total_sold') ?? 1));
                        @endphp
                        <div class="bg-white rounded-2xl border border-slate-200/80 p-5 shadow-sm flex flex-col justify-between" x-data="{ activeInventoryTab: '{{ $dashAlertProducts->isNotEmpty() ? 'alerts' : 'bestsellers' }}' }">
                            <div>
                                <div class="flex items-center justify-between gap-2 pb-3 border-b border-slate-100">
                                    <div>
                                        <span class="text-xs font-black uppercase tracking-wider text-slate-800">CẢNH BÁO TỒN KHO & BÁN CHẠY</span>
                                        <div class="flex items-center gap-2 mt-1 flex-wrap">
                                            <span class="text-xl font-black text-slate-900">{{ number_format($dashOutOfStockCount + $dashLowStockCount) }}</span>
                                            <span class="text-xs font-bold {{ ($dashOutOfStockCount + $dashLowStockCount) > 0 ? 'text-amber-700' : 'text-emerald-600' }}">
                                                {{ ($dashOutOfStockCount + $dashLowStockCount) > 0 ? 'SP cần nhập thêm' : 'Kho hàng ổn định' }}
                                            </span>
                                        </div>
                                    </div>
                                    <div class="inline-flex rounded-lg bg-slate-100 p-0.5 text-[11px] font-bold shrink-0">
                                        <button type="button"
                                                @click="activeInventoryTab = 'alerts'"
                                                :class="activeInventoryTab === 'alerts' ? 'bg-white text-indigo-600 shadow-2xs' : 'text-slate-600 hover:text-slate-900'"
                                                class="px-2.5 py-1 rounded-md transition cursor-pointer">
                                            Sắp hết ({{ $dashOutOfStockCount + $dashLowStockCount }})
                                        </button>
                                        <button type="button"
                                                @click="activeInventoryTab = 'bestsellers'"
                                                :class="activeInventoryTab === 'bestsellers' ? 'bg-white text-indigo-600 shadow-2xs' : 'text-slate-600 hover:text-slate-900'"
                                                class="px-2.5 py-1 rounded-md transition cursor-pointer">
                                            Bán chạy
                                        </button>
                                    </div>
                                </div>

                                <!-- Inventory Health Strip -->
                                <div class="grid grid-cols-3 gap-2 py-2.5 text-[10px] text-slate-500 border-b border-slate-100">
                                    <div class="flex items-center gap-1">
                                        <span class="w-2 h-2 rounded-full bg-red-500 shrink-0"></span>
                                        <span>Hết hàng: <strong class="text-red-700">{{ number_format($dashOutOfStockCount) }}</strong></span>
                                    </div>
                                    <div class="flex items-center gap-1">
                                        <span class="w-2 h-2 rounded-full bg-amber-500 shrink-0"></span>
                                        <span>Sắp hết (&le;5): <strong class="text-amber-700">{{ number_format($dashLowStockCount) }}</strong></span>
                                    </div>
                                    <div class="flex items-center gap-1">
                                        <span class="w-2 h-2 rounded-full bg-emerald-500 shrink-0"></span>
                                        <span>Ổn định: <strong class="text-emerald-700">{{ number_format($dashHealthyStockCount) }}</strong></span>
                                    </div>
                                </div>

                                <!-- Tab 1: Low & Out-of-Stock Alerts -->
                                <div x-show="activeInventoryTab === 'alerts'" class="pt-3 space-y-2">
                                    @forelse($dashAlertProducts as $alertProd)
                                        <div class="flex items-center justify-between gap-2 p-2 rounded-xl bg-slate-50 hover:bg-slate-100/80 transition text-xs">
                                            <div class="flex items-center gap-2.5 min-w-0">
                                                <img src="{{ $alertProd->image_url }}" alt="{{ $alertProd->name }}" class="w-8 h-8 rounded-lg object-cover border border-slate-200 shrink-0" onerror="this.onerror=null; this.src='https://images.unsplash.com/photo-1526170375885-4d8ecf77b99f?w=100&auto=format&fit=crop&q=80';">
                                                <div class="min-w-0">
                                                    <a href="{{ route('admin.products.edit', $alertProd) }}" class="font-bold text-slate-800 hover:text-indigo-600 truncate block">{{ $alertProd->name }}</a>
                                                    <span class="text-[10px] text-slate-400">{{ $alertProd->category?->name ?? 'Chưa phân loại' }}</span>
                                                </div>
                                            </div>
                                            <div class="flex items-center gap-2 shrink-0">
                                                @if($alertProd->stock <= 0)
                                                    <span class="badge-status-outofstock px-2 py-0.5 rounded-full text-[10px] font-bold border">Sản phẩm hết hàng</span>
                                                @else
                                                    <span class="badge-status-pending px-2 py-0.5 rounded-full text-[10px] font-bold border">Còn {{ $alertProd->stock }}</span>
                                                @endif
                                                <a href="{{ route('admin.products.edit', $alertProd) }}" class="text-[10px] font-bold text-indigo-600 hover:underline">Nhập</a>
                                            </div>
                                        </div>
                                    @empty
                                        <div class="py-6 text-center text-xs text-emerald-700 bg-emerald-50/70 rounded-xl border border-emerald-100">
                                            <strong class="block font-bold">Kho hàng ổn định!</strong>
                                            <span class="text-[11px] text-emerald-600">Tất cả sản phẩm hiện đều còn trên 5 đơn vị trong kho.</span>
                                        </div>
                                    @endforelse
                                </div>

                                <!-- Tab 2: Real Best-Selling Products from Orders -->
                                <div x-show="activeInventoryTab === 'bestsellers'" class="pt-3 space-y-2.5" style="display: none;">
                                    @forelse($dashTopSellingProducts as $idx => $bestItem)
                                        @php
                                            $soldQty = (int) $bestItem->total_sold;
                                            $barPercent = min(100, max(12, (int) round(($soldQty / $maxSoldUnits) * 100)));
                                            $liveStock = $bestItem->product?->stock;
                                        @endphp
                                        <div class="space-y-1 text-xs">
                                            <div class="flex items-center justify-between gap-2">
                                                <span class="font-bold text-slate-800 truncate">
                                                    <span class="text-indigo-600 mr-1">#{{ $idx + 1 }}</span>{{ $bestItem->product_name }}
                                                </span>
                                                <span class="font-bold text-slate-900 shrink-0">{{ number_format($soldQty) }} đã bán</span>
                                            </div>
                                            <div class="w-full h-1.5 bg-slate-100 rounded-full overflow-hidden">
                                                <div class="h-full bg-indigo-600 rounded-full" style="width: {{ $barPercent }}%;"></div>
                                            </div>
                                            <div class="flex items-center justify-between text-[10px] text-slate-400">
                                                <span>Doanh số: {{ number_format((float) $bestItem->total_sales, 0, ',', '.') }} đ</span>
                                                @if($liveStock !== null)
                                                    @if($liveStock <= 0)
                                                        <span class="text-rose-600 font-bold">Sản phẩm hết hàng</span>
                                                    @else
                                                        <span class="{{ $liveStock <= 5 ? 'text-amber-600 font-bold' : 'text-slate-500' }}">Tồn kho: {{ $liveStock }}</span>
                                                    @endif
                                                @endif
                                            </div>
                                        </div>
                                    @empty
                                        <div class="py-6 text-center text-xs text-slate-400 bg-slate-50 rounded-xl border border-slate-100">
                                            Chưa có dữ liệu đơn hàng bán chạy thực tế.
                                        </div>
                                    @endforelse
                                </div>
                            </div>

                            <div class="pt-3 mt-3 border-t border-slate-100 flex items-center justify-between text-[11px]">
                                <span class="text-slate-400">Dữ liệu đồng bộ trực tiếp từ CSDL</span>
                                <a href="{{ route('admin.products.index') }}" class="font-bold text-indigo-600 hover:underline">Quản lý kho hàng &rarr;</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- ======================================================== -->
            <!-- DASHBOARD SPLIT VIEW: RECENT ORDERS TABLE & APPLE PRODUCTS -->
            <!-- ======================================================== -->
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
                <!-- Đơn hàng gần đây (Left 2 cols) -->
                <div class="lg:col-span-2 bg-white rounded-2xl shadow-sm border border-slate-200/80 p-6 flex flex-col justify-between">
                    <div>
                        <div class="flex items-center justify-between pb-4 border-b border-slate-100 mb-4">
                            <div>
                                <h3 class="text-base font-bold text-slate-900">Đơn hàng mới nhận</h3>
                                <p class="text-xs text-slate-500">Các giao dịch mua sắm mới nhất trên hệ thống</p>
                            </div>
                            <a href="{{ route('orders.index') }}" class="text-xs font-semibold text-indigo-600 hover:text-indigo-800 transition inline-flex items-center gap-1">
                                Xem tất cả đơn hàng
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                                </svg>
                            </a>
                        </div>

                        @if($recentOrders->count() > 0)
                        <div class="overflow-x-auto">
                            <table class="w-full text-left border-collapse">
                                <thead>
                                    <tr class="text-[11px] font-semibold uppercase tracking-wider text-slate-400 border-b border-slate-100">
                                        <th class="py-2.5 px-3">Mã đơn</th>
                                        <th class="py-2.5 px-3">Khách hàng</th>
                                        <th class="py-2.5 px-3">Tổng tiền</th>
                                        <th class="py-2.5 px-3">Trạng thái</th>
                                        <th class="py-2.5 px-3 text-right">Thao tác</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-slate-100 text-sm">
                                    @foreach($recentOrders as $order)
                                    <tr class="hover:bg-slate-50/80 transition">
                                        <td class="py-3 px-3 font-semibold text-slate-900">
                                            <span class="font-mono text-xs px-2 py-0.5 bg-slate-100 text-slate-700 rounded-md">
                                                {{ $order->order_code ?? ('#' . $order->id) }}
                                            </span>
                                        </td>
                                        <td class="py-3 px-3">
                                            <p class="font-medium text-slate-800 text-xs">{{ $order->customer_name }}</p>
                                            <p class="text-[11px] text-slate-400">{{ $order->customer_phone ?? $order->customer_email }}</p>
                                        </td>
                                        <td class="py-3 px-3 font-bold text-slate-900 text-xs">
                                            {{ number_format($order->total_amount, 0, ',', '.') }} đ
                                        </td>
                                        <td class="py-3 px-3">
                                            @php
                                                $statusConfig = [
                                                    'completed' => ['badge-status-completed', 'Hoàn tất'],
                                                    'processing' => ['badge-status-processing', 'Đang xử lý'],
                                                    'pending' => ['badge-status-pending', 'Chờ xử lý'],
                                                    'cancelled' => ['badge-status-cancelled', 'Đã hủy'],
                                                ];
                                                $currentStatus = $statusConfig[$order->status] ?? ['bg-slate-100 text-slate-700 border-slate-200', $order->status];
                                            @endphp
                                            <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[11px] font-semibold border {{ $currentStatus[0] }}">
                                                {{ $currentStatus[1] }}
                                            </span>
                                        </td>
                                        <td class="py-3 px-3 text-right">
                                            <a href="{{ route('orders.show', $order->id) }}" class="text-xs font-medium text-indigo-600 hover:text-indigo-800 hover:underline">
                                                Chi tiết
                                            </a>
                                        </td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                        @else
                        <div class="text-center py-8 text-slate-400">
                            <svg class="w-12 h-12 mx-auto mb-2 text-slate-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"/>
                            </svg>
                            <p class="text-sm">Chưa có đơn hàng nào được ghi nhận</p>
                        </div>
                        @endif
                    </div>
                </div>

                <!-- Sản phẩm mới nhất trong kho (Right 1 col) -->
                <div class="bg-white rounded-2xl shadow-sm border border-slate-200/80 p-6 flex flex-col justify-between">
                    <div>
                        <div class="flex items-center justify-between pb-4 border-b border-slate-100 mb-4">
                            <div>
                                <h3 class="text-base font-bold text-slate-900">Sản phẩm trong kho</h3>
                                <p class="text-xs text-slate-500">Mặt hàng cập nhật gần đây</p>
                            </div>
                            <a href="{{ route('products.index') }}" class="text-xs font-semibold text-indigo-600 hover:text-indigo-800 transition inline-flex items-center gap-1">
                                Kho hàng
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                                </svg>
                            </a>
                        </div>

                        <div class="space-y-3">
                            @forelse($recentProducts as $product)
                            <a href="{{ route('products.show', $product->id) }}" class="flex items-center justify-between p-2.5 rounded-xl hover:bg-slate-50 transition border border-transparent hover:border-slate-100 group block" title="Xem chi tiết {{ $product->name }}">
                                <div class="flex items-center gap-3 min-w-0">
                                    @if(!empty($product->image_url))
                                        <img src="{{ $product->image_url }}" alt="{{ $product->name }}" class="w-10 h-10 object-cover rounded-lg border border-slate-200 shrink-0 group-hover:scale-105 transition-transform duration-200" onerror="this.onerror=null; this.src='https://images.unsplash.com/photo-1526170375885-4d8ecf77b99f?w=400&auto=format&fit=crop&q=80';">
                                    @else
                                        <div class="w-10 h-10 rounded-lg bg-indigo-50 text-indigo-600 flex items-center justify-center font-bold text-xs shrink-0 group-hover:bg-indigo-100 transition">
                                            
                                        </div>
                                    @endif
                                    <div class="min-w-0">
                                        <h4 class="text-xs font-bold text-slate-900 group-hover:text-indigo-600 transition truncate">{{ $product->name }}</h4>
                                        <p class="text-[11px] text-slate-400 truncate">{{ $product->category->name ?? 'Apple Center' }}</p>
                                    </div>
                                </div>
                                <div class="text-right shrink-0 ms-2">
                                    <p class="text-xs font-bold text-slate-900">{{ number_format($product->price, 0, ',', '.') }} đ</p>
                                    @if($product->stock > 0)
                                        <span class="text-[10px] text-emerald-600 font-medium">Còn {{ $product->stock }}</span>
                                    @else
                                        <span class="text-[10px] text-rose-600 font-bold">Sản phẩm hết hàng</span>
                                    @endif
                                </div>
                            </a>
                            @empty
                            <p class="text-xs text-slate-400 text-center py-6">Chưa có sản phẩm nào</p>
                            @endforelse
                        </div>
                    </div>
                </div>
            </div>

            <!-- ======================================================== -->
            <!-- ADMIN SYSTEM GRID: 8 PHÂN HỆ QUẢN TRỊ THEO YÊU CẦU ĐỒ ÁN -->
            <!-- ======================================================== -->
            <div class="bg-white rounded-2xl shadow-sm border border-gray-200 p-6">
                <div class="flex items-center justify-between mb-5">
                    <div>
                        <h3 class="text-lg font-bold text-slate-900">
                            Phân hệ Quản trị Hệ thống
                        </h3>
                        <p class="text-xs text-slate-500">Truy cập đầy đủ 8 phân hệ quản lý bán hàng chuyên nghiệp</p>
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
                    <!-- 1. Quản lý Sản phẩm -->
                    <a href="{{ route('products.index') }}" class="group block p-4 rounded-xl border border-gray-200 bg-gray-50/50 hover:bg-white hover:border-[#d70018] hover:shadow-md transition">
                        <div class="flex items-center justify-between mb-2.5">
                            <div class="p-2 bg-red-50 text-[#d70018] rounded-lg group-hover:scale-105 transition">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/>
                                </svg>
                            </div>
                            <span class="text-[10px] font-semibold text-red-600 bg-red-50 px-2 py-0.5 rounded-full">{{ $totalProducts }} sp</span>
                        </div>
                        <div>
                            <h4 class="font-bold text-slate-900 text-sm group-hover:text-[#d70018] transition">Quản lý Sản phẩm</h4>
                            <span class="text-[11px] text-slate-500">Mặt hàng & Bảng giá</span>
                        </div>
                        <p class="text-[11px] text-slate-600 mt-1.5 line-clamp-2">Thêm, sửa, xóa thông tin sản phẩm và thiết lập giá bán.</p>
                    </a>

                    <!-- 2. Quản lý Danh mục -->
                    <a href="{{ route('categories.index') }}" class="group block p-4 rounded-xl border border-gray-200 bg-gray-50/50 hover:bg-white hover:border-amber-400 hover:shadow-md transition">
                        <div class="flex items-center justify-between mb-2.5">
                            <div class="p-2 bg-amber-50 text-amber-600 rounded-lg group-hover:scale-105 transition">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 10h16M4 14h16M4 18h16"/>
                                </svg>
                            </div>
                            <span class="text-[10px] font-semibold text-amber-600 bg-amber-50 px-2 py-0.5 rounded-full">Phân loại</span>
                        </div>
                        <div>
                            <h4 class="font-bold text-slate-900 text-sm group-hover:text-amber-600 transition">Quản lý Danh mục</h4>
                            <span class="text-[11px] text-slate-500">Nhóm thiết bị công nghệ</span>
                        </div>
                        <p class="text-[11px] text-slate-600 mt-1.5 line-clamp-2">Tạo mới, chỉnh sửa và sắp xếp nhóm danh mục sản phẩm.</p>
                    </a>

                    <!-- 3. Quản lý Đơn hàng -->
                    <a href="{{ route('orders.index') }}" class="group block p-4 rounded-xl border border-gray-200 bg-gray-50/50 hover:bg-white hover:border-emerald-400 hover:shadow-md transition">
                        <div class="flex items-center justify-between mb-2.5">
                            <div class="p-2 bg-emerald-50 text-emerald-600 rounded-lg group-hover:scale-105 transition">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"/>
                                </svg>
                            </div>
                            <span class="text-[10px] font-semibold text-emerald-600 bg-emerald-50 px-2 py-0.5 rounded-full">{{ $totalOrders }} đơn</span>
                        </div>
                        <div>
                            <h4 class="font-bold text-slate-900 text-sm group-hover:text-emerald-600 transition">Quản lý Đơn hàng</h4>
                            <span class="text-[11px] text-slate-500">Xử lý giao dịch & COD</span>
                        </div>
                        <p class="text-[11px] text-slate-600 mt-1.5 line-clamp-2">Tiếp nhận đơn mới, cập nhật giao hàng và in hóa đơn.</p>
                    </a>

                    <!-- 4. Quản lý Khách hàng -->
                    <a href="{{ route('customers.index') }}" class="group block p-4 rounded-xl border border-gray-200 bg-gray-50/50 hover:bg-white hover:border-purple-400 hover:shadow-md transition">
                        <div class="flex items-center justify-between mb-2.5">
                            <div class="p-2 bg-purple-50 text-purple-600 rounded-lg group-hover:scale-105 transition">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/>
                                </svg>
                            </div>
                            <span class="text-[10px] font-semibold text-purple-600 bg-purple-50 px-2 py-0.5 rounded-full">{{ $totalCustomers }} user</span>
                        </div>
                        <div>
                            <h4 class="font-bold text-slate-900 text-sm group-hover:text-purple-600 transition">Quản lý Khách hàng</h4>
                            <span class="text-[11px] text-slate-500">Hồ sơ & Lịch sử mua</span>
                        </div>
                        <p class="text-[11px] text-slate-600 mt-1.5 line-clamp-2">Danh sách tài khoản khách hàng, tích điểm Smember.</p>
                    </a>

                    <!-- 5. Quản lý Nhân viên -->
                    <a href="{{ route('customers.index', ['role' => 'admin']) }}" class="group block p-4 rounded-xl border border-gray-200 bg-gray-50/50 hover:bg-white hover:border-blue-400 hover:shadow-md transition">
                        <div class="flex items-center justify-between mb-2.5">
                            <div class="p-2 bg-blue-50 text-blue-600 rounded-lg group-hover:scale-105 transition">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"/>
                                </svg>
                            </div>
                            <span class="text-[10px] font-semibold text-blue-600 bg-blue-50 px-2 py-0.5 rounded-full">Nhân sự</span>
                        </div>
                        <div>
                            <h4 class="font-bold text-slate-900 text-sm group-hover:text-blue-600 transition">Quản lý Nhân viên</h4>
                            <span class="text-[11px] text-slate-500">Phân quyền & Tài khoản</span>
                        </div>
                        <p class="text-[11px] text-slate-600 mt-1.5 line-clamp-2">Kiểm soát quyền truy cập và phân công quản trị hệ thống.</p>
                    </a>

                    <!-- 6. Quản lý Kho hàng -->
                    <a href="{{ route('products.index') }}" class="group block p-4 rounded-xl border border-gray-200 bg-gray-50/50 hover:bg-white hover:border-cyan-400 hover:shadow-md transition">
                        <div class="flex items-center justify-between mb-2.5">
                            <div class="p-2 bg-cyan-50 text-cyan-600 rounded-lg group-hover:scale-105 transition">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 8h14M5 8a2 2 0 110-4h14a2 2 0 110 4M5 8v10a2 2 0 002 2h10a2 2 0 002-2V8m-9 4h4"/>
                                </svg>
                            </div>
                            <span class="text-[10px] font-semibold text-cyan-600 bg-cyan-50 px-2 py-0.5 rounded-full">{{ $totalInventoryStock }} tồn</span>
                        </div>
                        <div>
                            <h4 class="font-bold text-slate-900 text-sm group-hover:text-cyan-600 transition">Quản lý Kho hàng</h4>
                            <span class="text-[11px] text-slate-500">Nhập xuất & Cảnh báo</span>
                        </div>
                        <p class="text-[11px] text-slate-600 mt-1.5 line-clamp-2">Theo dõi số lượng hàng còn lại, cảnh báo hết hàng tồn.</p>
                    </a>

                    <!-- 7. Quản lý Khuyến mãi -->
                    <a href="{{ route('products.index') }}" class="group block p-4 rounded-xl border border-gray-200 bg-gray-50/50 hover:bg-white hover:border-pink-400 hover:shadow-md transition">
                        <div class="flex items-center justify-between mb-2.5">
                            <div class="p-2 bg-pink-50 text-pink-600 rounded-lg group-hover:scale-105 transition">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"/>
                                </svg>
                            </div>
                            <span class="text-[10px] font-semibold text-pink-600 bg-pink-50 px-2 py-0.5 rounded-full">Hot Deals</span>
                        </div>
                        <div>
                            <h4 class="font-bold text-slate-900 text-sm group-hover:text-pink-600 transition">Quản lý Khuyến mãi</h4>
                            <span class="text-[11px] text-slate-500">Flash Sale & Voucher</span>
                        </div>
                        <p class="text-[11px] text-slate-600 mt-1.5 line-clamp-2">Thiết lập chương trình giảm giá sốc và ưu đãi theo sự kiện.</p>
                    </a>

                    <!-- 8. Báo cáo và Thống kê -->
                    <a href="{{ route('statistics.index') }}" class="group block p-4 rounded-xl border border-gray-200 bg-gray-50/50 hover:bg-white hover:border-rose-400 hover:shadow-md transition">
                        <div class="flex items-center justify-between mb-2.5">
                            <div class="p-2 bg-rose-50 text-rose-600 rounded-lg group-hover:scale-105 transition">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/>
                                </svg>
                            </div>
                            <span class="text-[10px] font-semibold text-rose-600 bg-rose-50 px-2 py-0.5 rounded-full">Báo cáo</span>
                        </div>
                        <div>
                            <h4 class="font-bold text-slate-900 text-sm group-hover:text-rose-600 transition">Báo cáo & Thống kê</h4>
                            <span class="text-[11px] text-slate-500">Phân tích kinh doanh</span>
                        </div>
                        <p class="text-[11px] text-slate-600 mt-1.5 line-clamp-2">Xem chi tiết doanh thu, lợi nhuận và xuất file báo cáo tổng hợp.</p>
                    </a>
                </div>
            </div>
            @else
            <!-- Regular User / Customer View -->
            <div class="bg-white rounded-2xl shadow-sm border border-slate-200/80 p-6 sm:p-8">
                <div class="flex flex-col md:flex-row items-start md:items-center justify-between gap-4 pb-6 border-b border-slate-100">
                    <div>
                        <h3 class="text-xl font-bold text-slate-900">Mua sắm thiết bị Apple chính hãng</h3>
                        <p class="text-sm text-slate-500 mt-1">Khám phá các sản phẩm mới nhất đang có sẵn trong cửa hàng của chúng tôi!</p>
                    </div>
                    <div class="flex items-center gap-3">
                        <a href="{{ route('products.index') }}" class="inline-flex items-center gap-2 px-5 py-2.5 bg-indigo-600 hover:bg-indigo-700 text-white font-semibold text-sm rounded-xl shadow-sm transition">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"/>
                            </svg>
                            Mua sắm ngay
                        </a>
                        <a href="{{ route('cart.index') }}" class="inline-flex items-center gap-2 px-4 py-2.5 bg-slate-100 hover:bg-slate-200 text-slate-800 font-semibold text-sm rounded-xl transition">
                            <svg class="w-4 h-4 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"/>
                            </svg>
                            <span>Xem giỏ hàng</span>
                            @php
                                $dashBannerCartCount = array_sum(array_column(session('cart', []), 'quantity'));
                            @endphp
                            @if($dashBannerCartCount > 0)
                                <span class="px-1.5 py-0.2 text-[10px] font-bold bg-indigo-600 text-white rounded-full">{{ $dashBannerCartCount }}</span>
                            @endif
                        </a>
                    </div>
                </div>

                <!-- Lối tắt nhanh dành cho Người dùng -->
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 mt-6">
                    <a href="{{ route('user.categories') }}" class="group p-4 bg-slate-50/70 hover:bg-white rounded-xl border border-slate-200/80 hover:border-amber-400 hover:shadow-md transition">
                        <div class="flex items-center gap-3">
                            <div class="w-10 h-10 rounded-lg bg-amber-50 text-amber-600 flex items-center justify-center border border-amber-200/60 group-hover:scale-105 transition">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 10h16M4 14h16M4 18h16"/>
                                </svg>
                            </div>
                            <div>
                                <h4 class="font-bold text-sm text-slate-900 group-hover:text-amber-600 transition">Danh mục</h4>
                                <p class="text-xs text-slate-500">Phân loại sản phẩm</p>
                            </div>
                        </div>
                    </a>

                    <a href="{{ route('user.orders') }}" class="group p-4 bg-slate-50/70 hover:bg-white rounded-xl border border-slate-200/80 hover:border-emerald-400 hover:shadow-md transition">
                        <div class="flex items-center gap-3">
                            <div class="w-10 h-10 rounded-lg bg-emerald-50 text-emerald-600 flex items-center justify-center border border-emerald-200/60 group-hover:scale-105 transition">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"/>
                                </svg>
                            </div>
                            <div>
                                <h4 class="font-bold text-sm text-slate-900 group-hover:text-emerald-600 transition">Đơn hàng</h4>
                                <p class="text-xs text-slate-500">Lịch sử & tiến độ giao</p>
                            </div>
                        </div>
                    </a>

                    <a href="{{ route('cart.index') }}" class="group p-4 bg-slate-50/70 hover:bg-white rounded-xl border border-slate-200/80 hover:border-indigo-400 hover:shadow-md transition">
                        <div class="flex items-center gap-3">
                            <div class="w-10 h-10 rounded-lg bg-indigo-50 text-indigo-600 flex items-center justify-center border border-indigo-200/60 group-hover:scale-105 transition">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"/>
                                </svg>
                            </div>
                            <div>
                                <h4 class="font-bold text-sm text-slate-900 group-hover:text-indigo-600 transition">Giỏ hàng</h4>
                                <p class="text-xs text-slate-500">Mặt hàng đã chọn</p>
                            </div>
                        </div>
                    </a>

                    <a href="{{ route('compare.index') }}" class="group p-4 bg-slate-50/70 hover:bg-white rounded-xl border border-slate-200/80 hover:border-blue-400 hover:shadow-md transition">
                        <div class="flex items-center gap-3">
                            <div class="w-10 h-10 rounded-lg bg-blue-50 text-blue-600 flex items-center justify-center border border-blue-200/60 group-hover:scale-105 transition">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/>
                                </svg>
                            </div>
                            <div>
                                <h4 class="font-bold text-sm text-slate-900 group-hover:text-blue-600 transition">So sánh</h4>
                                <p class="text-xs text-slate-500">So sánh thông số</p>
                            </div>
                        </div>
                    </a>
                </div>

                @php
                    $displayProducts = \App\Models\Product::with('category')->where('stock', '>', 0)->latest()->take(4)->get();
                @endphp

                @if($displayProducts->count() > 0)
                <div class="mt-6">
                    <div class="flex items-center justify-between mb-4">
                        <div>
                            <h4 class="text-sm font-bold text-slate-900 uppercase tracking-wider">Sản phẩm nổi bật hôm nay</h4>
                            <p class="text-xs text-slate-500 mt-0.5">Bấm vào sản phẩm để xem thông tin chi tiết và đặt hàng</p>
                        </div>
                        <a href="{{ route('products.index') }}" class="text-xs font-semibold text-indigo-600 hover:text-indigo-800 transition inline-flex items-center gap-1">
                            Xem tất cả
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                            </svg>
                        </a>
                    </div>
                    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
                        @foreach($displayProducts as $prod)
                        <div class="bg-slate-50/70 border border-slate-200/70 rounded-xl p-4 flex flex-col justify-between hover:shadow-md hover:border-indigo-200 transition group">
                            <div>
                                <a href="{{ route('products.show', $prod->id) }}" class="block" title="Xem chi tiết {{ $prod->name }}">
                                    <div class="w-full h-36 rounded-lg mb-3 overflow-hidden bg-white border border-slate-200/50 flex items-center justify-center">
                                        @if(!empty($prod->image_url))
                                            <img src="{{ $prod->image_url }}" alt="{{ $prod->name }}" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300" onerror="this.onerror=null; this.src='https://images.unsplash.com/photo-1526170375885-4d8ecf77b99f?w=400&auto=format&fit=crop&q=80';">
                                        @else
                                            <div class="text-3xl text-slate-300">
                                                
                                            </div>
                                        @endif
                                    </div>
                                    <span class="text-[11px] font-semibold text-indigo-600 bg-indigo-50 px-2 py-0.5 rounded-md">
                                        {{ $prod->category->name ?? 'Apple' }}
                                    </span>
                                    <h5 class="font-bold text-slate-900 group-hover:text-indigo-600 text-sm mt-2 line-clamp-1 transition">{{ $prod->name }}</h5>
                                </a>
                                <p class="text-indigo-600 font-extrabold text-base mt-1">{{ number_format($prod->price, 0, ',', '.') }} đ</p>
                            </div>
                            <div class="flex items-center gap-2 mt-3">
                                <a href="{{ route('products.show', $prod->id) }}" class="flex-1 text-center py-2 bg-slate-100 hover:bg-slate-200 hover:text-indigo-600 text-slate-700 font-medium text-xs rounded-lg transition" title="Xem chi tiết {{ $prod->name }}">
                                    Xem chi tiết
                                </a>
                                <form action="{{ route('cart.add', $prod->id) }}" method="POST" class="flex-1">
                                    @csrf
                                    <button type="submit" class="w-full py-2 bg-indigo-600 hover:bg-indigo-700 text-white font-medium text-xs rounded-lg transition shadow-xs cursor-pointer">
                                        Thêm vào giỏ
                                    </button>
                                </form>
                            </div>
                        </div>
                        @endforeach
                    </div>
                </div>
                @endif
            </div>
            @endif
        </div>
    </div>
</x-app-layout>
