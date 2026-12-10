<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col lg:flex-row justify-between items-start lg:items-center gap-4 mb-6">
            <div>
                <!-- Breadcrumb -->
                <p class="text-xs text-slate-500 mb-1">Trang chủ / <span class="text-slate-800 font-medium">Thống kê</span></p>
                <!-- Title -->
                <h1 class="text-2xl font-bold text-slate-900 flex flex-wrap items-center gap-2">
                    <span>Thống kê & Báo cáo</span>
                    @if($range !== 'all')
                        <span class="text-xs font-semibold px-2.5 py-0.5 rounded-full bg-indigo-50 text-indigo-700 border border-indigo-200">
                            {{ $rangeLabel }}
                        </span>
                    @endif
                </h1>
                <!-- Subtitle -->
                <p class="text-sm text-slate-500 mt-1">Hệ thống biểu đồ trực quan phân tích doanh thu, cơ cấu đơn hàng và sản phẩm bán chạy</p>
            </div>

            <!-- Bộ lọc thời gian (Date Range Filter) -->
            <div id="statistics-header-actions" class="flex flex-wrap items-center gap-3">
                <form id="dateRangeFilterForm" method="GET" action="{{ url()->current() }}" class="flex flex-wrap items-center gap-2">
                    <!-- Dropdown chọn nhanh khoảng thời gian -->
                    <div class="inline-flex items-center bg-white border border-gray-300 rounded-xl px-2 py-1 shadow-sm hover:border-indigo-400 transition">
                        <div class="text-indigo-600 mr-1.5 flex items-center">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                            </svg>
                        </div>
                        <select id="dateRangeSelect" name="range" class="text-xs font-semibold text-gray-700 bg-transparent border-0 focus:ring-0 py-1 pl-1 pr-7 cursor-pointer rounded-lg">
                            <option value="today" {{ $range === 'today' ? 'selected' : '' }}>Hôm nay</option>
                            <option value="7_days" {{ $range === '7_days' ? 'selected' : '' }}>7 ngày qua (Các ngày trong tuần)</option>
                            <option value="this_month" {{ $range === 'this_month' ? 'selected' : '' }}>Tháng này (Các ngày trong tháng)</option>
                            <option value="this_year" {{ $range === 'this_year' ? 'selected' : '' }}>Năm nay (12 tháng)</option>
                            <option value="custom" {{ $range === 'custom' ? 'selected' : '' }}>Tùy chọn khoảng ngày...</option>
                            <option value="all" {{ $range === 'all' ? 'selected' : '' }}>Tất cả thời gian</option>
                        </select>
                    </div>

                    <!-- Hộp chọn từ ngày - đến ngày -->
                    <div id="customDateRangeBox" class="{{ $range === 'custom' ? 'flex' : 'hidden' }} items-center gap-1.5 bg-white border border-gray-300 rounded-xl px-2.5 py-1 shadow-sm">
                        <span class="text-xs text-gray-500 font-medium whitespace-nowrap">Từ:</span>
                        <input type="date" id="inputFromDate" name="from_date" value="{{ $fromDate ?? '' }}" class="text-xs border border-gray-200 rounded-lg py-1 px-2 text-gray-700 focus:ring-1 focus:ring-indigo-500">
                        <span class="text-xs text-gray-500 font-medium whitespace-nowrap">Đến:</span>
                        <input type="date" id="inputToDate" name="to_date" value="{{ $toDate ?? '' }}" class="text-xs border border-gray-200 rounded-lg py-1 px-2 text-gray-700 focus:ring-1 focus:ring-indigo-500">
                        <button type="submit" id="btnSubmitCustomDate" class="px-2.5 py-1 bg-indigo-600 hover:bg-indigo-700 text-white text-xs font-semibold rounded-lg shadow-sm transition">
                            Áp dụng
                        </button>
                    </div>
                </form>

                <!-- Nút Cập nhật mốc thời gian -->
                <div class="text-xs text-gray-500 bg-white px-3 py-2 rounded-xl border border-gray-200 shadow-sm flex items-center gap-1.5 whitespace-nowrap">
                    <span class="w-2 h-2 rounded-full bg-emerald-500 animate-pulse"></span>
                    <span id="statLastUpdated">Cập nhật: {{ now()->format('d/m/Y H:i') }}</span>
                </div>
            </div>
        </div>
    </x-slot>

    <!-- Thư viện Chart.js (ưu tiên local offline, dự phòng CDN) -->
    <script src="{{ asset('js/chart.min.js') }}"></script>
    <script>
        if (typeof Chart === 'undefined') {
            document.write('<script src="https://cdn.jsdelivr.net/npm/chart.js"><\/script>');
        }
    </script>

    <div class="py-6">
        <div id="statistics-content" class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
            <!-- Dữ liệu JSON cho Chart.js tự động cập nhật khi lọc AJAX -->
            <script id="statisticsDataJson" type="application/json">
                {
                    "chartStats": @json($chartStats),
                    "orderStatusStats": @json($orderStatusStats),
                    "topProducts10": @json($topProducts10),
                    "topProducts5": @json($topProducts5),
                    "totalRevenue": {{ (float) $totalRevenue }},
                    "totalOrders": {{ (int) $totalOrders }},
                    "totalInventoryStock": {{ (int) $totalInventoryStock }}
                }
            </script>

            <!-- Thanh tùy chọn nhanh (Quick Pills) & Thông tin bộ lọc hiện tại -->
            <div class="bg-white p-3.5 rounded-2xl border border-gray-200 shadow-sm flex flex-col md:flex-row justify-between items-start md:items-center gap-3">
                <div class="flex flex-wrap items-center gap-1.5 text-xs font-semibold">
                    <span class="text-gray-400 font-medium mr-1 flex items-center gap-1">
                        <svg class="w-4 h-4 text-indigo-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2.586a1 1 0 01-.293.707l-6.414 6.414a1 1 0 00-.293.707V17l-4 4v-6.586a1 1 0 00-.293-.707L3.293 7.293A1 1 0 013 6.586V4z"/>
                        </svg>
                        Khoảng thời gian:
                    </span>
                    <button type="button" data-range="today" class="quick-filter-btn px-3 py-1.5 rounded-lg transition {{ $range === 'today' ? 'bg-indigo-600 text-white shadow-sm' : 'bg-gray-100 text-gray-700 hover:bg-gray-200' }}">
                        Hôm nay
                    </button>
                    <button type="button" data-range="7_days" class="quick-filter-btn px-3 py-1.5 rounded-lg transition {{ $range === '7_days' ? 'bg-indigo-600 text-white shadow-sm' : 'bg-gray-100 text-gray-700 hover:bg-gray-200' }}">
                        7 ngày qua
                    </button>
                    <button type="button" data-range="this_month" class="quick-filter-btn px-3 py-1.5 rounded-lg transition {{ $range === 'this_month' ? 'bg-indigo-600 text-white shadow-sm' : 'bg-gray-100 text-gray-700 hover:bg-gray-200' }}">
                        Tháng này
                    </button>
                    <button type="button" data-range="this_year" class="quick-filter-btn px-3 py-1.5 rounded-lg transition {{ $range === 'this_year' ? 'bg-indigo-600 text-white shadow-sm' : 'bg-gray-100 text-gray-700 hover:bg-gray-200' }}">
                        Năm nay
                    </button>
                    <button type="button" data-range="custom" class="quick-filter-btn px-3 py-1.5 rounded-lg transition {{ $range === 'custom' ? 'bg-indigo-600 text-white shadow-sm' : 'bg-gray-100 text-gray-700 hover:bg-gray-200' }}">
                        Tùy chọn khoảng ngày
                    </button>
                    <button type="button" data-range="all" class="quick-filter-btn px-3 py-1.5 rounded-lg transition {{ $range === 'all' ? 'bg-indigo-600 text-white shadow-sm' : 'bg-gray-100 text-gray-700 hover:bg-gray-200' }}">
                        Tất cả
                    </button>
                </div>

                <div class="flex items-center gap-2 text-xs">
                    <span class="text-gray-500">Đang lọc theo:</span>
                    <span class="font-bold text-indigo-700 bg-indigo-50 px-2.5 py-1 rounded-lg border border-indigo-100">
                        {{ $rangeLabel }}
                    </span>
                    @if($range !== 'all')
                        <a href="{{ url()->current() }}" class="text-gray-400 hover:text-rose-600 transition ml-1" title="Đặt lại về Tất cả thời gian">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                            </svg>
                        </a>
                    @endif
                </div>
            </div>

            <!-- 4 Top KPI Cards -->
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">
                <!-- Revenue Card -->
                <div class="bg-white p-5 rounded-xl border border-slate-200/80 shadow-sm flex justify-between items-start hover:shadow-md transition">
                    <div>
                        <p class="text-xs font-semibold uppercase tracking-wider text-slate-500" style="color: #475569;">TỔNG DOANH THU</p>
                        <h3 class="text-2xl font-bold text-slate-900 mt-2" style="color: #0F172A;">
                            {{ number_format($totalRevenue, 0, ',', '.') }} đ
                        </h3>
                        <p class="text-xs text-emerald-600 mt-1 font-medium">
                            {{ $range !== 'all' ? '↑ Đơn hoàn tất trong kỳ' : '↑ Từ các đơn hàng hoàn tất' }}
                        </p>
                    </div>
                    <div class="p-2.5 bg-indigo-50 text-indigo-600 rounded-lg">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                    </div>
                </div>

                <!-- Orders Card -->
                <div class="bg-white p-5 rounded-xl border border-slate-200/80 shadow-sm flex justify-between items-start hover:shadow-md transition">
                    <div>
                        <p class="text-xs font-semibold uppercase tracking-wider text-slate-500" style="color: #475569;">TỔNG ĐƠN HÀNG</p>
                        <h3 class="text-2xl font-bold text-slate-900 mt-2" style="color: #0F172A;">
                            {{ $totalOrders }} <span class="text-xs sm:text-sm font-normal text-slate-500" style="color: #475569;">đơn</span>
                        </h3>
                        <p class="text-xs text-slate-500 mt-1 font-medium">
                            {{ $ordersCompleted }} đơn đã giao thành công
                        </p>
                    </div>
                    <div class="p-2.5 bg-indigo-50 text-indigo-600 rounded-lg">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"/>
                        </svg>
                    </div>
                </div>

                <!-- Products Card: Sản phẩm tồn kho -->
                <div class="bg-white p-5 rounded-xl border border-slate-200/80 shadow-sm flex justify-between items-start hover:shadow-md transition">
                    <div>
                        <p class="text-xs font-semibold uppercase tracking-wider text-slate-500" style="color: #475569;">SẢN PHẨM TỒN KHO</p>
                        <h3 class="text-2xl font-bold text-slate-900 mt-2" style="color: #0F172A;">
                            {{ number_format($totalInventoryStock) }} <span class="text-xs sm:text-sm font-normal text-slate-500" style="color: #475569;">sản phẩm</span>
                        </h3>
                        <p class="text-xs text-slate-500 mt-1 font-medium">
                            {{ $totalProducts }} loại mặt hàng ({{ $lowStockCount }} sắp hết, {{ $outOfStockCount }} hết)
                        </p>
                    </div>
                    <div class="p-2.5 bg-indigo-50 text-indigo-600 rounded-lg">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/>
                        </svg>
                    </div>
                </div>

                <!-- Customers Card -->
                <div class="bg-white p-5 rounded-xl border border-slate-200/80 shadow-sm flex justify-between items-start hover:shadow-md transition">
                    <div>
                        <p class="text-xs font-semibold uppercase tracking-wider text-slate-500" style="color: #475569;">KHÁCH HÀNG</p>
                        <h3 class="text-2xl font-bold text-slate-900 mt-2" style="color: #0F172A;">
                            {{ $totalCustomers }} <span class="text-xs sm:text-sm font-normal text-slate-500" style="color: #475569;">người</span>
                        </h3>
                        <p class="text-xs text-slate-500 mt-1 font-medium">
                            Tài khoản khách hàng trong hệ thống
                        </p>
                    </div>
                    <div class="p-2.5 bg-indigo-50 text-indigo-600 rounded-lg">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/>
                        </svg>
                    </div>
                </div>
            </div>

            <!-- ========================================== -->
            <!-- 1. BIỂU ĐỒ DOANH THU THEO THỜI GIAN (LINE / BAR) -->
            <!-- ========================================== -->
            <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-200">
                <div class="flex flex-col md:flex-row justify-between items-start md:items-center gap-4 mb-6 pb-4 border-b border-gray-100">
                    <div>
                        <div class="flex items-center gap-2">
                            <span class="w-2.5 h-6 rounded-full bg-indigo-600 inline-block"></span>
                            <h3 class="font-bold text-lg text-gray-900">
                                1. Biểu đồ Doanh thu theo Thời gian
                            </h3>
                        </div>
                        <p class="text-xs text-gray-500 mt-1 pl-4.5">
                            Trục X: Các ngày trong tuần/tháng | Trục Y: Số tiền doanh thu (VND) - Giúp Admin theo dõi xu hướng tăng/giảm doanh thu
                        </p>
                    </div>

                    <!-- Thanh điều khiển: Chuyển đổi Line Chart / Bar Chart & Đơn vị -->
                    <div class="flex flex-wrap items-center gap-2.5">
                        <span class="text-xs font-semibold px-2.5 py-1 bg-indigo-50 text-indigo-700 rounded-lg border border-indigo-100">
                            Đơn vị: VNĐ
                        </span>

                        <div class="inline-flex rounded-xl p-1 bg-gray-100 border border-gray-200 text-xs font-semibold">
                            <button type="button" id="btnRevenueLine" class="revenue-type-btn px-3 py-1 rounded-lg transition-all bg-white text-indigo-600 shadow-sm" data-type="line">
                                <span class="flex items-center gap-1.5">
                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 12l3-3 3 3 4-4M8 21l4-4 4 4M3 4h18M4 4h16v12a1 1 0 01-1 1H5a1 1 0 01-1-1V4z"/>
                                    </svg>
                                    Đường (Line)
                                </span>
                            </button>
                            <button type="button" id="btnRevenueBar" class="revenue-type-btn px-3 py-1 rounded-lg transition-all text-gray-600 hover:text-gray-900" data-type="bar">
                                <span class="flex items-center gap-1.5">
                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/>
                                    </svg>
                                    Cột (Bar)
                                </span>
                            </button>
                        </div>
                    </div>
                </div>

                <!-- Thống kê nhanh dưới tiêu đề biểu đồ -->
                <div class="grid grid-cols-2 sm:grid-cols-3 gap-3 mb-6 bg-gray-50/70 p-3 rounded-xl border border-gray-100 text-xs">
                    <div>
                        <span class="text-gray-400 block">Doanh thu cao nhất trong kỳ:</span>
                        <span class="font-bold text-gray-800 text-sm sm:text-base text-emerald-600">{{ number_format($maxChartRevenue, 0, ',', '.') }} ₫</span>
                    </div>
                    <div>
                        <span class="text-gray-400 block">Tổng doanh thu kỳ lọc:</span>
                        <span class="font-bold text-gray-800 text-sm sm:text-base text-indigo-600">{{ number_format($totalRevenue, 0, ',', '.') }} ₫</span>
                    </div>
                    <div class="col-span-2 sm:col-span-1">
                        <span class="text-gray-400 block">Số mốc thời gian ghi nhận:</span>
                        <span class="font-bold text-gray-800 text-sm sm:text-base">{{ count($chartStats) }} mốc</span>
                    </div>
                </div>

                <!-- Canvas Chart.js cho Biểu đồ Doanh thu -->
                <div class="relative w-full h-80 sm:h-96">
                    <canvas id="revenueChartCanvas"></canvas>
                </div>
            </div>

            <!-- ========================================== -->
            <!-- 2. BIỂU ĐỒ CƠ CẤU ĐƠN HÀNG (PIE/DONUT) & 3. TOP SẢN PHẨM (HORIZONTAL BAR) -->
            <!-- ========================================== -->
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
                <!-- 2. Biểu đồ Cơ cấu Đơn hàng theo Trạng thái (Pie / Donut Chart) -->
                <div class="lg:col-span-5 bg-white p-6 rounded-2xl shadow-sm border border-gray-200 flex flex-col justify-between">
                    <div>
                        <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-3 mb-5 pb-3 border-b border-gray-100">
                            <div>
                                <div class="flex items-center gap-2">
                                    <span class="w-2.5 h-6 rounded-full bg-blue-600 inline-block"></span>
                                    <h3 class="font-bold text-base sm:text-lg text-gray-900">
                                        2. Cơ cấu Đơn hàng theo Trạng thái
                                    </h3>
                                </div>
                                <p class="text-xs text-gray-500 mt-1 pl-4.5">Tỷ lệ % các trạng thái đơn: Chờ xử lý, Đang giao, Hoàn tất, Hủy</p>
                            </div>

                            <!-- Nút chuyển Donut / Pie -->
                            <div class="inline-flex rounded-xl p-1 bg-gray-100 border border-gray-200 text-xs font-semibold">
                                <button type="button" id="btnOrderStatusDonut" class="order-status-type-btn px-2.5 py-1 rounded-lg transition-all bg-white text-blue-600 shadow-sm" data-type="doughnut">
                                    Donut
                                </button>
                                <button type="button" id="btnOrderStatusPie" class="order-status-type-btn px-2.5 py-1 rounded-lg transition-all text-gray-600 hover:text-gray-900" data-type="pie">
                                    Pie
                                </button>
                            </div>
                        </div>

                        <!-- Canvas Donut/Pie Chart -->
                        <div class="relative w-full h-64 flex items-center justify-center my-2">
                            <canvas id="orderStatusChartCanvas"></canvas>
                        </div>
                    </div>

                    <!-- Bảng thống kê chi tiết & tỷ lệ % bên dưới biểu đồ -->
                    <div class="mt-6 pt-4 border-t border-gray-100 space-y-2.5">
                        @foreach($orderStatusStats as $stat)
                            <div class="flex items-center justify-between text-xs p-2 rounded-xl hover:bg-gray-50 transition">
                                <div class="flex items-center gap-2">
                                    <span class="w-3 h-3 rounded-full shrink-0" style="background-color: {{ $stat['color'] }};"></span>
                                    <span class="font-semibold text-gray-800">{{ $stat['label'] }}</span>
                                    <span class="text-gray-400">({{ $stat['status'] }})</span>
                                </div>
                                <div class="flex items-center gap-3">
                                    <span class="font-bold text-gray-900">{{ $stat['count'] }} đơn</span>
                                    <span class="font-bold px-2 py-0.5 rounded-full" style="background-color: {{ $stat['color'] }}18; color: {{ $stat['color'] }};">
                                        {{ $stat['percentage'] }}%
                                    </span>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>

                <!-- 3. Biểu đồ Top Sản phẩm Bán chạy (Horizontal Bar Chart) -->
                <div class="lg:col-span-7 bg-white p-6 rounded-2xl shadow-sm border border-gray-200 flex flex-col justify-between">
                    <div>
                        <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-3 mb-5 pb-3 border-b border-gray-100">
                            <div>
                                <div class="flex items-center gap-2">
                                    <span class="w-2.5 h-6 rounded-full bg-emerald-600 inline-block"></span>
                                    <h3 class="font-bold text-base sm:text-lg text-gray-900">
                                        3. Top Sản phẩm Bán chạy
                                    </h3>
                                </div>
                                <p class="text-xs text-gray-500 mt-1 pl-4.5">Hiển thị Top 5 hoặc Top 10 sản phẩm có số lượng bán ra nhiều nhất</p>
                            </div>

                            <!-- Các nút chọn Top 5 / Top 10 & Chế độ xem -->
                            <div class="flex items-center gap-2">
                                <div class="inline-flex rounded-xl p-1 bg-gray-100 border border-gray-200 text-xs font-semibold">
                                    <button type="button" id="btnTop5" class="top-limit-btn px-2.5 py-1 rounded-lg transition-all bg-white text-emerald-600 shadow-sm" data-limit="5">
                                        Top 5
                                    </button>
                                    <button type="button" id="btnTop10" class="top-limit-btn px-2.5 py-1 rounded-lg transition-all text-gray-600 hover:text-gray-900" data-limit="10">
                                        Top 10
                                    </button>
                                </div>
                            </div>
                        </div>

                        <!-- Canvas Horizontal Bar Chart -->
                        <div class="relative w-full h-72 sm:h-80">
                            <canvas id="topProductsChartCanvas"></canvas>
                        </div>
                    </div>

                    <!-- Danh sách tóm tắt Top sản phẩm bán chạy -->
                    <div class="mt-4 pt-3 border-t border-gray-100">
                        <div class="flex items-center justify-between text-xs font-semibold text-gray-500 mb-2">
                            <span>Bảng xếp hạng sản phẩm dẫn đầu:</span>
                            <span class="text-[11px] text-gray-400">Đơn vị: Số lượng (sp) & Doanh thu (₫)</span>
                        </div>
                        <div id="topProductsRankList" class="grid grid-cols-1 sm:grid-cols-2 gap-2 text-xs">
                            @foreach($topProducts5 as $index => $prod)
                                <div class="flex items-center justify-between p-2 rounded-xl bg-gray-50 border border-gray-100">
                                    <div class="flex items-center gap-2 min-w-0 pr-2">
                                        <span class="w-5 h-5 rounded-full flex items-center justify-center font-bold text-[10px] shrink-0
                                            {{ $index === 0 ? 'bg-amber-100 text-amber-800 border border-amber-300' : ($index === 1 ? 'bg-slate-200 text-slate-800' : ($index === 2 ? 'bg-orange-100 text-orange-800' : 'bg-gray-100 text-gray-600')) }}">
                                            #{{ $index + 1 }}
                                        </span>
                                        <span class="font-medium text-gray-800 truncate" title="{{ $prod['name'] }}">
                                            {{ $prod['name'] }}
                                        </span>
                                    </div>
                                    <div class="text-right shrink-0">
                                        <span class="font-bold text-emerald-600 block">{{ $prod['quantity'] }} sp</span>
                                        <span class="text-[10px] text-gray-400 block">{{ number_format($prod['revenue'], 0, ',', '.') }} ₫</span>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>

            <!-- ========================================== -->
            <!-- 4. THÊM BẢNG DỮ LIỆU THỐNG KÊ CHI TIẾT -->
            <!-- ========================================== -->
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                <!-- Bảng 1: Top 5 Sản phẩm Bán chạy nhất -->
                <div class="bg-white rounded-2xl shadow-sm border border-gray-200 overflow-hidden flex flex-col justify-between">
                    <div>
                        <div class="p-5 border-b border-gray-100 flex justify-between items-center bg-gray-50/50">
                            <div>
                                <div class="flex items-center gap-2">
                                    <span class="w-2.5 h-6 rounded-full bg-emerald-600 inline-block"></span>
                                    <h3 class="font-bold text-base text-gray-900">
                                        Top 5 Sản phẩm Bán chạy nhất
                                    </h3>
                                </div>
                                <p class="text-xs text-gray-500 mt-1 pl-4.5">Hiển thị Ảnh, Tên sản phẩm, Danh mục, Số lượng đã bán, Tổng doanh thu mang lại</p>
                            </div>
                            <span class="text-xs font-semibold px-2.5 py-1 bg-emerald-50 text-emerald-700 rounded-lg border border-emerald-100 shrink-0">
                                Top 5 Bán chạy
                            </span>
                        </div>
                        <div class="overflow-x-auto">
                            <table class="min-w-full divide-y divide-gray-200 text-sm">
                                <thead class="bg-gray-50 text-xs font-semibold text-gray-500 uppercase">
                                    <tr>
                                        <th class="px-4 py-3 text-left">Ảnh</th>
                                        <th class="px-4 py-3 text-left">Tên sản phẩm</th>
                                        <th class="px-4 py-3 text-left">Danh mục</th>
                                        <th class="px-4 py-3 text-center">Số lượng bán</th>
                                        <th class="px-4 py-3 text-right">Tổng doanh thu</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-gray-100">
                                    @forelse($topProductsTable as $index => $prod)
                                        <tr class="hover:bg-gray-50/80 transition">
                                            <td class="px-4 py-3 whitespace-nowrap">
                                                <div class="relative w-12 h-12 rounded-xl overflow-hidden border border-gray-200 bg-gray-50 shrink-0">
                                                    <img src="{{ $prod['image_url'] }}" 
                                                         alt="{{ $prod['name'] }}" 
                                                         class="w-full h-full object-cover"
                                                         onerror="this.onerror=null; this.src='https://images.unsplash.com/photo-1526170375885-4d8ecf77b99f?w=400&auto=format&fit=crop&q=80';">
                                                    <span class="absolute top-0.5 left-0.5 w-4 h-4 rounded-full flex items-center justify-center font-bold text-[9px] shadow-sm
                                                        {{ $index === 0 ? 'bg-amber-400 text-amber-950' : ($index === 1 ? 'bg-slate-300 text-slate-900' : ($index === 2 ? 'bg-amber-700 text-white' : 'bg-gray-800 text-white')) }}">
                                                        {{ $index + 1 }}
                                                    </span>
                                                </div>
                                            </td>
                                            <td class="px-4 py-3 min-w-[140px]">
                                                @if(!empty($prod['product_id']))
                                                    <a href="{{ route('products.show', $prod['product_id']) }}" class="font-semibold text-gray-900 hover:text-indigo-600 transition line-clamp-2" title="{{ $prod['name'] }}">
                                                        {{ $prod['name'] }}
                                                    </a>
                                                @else
                                                    <span class="font-semibold text-gray-900 line-clamp-2" title="{{ $prod['name'] }}">{{ $prod['name'] }}</span>
                                                @endif
                                            </td>
                                            <td class="px-4 py-3 whitespace-nowrap">
                                                <span class="px-2.5 py-1 text-xs font-semibold rounded-lg bg-indigo-50 text-indigo-700 border border-indigo-100">
                                                    {{ $prod['category_name'] }}
                                                </span>
                                            </td>
                                            <td class="px-4 py-3 text-center whitespace-nowrap">
                                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-bold bg-emerald-100 text-emerald-800">
                                                    {{ $prod['quantity'] }} sp
                                                </span>
                                            </td>
                                            <td class="px-4 py-3 text-right font-black text-emerald-600 whitespace-nowrap">
                                                {{ number_format($prod['revenue'], 0, ',', '.') }} ₫
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="5" class="px-4 py-8 text-center text-gray-400">
                                                Chưa có dữ liệu sản phẩm bán ra trong khoảng thời gian này
                                            </td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

                <!-- Bảng 2: Khách hàng mua nhiều nhất -->
                <div class="bg-white rounded-2xl shadow-sm border border-gray-200 overflow-hidden flex flex-col justify-between">
                    <div>
                        <div class="p-5 border-b border-gray-100 flex justify-between items-center bg-gray-50/50">
                            <div>
                                <div class="flex items-center gap-2">
                                    <span class="w-2.5 h-6 rounded-full bg-purple-600 inline-block"></span>
                                    <h3 class="font-bold text-base text-gray-900">
                                        Khách hàng mua nhiều nhất
                                    </h3>
                                </div>
                                <p class="text-xs text-gray-500 mt-1 pl-4.5">Hiển thị Tên khách hàng, Email, Số đơn đã đặt, Tổng chi tiêu</p>
                            </div>
                            <a href="{{ route('customers.index') }}" class="text-xs font-semibold text-indigo-600 hover:text-indigo-800 shrink-0">
                                Xem tất cả &rarr;
                            </a>
                        </div>
                        <div class="overflow-x-auto">
                            <table class="min-w-full divide-y divide-gray-200 text-sm">
                                <thead class="bg-gray-50 text-xs font-semibold text-gray-500 uppercase">
                                    <tr>
                                        <th class="px-4 py-3 text-left">Tên khách hàng</th>
                                        <th class="px-4 py-3 text-left">Email</th>
                                        <th class="px-4 py-3 text-center">Số đơn đã đặt</th>
                                        <th class="px-4 py-3 text-right">Tổng chi tiêu</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-gray-100">
                                    @forelse($topCustomers as $index => $customer)
                                        <tr class="hover:bg-gray-50/80 transition">
                                            <td class="px-4 py-3 font-semibold text-gray-900 flex items-center gap-2.5 whitespace-nowrap">
                                                <div class="w-8 h-8 rounded-full bg-indigo-100 text-indigo-700 flex items-center justify-center font-bold text-xs shrink-0">
                                                    {{ mb_substr($customer->name, 0, 1) }}
                                                </div>
                                                @if(!empty($customer->user_id))
                                                    <a href="{{ route('customers.show', $customer->user_id) }}" class="hover:text-indigo-600 transition font-semibold text-gray-900">
                                                        {{ $customer->name }}
                                                    </a>
                                                @else
                                                    <span class="font-semibold text-gray-900">{{ $customer->name }}</span>
                                                @endif
                                            </td>
                                            <td class="px-4 py-3 text-gray-500 text-xs whitespace-nowrap">
                                                {{ $customer->email ?? '-' }}
                                            </td>
                                            <td class="px-4 py-3 text-center whitespace-nowrap">
                                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-bold bg-blue-100 text-blue-800">
                                                    {{ $customer->orders_count }} đơn
                                                </span>
                                            </td>
                                            <td class="px-4 py-3 text-right font-black text-emerald-600 whitespace-nowrap">
                                                {{ number_format($customer->total_spent ?? 0, 0, ',', '.') }} ₫
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="4" class="px-4 py-8 text-center text-gray-400">
                                                Chưa có khách hàng phát sinh đơn hàng trong khoảng thời gian này
                                            </td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>

            <!-- ========================================== -->
            <!-- 5. DOANH SỐ THEO DANH MỤC & ĐƠN HÀNG GẦN ĐÂY -->
            <!-- ========================================== -->
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                <!-- Doanh số theo Danh mục hàng hóa -->
                <div class="bg-white rounded-2xl shadow-sm border border-gray-200 p-6 flex flex-col justify-between">
                    <div>
                        <div class="flex justify-between items-center mb-5 pb-3 border-b border-gray-100">
                            <div>
                                <h3 class="font-bold text-base text-gray-900 flex items-center gap-2">
                                    <span class="w-2.5 h-6 rounded-full bg-indigo-600 inline-block"></span>
                                    Doanh số theo Danh mục hàng hóa
                                </h3>
                                <p class="text-xs text-gray-500 mt-1 pl-4.5">Phân bổ tỷ trọng doanh thu theo từng phân loại hàng hóa</p>
                            </div>
                            <span class="text-xs font-semibold px-2.5 py-1 bg-purple-50 text-purple-700 rounded-lg border border-purple-100">
                                {{ $categorySales->count() }} danh mục
                            </span>
                        </div>

                        @if($categorySales->count() > 0)
                            <div class="space-y-3.5">
                                @foreach($categorySales as $cat)
                                    @php
                                        $catRevenuePct = $totalCategoryRevenue > 0 ? round(($cat['revenue'] / $totalCategoryRevenue) * 100) : 0;
                                    @endphp
                                    <div class="p-3 rounded-xl border border-gray-100 bg-gray-50/60 hover:bg-white hover:shadow-sm transition">
                                        <div class="flex justify-between items-center text-sm mb-1.5">
                                            <div class="flex items-center gap-2">
                                                <span class="font-semibold text-gray-900">{{ $cat['name'] }}</span>
                                                @if($cat['items_sold'] > 0)
                                                    <span class="text-[11px] px-2 py-0.5 rounded-full bg-blue-50 text-blue-700 font-semibold">Đã bán: {{ $cat['items_sold'] }}</span>
                                                @endif
                                            </div>
                                            <span class="font-bold text-emerald-600 text-sm">
                                                {{ number_format($cat['revenue'], 0, ',', '.') }} ₫
                                                <span class="text-xs font-normal text-gray-400">({{ $catRevenuePct }}%)</span>
                                            </span>
                                        </div>
                                        <div class="w-full bg-gray-200 rounded-full h-2.5 overflow-hidden">
                                            <div class="bg-gradient-to-r from-indigo-500 via-purple-500 to-emerald-500 h-2.5 rounded-full transition-all duration-700" style="width: {{ $catRevenuePct }}%"></div>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        @else
                            <div class="text-center py-8 text-gray-400">
                                Chưa có dữ liệu danh mục trong khoảng thời gian này.
                            </div>
                        @endif
                    </div>
                </div>

                <!-- Đơn hàng gần đây trong khoảng thời gian này -->
                <div class="bg-white rounded-2xl shadow-sm border border-gray-200 overflow-hidden flex flex-col justify-between">
                    <div>
                        <div class="p-5 border-b border-gray-100 flex justify-between items-center">
                            <div>
                                <h3 class="font-bold text-base text-gray-900 flex items-center gap-2">
                                    <span class="w-2.5 h-6 rounded-full bg-blue-600 inline-block"></span>
                                    Đơn hàng trong khoảng thời gian này
                                </h3>
                                <p class="text-xs text-gray-500 mt-1 pl-4.5">Theo dõi giao dịch phát sinh gần nhất</p>
                            </div>
                            <a href="{{ route('orders.index') }}" class="text-xs font-semibold text-indigo-600 hover:text-indigo-800 shrink-0">
                                Xem tất cả &rarr;
                            </a>
                        </div>
                        <div class="overflow-x-auto">
                            <table class="min-w-full divide-y divide-gray-200 text-sm">
                                <thead class="bg-gray-50 text-xs font-semibold text-gray-500 uppercase">
                                    <tr>
                                        <th class="px-4 py-3 text-left">Mã đơn</th>
                                        <th class="px-4 py-3 text-left">Khách hàng</th>
                                        <th class="px-4 py-3 text-left">Thời gian</th>
                                        <th class="px-4 py-3 text-left">Số tiền</th>
                                        <th class="px-4 py-3 text-left">Trạng thái</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-gray-100">
                                    @forelse($recentOrders as $order)
                                        <tr class="hover:bg-gray-50">
                                            <td class="px-4 py-3 font-semibold text-indigo-600">
                                                <a href="{{ route('orders.show', $order) }}">#{{ $order->order_code }}</a>
                                            </td>
                                            <td class="px-4 py-3 text-gray-900 font-medium">
                                                {{ $order->customer_name }}
                                            </td>
                                            <td class="px-4 py-3 text-gray-500 text-xs whitespace-nowrap">
                                                {{ $order->created_at ? $order->created_at->format('d/m/Y H:i') : '-' }}
                                            </td>
                                            <td class="px-4 py-3 font-bold text-emerald-600 whitespace-nowrap">
                                                {{ number_format($order->total_amount, 0, ',', '.') }} ₫
                                            </td>
                                            <td class="px-4 py-3 whitespace-nowrap">
                                                @if($order->status === 'completed')
                                                    <span class="px-2.5 py-1 text-xs font-bold rounded-full bg-green-100 text-green-700 border border-green-200" style="background-color: #DCFCE7; color: #15803D; border-color: #BBF7D0;">Hoàn tất</span>
                                                @elseif($order->status === 'processing')
                                                    <span class="px-2.5 py-1 text-xs font-bold rounded-full bg-blue-100 text-blue-700 border border-blue-200" style="background-color: #DBEAFE; color: #1D4ED8; border-color: #BFDBFE;">Đang giao</span>
                                                @elseif($order->status === 'cancelled')
                                                    <span class="px-2.5 py-1 text-xs font-bold rounded-full bg-red-100 text-red-700 border border-red-200" style="background-color: #FEE2E2; color: #B91C1C; border-color: #FECACA;">Hủy</span>
                                                @else
                                                    <span class="px-2.5 py-1 text-xs font-bold rounded-full bg-amber-100 text-amber-700 border border-amber-200" style="background-color: #FEF3C7; color: #B45309; border-color: #FDE68A;">Chờ xử lý</span>
                                                @endif
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="5" class="px-4 py-6 text-center text-gray-400">Không có đơn hàng nào trong khoảng thời gian này</td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Script điều khiển 3 biểu đồ Chart.js và bộ lọc AJAX -->
    <script>
        // Các biến lưu trữ instance Chart.js
        let revenueChart = null;
        let orderStatusChart = null;
        let topProductsChart = null;

        // Trạng thái hiển thị hiện tại của các biểu đồ
        let currentRevenueType = 'line';
        let currentOrderStatusType = 'doughnut';
        let currentTopLimit = 5;

        document.addEventListener('DOMContentLoaded', function () {
            initStatisticFilters();
            initDashboardCharts();
        });

        window.addEventListener('popstate', function () {
            window.location.reload();
        });

        /**
         * Định dạng số tiền VND
         */
        function formatVND(amount) {
            return new Intl.NumberFormat('vi-VN').format(amount) + ' ₫';
        }

        /**
         * Khởi tạo toàn bộ 3 biểu đồ Chart.js
         */
        function initDashboardCharts() {
            if (typeof Chart === 'undefined') {
                console.warn('Chart.js chưa được tải');
                return;
            }

            const dataElement = document.getElementById('statisticsDataJson');
            if (!dataElement) return;

            let payload;
            try {
                payload = JSON.parse(dataElement.textContent);
            } catch (e) {
                console.error('Không thể parse dữ liệu JSON thống kê:', e);
                return;
            }

            const chartStats = payload.chartStats || [];
            const orderStatusStats = payload.orderStatusStats || [];
            const topProducts10 = payload.topProducts10 || [];
            const topProducts5 = payload.topProducts5 || [];

            // ==========================================
            // 1. BIỂU ĐỒ DOANH THU THEO THỜI GIAN (LINE / BAR)
            // ==========================================
            const revCanvas = document.getElementById('revenueChartCanvas');
            if (revCanvas) {
                if (revenueChart) {
                    revenueChart.destroy();
                }

                const ctxRev = revCanvas.getContext('2d');
                
                // Gradient tô màu dưới đường Line
                const lineGradient = ctxRev.createLinearGradient(0, 0, 0, 320);
                lineGradient.addColorStop(0, 'rgba(79, 70, 229, 0.32)');
                lineGradient.addColorStop(1, 'rgba(79, 70, 229, 0.0)');

                // Gradient cho cột Bar
                const barGradient = ctxRev.createLinearGradient(0, 0, 0, 320);
                barGradient.addColorStop(0, 'rgba(79, 70, 229, 0.9)');
                barGradient.addColorStop(1, 'rgba(129, 140, 248, 0.7)');

                const revLabels = chartStats.map(s => s.label);
                const revData = chartStats.map(s => s.revenue);

                revenueChart = new Chart(ctxRev, {
                    type: currentRevenueType,
                    data: {
                        labels: revLabels,
                        datasets: [{
                            label: 'Doanh thu (VND)',
                            data: revData,
                            borderColor: '#4f46e5',
                            backgroundColor: currentRevenueType === 'line' ? lineGradient : barGradient,
                            borderWidth: currentRevenueType === 'line' ? 3 : 1,
                            borderRadius: currentRevenueType === 'bar' ? 8 : 0,
                            fill: currentRevenueType === 'line',
                            tension: 0.35,
                            pointBackgroundColor: '#4f46e5',
                            pointBorderColor: '#ffffff',
                            pointBorderWidth: 2,
                            pointRadius: 4,
                            pointHoverRadius: 7,
                            pointHoverBackgroundColor: '#4338ca',
                            pointHoverBorderColor: '#ffffff',
                            pointHoverBorderWidth: 2,
                        }]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        interaction: {
                            intersect: false,
                            mode: 'index',
                        },
                        plugins: {
                            legend: {
                                display: false
                            },
                            tooltip: {
                                backgroundColor: 'rgba(17, 24, 39, 0.95)',
                                titleColor: '#ffffff',
                                bodyColor: '#ffffff',
                                titleFont: { size: 13, weight: 'bold' },
                                bodyFont: { size: 12 },
                                padding: 12,
                                boxPadding: 6,
                                cornerRadius: 10,
                                callbacks: {
                                    title: function (tooltipItems) {
                                        const idx = tooltipItems[0].dataIndex;
                                        return chartStats[idx] ? chartStats[idx].full_label : tooltipItems[0].label;
                                    },
                                    label: function (context) {
                                        return ' Doanh thu: ' + formatVND(context.raw);
                                    },
                                    afterLabel: function (context) {
                                        const idx = context.dataIndex;
                                        const orders = chartStats[idx] ? chartStats[idx].orders_count : 0;
                                        return ' Số đơn hàng: ' + orders + ' đơn';
                                    }
                                }
                            }
                        },
                        scales: {
                            x: {
                                grid: {
                                    display: false,
                                    drawBorder: false
                                },
                                ticks: {
                                    font: { size: 11, weight: '500' },
                                    color: '#6b7280'
                                }
                            },
                            y: {
                                beginAtZero: true,
                                grid: {
                                    color: 'rgba(243, 244, 246, 1)',
                                    drawBorder: false
                                },
                                ticks: {
                                    font: { size: 11 },
                                    color: '#6b7280',
                                    callback: function (val) {
                                        if (val >= 1000000000) {
                                            return (val / 1000000000).toLocaleString('vi-VN') + ' tỷ ₫';
                                        }
                                        if (val >= 1000000) {
                                            return (val / 1000000).toLocaleString('vi-VN') + ' tr ₫';
                                        }
                                        if (val >= 1000) {
                                            return (val / 1000).toLocaleString('vi-VN') + ' k ₫';
                                        }
                                        return val + ' ₫';
                                    }
                                }
                            }
                        }
                    }
                });

                // Gắn sự kiện nút chuyển đổi Line / Bar
                const btnLine = document.getElementById('btnRevenueLine');
                const btnBar = document.getElementById('btnRevenueBar');
                if (btnLine && btnBar) {
                    btnLine.onclick = function () {
                        if (currentRevenueType === 'line') return;
                        currentRevenueType = 'line';
                        btnLine.className = 'revenue-type-btn px-3 py-1 rounded-lg transition-all bg-white text-indigo-600 shadow-sm font-semibold';
                        btnBar.className = 'revenue-type-btn px-3 py-1 rounded-lg transition-all text-gray-600 hover:text-gray-900 font-semibold';
                        initDashboardCharts();
                    };
                    btnBar.onclick = function () {
                        if (currentRevenueType === 'bar') return;
                        currentRevenueType = 'bar';
                        btnBar.className = 'revenue-type-btn px-3 py-1 rounded-lg transition-all bg-white text-indigo-600 shadow-sm font-semibold';
                        btnLine.className = 'revenue-type-btn px-3 py-1 rounded-lg transition-all text-gray-600 hover:text-gray-900 font-semibold';
                        initDashboardCharts();
                    };
                }
            }

            // ==========================================
            // 2. BIỂU ĐỒ CƠ CẤU ĐƠN HÀNG (PIE / DONUT)
            // ==========================================
            const orderStatusCanvas = document.getElementById('orderStatusChartCanvas');
            if (orderStatusCanvas) {
                if (orderStatusChart) {
                    orderStatusChart.destroy();
                }

                const ctxStatus = orderStatusCanvas.getContext('2d');
                const statusLabels = orderStatusStats.map(s => s.label);
                const statusCounts = orderStatusStats.map(s => s.count);
                const statusColors = orderStatusStats.map(s => s.color);
                const statusHovers = orderStatusStats.map(s => s.hoverColor);

                orderStatusChart = new Chart(ctxStatus, {
                    type: currentOrderStatusType,
                    data: {
                        labels: statusLabels,
                        datasets: [{
                            data: statusCounts,
                            backgroundColor: statusColors,
                            hoverBackgroundColor: statusHovers,
                            borderWidth: 2,
                            borderColor: '#ffffff',
                            hoverOffset: 6
                        }]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        cutout: currentOrderStatusType === 'doughnut' ? '68%' : 0,
                        plugins: {
                            legend: {
                                position: 'bottom',
                                labels: {
                                    boxWidth: 12,
                                    boxHeight: 12,
                                    borderRadius: 4,
                                    useBorderRadius: true,
                                    font: { size: 12, weight: '500' },
                                    color: '#4b5563',
                                    padding: 14
                                }
                            },
                            tooltip: {
                                backgroundColor: 'rgba(17, 24, 39, 0.95)',
                                padding: 12,
                                cornerRadius: 10,
                                titleFont: { size: 13, weight: 'bold' },
                                bodyFont: { size: 12 },
                                callbacks: {
                                    label: function (context) {
                                        const total = context.dataset.data.reduce((a, b) => a + b, 0);
                                        const val = context.raw || 0;
                                        const pct = total > 0 ? ((val / total) * 100).toFixed(1) : 0;
                                        return ` ${context.label}: ${val} đơn (${pct}%)`;
                                    }
                                }
                            }
                        }
                    }
                });

                // Nút chuyển Donut / Pie
                const btnDonut = document.getElementById('btnOrderStatusDonut');
                const btnPie = document.getElementById('btnOrderStatusPie');
                if (btnDonut && btnPie) {
                    btnDonut.onclick = function () {
                        if (currentOrderStatusType === 'doughnut') return;
                        currentOrderStatusType = 'doughnut';
                        btnDonut.className = 'order-status-type-btn px-2.5 py-1 rounded-lg transition-all bg-white text-blue-600 shadow-sm font-semibold';
                        btnPie.className = 'order-status-type-btn px-2.5 py-1 rounded-lg transition-all text-gray-600 hover:text-gray-900 font-semibold';
                        initDashboardCharts();
                    };
                    btnPie.onclick = function () {
                        if (currentOrderStatusType === 'pie') return;
                        currentOrderStatusType = 'pie';
                        btnPie.className = 'order-status-type-btn px-2.5 py-1 rounded-lg transition-all bg-white text-blue-600 shadow-sm font-semibold';
                        btnDonut.className = 'order-status-type-btn px-2.5 py-1 rounded-lg transition-all text-gray-600 hover:text-gray-900 font-semibold';
                        initDashboardCharts();
                    };
                }
            }

            // ==========================================
            // 3. BIỂU ĐỒ TOP SẢN PHẨM BÁN CHẠY (HORIZONTAL BAR)
            // ==========================================
            const topProdCanvas = document.getElementById('topProductsChartCanvas');
            if (topProdCanvas) {
                if (topProductsChart) {
                    topProductsChart.destroy();
                }

                const currentTopProducts = currentTopLimit === 5 ? topProducts5 : topProducts10;
                const ctxProd = topProdCanvas.getContext('2d');

                // Màu sắc thanh Bar ngang: Top 1 (Vàng kim), Top 2 (Bạc), Top 3 (Đồng), Top 4+ (Emerald)
                const barColors = currentTopProducts.map((_, i) => {
                    if (i === 0) return 'rgba(245, 158, 11, 0.85)';
                    if (i === 1) return 'rgba(148, 163, 184, 0.85)';
                    if (i === 2) return 'rgba(217, 119, 6, 0.85)';
                    return 'rgba(16, 185, 129, 0.85)';
                });

                // Nhãn tên sản phẩm rút gọn nếu quá dài
                const prodLabels = currentTopProducts.map(p => {
                    const name = p.name;
                    return name.length > 24 ? name.substring(0, 22) + '...' : name;
                });
                const prodQuantities = currentTopProducts.map(p => p.quantity);

                topProductsChart = new Chart(ctxProd, {
                    type: 'bar',
                    data: {
                        labels: prodLabels,
                        datasets: [{
                            label: 'Số lượng bán ra (sp)',
                            data: prodQuantities,
                            backgroundColor: barColors,
                            borderRadius: {
                                topRight: 6,
                                bottomRight: 6,
                                topLeft: 0,
                                bottomLeft: 0
                            },
                            borderSkipped: false,
                            barPercentage: 0.72
                        }]
                    },
                    options: {
                        indexAxis: 'y', // Biểu đồ dạng thanh nằm ngang (Horizontal Bar Chart)
                        responsive: true,
                        maintainAspectRatio: false,
                        plugins: {
                            legend: {
                                display: false
                            },
                            tooltip: {
                                backgroundColor: 'rgba(17, 24, 39, 0.95)',
                                padding: 12,
                                cornerRadius: 10,
                                titleFont: { size: 13, weight: 'bold' },
                                bodyFont: { size: 12 },
                                callbacks: {
                                    title: function (tooltipItems) {
                                        const idx = tooltipItems[0].dataIndex;
                                        return currentTopProducts[idx] ? currentTopProducts[idx].name : tooltipItems[0].label;
                                    },
                                    label: function (context) {
                                        return ' Đã bán: ' + context.raw + ' sản phẩm';
                                    },
                                    afterLabel: function (context) {
                                        const idx = context.dataIndex;
                                        const rev = currentTopProducts[idx] ? currentTopProducts[idx].revenue : 0;
                                        return ' Doanh thu: ' + formatVND(rev);
                                    }
                                }
                            }
                        },
                        scales: {
                            x: {
                                beginAtZero: true,
                                grid: {
                                    color: 'rgba(243, 244, 246, 1)',
                                    drawBorder: false
                                },
                                ticks: {
                                    stepSize: 1,
                                    font: { size: 11 },
                                    color: '#6b7280',
                                    callback: function (val) {
                                        return Number.isInteger(val) ? val + ' sp' : '';
                                    }
                                }
                            },
                            y: {
                                grid: {
                                    display: false,
                                    drawBorder: false
                                },
                                ticks: {
                                    font: { size: 11, weight: '500' },
                                    color: '#374151'
                                }
                            }
                        }
                    }
                });

                // Nút chuyển Top 5 / Top 10
                const btnTop5 = document.getElementById('btnTop5');
                const btnTop10 = document.getElementById('btnTop10');
                if (btnTop5 && btnTop10) {
                    btnTop5.onclick = function () {
                        if (currentTopLimit === 5) return;
                        currentTopLimit = 5;
                        btnTop5.className = 'top-limit-btn px-2.5 py-1 rounded-lg transition-all bg-white text-emerald-600 shadow-sm font-semibold';
                        btnTop10.className = 'top-limit-btn px-2.5 py-1 rounded-lg transition-all text-gray-600 hover:text-gray-900 font-semibold';
                        updateTopRankList(topProducts5);
                        initDashboardCharts();
                    };
                    btnTop10.onclick = function () {
                        if (currentTopLimit === 10) return;
                        currentTopLimit = 10;
                        btnTop10.className = 'top-limit-btn px-2.5 py-1 rounded-lg transition-all bg-white text-emerald-600 shadow-sm font-semibold';
                        btnTop5.className = 'top-limit-btn px-2.5 py-1 rounded-lg transition-all text-gray-600 hover:text-gray-900 font-semibold';
                        updateTopRankList(topProducts10);
                        initDashboardCharts();
                    };
                }
            }
        }

        /**
         * Cập nhật danh sách bảng xếp hạng Top sản phẩm
         */
        function updateTopRankList(products) {
            const container = document.getElementById('topProductsRankList');
            if (!container) return;

            let html = '';
            products.forEach((prod, index) => {
                let badgeClass = 'bg-gray-100 text-gray-600';
                if (index === 0) badgeClass = 'bg-amber-100 text-amber-800 border border-amber-300';
                else if (index === 1) badgeClass = 'bg-slate-200 text-slate-800';
                else if (index === 2) badgeClass = 'bg-orange-100 text-orange-800';

                html += `
                    <div class="flex items-center justify-between p-2 rounded-xl bg-gray-50 border border-gray-100">
                        <div class="flex items-center gap-2 min-w-0 pr-2">
                            <span class="w-5 h-5 rounded-full flex items-center justify-center font-bold text-[10px] shrink-0 ${badgeClass}">
                                #${index + 1}
                            </span>
                            <span class="font-medium text-gray-800 truncate" title="${prod.name}">
                                ${prod.name}
                            </span>
                        </div>
                        <div class="text-right shrink-0">
                            <span class="font-bold text-emerald-600 block">${prod.quantity} sp</span>
                            <span class="text-[10px] text-gray-400 block">${formatVND(prod.revenue)}</span>
                        </div>
                    </div>
                `;
            });

            container.innerHTML = html;
        }

        /**
         * Khởi tạo bộ lọc thời gian & xử lý tải lại AJAX
         */
        function initStatisticFilters() {
            const rangeSelect = document.getElementById('dateRangeSelect');
            const customBox = document.getElementById('customDateRangeBox');
            const filterForm = document.getElementById('dateRangeFilterForm');
            const quickButtons = document.querySelectorAll('.quick-filter-btn');
            const fromInput = document.getElementById('inputFromDate');
            const toInput = document.getElementById('inputToDate');

            if (rangeSelect) {
                rangeSelect.addEventListener('change', function () {
                    const val = this.value;
                    if (val === 'custom') {
                        if (customBox) {
                            customBox.classList.remove('hidden');
                            customBox.classList.add('flex');
                            if (fromInput) fromInput.focus();
                        }
                    } else {
                        if (customBox) {
                            customBox.classList.add('hidden');
                            customBox.classList.remove('flex');
                        }
                        triggerFilter(val);
                    }
                });
            }

            quickButtons.forEach(btn => {
                btn.addEventListener('click', function () {
                    const range = this.getAttribute('data-range');
                    if (rangeSelect) {
                        rangeSelect.value = range;
                    }
                    if (range === 'custom') {
                        if (customBox) {
                            customBox.classList.remove('hidden');
                            customBox.classList.add('flex');
                            if (fromInput) fromInput.focus();
                        }
                    } else {
                        if (customBox) {
                            customBox.classList.add('hidden');
                            customBox.classList.remove('flex');
                        }
                        triggerFilter(range);
                    }
                });
            });

            if (filterForm) {
                filterForm.addEventListener('submit', function (e) {
                    e.preventDefault();
                    const range = rangeSelect ? rangeSelect.value : 'all';
                    const from = fromInput ? fromInput.value : '';
                    const to = toInput ? toInput.value : '';
                    triggerFilter(range, from, to);
                });
            }
        }

        /**
         * Thực thi lọc AJAX và cập nhật toàn bộ nội dung dashboard + các biểu đồ
         */
        function triggerFilter(range, fromDate = '', toDate = '') {
            const url = new URL(window.location.href);
            url.searchParams.set('range', range);
            if (range === 'custom') {
                if (fromDate) {
                    url.searchParams.set('from_date', fromDate);
                } else {
                    url.searchParams.delete('from_date');
                }
                if (toDate) {
                    url.searchParams.set('to_date', toDate);
                } else {
                    url.searchParams.delete('to_date');
                }
            } else {
                url.searchParams.delete('from_date');
                url.searchParams.delete('to_date');
            }

            const contentArea = document.getElementById('statistics-content');
            if (contentArea) {
                contentArea.style.opacity = '0.35';
                contentArea.style.transition = 'opacity 0.2s ease';
                contentArea.style.pointerEvents = 'none';
            }

            fetch(url.toString(), {
                headers: {
                    'X-Requested-With': 'XMLHttpRequest'
                }
            })
            .then(response => {
                if (!response.ok) {
                    throw new Error('Network error');
                }
                return response.text();
            })
            .then(html => {
                const parser = new DOMParser();
                const doc = parser.parseFromString(html, 'text/html');

                const newContent = doc.getElementById('statistics-content');
                if (newContent && contentArea) {
                    contentArea.innerHTML = newContent.innerHTML;
                }

                const newHeaderActions = doc.getElementById('statistics-header-actions');
                const curHeaderActions = document.getElementById('statistics-header-actions');
                if (newHeaderActions && curHeaderActions) {
                    curHeaderActions.innerHTML = newHeaderActions.innerHTML;
                }

                const newLastUpdated = doc.getElementById('statLastUpdated');
                const curLastUpdated = document.getElementById('statLastUpdated');
                if (newLastUpdated && curLastUpdated) {
                    curLastUpdated.textContent = newLastUpdated.textContent;
                }

                window.history.pushState({}, '', url.toString());

                // Khởi tạo lại bộ lọc và vẽ lại cả 3 biểu đồ với dữ liệu mới
                initStatisticFilters();
                initDashboardCharts();
            })
            .catch(() => {
                window.location.href = url.toString();
            })
            .finally(() => {
                if (contentArea) {
                    contentArea.style.opacity = '1';
                    contentArea.style.pointerEvents = 'auto';
                }
            });
        }
    </script>
</x-app-layout>
