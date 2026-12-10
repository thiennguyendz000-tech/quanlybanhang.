<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>@yield('title', config('app.name', 'Laravel'))</title>
        <link rel="icon" type="image/png" href="{{ asset('images/logo-icon.png') }}">

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])

        <!-- Design System Color Palette Specs -->
        <style>
            :root {
                --primary-accent: #4F46E5; /* Indigo-600 */
                --primary-accent-hover: #4338CA; /* Indigo-700 */
                --page-bg: #F8FAFC; /* Slate-50 */
                --card-table-bg: #FFFFFF; /* White */
                --text-heading: #0F172A; /* Slate-900 */
                --text-body: #334155; /* Slate-700 */
                --text-muted: #64748B; /* Slate-500 */

                /* Status Badges Palette */
                --status-completed-bg: #DCFCE7; /* Hoàn tất / Còn hàng nền */
                --status-completed-text: #15803D; /* Hoàn tất / Còn hàng chữ đậm */
                --status-processing-bg: #DBEAFE; /* Đang giao / Đang xử lý nền */
                --status-processing-text: #1D4ED8; /* Đang giao / Đang xử lý chữ đậm */
                --status-pending-bg: #FEF3C7; /* Chờ xử lý nền */
                --status-pending-text: #B45309; /* Chờ xử lý chữ đậm */
                --status-cancelled-bg: #FEE2E2; /* Hủy / Hết hàng nền */
                --status-cancelled-text: #B91C1C; /* Hủy / Hết hàng chữ đậm */
            }
            body {
                background-color: #F8FAFC;
                color: #334155;
            }
            h1, h2, h3, h4, h5, h6 {
                color: #0F172A;
            }
            .bg-slate-50 { background-color: #F8FAFC !important; }
            .text-slate-900 { color: #0F172A !important; }
            .text-slate-700 { color: #334155 !important; }
            .text-slate-500 { color: #64748B !important; }
            .text-slate-600 { color: #475569 !important; }
            .bg-indigo-600 { background-color: #4F46E5 !important; }
            .hover\:bg-indigo-700:hover { background-color: #4338CA !important; }
            .text-indigo-600 { color: #4F46E5 !important; }
            .border-indigo-600 { border-color: #4F46E5 !important; }
            .border-slate-100 { border-color: #F1F5F9 !important; }
            .border-slate-200 { border-color: #E2E8F0 !important; }

            /* Status Badges Unified Classes */
            .badge-status-completed, .badge-status-instock {
                background-color: #DCFCE7 !important;
                color: #15803D !important;
                border-color: #BBF7D0 !important;
            }
            .badge-status-processing, .badge-status-delivering {
                background-color: #DBEAFE !important;
                color: #1D4ED8 !important;
                border-color: #BFDBFE !important;
            }
            .badge-status-pending {
                background-color: #FEF3C7 !important;
                color: #B45309 !important;
                border-color: #FDE68A !important;
            }
            .badge-status-cancelled, .badge-status-outofstock {
                background-color: #FEE2E2 !important;
                color: #B91C1C !important;
                border-color: #FECACA !important;
            }
            .border-slate-200\/80 {
                border-color: rgba(226, 232, 240, 0.8) !important;
            }
            .pl-9 {
                padding-left: 2.25rem !important;
            }
            .hover\:bg-slate-100:hover {
                background-color: #F1F5F9 !important;
            }
            .hover\:bg-indigo-50:hover {
                background-color: #EEF2FF !important;
            }
            .hover\:bg-red-50:hover {
                background-color: #FEF2F2 !important;
            }
        </style>
    </head>
    <body class="font-sans antialiased bg-slate-50 text-slate-700">
        <div class="min-h-screen bg-slate-50">
            @include('layouts.navigation')

            <!-- Page Heading -->
            @isset($header)
                <header class="bg-white border-b border-slate-200 shadow-xs">
                    <div class="max-w-7xl mx-auto py-6 px-4 sm:px-6 lg:px-8">
                        {{ $header }}
                    </div>
                </header>
            @endisset

            <!-- Page Content -->
            <main class="py-8">
                @if (session('success'))
                    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 mb-4">
                        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative" role="alert">
                            <span class="block sm:inline">{{ session('success') }}</span>
                        </div>
                    </div>
                @endif
                @if (session('error'))
                    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 mb-4">
                        <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative" role="alert">
                            <span class="block sm:inline">{{ session('error') }}</span>
                        </div>
                    </div>
                @endif
                {{ $slot ?? '' }}
                @yield('content')
            </main>

            <!-- CellphoneS-Inspired Footer -->
            <footer class="bg-white border-t border-slate-200 mt-12 text-slate-600 text-xs">
                <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-8">
                        <!-- Cột 1: Tổng đài hỗ trợ -->
                        <div class="space-y-3">
                            <h4 class="text-sm font-bold text-slate-900 uppercase tracking-wider">Tổng đài hỗ trợ miễn phí</h4>
                            <ul class="space-y-1.5 text-xs text-slate-600">
                                <li>Gọi mua hàng: <a href="tel:18002097" class="font-bold text-[#d70018] hover:underline">1800.2097</a> (7h30 - 22h00)</li>
                                <li>Khiếu nại: <a href="tel:18002063" class="font-bold text-slate-800 hover:underline">1800.2063</a> (8h00 - 21h30)</li>
                                <li>Bảo hành: <a href="tel:18002064" class="font-bold text-slate-800 hover:underline">1800.2064</a> (8h00 - 21h00)</li>
                            </ul>
                            <div class="pt-2">
                                <h5 class="text-xs font-bold text-slate-800 uppercase mb-2">Phương thức thanh toán</h5>
                                <div class="flex flex-wrap gap-1.5 items-center">
                                    <span class="px-2 py-1 bg-slate-100 border border-slate-200 rounded font-bold text-[10px] text-slate-700">VNPAY</span>
                                    <span class="px-2 py-1 bg-pink-50 border border-pink-200 rounded font-bold text-[10px] text-pink-600">MoMo</span>
                                    <span class="px-2 py-1 bg-blue-50 border border-blue-200 rounded font-bold text-[10px] text-blue-600">ZaloPay</span>
                                    <span class="px-2 py-1 bg-slate-100 border border-slate-200 rounded font-bold text-[10px] text-slate-700">VISA</span>
                                    <span class="px-2 py-1 bg-slate-100 border border-slate-200 rounded font-bold text-[10px] text-slate-700">MasterCard</span>
                                    <span class="px-2 py-1 bg-emerald-50 border border-emerald-200 rounded font-bold text-[10px] text-emerald-700">Trả góp 0%</span>
                                </div>
                            </div>
                        </div>

                        <!-- Cột 2: Thông tin và chính sách -->
                        <div class="space-y-3">
                            <h4 class="text-sm font-bold text-slate-900 uppercase tracking-wider">Thông tin & Chính sách</h4>
                            <ul class="space-y-2 text-xs text-slate-600">
                                <li><a href="#" class="hover:text-[#d70018] transition">Mua hàng và thanh toán Online</a></li>
                                <li><a href="#" class="hover:text-[#d70018] transition">Mua hàng trả góp Online</a></li>
                                <li><a href="#" class="hover:text-[#d70018] transition">Chính sách giao hàng toàn quốc</a></li>
                                <li><a href="#" class="hover:text-[#d70018] transition">Tra cứu hóa đơn điện tử</a></li>
                                <li><a href="#" class="hover:text-[#d70018] transition">Chính sách bảo hành và đổi trả</a></li>
                                <li><a href="#" class="hover:text-[#d70018] transition">Chính sách bảo mật thông tin</a></li>
                            </ul>
                        </div>

                        <!-- Cột 3: Dịch vụ và hệ thống -->
                        <div class="space-y-3">
                            <h4 class="text-sm font-bold text-slate-900 uppercase tracking-wider">Dịch vụ & Khách hàng</h4>
                            <ul class="space-y-2 text-xs text-slate-600">
                                <li><a href="#" class="hover:text-[#d70018] transition">Khách hàng doanh nghiệp (B2B)</a></li>
                                <li><a href="#" class="hover:text-[#d70018] transition">Ưu đãi thanh toán đối tác ngân hàng</a></li>
                                <li><a href="#" class="hover:text-[#d70018] transition">Quy chế hoạt động sàn TMĐT</a></li>
                                <li><a href="#" class="hover:text-[#d70018] transition">Tuyển dụng nhân tài mới nhất</a></li>
                                <li><a href="#" class="hover:text-[#d70018] transition">Hệ thống 120 cửa hàng trên toàn quốc</a></li>
                            </ul>
                        </div>

                        <!-- Cột 4: Kết nối & Chứng nhận -->
                        <div class="space-y-3">
                            <h4 class="text-sm font-bold text-slate-900 uppercase tracking-wider">Kết nối với LYThin Store</h4>
                            <p class="text-xs text-slate-500">Đăng ký nhận tin khuyến mãi sớm nhất từ LYThin Store.</p>
                            <div class="flex items-center gap-1.5">
                                <input type="email" placeholder="Email của bạn..." class="px-3 py-1.5 bg-slate-50 border border-slate-200 rounded-lg text-xs w-full focus:outline-none focus:border-[#d70018]">
                                <button type="button" class="px-3 py-1.5 bg-[#d70018] text-white font-bold rounded-lg hover:bg-red-700 transition shrink-0 cursor-pointer">Gửi</button>
                            </div>
                            <div class="pt-2">
                                <div class="inline-flex items-center gap-2 p-2 bg-slate-50 border border-slate-200 rounded-xl">
                                    <svg class="w-6 h-6 text-blue-600 shrink-0" fill="currentColor" viewBox="0 0 24 24">
                                        <path d="M12 1L3 5v6c0 5.55 3.84 10.74 9 12 5.16-1.26 9-6.45 9-12V5l-9-4zm-2 16l-4-4 1.41-1.41L10 14.17l6.59-6.59L18 9l-8 8z"/>
                                    </svg>
                                    <div>
                                        <span class="block text-[10px] font-black text-blue-700 uppercase tracking-wider">ĐÃ THÔNG BÁO</span>
                                        <span class="block text-[9px] text-slate-500 font-bold">BỘ CÔNG THƯƠNG</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="border-t border-slate-200 mt-8 pt-6 flex flex-col md:flex-row items-center justify-between gap-3 text-[11px] text-slate-500">
                        <p>© 2026 LYThin Store. Tất cả các quyền được bảo lưu. Phong cách bán lẻ công nghệ hàng đầu Việt Nam.</p>
                        <div class="flex items-center gap-4">
                            <a href="{{ route('products.index') }}" class="hover:text-slate-800 transition">Sản phẩm</a>
                            <a href="{{ route('compare.index') }}" class="hover:text-slate-800 transition">So sánh</a>
                            <a href="{{ route('products.index') }}" class="hover:text-slate-800 transition">Trang chủ</a>
                        </div>
                    </div>
                </div>
            </footer>
        </div>

        <!-- Nút Giỏ Hàng Nổi Ở Dưới Góc Trang (Chỉ hiển thị cho giao diện người mua / Client, loại bỏ hoàn toàn khỏi Layout Admin) -->
        @php
            $isAdminArea = request()->routeIs('admin.*')
                || request()->is('admin*')
                || request()->routeIs('staff.*')
                || request()->is('staff*')
                || (auth()->check() && auth()->user()->role === 'admin' && (
                    request()->routeIs('dashboard')
                    || request()->routeIs('categories.*')
                    || request()->routeIs('orders.*')
                    || request()->routeIs('customers.*')
                    || request()->routeIs('statistics.*')
                ));
        @endphp
        @if (!$isAdminArea)
            <a href="{{ route('cart.index') }}" 
               class="fixed bottom-6 right-24 z-50 flex items-center gap-2 bg-indigo-600 hover:bg-indigo-700 text-white px-4 py-3 sm:px-5 sm:py-3.5 rounded-full shadow-2xl transition-all duration-300 transform hover:scale-105 group focus:outline-none"
               style="position: fixed; bottom: 24px; right: 96px; z-index: 999; display: inline-flex; align-items: center; gap: 8px; background-color: #4f46e5; color: #ffffff; padding: 12px 20px; border-radius: 9999px; box-shadow: 0 10px 25px -5px rgba(79, 70, 229, 0.5), 0 8px 10px -6px rgba(79, 70, 229, 0.5); text-decoration: none; cursor: pointer; transition: all 0.3s ease;"
               onmouseover="this.style.backgroundColor='#4338ca'; this.style.transform='scale(1.06)';"
               onmouseout="this.style.backgroundColor='#4f46e5'; this.style.transform='scale(1)';"
               title="Xem giỏ hàng">
                <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24" style="width: 20px; height: 20px;">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"/>
                </svg>
                <span style="font-weight: 600; font-size: 14px; letter-spacing: 0.02em;">Giỏ hàng</span>
                @php
                    $floatingCartCount = array_sum(array_column(session('cart', []), 'quantity'));
                @endphp
                <span data-cart-badge style="background-color: #ef4444; color: #ffffff; font-size: 11px; font-weight: 700; border-radius: 9999px; height: 20px; min-width: 20px; padding: 0 5px; display: {{ $floatingCartCount > 0 ? 'inline-flex' : 'none' }}; align-items: center; justify-content: center; line-height: 1;">
                    {{ $floatingCartCount > 99 ? '99+' : $floatingCartCount }}
                </span>
            </a>
        @endif

        <!-- Floating Back to Top Button (Yêu cầu E: Nút cuộn lên đầu trang) -->
        <button type="button" 
                id="backToTopBtn" 
                onclick="window.scrollTo({top: 0, behavior: 'smooth'})"
                class="fixed bottom-6 left-6 z-40 p-3 bg-white/95 hover:bg-white text-slate-700 hover:text-[#d70018] rounded-full shadow-lg border border-slate-200 transition-all duration-300 opacity-0 pointer-events-none transform translate-y-4 hover:scale-110 cursor-pointer"
                title="Cuộn lên đầu trang">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 10l7-7m0 0l7 7m-7-7v18"/>
            </svg>
        </button>
        <script>
            window.addEventListener('scroll', function() {
                const btn = document.getElementById('backToTopBtn');
                if (!btn) return;
                if (window.scrollY > 300) {
                    btn.classList.remove('opacity-0', 'pointer-events-none', 'translate-y-4');
                    btn.classList.add('opacity-100', 'translate-y-0');
                } else {
                    btn.classList.add('opacity-0', 'pointer-events-none', 'translate-y-4');
                    btn.classList.remove('opacity-100', 'translate-y-0');
                }
            });
        </script>

        @include('partials.chat-bubble')

        @stack('scripts')
    </body>
</html>