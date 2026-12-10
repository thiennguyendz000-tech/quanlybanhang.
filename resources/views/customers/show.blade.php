<x-app-layout>
    @php
        $isCurrentAdminRoute = request()->routeIs('admin.customers.*');
        $indexRouteName = $isCurrentAdminRoute ? 'admin.customers.index' : 'customers.index';
        $orderShowRouteName = request()->routeIs('admin.*') ? 'admin.orders.show' : 'orders.show';
    @endphp

    <x-slot name="header">
        <div class="flex items-center justify-between mb-6">
            <div>
                <!-- Breadcrumb -->
                <p class="text-xs text-slate-500 mb-1">
                    <a href="{{ route($indexRouteName) }}" class="hover:text-indigo-600">Khách hàng</a> / <span class="text-slate-800 font-medium">{{ $customer->name }}</span>
                </p>
                <!-- Title -->
                <h1 class="text-2xl font-bold text-slate-900">Hồ sơ Khách hàng: {{ $customer->name }}</h1>
                <!-- Subtitle -->
                <p class="text-sm text-slate-500 mt-1">Thông tin liên hệ, tổng quan chi tiêu và lịch sử mua hàng</p>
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
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
            <!-- Customer Summary Cards -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-5">
                <div class="bg-white p-5 rounded-xl border border-slate-200/80 shadow-sm flex items-center gap-4">
                    <div class="w-14 h-14 rounded-full bg-indigo-100 text-indigo-700 flex items-center justify-center font-black text-2xl shrink-0">
                        {{ mb_substr($customer->name, 0, 1) }}
                    </div>
                    <div>
                        <h3 class="text-lg font-bold text-slate-900">{{ $customer->name }}</h3>
                        <p class="text-sm text-slate-500">{{ $customer->email }}</p>
                        <span class="inline-flex mt-1 items-center px-2.5 py-0.5 rounded-full text-xs font-bold uppercase
                            {{ $customer->role === 'admin' ? 'bg-red-100 text-red-700 border border-red-200' : 'bg-blue-100 text-blue-700 border border-blue-200' }}">
                            {{ $customer->role === 'admin' ? 'admin' : 'customer' }}
                        </span>
                    </div>
                </div>

                <div class="bg-white p-5 rounded-xl border border-slate-200/80 shadow-sm flex justify-between items-start">
                    <div>
                        <p class="text-xs font-semibold uppercase tracking-wider text-slate-500">TỔNG ĐÃ CHI TIÊU</p>
                        <h3 class="text-2xl font-bold text-slate-900 mt-2">{{ number_format($totalSpent, 0, ',', '.') }} đ</h3>
                        <p class="text-xs text-emerald-600 mt-1 font-medium">Từ các đơn hoàn thành</p>
                    </div>
                    <div class="p-2.5 bg-indigo-50 text-indigo-600 rounded-lg">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                    </div>
                </div>

                <div class="bg-white p-5 rounded-xl border border-slate-200/80 shadow-sm flex justify-between items-start">
                    <div>
                        <p class="text-xs font-semibold uppercase tracking-wider text-slate-500">SỐ ĐƠN ĐẶT HÀNG</p>
                        <h3 class="text-2xl font-bold text-slate-900 mt-2">{{ $customer->orders->count() }} <span class="text-xs font-normal text-slate-500">đơn</span></h3>
                        <p class="text-xs text-slate-500 mt-1 font-medium">Toàn bộ đơn hàng đã tạo</p>
                    </div>
                    <div class="p-2.5 bg-indigo-50 text-indigo-600 rounded-lg">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"/>
                        </svg>
                    </div>
                </div>
            </div>

            <!-- Orders by this Customer -->
            <div class="bg-white rounded-2xl shadow-sm border border-gray-200 overflow-hidden">
                <div class="p-5 border-b border-gray-100 flex items-center justify-between">
                    <h3 class="font-bold text-lg text-gray-900">
                        Lịch sử đơn hàng của {{ $customer->name }}
                    </h3>
                    <span class="text-xs font-semibold px-2.5 py-1 bg-indigo-50 text-indigo-700 rounded-full border border-indigo-100">
                        {{ $customer->orders->count() }} đơn hàng
                    </span>
                </div>

                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th scope="col" class="px-6 py-3.5 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Mã đơn</th>
                                <th scope="col" class="px-6 py-3.5 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Tổng tiền</th>
                                <th scope="col" class="px-6 py-3.5 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Trạng thái</th>
                                <th scope="col" class="px-6 py-3.5 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Ngày tạo</th>
                                <th scope="col" class="px-6 py-3.5 text-right text-xs font-semibold text-gray-500 uppercase tracking-wider">Thao tác</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-200 bg-white">
                            @forelse($customer->orders as $order)
                                <tr class="hover:bg-gray-50 transition">
                                    <td class="px-6 py-4 whitespace-nowrap font-bold text-sm text-indigo-600">
                                        #{{ $order->order_code }}
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm font-bold text-emerald-600">
                                        {{ number_format($order->total_amount, 0, ',', '.') }} ₫
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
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
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                        {{ $order->created_at->format('d/m/Y H:i') }}
                                    </td>
                                    <td class="px-4 py-3 whitespace-nowrap text-right text-sm font-medium">
                                        <div class="inline-flex gap-1 justify-end">
                                            <a href="{{ route($orderShowRouteName, $order) }}" class="px-2.5 py-1 text-xs font-medium text-slate-600 hover:bg-slate-100 rounded-md transition">
                                                Xem
                                            </a>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="px-6 py-8 text-center text-gray-500">
                                        Khách hàng này chưa có đơn hàng nào.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
