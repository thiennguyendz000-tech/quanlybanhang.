<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div>
                <p class="text-xs text-slate-500 mb-1">
                    <a href="{{ route('products.index') }}" class="hover:text-indigo-600 transition">Trang chủ</a>
                    <span class="mx-1">/</span>
                    <span class="text-slate-800 font-medium">Cổng Nhân viên</span>
                </p>
                <h1 class="text-2xl font-bold text-slate-900">Cổng làm việc Nhân viên</h1>
                <p class="text-sm text-slate-500 mt-1">Tiếp nhận đơn hàng, kiểm kho nhập hàng nhanh, hỗ trợ dịch vụ và tạo đơn tại quầy.</p>
            </div>

            <div class="flex flex-wrap items-center gap-2.5">
                <a href="{{ route('staff.dashboard', ['tab' => 'pos']) }}"
                   class="inline-flex items-center gap-1.5 px-4 py-2 bg-[#d70018] hover:bg-red-700 text-white rounded-xl text-xs sm:text-sm font-bold shadow-sm transition">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/>
                    </svg>
                    Tạo đơn tại quầy
                </a>
                <a href="{{ route('staff.dashboard', ['tab' => 'inventory', 'stock_filter' => 'out_of_stock']) }}"
                   class="inline-flex items-center gap-1.5 px-3.5 py-2 bg-white border border-slate-200 hover:bg-slate-50 text-slate-700 rounded-xl text-xs sm:text-sm font-semibold shadow-xs transition">
                    <svg class="w-4 h-4 text-rose-600" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/>
                    </svg>
                    Kiểm kho
                </a>
                <a href="{{ route('products.index') }}"
                   class="inline-flex items-center gap-1.5 px-3.5 py-2 bg-white border border-slate-200 hover:bg-slate-50 text-slate-700 rounded-xl text-xs sm:text-sm font-semibold shadow-xs transition">
                    Xem Cửa Hàng
                </a>
                @if(auth()->user()?->isAdmin())
                    <a href="{{ route('dashboard') }}"
                       class="inline-flex items-center gap-1.5 px-3.5 py-2 bg-indigo-600 hover:bg-indigo-700 text-white rounded-xl text-xs sm:text-sm font-semibold shadow-xs transition">
                        Về trang Admin
                    </a>
                @endif
            </div>
        </div>
    </x-slot>

    <div class="py-6 bg-slate-50 min-h-screen">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">
            <!-- Staff Welcome Banner -->
            <div class="relative overflow-hidden rounded-2xl bg-gradient-to-r from-slate-900 via-teal-950 to-emerald-950 p-6 text-white shadow-md border border-teal-900/60">
                <div class="absolute -right-12 -bottom-12 w-56 h-56 bg-emerald-400/15 rounded-full blur-3xl pointer-events-none"></div>
                <div class="relative z-10 flex flex-col md:flex-row md:items-center md:justify-between gap-4">
                    <div class="space-y-1.5">
                        <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-white/10 border border-white/15 text-xs font-semibold text-emerald-300">
                            <span class="w-2 h-2 rounded-full bg-emerald-400 animate-pulse"></span>
                            Ca làm việc trực tuyến • LYThin Store Staff Portal
                        </div>
                        <h2 class="text-xl sm:text-2xl font-extrabold tracking-tight text-white">
                            Xin chào, {{ auth()->user()->name }}!
                        </h2>
                        <p class="text-xs sm:text-sm text-slate-300">
                            Hiện có <strong class="text-amber-300">{{ $pendingOrdersCount }} đơn chờ xử lý</strong>,
                            <strong class="text-rose-300">{{ $outOfStockCount }} sản phẩm hết hàng</strong> và
                            <strong class="text-emerald-300">{{ $pendingServicesCount }} yêu cầu dịch vụ</strong> cần theo dõi.
                        </p>
                    </div>
                    <div class="flex items-center gap-3 shrink-0">
                        <div class="bg-white/10 border border-white/15 rounded-xl px-4 py-2.5 text-center">
                            <span class="block text-[10px] uppercase tracking-wider text-slate-300 font-semibold">Vai trò</span>
                            <span class="text-xs sm:text-sm font-bold text-white">
                                {{ auth()->user()->isAdmin() ? 'Quản trị viên (Admin)' : 'Nhân viên (Staff)' }}
                            </span>
                        </div>
                        <div class="bg-white/10 border border-white/15 rounded-xl px-4 py-2.5 text-center">
                            <span class="block text-[10px] uppercase tracking-wider text-slate-300 font-semibold">Hôm nay</span>
                            <span class="text-xs sm:text-sm font-bold text-emerald-300">{{ now()->format('d/m/Y') }}</span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- 4 KPI Cards -->
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
                <a href="{{ route('staff.dashboard', ['tab' => 'orders', 'order_status' => 'pending']) }}"
                   class="bg-white p-5 rounded-xl border border-slate-200/80 shadow-xs hover:shadow-md hover:border-amber-300 transition flex items-start justify-between">
                    <div>
                        <p class="text-xs font-semibold uppercase tracking-wider text-slate-500">ĐƠN CHỜ XỬ LÝ</p>
                        <h3 class="text-2xl font-extrabold text-amber-600 mt-1.5">{{ number_format($pendingOrdersCount) }}</h3>
                        <p class="text-xs text-slate-500 mt-1">Cần xác nhận & gọi khách</p>
                    </div>
                    <div class="p-2.5 rounded-xl bg-amber-50 text-amber-600">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                    </div>
                </a>

                <a href="{{ route('staff.dashboard', ['tab' => 'orders', 'order_status' => 'processing']) }}"
                   class="bg-white p-5 rounded-xl border border-slate-200/80 shadow-xs hover:shadow-md hover:border-blue-300 transition flex items-start justify-between">
                    <div>
                        <p class="text-xs font-semibold uppercase tracking-wider text-slate-500">ĐƠN ĐANG GIAO</p>
                        <h3 class="text-2xl font-extrabold text-blue-600 mt-1.5">{{ number_format($processingOrdersCount) }}</h3>
                        <p class="text-xs text-emerald-600 mt-1 font-medium">Hoàn tất hôm nay: {{ number_format($completedTodayCount) }} đơn</p>
                    </div>
                    <div class="p-2.5 rounded-xl bg-blue-50 text-blue-600">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M13 16V6a1 1 0 00-1-1H4a1 1 0 00-1 1v10a1 1 0 001 1h1m8-1a1 1 0 01-1 1H9m4-1V8a1 1 0 011-1h2.586a1 1 0 01.707.293l3.414 3.414a1 1 0 01.293.707V16a1 1 0 01-1 1h-1m-6-1a1 1 0 001 1h1M5 17a2 2 0 104 0m-4 0a2 2 0 114 0m6 0a2 2 0 104 0m-4 0a2 2 0 114 0"/>
                        </svg>
                    </div>
                </a>

                <a href="{{ route('staff.dashboard', ['tab' => 'inventory', 'stock_filter' => 'out_of_stock']) }}"
                   class="bg-white p-5 rounded-xl border border-slate-200/80 shadow-xs hover:shadow-md hover:border-rose-300 transition flex items-start justify-between">
                    <div>
                        <p class="text-xs font-semibold uppercase tracking-wider text-slate-500">CẢNH BÁO TỒN KHO</p>
                        <h3 class="text-2xl font-extrabold text-rose-600 mt-1.5">{{ number_format($outOfStockCount) }} <span class="text-xs font-semibold text-slate-500">hết hàng</span></h3>
                        <p class="text-xs text-amber-600 mt-1 font-medium">{{ number_format($lowStockCount) }} sản phẩm sắp hết (&le;5)</p>
                    </div>
                    <div class="p-2.5 rounded-xl bg-rose-50 text-rose-600">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
                        </svg>
                    </div>
                </a>

                <a href="{{ route('staff.dashboard', ['tab' => 'services']) }}"
                   class="bg-white p-5 rounded-xl border border-slate-200/80 shadow-xs hover:shadow-md hover:border-emerald-300 transition flex items-start justify-between">
                    <div>
                        <p class="text-xs font-semibold uppercase tracking-wider text-slate-500">DỊCH VỤ CHỜ DUYỆT</p>
                        <h3 class="text-2xl font-extrabold text-emerald-600 mt-1.5">{{ number_format($pendingServicesCount) }}</h3>
                        <p class="text-xs text-slate-500 mt-1">Thu cũ • S-Student • Trả góp</p>
                    </div>
                    <div class="p-2.5 rounded-xl bg-emerald-50 text-emerald-600">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                    </div>
                </a>
            </div>

            <!-- Workspace Navigation Tabs -->
            <div class="bg-white rounded-2xl border border-slate-200/80 shadow-xs overflow-hidden">
                <div class="px-4 sm:px-6 pt-3 border-b border-slate-200 flex items-center gap-2 overflow-x-auto no-scrollbar">
                    <a href="{{ route('staff.dashboard', ['tab' => 'orders']) }}"
                       class="inline-flex items-center gap-2 px-4 py-3 text-xs sm:text-sm font-bold border-b-2 whitespace-nowrap transition {{ $activeTab === 'orders' ? 'border-emerald-600 text-emerald-700' : 'border-transparent text-slate-500 hover:text-slate-800' }}">
                        <span>Xử lý Đơn hàng</span>
                        @if($pendingOrdersCount > 0)
                            <span class="px-2 py-0.5 rounded-full text-[10px] font-extrabold bg-amber-100 text-amber-800">{{ $pendingOrdersCount }}</span>
                        @endif
                    </a>

                    <a href="{{ route('staff.dashboard', ['tab' => 'inventory']) }}"
                       class="inline-flex items-center gap-2 px-4 py-3 text-xs sm:text-sm font-bold border-b-2 whitespace-nowrap transition {{ $activeTab === 'inventory' ? 'border-emerald-600 text-emerald-700' : 'border-transparent text-slate-500 hover:text-slate-800' }}">
                        <span>Kiểm kho & Nhập hàng</span>
                        @if($outOfStockCount > 0)
                            <span class="px-2 py-0.5 rounded-full text-[10px] font-extrabold bg-rose-100 text-rose-700">{{ $outOfStockCount }}</span>
                        @endif
                    </a>

                    <a href="{{ route('staff.dashboard', ['tab' => 'services']) }}"
                       class="inline-flex items-center gap-2 px-4 py-3 text-xs sm:text-sm font-bold border-b-2 whitespace-nowrap transition {{ $activeTab === 'services' ? 'border-emerald-600 text-emerald-700' : 'border-transparent text-slate-500 hover:text-slate-800' }}">
                        <span>Dịch vụ Khách hàng</span>
                        @if($pendingServicesCount > 0)
                            <span class="px-2 py-0.5 rounded-full text-[10px] font-extrabold bg-indigo-100 text-indigo-700">{{ $pendingServicesCount }}</span>
                        @endif
                    </a>

                    <a href="{{ route('staff.dashboard', ['tab' => 'pos']) }}"
                       class="inline-flex items-center gap-2 px-4 py-3 text-xs sm:text-sm font-bold border-b-2 whitespace-nowrap transition {{ $activeTab === 'pos' ? 'border-[#d70018] text-[#d70018]' : 'border-transparent text-slate-500 hover:text-slate-800' }}">
                        <span>Tạo đơn tại quầy (POS)</span>
                    </a>
                </div>

                <!-- ==================================================== -->
                <!-- TAB 1: XỬ LÝ ĐƠN HÀNG -->
                <!-- ==================================================== -->
                @if($activeTab === 'orders')
                    <div class="p-4 sm:p-6 space-y-5">
                        <!-- Status Pills & Search -->
                        <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-3">
                            <div class="flex flex-wrap items-center gap-1.5">
                                @php
                                    $statusFilters = [
                                        'all' => 'Tất cả (' . $orderCounts['all'] . ')',
                                        'pending' => 'Chờ xử lý (' . $orderCounts['pending'] . ')',
                                        'processing' => 'Đang giao (' . $orderCounts['processing'] . ')',
                                        'completed' => 'Hoàn tất (' . $orderCounts['completed'] . ')',
                                        'cancelled' => 'Đã hủy (' . $orderCounts['cancelled'] . ')',
                                    ];
                                @endphp
                                @foreach($statusFilters as $stKey => $stLabel)
                                    <a href="{{ route('staff.dashboard', ['tab' => 'orders', 'order_status' => $stKey, 'order_search' => $orderSearch]) }}"
                                       class="px-3 py-1.5 rounded-lg text-xs font-bold transition border {{ $orderStatus === $stKey ? 'bg-emerald-600 text-white border-emerald-600 shadow-xs' : 'bg-slate-50 text-slate-600 border-slate-200 hover:bg-slate-100' }}">
                                        {{ $stLabel }}
                                    </a>
                                @endforeach
                            </div>

                            <form method="GET" action="{{ route('staff.dashboard') }}" class="flex items-center gap-2">
                                <input type="hidden" name="tab" value="orders">
                                <input type="hidden" name="order_status" value="{{ $orderStatus }}">
                                <input type="text" name="order_search" value="{{ $orderSearch }}" placeholder="Tìm mã đơn, tên khách, SĐT..."
                                       class="w-56 sm:w-64 px-3 py-1.5 rounded-lg border border-slate-200 text-xs focus:outline-none focus:border-emerald-500">
                                <button type="submit" class="px-3.5 py-1.5 bg-slate-900 hover:bg-slate-800 text-white rounded-lg text-xs font-semibold cursor-pointer transition">
                                    Tìm
                                </button>
                                @if($orderSearch !== '' || $orderStatus !== 'all')
                                    <a href="{{ route('staff.dashboard', ['tab' => 'orders']) }}" class="text-xs text-slate-500 hover:text-rose-600 font-medium">Xóa lọc</a>
                                @endif
                            </form>
                        </div>

                        <!-- Orders Table -->
                        <div class="overflow-x-auto border border-slate-200 rounded-xl">
                            <table class="min-w-full divide-y divide-slate-200 text-xs">
                                <thead class="bg-slate-50 text-slate-500 uppercase font-bold">
                                    <tr>
                                        <th class="px-4 py-3 text-left">Mã đơn & Thời gian</th>
                                        <th class="px-4 py-3 text-left">Khách hàng</th>
                                        <th class="px-4 py-3 text-left">Sản phẩm</th>
                                        <th class="px-4 py-3 text-right">Tổng tiền</th>
                                        <th class="px-4 py-3 text-center">Trạng thái</th>
                                        <th class="px-4 py-3 text-right">Xử lý nhanh</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-slate-100 bg-white">
                                    @forelse($orders as $order)
                                        <tr class="hover:bg-slate-50/80 transition">
                                            <td class="px-4 py-3.5 whitespace-nowrap">
                                                <div class="font-mono font-bold text-slate-900">#{{ $order->order_code }}</div>
                                                <div class="text-[11px] text-slate-400">{{ $order->created_at->format('d/m/Y H:i') }}</div>
                                                <div class="text-[10px] text-indigo-600 font-medium mt-0.5">{{ $order->payment_method_text }}</div>
                                            </td>
                                            <td class="px-4 py-3.5">
                                                <div class="font-bold text-slate-800">{{ $order->customer_name }}</div>
                                                <div class="text-[11px] text-slate-500">{{ $order->customer_phone ?? '—' }}</div>
                                                @if($order->shipping_address)
                                                    <div class="text-[10px] text-slate-400 truncate max-w-[200px]" title="{{ $order->shipping_address }}">{{ $order->shipping_address }}</div>
                                                @endif
                                            </td>
                                            <td class="px-4 py-3.5">
                                                @foreach($order->items->take(2) as $item)
                                                    <div class="text-slate-700 truncate max-w-[220px]">
                                                        <span class="font-bold text-slate-900">x{{ $item->quantity }}</span> {{ $item->product_name }}
                                                    </div>
                                                @endforeach
                                                @if($order->items->count() > 2)
                                                    <div class="text-[10px] text-indigo-600 font-semibold">+{{ $order->items->count() - 2 }} sản phẩm khác</div>
                                                @endif
                                            </td>
                                            <td class="px-4 py-3.5 text-right whitespace-nowrap font-extrabold text-[#d70018]">
                                                {{ number_format($order->total_amount, 0, ',', '.') }} ₫
                                            </td>
                                            <td class="px-4 py-3.5 text-center whitespace-nowrap">
                                                @if($order->status === 'completed')
                                                    <span class="inline-flex items-center px-2.5 py-1 rounded-full font-bold text-[11px]" style="background-color: #DCFCE7; color: #15803D;">Hoàn tất</span>
                                                @elseif($order->status === 'processing')
                                                    <span class="inline-flex items-center px-2.5 py-1 rounded-full font-bold text-[11px]" style="background-color: #DBEAFE; color: #1D4ED8;">Đang giao</span>
                                                @elseif($order->status === 'cancelled')
                                                    <span class="inline-flex items-center px-2.5 py-1 rounded-full font-bold text-[11px]" style="background-color: #FEE2E2; color: #B91C1C;">Đã hủy</span>
                                                @else
                                                    <span class="inline-flex items-center px-2.5 py-1 rounded-full font-bold text-[11px]" style="background-color: #FEF3C7; color: #B45309;">Chờ xử lý</span>
                                                @endif
                                            </td>
                                            <td class="px-4 py-3.5 text-right whitespace-nowrap">
                                                <div class="inline-flex items-center justify-end gap-1.5">
                                                    <form action="{{ route('staff.orders.updateStatus', $order) }}" method="POST" class="inline-flex items-center gap-1">
                                                        @csrf
                                                        @method('PATCH')
                                                        <select name="status" class="rounded-lg border-slate-200 text-xs py-1 px-2 bg-slate-50 focus:border-emerald-500 focus:ring-emerald-500">
                                                            <option value="pending" {{ $order->status === 'pending' ? 'selected' : '' }}>Chờ xử lý</option>
                                                            <option value="processing" {{ $order->status === 'processing' ? 'selected' : '' }}>Đang giao</option>
                                                            <option value="completed" {{ $order->status === 'completed' ? 'selected' : '' }}>Hoàn tất</option>
                                                            <option value="cancelled" {{ $order->status === 'cancelled' ? 'selected' : '' }}>Hủy đơn</option>
                                                        </select>
                                                        <button type="submit" class="px-2.5 py-1 bg-emerald-600 hover:bg-emerald-700 text-white rounded-lg font-bold transition cursor-pointer">
                                                            Lưu
                                                        </button>
                                                    </form>
                                                    <a href="{{ route('staff.orders.show', $order) }}"
                                                       class="px-2.5 py-1 bg-slate-100 hover:bg-slate-200 text-slate-700 rounded-lg font-semibold transition">
                                                        Chi tiết
                                                    </a>
                                                </div>
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="6" class="px-6 py-10 text-center text-slate-400">
                                                Không tìm thấy đơn hàng nào phù hợp.
                                            </td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>

                        <div>
                            {{ $orders->links() }}
                        </div>
                    </div>
                @endif

                <!-- ==================================================== -->
                <!-- TAB 2: KIỂM KHO & NHẬP HÀNG NHANH -->
                <!-- ==================================================== -->
                @if($activeTab === 'inventory')
                    <div class="p-4 sm:p-6 space-y-5">
                        <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-3">
                            <div class="flex flex-wrap items-center gap-1.5">
                                @php
                                    $stockFilters = [
                                        'all' => 'Tất cả sản phẩm',
                                        'out_of_stock' => 'Sản phẩm hết hàng (' . $outOfStockCount . ')',
                                        'low_stock' => 'Sắp hết ≤ 5 (' . $lowStockCount . ')',
                                        'in_stock' => 'Còn hàng (> 5)',
                                    ];
                                @endphp
                                @foreach($stockFilters as $sfKey => $sfLabel)
                                    <a href="{{ route('staff.dashboard', ['tab' => 'inventory', 'stock_filter' => $sfKey, 'product_search' => $productSearch]) }}"
                                       class="px-3 py-1.5 rounded-lg text-xs font-bold transition border {{ $stockFilter === $sfKey ? 'bg-emerald-600 text-white border-emerald-600 shadow-xs' : 'bg-slate-50 text-slate-600 border-slate-200 hover:bg-slate-100' }}">
                                        {{ $sfLabel }}
                                    </a>
                                @endforeach
                            </div>

                            <form method="GET" action="{{ route('staff.dashboard') }}" class="flex items-center gap-2">
                                <input type="hidden" name="tab" value="inventory">
                                <input type="hidden" name="stock_filter" value="{{ $stockFilter }}">
                                <input type="text" name="product_search" value="{{ $productSearch }}" placeholder="Tìm tên sản phẩm trong kho..."
                                       class="w-56 sm:w-64 px-3 py-1.5 rounded-lg border border-slate-200 text-xs focus:outline-none focus:border-emerald-500">
                                <button type="submit" class="px-3.5 py-1.5 bg-slate-900 hover:bg-slate-800 text-white rounded-lg text-xs font-semibold cursor-pointer transition">
                                    Tìm
                                </button>
                                @if($productSearch !== '' || $stockFilter !== 'all')
                                    <a href="{{ route('staff.dashboard', ['tab' => 'inventory']) }}" class="text-xs text-slate-500 hover:text-rose-600 font-medium">Xóa lọc</a>
                                @endif
                            </form>
                        </div>

                        <div class="overflow-x-auto border border-slate-200 rounded-xl">
                            <table class="min-w-full divide-y divide-slate-200 text-xs">
                                <thead class="bg-slate-50 text-slate-500 uppercase font-bold">
                                    <tr>
                                        <th class="px-4 py-3 text-left">Sản phẩm</th>
                                        <th class="px-4 py-3 text-left">Danh mục</th>
                                        <th class="px-4 py-3 text-right">Giá bán</th>
                                        <th class="px-4 py-3 text-center">Tình trạng kho</th>
                                        <th class="px-4 py-3 text-right">Nhập hàng / Cập nhật kho</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-slate-100 bg-white">
                                    @forelse($products as $product)
                                        <tr class="hover:bg-slate-50/80 transition">
                                            <td class="px-4 py-3">
                                                <div class="flex items-center gap-3">
                                                    <img src="{{ $product->image_url }}" alt="{{ $product->name }}"
                                                         class="w-11 h-11 rounded-lg object-cover border border-slate-200 shrink-0 {{ $product->stock <= 0 ? 'opacity-60 grayscale' : '' }}"
                                                         onerror="this.onerror=null; this.src='https://images.unsplash.com/photo-1526170375885-4d8ecf77b99f?w=100&auto=format&fit=crop&q=80';">
                                                    <div class="min-w-0">
                                                        <a href="{{ route('products.show', $product->id) }}" class="font-bold text-slate-900 hover:text-emerald-700 truncate block max-w-xs">
                                                            {{ $product->name }}
                                                        </a>
                                                        <span class="text-[11px] text-slate-400">Mã SP: #{{ $product->id }}</span>
                                                    </div>
                                                </div>
                                            </td>
                                            <td class="px-4 py-3 whitespace-nowrap text-slate-600">
                                                {{ $product->category?->name ?? 'Chưa phân loại' }}
                                            </td>
                                            <td class="px-4 py-3 whitespace-nowrap text-right font-bold text-slate-900">
                                                {{ number_format($product->price, 0, ',', '.') }} ₫
                                            </td>
                                            <td class="px-4 py-3 whitespace-nowrap text-center">
                                                @if($product->stock <= 0)
                                                    <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full font-bold text-[11px]" style="background-color: #FEE2E2; color: #B91C1C;">
                                                        <span class="w-1.5 h-1.5 rounded-full" style="background-color: #B91C1C;"></span>
                                                        Sản phẩm hết hàng
                                                    </span>
                                                @elseif($product->stock <= 5)
                                                    <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full font-bold text-[11px]" style="background-color: #FEF3C7; color: #B45309;">
                                                        Sắp hết ({{ $product->stock }})
                                                    </span>
                                                @else
                                                    <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full font-bold text-[11px]" style="background-color: #DCFCE7; color: #15803D;">
                                                        Còn hàng ({{ number_format($product->stock) }})
                                                    </span>
                                                @endif
                                            </td>
                                            <td class="px-4 py-3 whitespace-nowrap text-right">
                                                <div class="inline-flex items-center justify-end gap-1.5">
                                                    <form action="{{ route('staff.products.updateStock', $product) }}" method="POST" class="inline">
                                                        @csrf
                                                        @method('PATCH')
                                                        <input type="hidden" name="add_stock" value="5">
                                                        <button type="submit" class="px-2 py-1 rounded-lg bg-emerald-50 hover:bg-emerald-100 text-emerald-700 border border-emerald-200 font-bold cursor-pointer transition" title="Nhập thêm 5 sản phẩm">
                                                            +5
                                                        </button>
                                                    </form>
                                                    <form action="{{ route('staff.products.updateStock', $product) }}" method="POST" class="inline">
                                                        @csrf
                                                        @method('PATCH')
                                                        <input type="hidden" name="add_stock" value="10">
                                                        <button type="submit" class="px-2 py-1 rounded-lg bg-indigo-50 hover:bg-indigo-100 text-indigo-700 border border-indigo-200 font-bold cursor-pointer transition" title="Nhập thêm 10 sản phẩm">
                                                            +10
                                                        </button>
                                                    </form>
                                                    <form action="{{ route('staff.products.updateStock', $product) }}" method="POST" class="inline-flex items-center gap-1">
                                                        @csrf
                                                        @method('PATCH')
                                                        <input type="number" name="stock" value="{{ max(0, (int) $product->stock) }}" min="0" max="100000"
                                                               class="w-20 px-2 py-1 rounded-lg border border-slate-300 text-xs text-center font-bold focus:border-emerald-500 focus:ring-emerald-500">
                                                        <button type="submit" class="px-2.5 py-1 bg-slate-900 hover:bg-slate-800 text-white rounded-lg font-bold cursor-pointer transition">
                                                            Cập nhật
                                                        </button>
                                                    </form>
                                                </div>
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="5" class="px-6 py-10 text-center text-slate-400">
                                                Không có sản phẩm nào phù hợp với bộ lọc tồn kho hiện tại.
                                            </td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>

                        <div>
                            {{ $products->links() }}
                        </div>
                    </div>
                @endif

                <!-- ==================================================== -->
                <!-- TAB 3: XỬ LÝ DỊCH VỤ KHÁCH HÀNG -->
                <!-- ==================================================== -->
                @if($activeTab === 'services')
                    <div class="p-4 sm:p-6 space-y-6">
                        <!-- 1. Thu cũ Đổi mới -->
                        <div class="border border-slate-200 rounded-xl overflow-hidden">
                            <div class="px-4 py-3 bg-rose-50/70 border-b border-slate-200 flex items-center justify-between">
                                <h3 class="text-sm font-bold text-slate-900">1. Phiếu Thu cũ Đổi mới</h3>
                                <span class="text-xs font-semibold text-rose-700">{{ $pendingTradeInsCount }} chờ xử lý</span>
                            </div>
                            <div class="overflow-x-auto">
                                <table class="min-w-full divide-y divide-slate-100 text-xs">
                                    <thead class="bg-slate-50 text-slate-500 uppercase font-bold">
                                        <tr>
                                            <th class="px-4 py-2.5 text-left">Mã phiếu</th>
                                            <th class="px-4 py-2.5 text-left">Khách hàng</th>
                                            <th class="px-4 py-2.5 text-left">Thiết bị cũ</th>
                                            <th class="px-4 py-2.5 text-right">Tổng ưu đãi</th>
                                            <th class="px-4 py-2.5 text-right">Cập nhật trạng thái</th>
                                        </tr>
                                    </thead>
                                    <tbody class="divide-y divide-slate-100 bg-white">
                                        @forelse($tradeIns as $ti)
                                            <tr>
                                                <td class="px-4 py-3 font-mono font-bold text-slate-900">#{{ $ti->request_code }}</td>
                                                <td class="px-4 py-3">
                                                    <div class="font-bold text-slate-800">{{ $ti->customer_name }}</div>
                                                    <div class="text-[11px] text-slate-400">{{ $ti->customer_phone }}</div>
                                                </td>
                                                <td class="px-4 py-3 text-slate-700">{{ $ti->device_name }} {{ $ti->storage }}</td>
                                                <td class="px-4 py-3 text-right font-bold text-[#d70018]">{{ number_format($ti->total_trade_in_credit, 0, ',', '.') }} ₫</td>
                                                <td class="px-4 py-3 text-right whitespace-nowrap">
                                                    <form action="{{ route('staff.services.trade-in.status', $ti) }}" method="POST" class="inline-flex items-center gap-1.5">
                                                        @csrf
                                                        @method('PATCH')
                                                        <select name="status" class="rounded-lg border-slate-200 text-xs py-1 px-2">
                                                            @foreach(['pending' => 'Chờ kiểm tra', 'appraised' => 'Đã định giá', 'approved' => 'Đã duyệt', 'completed' => 'Hoàn tất', 'cancelled' => 'Đã hủy'] as $k => $v)
                                                                <option value="{{ $k }}" {{ $ti->status === $k ? 'selected' : '' }}>{{ $v }}</option>
                                                            @endforeach
                                                        </select>
                                                        <button type="submit" class="px-2.5 py-1 bg-emerald-600 hover:bg-emerald-700 text-white rounded-lg font-bold cursor-pointer">Lưu</button>
                                                    </form>
                                                </td>
                                            </tr>
                                        @empty
                                            <tr><td colspan="5" class="px-4 py-6 text-center text-slate-400">Chưa có phiếu thu cũ nào.</td></tr>
                                        @endforelse
                                    </tbody>
                                </table>
                            </div>
                        </div>

                        <!-- 2. S-Student -->
                        <div class="border border-slate-200 rounded-xl overflow-hidden">
                            <div class="px-4 py-3 bg-amber-50/70 border-b border-slate-200 flex items-center justify-between">
                                <h3 class="text-sm font-bold text-slate-900">2. Hồ sơ Xác thực S-Student</h3>
                                <span class="text-xs font-semibold text-amber-700">{{ $pendingStudentsCount }} chờ duyệt</span>
                            </div>
                            <div class="overflow-x-auto">
                                <table class="min-w-full divide-y divide-slate-100 text-xs">
                                    <thead class="bg-slate-50 text-slate-500 uppercase font-bold">
                                        <tr>
                                            <th class="px-4 py-2.5 text-left">Mã hồ sơ</th>
                                            <th class="px-4 py-2.5 text-left">Học sinh / Sinh viên</th>
                                            <th class="px-4 py-2.5 text-left">Trường & Mã SV</th>
                                            <th class="px-4 py-2.5 text-center">Ưu đãi</th>
                                            <th class="px-4 py-2.5 text-right">Cập nhật trạng thái</th>
                                        </tr>
                                    </thead>
                                    <tbody class="divide-y divide-slate-100 bg-white">
                                        @forelse($students as $st)
                                            <tr>
                                                <td class="px-4 py-3 font-mono font-bold text-slate-900">#{{ $st->verification_code }}</td>
                                                <td class="px-4 py-3">
                                                    <div class="font-bold text-slate-800">{{ $st->full_name }}</div>
                                                    <div class="text-[11px] text-slate-400">{{ $st->phone }} • {{ $st->email }}</div>
                                                </td>
                                                <td class="px-4 py-3 text-slate-700">{{ $st->school_name }} ({{ $st->student_id_code }})</td>
                                                <td class="px-4 py-3 text-center font-bold text-amber-700">-{{ $st->discount_percent }}%</td>
                                                <td class="px-4 py-3 text-right whitespace-nowrap">
                                                    <form action="{{ route('staff.services.s-student.status', $st) }}" method="POST" class="inline-flex items-center gap-1.5">
                                                        @csrf
                                                        @method('PATCH')
                                                        <select name="status" class="rounded-lg border-slate-200 text-xs py-1 px-2">
                                                            @foreach(['pending' => 'Chờ duyệt', 'approved' => 'Đã duyệt', 'rejected' => 'Từ chối'] as $k => $v)
                                                                <option value="{{ $k }}" {{ $st->status === $k ? 'selected' : '' }}>{{ $v }}</option>
                                                            @endforeach
                                                        </select>
                                                        <button type="submit" class="px-2.5 py-1 bg-emerald-600 hover:bg-emerald-700 text-white rounded-lg font-bold cursor-pointer">Lưu</button>
                                                    </form>
                                                </td>
                                            </tr>
                                        @empty
                                            <tr><td colspan="5" class="px-4 py-6 text-center text-slate-400">Chưa có hồ sơ S-Student nào.</td></tr>
                                        @endforelse
                                    </tbody>
                                </table>
                            </div>
                        </div>

                        <!-- 3. Trả góp 0% -->
                        <div class="border border-slate-200 rounded-xl overflow-hidden">
                            <div class="px-4 py-3 bg-indigo-50/70 border-b border-slate-200 flex items-center justify-between">
                                <h3 class="text-sm font-bold text-slate-900">3. Hồ sơ Trả góp 0%</h3>
                                <span class="text-xs font-semibold text-indigo-700">{{ $pendingInstallmentsCount }} chờ duyệt</span>
                            </div>
                            <div class="overflow-x-auto">
                                <table class="min-w-full divide-y divide-slate-100 text-xs">
                                    <thead class="bg-slate-50 text-slate-500 uppercase font-bold">
                                        <tr>
                                            <th class="px-4 py-2.5 text-left">Mã hồ sơ</th>
                                            <th class="px-4 py-2.5 text-left">Khách hàng</th>
                                            <th class="px-4 py-2.5 text-left">Gói trả góp</th>
                                            <th class="px-4 py-2.5 text-right">Góp / tháng</th>
                                            <th class="px-4 py-2.5 text-right">Cập nhật trạng thái</th>
                                        </tr>
                                    </thead>
                                    <tbody class="divide-y divide-slate-100 bg-white">
                                        @forelse($installments as $ins)
                                            <tr>
                                                <td class="px-4 py-3 font-mono font-bold text-slate-900">#{{ $ins->application_code }}</td>
                                                <td class="px-4 py-3">
                                                    <div class="font-bold text-slate-800">{{ $ins->customer_name }}</div>
                                                    <div class="text-[11px] text-slate-400">{{ $ins->customer_phone }}</div>
                                                </td>
                                                <td class="px-4 py-3 text-slate-700">
                                                    {{ $ins->bank_name }} • {{ $ins->term_months }} tháng (Trả trước {{ $ins->prepay_percent }}%)
                                                </td>
                                                <td class="px-4 py-3 text-right font-bold text-indigo-700">{{ number_format($ins->monthly_amount, 0, ',', '.') }} ₫</td>
                                                <td class="px-4 py-3 text-right whitespace-nowrap">
                                                    <form action="{{ route('staff.services.installment.status', $ins) }}" method="POST" class="inline-flex items-center gap-1.5">
                                                        @csrf
                                                        @method('PATCH')
                                                        <select name="status" class="rounded-lg border-slate-200 text-xs py-1 px-2">
                                                            @foreach(['pending' => 'Chờ duyệt', 'approved' => 'Đã duyệt', 'completed' => 'Hoàn tất', 'cancelled' => 'Đã hủy'] as $k => $v)
                                                                <option value="{{ $k }}" {{ $ins->status === $k ? 'selected' : '' }}>{{ $v }}</option>
                                                            @endforeach
                                                        </select>
                                                        <button type="submit" class="px-2.5 py-1 bg-emerald-600 hover:bg-emerald-700 text-white rounded-lg font-bold cursor-pointer">Lưu</button>
                                                    </form>
                                                </td>
                                            </tr>
                                        @empty
                                            <tr><td colspan="5" class="px-4 py-6 text-center text-slate-400">Chưa có hồ sơ trả góp nào.</td></tr>
                                        @endforelse
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                @endif

                <!-- ==================================================== -->
                <!-- TAB 4: TẠO ĐƠN TẠI QUẦY (POS NHANH) -->
                <!-- ==================================================== -->
                @if($activeTab === 'pos')
                    <div class="p-4 sm:p-6"
                         x-data="{
                             products: @js($posProducts->map(fn ($p) => ['id' => $p->id, 'name' => $p->name, 'price' => (float) $p->price, 'stock' => (int) $p->stock])->values()),
                             productId: @js((string) old('product_id', $posProducts->first()?->id ?? '')),
                             quantity: @js((int) old('quantity', 1)),
                             get selectedProduct() {
                                 return this.products.find(p => String(p.id) === String(this.productId)) || null;
                             },
                             get totalAmount() {
                                 if (!this.selectedProduct) return 0;
                                 return this.selectedProduct.price * Math.max(1, Number(this.quantity || 1));
                             },
                             formatMoney(val) {
                                 return new Intl.NumberFormat('vi-VN').format(Math.round(val || 0)) + ' ₫';
                             }
                         }">
                        <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
                            <div class="lg:col-span-8">
                                <h3 class="text-base font-bold text-slate-900 mb-1">Tạo đơn bán hàng trực tiếp tại quầy</h3>
                                <p class="text-xs text-slate-500 mb-5">Hệ thống chỉ hiển thị các sản phẩm còn hàng và tự động trừ tồn kho ngay khi tạo đơn.</p>

                                @if($errors->any())
                                    <div class="mb-4 p-3.5 rounded-xl bg-rose-50 border border-rose-200 text-xs text-rose-700 space-y-1">
                                        @foreach($errors->all() as $err)
                                            <div>• {{ $err }}</div>
                                        @endforeach
                                    </div>
                                @endif

                                <form action="{{ route('staff.orders.quick-create') }}" method="POST" class="space-y-4">
                                    @csrf
                                    <div class="grid grid-cols-1 sm:grid-cols-4 gap-4">
                                        <div class="sm:col-span-3">
                                            <label for="pos_product_id" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">Sản phẩm bán <span class="text-red-500">*</span></label>
                                            <select id="pos_product_id" name="product_id" x-model="productId" required class="w-full rounded-xl border-slate-300 text-sm focus:border-emerald-500 focus:ring-emerald-500">
                                                @forelse($posProducts as $prod)
                                                    <option value="{{ $prod->id }}">{{ $prod->name }} — {{ number_format($prod->price, 0, ',', '.') }} ₫ (Còn {{ $prod->stock }})</option>
                                                @empty
                                                    <option value="">Hiện không còn sản phẩm nào trong kho</option>
                                                @endforelse
                                            </select>
                                        </div>
                                        <div>
                                            <label for="pos_quantity" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">Số lượng <span class="text-red-500">*</span></label>
                                            <input type="number" id="pos_quantity" name="quantity" x-model.number="quantity" min="1" :max="selectedProduct ? selectedProduct.stock : 1" required
                                                   class="w-full rounded-xl border-slate-300 text-sm font-bold text-center focus:border-emerald-500 focus:ring-emerald-500">
                                        </div>
                                    </div>

                                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                                        <div>
                                            <label for="pos_customer_name" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">Họ tên khách hàng <span class="text-red-500">*</span></label>
                                            <input type="text" id="pos_customer_name" name="customer_name" value="{{ old('customer_name') }}" required placeholder="Nguyễn Văn A"
                                                   class="w-full rounded-xl border-slate-300 text-sm focus:border-emerald-500 focus:ring-emerald-500">
                                        </div>
                                        <div>
                                            <label for="pos_customer_phone" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">Số điện thoại <span class="text-red-500">*</span></label>
                                            <input type="tel" id="pos_customer_phone" name="customer_phone" value="{{ old('customer_phone') }}" required placeholder="0912345678"
                                                   class="w-full rounded-xl border-slate-300 text-sm focus:border-emerald-500 focus:ring-emerald-500">
                                        </div>
                                    </div>

                                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                                        <div>
                                            <label for="pos_customer_email" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">Email (tùy chọn)</label>
                                            <input type="email" id="pos_customer_email" name="customer_email" value="{{ old('customer_email') }}" placeholder="khach@example.com"
                                                   class="w-full rounded-xl border-slate-300 text-sm focus:border-emerald-500 focus:ring-emerald-500">
                                        </div>
                                        <div>
                                            <label for="pos_shipping_address" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">Địa chỉ / Nhận tại quầy <span class="text-red-500">*</span></label>
                                            <input type="text" id="pos_shipping_address" name="shipping_address" value="{{ old('shipping_address', 'Nhận trực tiếp tại cửa hàng LYThin Store') }}" required
                                                   class="w-full rounded-xl border-slate-300 text-sm focus:border-emerald-500 focus:ring-emerald-500">
                                        </div>
                                    </div>

                                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                                        <div>
                                            <label for="pos_payment_method" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">Phương thức thanh toán</label>
                                            <select id="pos_payment_method" name="payment_method" class="w-full rounded-xl border-slate-300 text-sm focus:border-emerald-500 focus:ring-emerald-500">
                                                <option value="cod" {{ old('payment_method') === 'cod' ? 'selected' : '' }}>Tiền mặt / COD</option>
                                                <option value="banking" {{ old('payment_method') === 'banking' ? 'selected' : '' }}>Chuyển khoản ngân hàng</option>
                                                <option value="momo" {{ old('payment_method') === 'momo' ? 'selected' : '' }}>Ví MoMo</option>
                                                <option value="vnpay" {{ old('payment_method') === 'vnpay' ? 'selected' : '' }}>VNPAY</option>
                                            </select>
                                        </div>
                                        <div>
                                            <label for="pos_status" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">Trạng thái đơn sau khi tạo</label>
                                            <select id="pos_status" name="status" class="w-full rounded-xl border-slate-300 text-sm focus:border-emerald-500 focus:ring-emerald-500">
                                                <option value="completed" {{ old('status', 'completed') === 'completed' ? 'selected' : '' }}>Hoàn tất (Khách nhận tại quầy)</option>
                                                <option value="processing" {{ old('status') === 'processing' ? 'selected' : '' }}>Đang giao</option>
                                                <option value="pending" {{ old('status') === 'pending' ? 'selected' : '' }}>Chờ xử lý</option>
                                            </select>
                                        </div>
                                    </div>

                                    <div>
                                        <label for="pos_note" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">Ghi chú đơn hàng</label>
                                        <textarea id="pos_note" name="note" rows="2" placeholder="VD: Khách kiểm tra seal tại quầy, xuất hóa đơn VAT..."
                                                  class="w-full rounded-xl border-slate-300 text-sm focus:border-emerald-500 focus:ring-emerald-500">{{ old('note') }}</textarea>
                                    </div>

                                    <button type="submit" {{ $posProducts->isEmpty() ? 'disabled' : '' }}
                                            class="w-full sm:w-auto px-6 py-3 bg-[#d70018] hover:bg-red-700 text-white rounded-xl text-sm font-extrabold shadow-md transition cursor-pointer disabled:opacity-50 disabled:cursor-not-allowed">
                                        Xác nhận tạo đơn & Trừ kho
                                    </button>
                                </form>
                            </div>

                            <!-- Live Summary Box -->
                            <div class="lg:col-span-4">
                                <div class="p-5 rounded-2xl bg-slate-50 border border-slate-200 space-y-3 sticky top-24">
                                    <h4 class="text-sm font-bold text-slate-900 pb-2.5 border-b border-slate-200">Tóm tắt đơn tại quầy</h4>
                                    <div class="text-xs space-y-2">
                                        <div class="flex justify-between gap-2">
                                            <span class="text-slate-500">Sản phẩm:</span>
                                            <span class="font-bold text-slate-900 text-right" x-text="selectedProduct ? selectedProduct.name : 'Chưa chọn'"></span>
                                        </div>
                                        <div class="flex justify-between gap-2">
                                            <span class="text-slate-500">Tồn kho hiện tại:</span>
                                            <span class="font-bold text-emerald-700" x-text="selectedProduct ? (selectedProduct.stock + ' sản phẩm') : '0'"></span>
                                        </div>
                                        <div class="flex justify-between gap-2">
                                            <span class="text-slate-500">Đơn giá:</span>
                                            <span class="font-bold text-slate-800" x-text="selectedProduct ? formatMoney(selectedProduct.price) : '0 ₫'"></span>
                                        </div>
                                        <div class="flex justify-between gap-2">
                                            <span class="text-slate-500">Số lượng mua:</span>
                                            <span class="font-bold text-slate-900" x-text="'x' + Math.max(1, Number(quantity || 1))"></span>
                                        </div>
                                        <div class="pt-3 mt-2 border-t border-slate-200 flex items-baseline justify-between">
                                            <span class="text-sm font-bold text-slate-900">Tổng thanh toán:</span>
                                            <span class="text-xl font-black text-[#d70018]" x-text="formatMoney(totalAmount)"></span>
                                        </div>
                                    </div>
                                    <div class="pt-2 text-[11px] text-slate-500">
                                        Nhân viên phụ trách: <strong class="text-slate-800">{{ auth()->user()->name }}</strong>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                @endif
            </div>
        </div>
    </div>
</x-app-layout>
