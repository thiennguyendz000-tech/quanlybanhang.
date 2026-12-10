<x-app-layout>
    @php
        $isCurrentStaffRoute = request()->routeIs('staff.*');
        $isCurrentAdminRoute = request()->routeIs('admin.orders.*');
        $indexRouteName = $isCurrentStaffRoute ? 'staff.dashboard' : ($isCurrentAdminRoute ? 'admin.orders.index' : 'orders.index');
        $updateStatusRouteName = $isCurrentStaffRoute ? 'staff.orders.updateStatus' : ($isCurrentAdminRoute ? 'admin.orders.updateStatus' : 'orders.updateStatus');
    @endphp

    <x-slot name="header">
        <div class="flex items-center justify-between mb-6">
            <div>
                <!-- Breadcrumb -->
                <p class="text-xs text-slate-500 mb-1">
                    <a href="{{ route($indexRouteName) }}" class="hover:text-indigo-600">Đơn hàng</a> / <span class="text-slate-800 font-medium">#{{ $order->order_code }}</span>
                </p>
                <!-- Title -->
                <h1 class="text-2xl font-bold text-slate-900">Chi tiết Đơn hàng #{{ $order->order_code }}</h1>
                <!-- Subtitle -->
                <p class="text-sm text-slate-500 mt-1">Xem thông tin giao dịch, khách hàng và danh sách sản phẩm đã đặt</p>
            </div>
            <!-- Main Action Button (Nếu có) -->
            <a href="{{ route($indexRouteName) }}" class="bg-indigo-600 hover:bg-indigo-700 text-white px-4 py-2.5 rounded-lg text-sm font-medium shadow-sm transition inline-flex items-center gap-1.5">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
                </svg>
                Quay lại danh sách
            </a>
        </div>
    </x-slot>

    <div class="py-6">
        <div class="max-w-5xl mx-auto sm:px-6 lg:px-8 space-y-6">
            <!-- Alert thông báo nếu có flash session -->
            @if(session('success'))
                <div class="p-4 rounded-xl border border-emerald-200 bg-emerald-50 text-emerald-800 flex items-center justify-between shadow-sm">
                    <div class="flex items-center gap-3">
                        <div class="w-8 h-8 rounded-full bg-emerald-100 flex items-center justify-center text-emerald-600 flex-shrink-0">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                        </div>
                        <p class="text-sm font-semibold">{{ session('success') }}</p>
                    </div>
                    <button type="button" onclick="this.parentElement.remove()" class="text-emerald-500 hover:text-emerald-700 text-lg leading-none cursor-pointer p-1">&times;</button>
                </div>
            @endif

            <!-- Order Status & Quick Action Card -->
            <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-200 flex flex-col md:flex-row justify-between items-start md:items-center gap-4">
                <div>
                    <span class="text-xs uppercase tracking-wider text-gray-400 font-bold">Trạng thái đơn hàng</span>
                    <div class="mt-1 flex items-center gap-2">
                        @if($order->status === 'completed')
                            <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-bold bg-green-100 text-green-700 border border-green-200" style="background-color: #DCFCE7; color: #15803D; border-color: #BBF7D0;">
                                <span class="w-2 h-2 rounded-full me-2" style="background-color: #15803D;"></span>
                                Hoàn tất
                            </span>
                        @elseif($order->status === 'processing')
                            <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-bold bg-blue-100 text-blue-700 border border-blue-200" style="background-color: #DBEAFE; color: #1D4ED8; border-color: #BFDBFE;">
                                <span class="w-2 h-2 rounded-full me-2" style="background-color: #1D4ED8;"></span>
                                Đang giao
                            </span>
                        @elseif($order->status === 'cancelled')
                            <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-bold bg-red-100 text-red-700 border border-red-200" style="background-color: #FEE2E2; color: #B91C1C; border-color: #FECACA;">
                                <span class="w-2 h-2 rounded-full me-2" style="background-color: #B91C1C;"></span>
                                Hủy
                            </span>
                        @else
                            <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-bold bg-amber-100 text-amber-700 border border-amber-200" style="background-color: #FEF3C7; color: #B45309; border-color: #FDE68A;">
                                <span class="w-2 h-2 rounded-full me-2" style="background-color: #B45309;"></span>
                                Chờ xử lý
                            </span>
                        @endif
                        <span class="text-xs text-gray-400 ms-2">Đặt lúc: {{ $order->created_at->format('d/m/Y H:i') }}</span>
                    </div>
                </div>

                <!-- Chức năng cập nhật trạng thái -->
                <form action="{{ route($updateStatusRouteName, $order) }}" method="POST" class="flex items-center gap-2 bg-gray-50 p-2 rounded-xl border border-gray-200">
                    @csrf
                    @method('PATCH')
                    <label for="status" class="text-xs font-semibold text-gray-600 ps-1">Đổi trạng thái:</label>
                    <select name="status" id="status" class="text-sm rounded-lg border-gray-300 focus:ring-indigo-500 focus:border-indigo-500 py-1.5 px-3 bg-white">
                        <option value="pending" {{ $order->status === 'pending' ? 'selected' : '' }}>Chờ xử lý</option>
                        <option value="processing" {{ $order->status === 'processing' ? 'selected' : '' }}>Đang giao</option>
                        <option value="completed" {{ $order->status === 'completed' ? 'selected' : '' }}>Hoàn tất</option>
                        <option value="cancelled" {{ $order->status === 'cancelled' ? 'selected' : '' }}>Hủy</option>
                    </select>
                    <button type="submit" class="px-4 py-1.5 bg-indigo-600 hover:bg-indigo-700 text-white rounded-lg text-sm font-semibold shadow-sm transition cursor-pointer">
                        Cập nhật
                    </button>
                </form>
            </div>

            <!-- 1. THÔNG TIN GIAO HÀNG -->
            <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-200" id="order-shipping-info">
                <div class="border-b pb-3 mb-4 flex items-center justify-between">
                    <h3 class="text-base font-bold text-gray-900 flex items-center gap-2">
                        <svg class="w-5 h-5 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                        </svg>
                        <span>1. Thông tin giao hàng</span>
                    </h3>
                    <span class="text-xs text-gray-400">Mã đơn: #{{ $order->order_code }}</span>
                </div>
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6 text-sm">
                    <!-- Cột trái: Thông tin người nhận -->
                    <div class="space-y-3">
                        <div class="flex justify-between items-center py-1 border-b border-gray-100">
                            <span class="text-gray-500 font-medium">Họ tên khách hàng:</span>
                            <span class="font-bold text-gray-900" id="order-customer-name">{{ $order->customer_name }}</span>
                        </div>
                        <div class="flex justify-between items-center py-1 border-b border-gray-100">
                            <span class="text-gray-500 font-medium">Số điện thoại:</span>
                            <span class="font-semibold text-gray-900" id="order-customer-phone">{{ $order->customer_phone ?? 'Chưa cung cấp' }}</span>
                        </div>
                        <div class="flex justify-between items-center py-1 border-b border-gray-100">
                            <span class="text-gray-500 font-medium">Email:</span>
                            <span class="font-semibold text-gray-900" id="order-customer-email">{{ $order->customer_email ?? 'Chưa cung cấp' }}</span>
                        </div>
                        <div class="flex justify-between items-center py-1">
                            <span class="text-gray-500 font-medium">Tài khoản liên kết:</span>
                            <span class="font-semibold text-gray-900">
                                @if($order->user)
                                    <a href="{{ route('customers.show', $order->user) }}" class="text-indigo-600 hover:underline">
                                        {{ $order->user->name }}
                                    </a>
                                @else
                                    <span class="text-gray-400 italic">Khách vãng lai</span>
                                @endif
                            </span>
                        </div>
                    </div>

                    <!-- Cột phải: Địa chỉ & Ghi chú -->
                    <div class="space-y-3">
                        <div>
                            <span class="text-gray-500 font-medium block mb-1">Địa chỉ nhận hàng:</span>
                            <div class="font-semibold text-gray-900 bg-gray-50 p-3 rounded-xl border border-gray-200" id="order-shipping-address">
                                {{ $order->shipping_address ?? 'Không có thông tin địa chỉ cụ thể' }}
                            </div>
                        </div>
                        <div>
                            <span class="text-gray-500 font-medium block mb-1">Ghi chú đơn hàng:</span>
                            <div class="text-gray-700 italic bg-gray-50 p-3 rounded-xl border border-gray-200" id="order-note">
                                {{ $order->note ?? 'Không có ghi chú thêm.' }}
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- 2. DANH SÁCH SẢN PHẨM ĐÃ ĐẶT -->
            <div class="bg-white rounded-2xl shadow-sm border border-gray-200 overflow-hidden" id="order-items-list">
                <div class="px-6 py-4 border-b border-gray-100 flex items-center justify-between">
                    <h3 class="text-base font-bold text-gray-900 flex items-center gap-2">
                        <svg class="w-5 h-5 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"/>
                        </svg>
                        <span>2. Danh sách sản phẩm đã đặt</span>
                    </h3>
                    <span class="text-xs font-semibold px-2.5 py-1 bg-indigo-50 text-indigo-700 rounded-full border border-indigo-100">
                        {{ $order->items->count() }} món hàng
                    </span>
                </div>

                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200" id="order-items-table">
                        <thead class="bg-gray-50">
                            <tr>
                                <th scope="col" class="px-6 py-3.5 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Ảnh sản phẩm</th>
                                <th scope="col" class="px-6 py-3.5 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Tên sản phẩm</th>
                                <th scope="col" class="px-6 py-3.5 text-center text-xs font-semibold text-gray-500 uppercase tracking-wider">Đơn giá tại thời điểm mua</th>
                                <th scope="col" class="px-6 py-3.5 text-center text-xs font-semibold text-gray-500 uppercase tracking-wider">Số lượng đặt</th>
                                <th scope="col" class="px-6 py-3.5 text-right text-xs font-semibold text-gray-500 uppercase tracking-wider">Thành tiền của từng món</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-200 bg-white">
                            @forelse($order->items as $item)
                                <tr class="hover:bg-gray-50 transition">
                                    <!-- Ảnh sản phẩm -->
                                    <td class="px-6 py-4 whitespace-nowrap w-24">
                                        @php
                                            $itemImage = $item->product?->image_url ?? $item->product?->image;
                                        @endphp
                                        @if($itemImage)
                                            <img src="{{ $itemImage }}" alt="{{ $item->product_name }}" class="w-14 h-14 object-cover rounded-xl border border-gray-200 shadow-xs">
                                        @else
                                            <div class="w-14 h-14 bg-gray-100 rounded-xl flex items-center justify-center text-gray-400 border border-gray-200">
                                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                                                </svg>
                                            </div>
                                        @endif
                                    </td>

                                    <!-- Tên sản phẩm -->
                                    <td class="px-6 py-4">
                                        @if($item->product)
                                            <a href="{{ route('products.show', $item->product) }}" class="font-bold text-sm text-gray-900 hover:text-indigo-600 transition block">
                                                {{ $item->product_name }}
                                            </a>
                                            @if($item->product->category)
                                                <span class="inline-block mt-1 text-xs px-2 py-0.5 rounded bg-gray-100 text-gray-600">
                                                    {{ $item->product->category->name }}
                                                </span>
                                            @endif
                                        @else
                                            <span class="font-bold text-sm text-gray-900 block">
                                                {{ $item->product_name }}
                                            </span>
                                            <span class="text-xs text-gray-400 italic">Sản phẩm không còn trong hệ thống</span>
                                        @endif
                                    </td>

                                    <!-- Đơn giá tại thời điểm mua -->
                                    <td class="px-6 py-4 whitespace-nowrap text-center text-sm font-semibold text-gray-800">
                                        {{ number_format($item->price, 0, ',', '.') }} ₫
                                    </td>

                                    <!-- Số lượng đặt -->
                                    <td class="px-6 py-4 whitespace-nowrap text-center text-sm font-bold text-gray-900">
                                        <span class="inline-block px-2.5 py-0.5 rounded-full bg-gray-100 text-gray-800">
                                            x{{ $item->quantity }}
                                        </span>
                                    </td>

                                    <!-- Thành tiền của từng món -->
                                    <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-bold text-indigo-600">
                                        {{ number_format($item->total_price, 0, ',', '.') }} ₫
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="px-6 py-10 text-center text-gray-500">
                                        <p class="text-base font-medium mb-1">Không có sản phẩm chi tiết nào được ghi nhận</p>
                                        <p class="text-sm text-gray-400">Đơn hàng này không có mục sản phẩm tương ứng.</p>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- 3. TỔNG KẾT THANH TOÁN -->
            <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-200" id="order-payment-summary">
                <div class="border-b pb-3 mb-4 flex items-center justify-between">
                    <h3 class="text-base font-bold text-gray-900 flex items-center gap-2">
                        <svg class="w-5 h-5 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 14l6-6m-5.5.5h.01m4.99 5h.01M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16l3.5-2 3.5 2 3.5-2 3.5 2zM10 8.5a.5.5 0 11-1 0 .5.5 0 011 0zm5 5a.5.5 0 11-1 0 .5.5 0 011 0z"/>
                        </svg>
                        <span>3. Tổng kết thanh toán</span>
                    </h3>
                    <span class="text-xs text-gray-400">Đơn vị: VNĐ</span>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6 items-center">
                    <!-- Cột trái: Phương thức thanh toán -->
                    <div class="bg-gray-50 p-4 rounded-xl border border-gray-200 space-y-2">
                        <span class="text-xs uppercase tracking-wider text-gray-500 font-bold block">Phương thức thanh toán:</span>
                        <div class="flex items-center gap-2">
                            @php
                                $pm = strtoupper($order->payment_method ?? 'COD');
                                $isBank = str_contains($pm, 'BANK') || str_contains($pm, 'TRANSFER') || str_contains($pm, 'CHUYEN');
                            @endphp
                            @if($isBank)
                                <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-bold bg-purple-100 text-purple-800 border border-purple-200">
                                    <svg class="w-3.5 h-3.5 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"/></svg>
                                    Chuyển khoản ngân hàng
                                </span>
                            @else
                                <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-bold bg-amber-100 text-amber-800 border border-amber-200">
                                    <svg class="w-3.5 h-3.5 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z"/></svg>
                                    COD (Thanh toán khi nhận hàng)
                                </span>
                            @endif
                        </div>
                        <p class="text-xs text-gray-500">
                            {{ $isBank ? 'Khách hàng thanh toán qua chuyển khoản ngân hàng trực tuyến.' : 'Thanh toán tiền mặt trực tiếp cho nhân viên khi nhận kiện hàng.' }}
                        </p>
                    </div>

                    <!-- Cột phải: Bảng chi tiết tổng tiền hàng, phí ship, tổng thanh toán -->
                    <div class="space-y-2 text-sm">
                        <div class="flex justify-between items-center py-1 text-gray-600">
                            <span>Tổng tiền hàng:</span>
                            <span class="font-semibold text-gray-900" id="order-subtotal">
                                {{ number_format($order->subtotal, 0, ',', '.') }} ₫
                            </span>
                        </div>
                        <div class="flex justify-between items-center py-1 text-gray-600">
                            <span>Phí vận chuyển:</span>
                            <span class="font-semibold" id="order-shipping-fee">
                                @if($order->shipping_fee > 0)
                                    <span class="text-gray-900">{{ number_format($order->shipping_fee, 0, ',', '.') }} ₫</span>
                                @else
                                    <span class="text-emerald-600 font-bold">Miễn phí (0 ₫)</span>
                                @endif
                            </span>
                        </div>
                        <div class="border-t border-gray-200 pt-3 flex justify-between items-center">
                            <span class="font-bold text-gray-900 text-base">Tổng thanh toán:</span>
                            <span class="font-extrabold text-2xl text-emerald-600" id="order-total-amount">
                                {{ number_format($order->total_amount, 0, ',', '.') }} ₫
                            </span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>