<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between mb-6">
            <div>
                <!-- Breadcrumb -->
                <p class="text-xs text-slate-500 mb-1">Trang chủ / <span class="text-slate-800 font-medium">Đơn hàng</span></p>
                <!-- Title -->
                <h1 class="text-2xl font-bold text-slate-900">Quản lý Đơn hàng</h1>
                <!-- Subtitle -->
                <p class="text-sm text-slate-500 mt-1">Theo dõi, kiểm tra chi tiết và cập nhật trạng thái đơn hàng của khách hàng</p>
            </div>
        </div>
    </x-slot>

    @php
        $isCurrentAdminRoute = request()->routeIs('admin.orders.*');
        $indexRouteName = $isCurrentAdminRoute ? 'admin.orders.index' : 'orders.index';
        $showRouteName = $isCurrentAdminRoute ? 'admin.orders.show' : 'orders.show';
        $updateStatusRouteName = $isCurrentAdminRoute ? 'admin.orders.updateStatus' : 'orders.updateStatus';
        $destroyRouteName = $isCurrentAdminRoute ? 'admin.orders.destroy' : 'orders.destroy';

        $currentStatus = request('status', 'all');
        if ($currentStatus === 'cho_xu_ly') $currentStatus = 'pending';
        if ($currentStatus === 'dang_giao') $currentStatus = 'processing';
        if ($currentStatus === 'hoan_tat') $currentStatus = 'completed';
        if ($currentStatus === 'huy') $currentStatus = 'cancelled';
    @endphp

    <div class="py-6">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <!-- Status Tabs (Lắng nghe sự kiện click vào từng tab để lọc danh sách) -->
            <div class="flex flex-wrap gap-2 mb-6" id="order-status-tabs" role="tablist">
                <!-- 1. Tab Tất cả -->
                <a href="{{ route($indexRouteName, array_merge(request()->except('status', 'page'), ['status' => 'all'])) }}"
                   id="tab-all"
                   data-status="all"
                   data-status-vn="tat_ca"
                   role="tab"
                   class="order-status-tab px-4 py-2 rounded-xl text-sm font-semibold transition flex items-center gap-2 cursor-pointer {{ ($currentStatus === 'all' || !$currentStatus) ? 'bg-indigo-600 text-white shadow-sm' : 'bg-white text-gray-600 hover:bg-gray-50 border border-gray-200' }}">
                    <span>Tất cả</span>
                    <span class="tab-count px-2 py-0.5 text-xs rounded-full {{ ($currentStatus === 'all' || !$currentStatus) ? 'bg-indigo-700 text-white' : 'bg-gray-100 text-gray-700' }}">{{ $counts['all'] }}</span>
                </a>

                <!-- 2. Tab Chờ xử lý (status = 'pending' / 'cho_xu_ly') -->
                <a href="{{ route($indexRouteName, array_merge(request()->except('status', 'page'), ['status' => 'pending'])) }}"
                   id="tab-pending"
                   data-status="pending"
                   data-status-vn="cho_xu_ly"
                   role="tab"
                   class="order-status-tab px-4 py-2 rounded-xl text-sm font-semibold transition flex items-center gap-2 cursor-pointer {{ $currentStatus === 'pending' ? 'bg-amber-500 text-white shadow-sm' : 'bg-white text-gray-600 hover:bg-gray-50 border border-gray-200' }}">
                    <span>Chờ xử lý</span>
                    <span class="tab-count px-2 py-0.5 text-xs rounded-full {{ $currentStatus === 'pending' ? 'bg-amber-600 text-white' : 'bg-amber-100 text-amber-700' }}">{{ $counts['pending'] }}</span>
                </a>

                <!-- 3. Tab Đang giao (status = 'processing' / 'dang_giao') -->
                <a href="{{ route($indexRouteName, array_merge(request()->except('status', 'page'), ['status' => 'processing'])) }}"
                   id="tab-processing"
                   data-status="processing"
                   data-status-vn="dang_giao"
                   role="tab"
                   class="order-status-tab px-4 py-2 rounded-xl text-sm font-semibold transition flex items-center gap-2 cursor-pointer {{ $currentStatus === 'processing' ? 'bg-blue-600 text-white shadow-sm' : 'bg-white text-gray-600 hover:bg-gray-50 border border-gray-200' }}">
                    <span>Đang giao</span>
                    <span class="tab-count px-2 py-0.5 text-xs rounded-full {{ $currentStatus === 'processing' ? 'bg-blue-700 text-white' : 'bg-blue-100 text-blue-700' }}">{{ $counts['processing'] }}</span>
                </a>

                <!-- 4. Tab Hoàn tất (status = 'completed' / 'hoan_tat') -->
                <a href="{{ route($indexRouteName, array_merge(request()->except('status', 'page'), ['status' => 'completed'])) }}"
                   id="tab-completed"
                   data-status="completed"
                   data-status-vn="hoan_tat"
                   role="tab"
                   class="order-status-tab px-4 py-2 rounded-xl text-sm font-semibold transition flex items-center gap-2 cursor-pointer {{ $currentStatus === 'completed' ? 'bg-emerald-600 text-white shadow-sm' : 'bg-white text-gray-600 hover:bg-gray-50 border border-gray-200' }}">
                    <span>Hoàn tất</span>
                    <span class="tab-count px-2 py-0.5 text-xs rounded-full {{ $currentStatus === 'completed' ? 'bg-emerald-700 text-white' : 'bg-green-100 text-green-700' }}">{{ $counts['completed'] }}</span>
                </a>

                <!-- 5. Tab Hủy (status = 'cancelled' / 'huy') -->
                <a href="{{ route($indexRouteName, array_merge(request()->except('status', 'page'), ['status' => 'cancelled'])) }}"
                   id="tab-cancelled"
                   data-status="cancelled"
                   data-status-vn="huy"
                   role="tab"
                   class="order-status-tab px-4 py-2 rounded-xl text-sm font-semibold transition flex items-center gap-2 cursor-pointer {{ $currentStatus === 'cancelled' ? 'bg-rose-600 text-white shadow-sm' : 'bg-white text-gray-600 hover:bg-gray-50 border border-gray-200' }}">
                    <span>Hủy</span>
                    <span class="tab-count px-2 py-0.5 text-xs rounded-full {{ $currentStatus === 'cancelled' ? 'bg-rose-700 text-white' : 'bg-red-100 text-red-700' }}">{{ $counts['cancelled'] }}</span>
                </a>
            </div>

            <!-- Toast Container (Thông báo nổi góc trên phải) -->
            <div id="order-toast-container" class="fixed top-5 right-5 z-50 flex flex-col gap-2 pointer-events-none" aria-live="polite"></div>

            <!-- Toast / Alert thông báo cập nhật trạng thái -->
            <div id="order-status-alert" class="hidden mb-6 p-4 rounded-xl border border-emerald-200 bg-emerald-50 text-emerald-800 flex items-center justify-between shadow-sm transition-all duration-300">
                <div class="flex items-center gap-3">
                    <div class="w-8 h-8 rounded-full bg-emerald-100 flex items-center justify-center text-emerald-600 flex-shrink-0">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                    </div>
                    <div>
                        <p id="order-status-alert-message" class="text-sm font-semibold">Cập nhật trạng thái thành công</p>
                        <p id="order-status-alert-detail" class="text-xs text-emerald-600">Trạng thái đơn hàng đã được cập nhật thành công vào hệ thống.</p>
                    </div>
                </div>
                <button type="button" onclick="document.getElementById('order-status-alert').classList.add('hidden')" class="text-emerald-500 hover:text-emerald-700 text-lg leading-none cursor-pointer p-1">&times;</button>
            </div>

            @if(session('success'))
                <div class="mb-6 p-4 rounded-xl border border-emerald-200 bg-emerald-50 text-emerald-800 flex items-center justify-between shadow-sm">
                    <div class="flex items-center gap-3">
                        <div class="w-8 h-8 rounded-full bg-emerald-100 flex items-center justify-center text-emerald-600 flex-shrink-0">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                        </div>
                        <p class="text-sm font-semibold">{{ session('success') }}</p>
                    </div>
                    <button type="button" onclick="this.parentElement.remove()" class="text-emerald-500 hover:text-emerald-700 text-lg leading-none cursor-pointer p-1">&times;</button>
                </div>
            @endif

            <!-- Search Bar -->
            <div class="bg-white p-4 rounded-xl border border-slate-200/80 shadow-sm mb-6">
                <form method="GET" action="{{ route($indexRouteName) }}" id="order-search-form" class="flex flex-col sm:flex-row gap-3">
                    <input type="hidden" name="status" id="search-form-status-input" value="{{ request('status', 'all') }}">
                    <!-- Search Input với Icon tích hợp -->
                    <div class="relative flex-1">
                        <span class="absolute inset-y-0 left-0 flex items-center pl-3 pointer-events-none text-slate-400">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                            </svg>
                        </span>
                        <input type="text" 
                               name="search" 
                               id="order-search-input"
                               value="{{ request('search') }}" 
                               placeholder="Tìm theo mã đơn (#DH-...), tên khách, SĐT hoặc email..." 
                               class="w-full pl-9 pr-4 py-2 border border-slate-200 rounded-lg text-sm focus:outline-none focus:border-indigo-500">
                    </div>
                    <div class="flex gap-2">
                        <button type="submit" id="order-search-btn" class="px-5 py-2 bg-indigo-600 text-white rounded-lg text-sm font-semibold hover:bg-indigo-700 transition cursor-pointer shadow-sm">
                            Tìm kiếm
                        </button>
                        <a href="{{ route($indexRouteName) }}" id="order-search-reset-btn" class="px-4 py-2 bg-gray-100 text-gray-700 rounded-lg text-sm font-medium hover:bg-gray-200 transition cursor-pointer">
                            Xóa bộ lọc
                        </a>
                    </div>
                </form>
            </div>

            <!-- Orders Table -->
            <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200" id="orders-table">
                        <thead class="bg-slate-50 border-b border-slate-200">
                            <tr>
                                <th scope="col" class="px-6 py-3.5 text-left text-xs font-semibold text-slate-500 uppercase tracking-wider">Mã đơn hàng</th>
                                <th scope="col" class="px-6 py-3.5 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Tên khách hàng</th>
                                <th scope="col" class="px-6 py-3.5 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Ngày đặt</th>
                                <th scope="col" class="px-6 py-3.5 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Tổng tiền</th>
                                <th scope="col" class="px-6 py-3.5 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Trạng thái đơn hàng</th>
                                <th scope="col" class="px-6 py-3.5 text-right text-xs font-semibold text-gray-500 uppercase tracking-wider">Thao tác</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-200 bg-white" id="orders-table-body">
                            @forelse($orders as $order)
                                @php
                                    $statusVn = match($order->status) {
                                        'pending' => 'cho_xu_ly',
                                        'processing' => 'dang_giao',
                                        'completed' => 'hoan_tat',
                                        'cancelled' => 'huy',
                                        default => $order->status
                                    };
                                @endphp
                                <tr class="order-row hover:bg-gray-50 transition"
                                    data-id="{{ $order->id }}"
                                    data-status="{{ $order->status }}"
                                    data-status-vn="{{ $statusVn }}"
                                    data-code="{{ strtolower($order->order_code) }}"
                                    data-customer="{{ strtolower($order->customer_name) }}"
                                    data-phone="{{ strtolower($order->customer_phone ?? '') }}"
                                    data-email="{{ strtolower($order->customer_email ?? '') }}">
                                    <!-- Mã đơn hàng -->
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <a href="{{ route($showRouteName, $order) }}" class="font-bold text-sm text-indigo-600 hover:text-indigo-800 hover:underline">
                                            #{{ $order->order_code }}
                                        </a>
                                    </td>

                                    <!-- Tên khách hàng -->
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <div class="text-sm font-semibold text-gray-900">{{ $order->customer_name }}</div>
                                        <div class="text-xs text-gray-500 flex items-center gap-3 mt-0.5">
                                            @if($order->customer_phone)
                                                <span>{{ $order->customer_phone }}</span>
                                            @endif
                                            @if($order->customer_email)
                                                <span>{{ $order->customer_email }}</span>
                                            @endif
                                        </div>
                                    </td>

                                    <!-- Ngày đặt -->
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                        {{ $order->created_at->format('d/m/Y H:i') }}
                                    </td>

                                    <!-- Tổng tiền -->
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <span class="text-sm font-bold text-emerald-600">
                                            {{ number_format($order->total_amount, 0, ',', '.') }} ₫
                                        </span>
                                    </td>

                                    <!-- Trạng thái đơn hàng (Đồng bộ dạng <select> cho tất cả các dòng) -->
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <form action="{{ route($updateStatusRouteName, $order) }}" method="POST" class="inline-block order-status-form" data-order-id="{{ $order->id }}">
                                            @csrf
                                            @method('PATCH')
                                            <select name="status" 
                                                data-order-id="{{ $order->id }}"
                                                data-original-status="{{ $order->status }}"
                                                aria-label="Cập nhật trạng thái đơn hàng #{{ $order->order_code }}"
                                                class="order-status-select text-xs font-bold rounded-full px-3 py-1.5 border transition cursor-pointer outline-none focus:ring-2 focus:ring-offset-1
                                                @if($order->status === 'completed') bg-green-100 text-green-700 border-green-200 focus:ring-green-500
                                                @elseif($order->status === 'processing') bg-blue-100 text-blue-700 border-blue-200 focus:ring-blue-500
                                                @elseif($order->status === 'cancelled') bg-red-100 text-red-700 border-red-200 focus:ring-red-500
                                                @else bg-amber-100 text-amber-700 border-amber-200 focus:ring-amber-500 @endif"
                                                style="@if($order->status === 'completed') background-color: #DCFCE7; color: #15803D; border-color: #BBF7D0;
                                                @elseif($order->status === 'processing') background-color: #DBEAFE; color: #1D4ED8; border-color: #BFDBFE;
                                                @elseif($order->status === 'cancelled') background-color: #FEE2E2; color: #B91C1C; border-color: #FECACA;
                                                @else background-color: #FEF3C7; color: #B45309; border-color: #FDE68A; @endif">
                                                <option value="pending" {{ $order->status === 'pending' ? 'selected' : '' }}>Chờ xử lý</option>
                                                <option value="processing" {{ $order->status === 'processing' ? 'selected' : '' }}>Đang giao</option>
                                                <option value="completed" {{ $order->status === 'completed' ? 'selected' : '' }}>Hoàn tất</option>
                                                <option value="cancelled" {{ $order->status === 'cancelled' ? 'selected' : '' }}>Hủy</option>
                                            </select>
                                        </form>
                                    </td>

                                    <!-- Thao tác -->
                                    <td class="px-4 py-3 whitespace-nowrap text-right text-sm font-medium">
                                        <div class="inline-flex gap-1 justify-end">
                                            <a href="{{ route($showRouteName, $order) }}" 
                                               data-order-id="{{ $order->id }}"
                                               class="order-detail-btn px-2.5 py-1 text-xs font-medium text-slate-600 hover:bg-slate-100 rounded-md transition"
                                               title="Xem chi tiết đơn hàng">
                                                Xem
                                            </a>
                                            <button type="button" 
                                                    onclick="openOrderDetailModal({{ $order->id }})" 
                                                    class="order-quick-modal-btn px-2.5 py-1 text-xs font-medium text-indigo-600 hover:bg-indigo-50 rounded-md transition cursor-pointer"
                                                    title="Mở Modal xem nhanh">
                                                Popup
                                            </button>
                                            <form action="{{ route($destroyRouteName, $order) }}" method="POST" class="inline order-delete-form" data-order-id="{{ $order->id }}" data-order-code="{{ $order->order_code }}">
                                                @csrf
                                                @method('DELETE')
                                                <button type="button" 
                                                        onclick="openDeleteOrderModal({{ $order->id }}, '{{ $order->order_code }}')" 
                                                        data-order-id="{{ $order->id }}"
                                                        data-order-code="{{ $order->order_code }}"
                                                        class="order-delete-btn px-2.5 py-1 text-xs font-medium text-red-600 hover:bg-red-50 rounded-md transition cursor-pointer"
                                                        title="Xóa/Hủy đơn hàng #{{ $order->order_code }}">
                                                    Xóa
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr id="no-orders-db-row">
                                    <td colspan="6" class="px-6 py-10 text-center text-gray-500">
                                        <p class="text-base font-medium mb-1">Không tìm thấy đơn hàng nào</p>
                                        <p class="text-sm text-gray-400">Chưa có đơn hàng phù hợp với điều kiện tìm kiếm.</p>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                @if($orders->hasPages())
                    <div class="p-4 border-t border-gray-200">
                        {{ $orders->links() }}
                    </div>
                @endif
            </div>
        </div>
    </div>

    <!-- Modal (Popup) Xem chi tiết đơn hàng -->
    <div id="order-detail-modal" class="fixed inset-0 z-50 hidden overflow-y-auto bg-gray-900/60 backdrop-blur-xs flex items-center justify-center p-4">
        <div class="bg-white rounded-2xl shadow-2xl max-w-3xl w-full max-h-[90vh] flex flex-col overflow-hidden border border-gray-200">
            <!-- Modal Header -->
            <div class="px-6 py-4 border-b border-gray-200 flex items-center justify-between bg-gray-50">
                <div class="flex items-center gap-3">
                    <div class="w-9 h-9 rounded-xl bg-indigo-100 flex items-center justify-center text-indigo-600 font-bold text-sm">
                        #
                    </div>
                    <div>
                        <h3 class="font-bold text-lg text-gray-900 flex items-center gap-2">
                            <span>Chi tiết Đơn hàng</span>
                            <span id="modal-order-code" class="text-indigo-600">#DH-...</span>
                        </h3>
                        <p class="text-xs text-gray-500">Xem nhanh thông tin giao hàng, sản phẩm và tổng kết thanh toán</p>
                    </div>
                </div>
                <button type="button" onclick="closeOrderDetailModal()" class="text-gray-400 hover:text-gray-600 rounded-lg p-1.5 transition text-2xl leading-none cursor-pointer">
                    &times;
                </button>
            </div>

            <!-- Modal Loading State -->
            <div id="modal-loading" class="p-12 text-center text-gray-500">
                <svg class="animate-spin h-8 w-8 text-indigo-600 mx-auto mb-3" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v8H4z"></path>
                </svg>
                <p class="text-sm font-medium">Đang tải thông tin đơn hàng...</p>
            </div>

            <!-- Modal Body (Content) -->
            <div id="modal-content" class="p-6 overflow-y-auto space-y-6 flex-1 hidden">
                <!-- 1. THÔNG TIN GIAO HÀNG -->
                <div class="bg-gray-50 p-4 rounded-xl border border-gray-200">
                    <h4 class="font-bold text-sm text-gray-900 mb-3 flex items-center gap-2 border-b border-gray-200 pb-2">
                        <svg class="w-4 h-4 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                        <span>1. Thông tin giao hàng</span>
                    </h4>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-3 text-sm">
                        <div>
                            <span class="text-gray-500 text-xs block">Họ tên khách hàng:</span>
                            <span id="modal-customer-name" class="font-bold text-gray-900">---</span>
                        </div>
                        <div>
                            <span class="text-gray-500 text-xs block">Số điện thoại:</span>
                            <span id="modal-customer-phone" class="font-semibold text-gray-900">---</span>
                        </div>
                        <div>
                            <span class="text-gray-500 text-xs block">Email:</span>
                            <span id="modal-customer-email" class="font-semibold text-gray-900">---</span>
                        </div>
                        <div>
                            <span class="text-gray-500 text-xs block">Ghi chú đơn hàng:</span>
                            <span id="modal-note" class="text-gray-700 italic">Không có</span>
                        </div>
                        <div class="md:col-span-2">
                            <span class="text-gray-500 text-xs block mb-0.5">Địa chỉ nhận hàng:</span>
                            <div id="modal-shipping-address" class="font-semibold text-gray-900 bg-white p-2.5 rounded-lg border border-gray-200">
                                ---
                            </div>
                        </div>
                    </div>
                </div>

                <!-- 2. DANH SÁCH SẢN PHẨM ĐÃ ĐẶT -->
                <div>
                    <h4 class="font-bold text-sm text-gray-900 mb-3 flex items-center gap-2">
                        <svg class="w-5 h-5 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"/></svg>
                        <span>2. Danh sách sản phẩm đã đặt</span>
                    </h4>
                    <div class="border border-gray-200 rounded-xl overflow-hidden">
                        <table class="min-w-full divide-y divide-gray-200 text-sm">
                            <thead class="bg-gray-50">
                                <tr>
                                    <th scope="col" class="py-2.5 px-3 text-left text-xs font-semibold text-gray-500 uppercase">Ảnh</th>
                                    <th scope="col" class="py-2.5 px-3 text-left text-xs font-semibold text-gray-500 uppercase">Tên sản phẩm</th>
                                    <th scope="col" class="py-2.5 px-3 text-center text-xs font-semibold text-gray-500 uppercase">Đơn giá</th>
                                    <th scope="col" class="py-2.5 px-3 text-center text-xs font-semibold text-gray-500 uppercase">Số lượng</th>
                                    <th scope="col" class="py-2.5 px-3 text-right text-xs font-semibold text-gray-500 uppercase">Thành tiền</th>
                                </tr>
                            </thead>
                            <tbody id="modal-items-tbody" class="divide-y divide-gray-100 bg-white">
                                <!-- Nạp qua JavaScript -->
                            </tbody>
                        </table>
                    </div>
                </div>

                <!-- 3. TỔNG KẾT THANH TOÁN -->
                <div class="bg-gray-50 p-4 rounded-xl border border-gray-200">
                    <h4 class="font-bold text-sm text-gray-900 mb-3 flex items-center gap-2 border-b border-gray-200 pb-2">
                        <svg class="w-4 h-4 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 14l6-6m-5.5.5h.01m4.99 5h.01M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16l3.5-2 3.5 2 3.5-2 3.5 2z"/></svg>
                        <span>3. Tổng kết thanh toán</span>
                    </h4>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4 items-center text-sm">
                        <div>
                            <span class="text-xs text-gray-500 uppercase tracking-wider font-semibold block mb-1">Phương thức thanh toán:</span>
                            <span id="modal-payment-method" class="inline-flex items-center px-3 py-1 rounded-full text-xs font-bold bg-amber-100 text-amber-800 border border-amber-200">
                                COD (Thanh toán khi nhận hàng)
                            </span>
                        </div>
                        <div class="space-y-1.5">
                            <div class="flex justify-between items-center text-gray-600 text-xs">
                                <span>Tổng tiền hàng:</span>
                                <span id="modal-subtotal" class="font-semibold text-gray-900">0 ₫</span>
                            </div>
                            <div class="flex justify-between items-center text-gray-600 text-xs">
                                <span>Phí vận chuyển:</span>
                                <span id="modal-shipping-fee" class="font-semibold text-emerald-600">Miễn phí (0 ₫)</span>
                            </div>
                            <div class="flex justify-between items-center border-t border-gray-200 pt-1.5 font-bold text-gray-900">
                                <span class="text-sm">Tổng thanh toán:</span>
                                <span id="modal-total-amount" class="text-lg text-emerald-600 font-extrabold">0 ₫</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Modal Footer -->
            <div class="px-6 py-3.5 border-t border-gray-200 bg-gray-50 flex items-center justify-between">
                <button type="button" onclick="closeOrderDetailModal()" class="px-4 py-2 bg-white border border-gray-300 rounded-xl text-sm font-medium text-gray-700 hover:bg-gray-100 transition cursor-pointer">
                    Đóng
                </button>
                <a id="modal-view-full-page-btn" href="#" class="px-5 py-2 bg-indigo-600 hover:bg-indigo-700 text-white rounded-xl text-sm font-semibold transition flex items-center gap-1.5 cursor-pointer shadow-sm">
                    <span>Xem trang chi tiết đầy đủ</span>
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
                </a>
            </div>
        </div>
    </div>

    <!-- 5. Modal Xác nhận Xóa/Hủy đơn hàng -->
    <div id="order-delete-modal" class="fixed inset-0 z-50 hidden overflow-y-auto bg-gray-900/60 backdrop-blur-xs flex items-center justify-center p-4">
        <div class="bg-white rounded-2xl shadow-2xl max-w-md w-full overflow-hidden border border-gray-200">
            <div class="p-6">
                <div class="flex items-center gap-3 mb-4">
                    <div class="w-12 h-12 rounded-full bg-rose-100 flex items-center justify-center text-rose-600 flex-shrink-0">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
                        </svg>
                    </div>
                    <div>
                        <h3 class="text-lg font-bold text-gray-900">Xác nhận xóa/hủy đơn hàng</h3>
                        <p class="text-xs text-gray-500">Thao tác quản lý đơn hàng</p>
                    </div>
                </div>

                <div class="mb-4">
                    <p class="text-sm text-gray-700 leading-relaxed font-medium" id="delete-modal-question">
                        Bạn có chắc chắn muốn xóa/hủy đơn hàng <span id="delete-modal-order-code" class="text-rose-600 font-bold">#DH-...</span> này không?
                    </p>
                </div>

                <div class="bg-amber-50 rounded-xl p-3 border border-amber-200 text-xs text-amber-800 space-y-1">
                    <div class="flex items-start gap-2">
                        <svg class="w-4 h-4 text-amber-600 flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                        <div>
                            <span class="font-semibold">Mẹo thiết kế quản lý:</span> Đơn hàng được bảo toàn lịch sử bằng cách chuyển trạng thái sang <strong>"Hủy"</strong> và hệ thống tự động hoàn trả số lượng tồn kho cho các sản phẩm trong đơn.
                        </div>
                    </div>
                </div>
            </div>

            <div class="px-6 py-4 bg-gray-50 border-t border-gray-100 flex items-center justify-end gap-3">
                <button type="button" 
                        id="delete-modal-cancel-btn" 
                        onclick="closeDeleteOrderModal()" 
                        class="px-4 py-2 bg-white border border-gray-300 rounded-xl text-sm font-medium text-gray-700 hover:bg-gray-100 transition cursor-pointer">
                    Hủy bỏ
                </button>
                <button type="button" 
                        id="delete-modal-confirm-btn" 
                        onclick="executeDeleteOrder()" 
                        class="px-5 py-2 bg-rose-600 hover:bg-rose-700 text-white rounded-xl text-sm font-semibold transition cursor-pointer shadow-sm flex items-center gap-2">
                    <span id="delete-modal-btn-text">Xác nhận</span>
                    <svg id="delete-modal-spinner" class="animate-spin h-4 w-4 text-white hidden" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                        <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v8H4z"></path>
                    </svg>
                </button>
            </div>
        </div>
    </div>

    <!-- Script lắng nghe sự kiện click vào từng tab để lọc danh sách đơn hàng -->
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            initOrderStatusTabs();
        });

        // Hàm khởi tạo sự kiện click cho các tab và tìm kiếm đơn hàng
        function initOrderStatusTabs() {
            const tabs = document.querySelectorAll('.order-status-tab');
            const tableBody = document.getElementById('orders-table-body');
            const searchForm = document.getElementById('order-search-form');
            const searchInput = document.getElementById('order-search-input');
            const searchBtn = document.getElementById('order-search-btn');
            const resetBtn = document.getElementById('order-search-reset-btn');
            const statusInput = document.getElementById('search-form-status-input');

            // Định nghĩa style kích hoạt cho từng trạng thái
            const tabStyles = {
                'all': { active: 'bg-indigo-600 text-white shadow-sm', badge: 'bg-indigo-700 text-white' },
                'pending': { active: 'bg-amber-500 text-white shadow-sm', badge: 'bg-amber-600 text-white' },
                'processing': { active: 'bg-blue-600 text-white shadow-sm', badge: 'bg-blue-700 text-white' },
                'completed': { active: 'bg-emerald-600 text-white shadow-sm', badge: 'bg-emerald-700 text-white' },
                'cancelled': { active: 'bg-rose-600 text-white shadow-sm', badge: 'bg-rose-700 text-white' },
            };

            const inactiveTabClass = 'bg-white text-gray-600 hover:bg-gray-50 border border-gray-200';
            const inactiveBadgeClass = {
                'all': 'bg-gray-100 text-gray-700',
                'pending': 'bg-amber-100 text-amber-700',
                'processing': 'bg-blue-100 text-blue-700',
                'completed': 'bg-green-100 text-green-700',
                'cancelled': 'bg-red-100 text-red-700',
            };

            // Trạng thái hiện tại
            let currentFilterStatus = '{{ $currentStatus }}' || 'all';

            // Hàm lọc các dòng trong bảng đơn hàng: lọc theo tab trạng thái và điều kiện tìm kiếm
            function applyOrderFilter(targetStatus) {
                // Chuẩn hóa alias
                if (targetStatus === 'cho_xu_ly') targetStatus = 'pending';
                if (targetStatus === 'dang_giao') targetStatus = 'processing';
                if (targetStatus === 'hoan_tat') targetStatus = 'completed';
                if (targetStatus === 'huy') targetStatus = 'cancelled';
                if (!targetStatus) targetStatus = 'all';

                currentFilterStatus = targetStatus;

                // 1. Cập nhật giao diện của các nút Tab
                tabs.forEach(tab => {
                    const tabStatus = tab.getAttribute('data-status');
                    const tabStatusVn = tab.getAttribute('data-status-vn');
                    const badge = tab.querySelector('.tab-count');
                    const isCurrent = (tabStatus === currentFilterStatus) || (tabStatusVn === currentFilterStatus);

                    if (isCurrent) {
                        const style = tabStyles[tabStatus] || tabStyles['all'];
                        tab.className = `order-status-tab px-4 py-2 rounded-xl text-sm font-semibold transition flex items-center gap-2 cursor-pointer ${style.active}`;
                        if (badge) badge.className = `tab-count px-2 py-0.5 text-xs rounded-full ${style.badge}`;
                    } else {
                        tab.className = `order-status-tab px-4 py-2 rounded-xl text-sm font-semibold transition flex items-center gap-2 cursor-pointer ${inactiveTabClass}`;
                        if (badge) {
                            const badgeColor = inactiveBadgeClass[tabStatus] || 'bg-gray-100 text-gray-700';
                            badge.className = `tab-count px-2 py-0.5 text-xs rounded-full ${badgeColor}`;
                        }
                    }
                });

                // Cập nhật giá trị input trong form tìm kiếm
                if (statusInput) {
                    statusInput.value = currentFilterStatus;
                }

                // 2. Lọc các dòng đơn hàng trong bảng theo điều kiện:
                // Mã đơn chứa từ khóa OR Tên khách chứa từ khóa OR Số điện thoại chứa từ khóa OR Email chứa từ khóa
                const rows = document.querySelectorAll('#orders-table-body tr.order-row');
                const rawTerm = (searchInput?.value || '').trim();
                const searchTerm = rawTerm.toLowerCase();
                const cleanTerm = rawTerm.replace(/^#/, '').toLowerCase().trim();
                let visibleCount = 0;

                rows.forEach(row => {
                    const rowStatus = row.getAttribute('data-status') || '';
                    const rowStatusVn = row.getAttribute('data-status-vn') || '';
                    const code = (row.getAttribute('data-code') || '').toLowerCase();
                    const customer = (row.getAttribute('data-customer') || '').toLowerCase();
                    const phone = (row.getAttribute('data-phone') || '').toLowerCase();
                    const email = (row.getAttribute('data-email') || '').toLowerCase();

                    // Điều kiện trạng thái
                    const matchesStatus = (currentFilterStatus === 'all') || 
                                          (rowStatus === currentFilterStatus) || 
                                          (rowStatusVn === currentFilterStatus);

                    // Điều kiện tìm kiếm (Mã đơn chứa từ khóa OR Tên khách chứa từ khóa OR Số điện thoại chứa từ khóa OR Email chứa từ khóa)
                    const matchesSearch = searchTerm === '' || 
                                          code.includes(cleanTerm) || 
                                          code.includes(searchTerm) || 
                                          ('#' + code).includes(searchTerm) || 
                                          customer.includes(searchTerm) || 
                                          customer.includes(cleanTerm) || 
                                          phone.includes(searchTerm) || 
                                          phone.includes(cleanTerm) || 
                                          email.includes(searchTerm) || 
                                          email.includes(cleanTerm);

                    if (matchesStatus && matchesSearch) {
                        row.style.display = '';
                        visibleCount++;
                    } else {
                        row.style.display = 'none';
                    }
                });

                // 3. Xử lý hiển thị thông báo khi không có đơn hàng nào
                let noOrdersRow = document.getElementById('no-orders-client-filter-row');
                const dbEmptyRow = document.getElementById('no-orders-db-row');
                if (dbEmptyRow && rows.length > 0) {
                    dbEmptyRow.style.display = 'none';
                }

                if (visibleCount === 0 && rows.length > 0) {
                    if (!noOrdersRow) {
                        noOrdersRow = document.createElement('tr');
                        noOrdersRow.id = 'no-orders-client-filter-row';
                        tableBody.appendChild(noOrdersRow);
                    }
                    let message = 'Không tìm thấy đơn hàng nào';
                    if (rawTerm !== '') {
                        message = `Không tìm thấy đơn hàng phù hợp với từ khóa "${rawTerm}"`;
                    } else if (currentFilterStatus !== 'all') {
                        const statusLabels = {
                            'pending': 'Chờ xử lý',
                            'processing': 'Đang giao',
                            'completed': 'Hoàn tất',
                            'cancelled': 'Hủy',
                            'all': 'Tất cả'
                        };
                        const label = statusLabels[currentFilterStatus] || currentFilterStatus;
                        message = `Không tìm thấy đơn hàng nào ở trạng thái "${label}"`;
                    }
                    noOrdersRow.innerHTML = `
                        <td colspan="6" class="px-6 py-10 text-center text-gray-500">
                            <p class="text-base font-medium mb-1">${message}</p>
                            <p class="text-sm text-gray-400">Không có đơn hàng nào phù hợp với bộ lọc hiện tại.</p>
                        </td>
                    `;
                    noOrdersRow.style.display = '';
                } else if (noOrdersRow) {
                    noOrdersRow.style.display = 'none';
                }

                // 4. Cập nhật URL trình duyệt (không tải lại trang)
                const url = new URL(window.location);
                if (currentFilterStatus === 'all') {
                    url.searchParams.delete('status');
                } else {
                    url.searchParams.set('status', currentFilterStatus);
                }
                if (rawTerm === '') {
                    url.searchParams.delete('search');
                } else {
                    url.searchParams.set('search', rawTerm);
                }
                window.history.pushState({ status: currentFilterStatus, search: rawTerm }, '', url);
            }

            // GẮN SỰ KIỆN CLICK VÀO TỪNG TAB ĐỂ LỌC LẠI BẢNG ĐƠN HÀNG TƯƠNG ỨNG
            tabs.forEach(tab => {
                tab.addEventListener('click', function(e) {
                    e.preventDefault();
                    const status = this.getAttribute('data-status') || this.getAttribute('data-status-vn') || 'all';
                    
                    const rows = document.querySelectorAll('#orders-table-body tr.order-row');
                    // Nếu bảng có các hàng dữ liệu, lọc trực tiếp tức thì trên giao diện
                    if (rows.length > 0) {
                        applyOrderFilter(status);
                    } else {
                        // Trường hợp dữ liệu chưa nạp đủ, chuyển hướng theo href
                        window.location.href = this.href;
                    }
                });
            });

            // LẬP TRÌNH CHỨC NĂNG TÌM KIẾM (SEARCH) TRONG QUẢN LÝ ĐƠN HÀNG
            // Khi Admin nhập từ khóa và nhấn nút Tìm kiếm (hoặc gõ phím Enter)
            function executeSearch(e) {
                if (e) {
                    e.preventDefault();
                }
                const rows = document.querySelectorAll('#orders-table-body tr.order-row');
                if (rows.length > 0) {
                    applyOrderFilter(currentFilterStatus);
                } else if (searchForm) {
                    searchForm.submit();
                }
            }

            // 1. Lắng nghe sự kiện submit form (khi nhấn nút Tìm kiếm hoặc gõ phím Enter trong form)
            searchForm?.addEventListener('submit', function(e) {
                executeSearch(e);
            });

            // 2. Lắng nghe phím Enter trong ô input
            searchInput?.addEventListener('keydown', function(e) {
                if (e.key === 'Enter') {
                    executeSearch(e);
                }
            });

            // 3. Lắng nghe sự kiện click vào nút Tìm kiếm
            searchBtn?.addEventListener('click', function(e) {
                executeSearch(e);
            });

            // 4. Lắng nghe sự kiện click vào nút Xóa bộ lọc
            resetBtn?.addEventListener('click', function(e) {
                if (searchInput) {
                    searchInput.value = '';
                }
                const rows = document.querySelectorAll('#orders-table-body tr.order-row');
                if (rows.length > 0) {
                    e.preventDefault();
                    applyOrderFilter('all');
                }
            });

            // ========================================================
            // 3. LẬP TRÌNH CẬP NHẬT TRẠNG THÁI ĐƠN HÀNG (API PATCH /api/orders/:id/status)
            // ========================================================

            // Hiển thị thông báo Toast / Alert
            function showToast(message, type = 'success') {
                // 1. Cập nhật Alert banner trên trang
                const alertBanner = document.getElementById('order-status-alert');
                const alertMsg = document.getElementById('order-status-alert-message');
                if (alertBanner && alertMsg) {
                    alertMsg.textContent = message;
                    alertBanner.classList.remove('hidden');
                }

                // 2. Hiển thị Toast nổi (Floating Toast)
                const container = document.getElementById('order-toast-container');
                if (!container) return;

                const toast = document.createElement('div');
                toast.className = `pointer-events-auto flex items-center gap-3 px-4 py-3 rounded-xl shadow-lg border text-sm font-medium transition-all duration-300 transform translate-y-2 opacity-0 ${
                    type === 'success' 
                        ? 'bg-white border-emerald-200 text-gray-800 shadow-emerald-100' 
                        : 'bg-white border-rose-200 text-gray-800 shadow-rose-100'
                }`;

                const iconHtml = type === 'success'
                    ? `<div class="w-8 h-8 rounded-full bg-emerald-100 flex items-center justify-center text-emerald-600 flex-shrink-0">
                         <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                       </div>`
                    : `<div class="w-8 h-8 rounded-full bg-rose-100 flex items-center justify-center text-rose-600 flex-shrink-0">
                         <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                       </div>`;

                toast.innerHTML = `
                    ${iconHtml}
                    <div class="flex-1 pr-2">
                        <p class="font-semibold text-gray-900">${message}</p>
                    </div>
                    <button type="button" class="text-gray-400 hover:text-gray-600 cursor-pointer text-lg leading-none">&times;</button>
                `;

                toast.querySelector('button').addEventListener('click', () => {
                    toast.classList.add('opacity-0', 'translate-y-2');
                    setTimeout(() => toast.remove(), 300);
                });

                container.appendChild(toast);

                requestAnimationFrame(() => {
                    toast.classList.remove('opacity-0', 'translate-y-2');
                });

                setTimeout(() => {
                    if (toast.parentElement) {
                        toast.classList.add('opacity-0', 'translate-y-2');
                        setTimeout(() => toast.remove(), 300);
                    }
                }, 4000);
            }

            // Cập nhật số lượng đơn hàng trên các nút tab trạng thái
            function updateTabCounts(counts) {
                if (!counts) return;
                const tabAll = document.querySelector('#tab-all .tab-count');
                const tabPending = document.querySelector('#tab-pending .tab-count');
                const tabProcessing = document.querySelector('#tab-processing .tab-count');
                const tabCompleted = document.querySelector('#tab-completed .tab-count');
                const tabCancelled = document.querySelector('#tab-cancelled .tab-count');

                if (tabAll && counts.all !== undefined) tabAll.textContent = counts.all;
                if (tabPending && counts.pending !== undefined) tabPending.textContent = counts.pending;
                if (tabProcessing && counts.processing !== undefined) tabProcessing.textContent = counts.processing;
                if (tabCompleted && counts.completed !== undefined) tabCompleted.textContent = counts.completed;
                if (tabCancelled && counts.cancelled !== undefined) tabCancelled.textContent = counts.cancelled;
            }

            const statusSelectStyles = {
                'pending': 'bg-amber-100 text-amber-700 border-amber-200 focus:ring-amber-500',
                'processing': 'bg-blue-100 text-blue-700 border-blue-200 focus:ring-blue-500',
                'completed': 'bg-green-100 text-green-700 border-green-200 focus:ring-green-500',
                'cancelled': 'bg-red-100 text-red-700 border-red-200 focus:ring-red-500',
            };
            const statusSelectColors = {
                'pending': { bg: '#FEF3C7', text: '#B45309', border: '#FDE68A' },
                'processing': { bg: '#DBEAFE', text: '#1D4ED8', border: '#BFDBFE' },
                'completed': { bg: '#DCFCE7', text: '#15803D', border: '#BBF7D0' },
                'cancelled': { bg: '#FEE2E2', text: '#B91C1C', border: '#FECACA' },
            };
            const baseSelectClasses = 'order-status-select text-xs font-bold rounded-full px-3 py-1.5 border transition cursor-pointer outline-none focus:ring-2 focus:ring-offset-1';

            // Lắng nghe sự kiện change trên các select trạng thái đơn hàng (sử dụng Event Delegation trên tableBody)
            tableBody?.addEventListener('change', function(e) {
                const target = e.target;
                if (!target || !target.classList.contains('order-status-select')) {
                    return;
                }

                const select = target;
                const orderId = select.getAttribute('data-order-id');
                const newStatus = select.value;
                const previousStatus = select.getAttribute('data-original-status') || newStatus;

                if (!orderId) return;
                if (newStatus === previousStatus) return;

                // Disable select và hiển thị hiệu ứng đang cập nhật
                select.disabled = true;
                select.style.opacity = '0.6';

                const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') 
                               || document.querySelector('input[name="_token"]')?.value;

                // Gửi request API PATCH /api/orders/:id/status để cập nhật trạng thái mới vào CSDL
                fetch(`/api/orders/${orderId}/status`, {
                    method: 'PATCH',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': csrfToken || '',
                        'X-Requested-With': 'XMLHttpRequest'
                    },
                    body: JSON.stringify({ status: newStatus })
                })
                .then(response => {
                    if (!response.ok) {
                        return response.json().then(errData => {
                            throw new Error(errData.message || 'Cập nhật trạng thái thất bại');
                        });
                    }
                    return response.json();
                })
                .then(data => {
                    // Cập nhật trạng thái ban đầu của select
                    select.setAttribute('data-original-status', newStatus);
                    select.className = `${baseSelectClasses} ${statusSelectStyles[newStatus] || statusSelectStyles['pending']}`;
                    const col = statusSelectColors[newStatus] || statusSelectColors['pending'];
                    select.style.backgroundColor = col.bg;
                    select.style.color = col.text;
                    select.style.borderColor = col.border;
                    select.disabled = false;
                    select.style.opacity = '1';

                    // Cập nhật data-status và data-status-vn của dòng tr.order-row
                    const row = select.closest('tr.order-row');
                    if (row) {
                        row.setAttribute('data-status', newStatus);
                        const vnMap = {
                            'pending': 'cho_xu_ly',
                            'processing': 'dang_giao',
                            'completed': 'hoan_tat',
                            'cancelled': 'huy'
                        };
                        row.setAttribute('data-status-vn', vnMap[newStatus] || newStatus);
                    }

                    // Cập nhật badge số lượng trên các Tab trạng thái
                    if (data.counts) {
                        updateTabCounts(data.counts);
                    }

                    // Hiển thị thông báo (Toast/Alert) "Cập nhật trạng thái thành công"
                    const successMessage = data.message || 'Cập nhật trạng thái thành công';
                    showToast(successMessage, 'success');

                    // Nếu người dùng đang lọc theo tab trạng thái cụ thể mà đơn hàng đổi sang trạng thái khác, cập nhật lại view sau hiệu ứng
                    if (currentFilterStatus !== 'all' && currentFilterStatus !== newStatus) {
                        setTimeout(() => {
                            applyOrderFilter(currentFilterStatus);
                        }, 800);
                    }
                })
                .catch(error => {
                    console.error('Lỗi khi cập nhật trạng thái đơn hàng:', error);
                    // Phục hồi lại trạng thái cũ
                    select.value = previousStatus;
                    select.className = `${baseSelectClasses} ${statusSelectStyles[previousStatus] || statusSelectStyles['pending']}`;
                    const prevCol = statusSelectColors[previousStatus] || statusSelectColors['pending'];
                    select.style.backgroundColor = prevCol.bg;
                    select.style.color = prevCol.text;
                    select.style.borderColor = prevCol.border;
                    select.disabled = false;
                    select.style.opacity = '1';

                    showToast('Cập nhật trạng thái thất bại. Vui lòng thử lại!', 'error');
                });
            });

            // Lắng nghe nút Back/Forward của trình duyệt
            window.addEventListener('popstate', function() {
                const params = new URLSearchParams(window.location.search);
                const statusFromUrl = params.get('status') || 'all';
                const searchFromUrl = params.get('search') || '';
                if (searchInput) {
                    searchInput.value = searchFromUrl;
                }
                applyOrderFilter(statusFromUrl);
            });
        }

        // ========================================================
        // 4. LẬP TRÌNH MODAL (POPUP) XEM NHANH CHI TIẾT ĐƠN HÀNG
        // ========================================================
        window.openOrderDetailModal = function(orderId) {
            const modal = document.getElementById('order-detail-modal');
            if (!modal) return;

            // Mở modal và hiển thị trạng thái loading
            modal.classList.remove('hidden');
            document.getElementById('modal-loading').classList.remove('hidden');
            document.getElementById('modal-content').classList.add('hidden');

            // Gọi API GET /api/orders/:id để lấy đầy đủ chi tiết đơn hàng
            fetch(`/api/orders/${orderId}`, {
                headers: {
                    'Accept': 'application/json',
                    'X-Requested-With': 'XMLHttpRequest'
                }
            })
            .then(res => {
                if (!res.ok) throw new Error('Không tải được thông tin đơn hàng');
                return res.json();
            })
            .then(data => {
                const order = data.data || data;

                // Header
                document.getElementById('modal-order-code').textContent = '#' + order.order_code;
                const fullPageBtn = document.getElementById('modal-view-full-page-btn');
                if (fullPageBtn) {
                    const isAdmin = window.location.pathname.startsWith('/admin');
                    fullPageBtn.href = isAdmin ? `/admin/orders/${order.id}` : `/orders/${order.id}`;
                }

                // 1. Thông tin giao hàng
                document.getElementById('modal-customer-name').textContent = order.customer_name || '---';
                document.getElementById('modal-customer-phone').textContent = order.customer_phone || 'Chưa cung cấp';
                document.getElementById('modal-customer-email').textContent = order.customer_email || 'Chưa cung cấp';
                document.getElementById('modal-shipping-address').textContent = order.shipping_address || 'Không có thông tin địa chỉ cụ thể';
                document.getElementById('modal-note').textContent = order.note || 'Không có ghi chú thêm.';

                // 2. Danh sách sản phẩm đã đặt
                const tbody = document.getElementById('modal-items-tbody');
                tbody.innerHTML = '';
                const formatVND = (num) => new Intl.NumberFormat('vi-VN').format(num) + ' ₫';

                if (order.items && order.items.length > 0) {
                    order.items.forEach(item => {
                        const tr = document.createElement('tr');
                        tr.className = 'border-b border-gray-100 hover:bg-gray-50';
                        const imgUrl = (item.product && (item.product.image_url || item.product.image)) ? (item.product.image_url || item.product.image) : '';
                        const imgHtml = imgUrl 
                            ? `<img src="${imgUrl}" alt="${item.product_name}" class="w-12 h-12 object-cover rounded-lg border border-gray-200">`
                            : `<div class="w-12 h-12 bg-gray-100 rounded-lg flex items-center justify-center text-gray-400 border border-gray-200"><svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg></div>`;

                        tr.innerHTML = `
                            <td class="py-3 px-3 w-16">${imgHtml}</td>
                            <td class="py-3 px-3 font-semibold text-gray-900 text-sm">${item.product_name}</td>
                            <td class="py-3 px-3 text-center text-sm font-semibold text-gray-700">${formatVND(item.price)}</td>
                            <td class="py-3 px-3 text-center text-sm font-bold text-gray-900">x${item.quantity}</td>
                            <td class="py-3 px-3 text-right text-sm font-bold text-indigo-600">${formatVND(item.total_price)}</td>
                        `;
                        tbody.appendChild(tr);
                    });
                } else {
                    tbody.innerHTML = `<tr><td colspan="5" class="py-6 text-center text-gray-400 text-xs">Không có sản phẩm nào ghi nhận.</td></tr>`;
                }

                // 3. Tổng kết thanh toán
                const subtotal = order.subtotal || order.total_amount;
                document.getElementById('modal-subtotal').textContent = formatVND(subtotal);
                const shippingFee = Number(order.shipping_fee) || 0;
                document.getElementById('modal-shipping-fee').textContent = shippingFee > 0 ? formatVND(shippingFee) : 'Miễn phí (0 ₫)';
                
                const pmElem = document.getElementById('modal-payment-method');
                const isBank = (order.payment_method_text && order.payment_method_text.includes('Chuyển khoản')) || (order.payment_method && order.payment_method.toUpperCase().includes('BANK'));
                if (isBank) {
                    pmElem.className = 'inline-flex items-center px-3 py-1 rounded-full text-xs font-bold bg-purple-100 text-purple-800 border border-purple-200';
                    pmElem.textContent = 'Chuyển khoản ngân hàng';
                } else {
                    pmElem.className = 'inline-flex items-center px-3 py-1 rounded-full text-xs font-bold bg-amber-100 text-amber-800 border border-amber-200';
                    pmElem.textContent = 'COD (Thanh toán khi nhận hàng)';
                }

                document.getElementById('modal-total-amount').textContent = formatVND(order.total_amount);

                // Hiển thị nội dung, ẩn loading
                document.getElementById('modal-loading').classList.add('hidden');
                document.getElementById('modal-content').classList.remove('hidden');
            })
            .catch(err => {
                console.error(err);
                alert('Không thể tải chi tiết đơn hàng: ' + err.message);
                closeOrderDetailModal();
            });
        };

        window.closeOrderDetailModal = function() {
            const modal = document.getElementById('order-detail-modal');
            if (modal) modal.classList.add('hidden');
        };

        // ========================================================
        // 5. MODAL XÁC NHẬN VÀ XỬ LÝ XÓA/HỦY ĐƠN HÀNG (DELETE /api/orders/:id)
        // ========================================================
        let pendingDeleteOrderId = null;
        let pendingDeleteOrderCode = null;

        window.openDeleteOrderModal = function(orderId, orderCode) {
            pendingDeleteOrderId = orderId;
            pendingDeleteOrderCode = orderCode;

            const modal = document.getElementById('order-delete-modal');
            const codeEl = document.getElementById('delete-modal-order-code');
            if (codeEl) codeEl.textContent = '#' + orderCode;
            if (modal) modal.classList.remove('hidden');
        };

        window.closeDeleteOrderModal = function() {
            const modal = document.getElementById('order-delete-modal');
            if (modal) modal.classList.add('hidden');
            pendingDeleteOrderId = null;
            pendingDeleteOrderCode = null;

            const btnText = document.getElementById('delete-modal-btn-text');
            const spinner = document.getElementById('delete-modal-spinner');
            const confirmBtn = document.getElementById('delete-modal-confirm-btn');
            if (btnText) btnText.textContent = 'Xác nhận';
            if (spinner) spinner.classList.add('hidden');
            if (confirmBtn) confirmBtn.disabled = false;
        };

        window.executeDeleteOrder = function() {
            if (!pendingDeleteOrderId) return;

            const btnText = document.getElementById('delete-modal-btn-text');
            const spinner = document.getElementById('delete-modal-spinner');
            const confirmBtn = document.getElementById('delete-modal-confirm-btn');

            if (btnText) btnText.textContent = 'Đang xử lý...';
            if (spinner) spinner.classList.remove('hidden');
            if (confirmBtn) confirmBtn.disabled = true;

            const orderId = pendingDeleteOrderId;
            const orderCode = pendingDeleteOrderCode;
            const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';

            fetch(`/api/orders/${orderId}`, {
                method: 'DELETE',
                headers: {
                    'Accept': 'application/json',
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': csrfToken,
                    'X-Requested-With': 'XMLHttpRequest'
                }
            })
            .then(res => {
                if (!res.ok) {
                    return res.json().then(err => {
                        throw new Error(err.message || 'Không thể xóa/hủy đơn hàng');
                    });
                }
                return res.json();
            })
            .then(data => {
                closeDeleteOrderModal();

                // 1. Cập nhật giao diện dòng đơn hàng
                const row = document.querySelector(`tr[data-id="${orderId}"]`);
                if (row) {
                    row.setAttribute('data-status', 'cancelled');
                    row.setAttribute('data-status-vn', 'huy');

                    const select = row.querySelector('.order-status-select');
                    if (select) {
                        select.value = 'cancelled';
                        select.setAttribute('data-original-status', 'cancelled');
                        select.className = 'order-status-select text-xs font-semibold rounded-full px-3 py-1.5 border transition cursor-pointer outline-none focus:ring-2 focus:ring-offset-1 bg-rose-50 text-rose-700 border-rose-300 focus:ring-rose-500';
                    }

                    // Nếu đang lọc theo tab trạng thái khác (pending, processing, completed) thì ẩn dòng sau hiệu ứng
                    if (typeof currentFilterStatus !== 'undefined' && currentFilterStatus !== 'all' && currentFilterStatus !== 'cancelled') {
                        row.style.transition = 'all 0.3s ease';
                        row.style.opacity = '0';
                        setTimeout(() => {
                            row.classList.add('hidden');
                        }, 300);
                    }
                }

                // 2. Cập nhật số lượng trên các tab trạng thái
                if (data.counts && typeof updateTabCounts === 'function') {
                    updateTabCounts(data.counts);
                }

                // 3. Hiển thị Toast thông báo thành công
                showToast(data.message || `Đã xóa/hủy đơn hàng #${orderCode} thành công!`, 'success');
            })
            .catch(err => {
                console.error(err);
                if (btnText) btnText.textContent = 'Xác nhận';
                if (spinner) spinner.classList.add('hidden');
                if (confirmBtn) confirmBtn.disabled = false;
                showToast(err.message || 'Xóa/Hủy đơn hàng thất bại. Vui lòng thử lại!', 'error');
            });
        };

        // Đóng modal khi bấm phím Escape
        document.addEventListener('keydown', function(e) {
            if (e.key === 'Escape') {
                closeOrderDetailModal();
                closeDeleteOrderModal();
            }
        });
    </script>
</x-app-layout>
