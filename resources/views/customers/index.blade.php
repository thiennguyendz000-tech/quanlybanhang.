<x-app-layout>
    @php
        $isCurrentAdminRoute = request()->routeIs('admin.customers.*');
        $indexRouteName = $isCurrentAdminRoute ? 'admin.customers.index' : 'customers.index';
        $showRouteName = $isCurrentAdminRoute ? 'admin.customers.show' : 'customers.show';
        $destroyRouteName = $isCurrentAdminRoute ? 'admin.customers.destroy' : 'customers.destroy';
    @endphp

    <x-slot name="header">
        <div class="flex items-center justify-between mb-6">
            <div>
                <!-- Breadcrumb -->
                <p class="text-xs text-slate-500 mb-1">Trang chủ / <span class="text-slate-800 font-medium">Khách hàng</span></p>
                <!-- Title -->
                <h1 class="text-2xl font-bold text-slate-900">Quản lý Khách hàng</h1>
                <!-- Subtitle -->
                <p class="text-sm text-slate-500 mt-1">Xem danh sách người dùng đã đăng ký (role: customer)</p>
            </div>
        </div>
    </x-slot>

    <div class="py-6">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <!-- KPI Cards -->
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-5 mb-6">
                <div class="bg-white p-5 rounded-xl border border-slate-200/80 shadow-sm flex justify-between items-start">
                    <div>
                        <p class="text-xs font-semibold uppercase tracking-wider text-slate-500">TỔNG TÀI KHOẢN</p>
                        <h3 class="text-2xl font-bold text-slate-900 mt-2">{{ $counts['total'] }}</h3>
                        <p class="text-xs text-slate-500 mt-1 font-medium">Toàn bộ người dùng trên hệ thống</p>
                    </div>
                    <div class="p-2.5 bg-indigo-50 text-indigo-600 rounded-lg">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"/>
                        </svg>
                    </div>
                </div>

                <div class="bg-white p-5 rounded-xl border border-slate-200/80 shadow-sm flex justify-between items-start">
                    <div>
                        <p class="text-xs font-semibold uppercase tracking-wider text-slate-500">KHÁCH HÀNG (CUSTOMER)</p>
                        <h3 class="text-2xl font-bold text-slate-900 mt-2">{{ $counts['customers'] }}</h3>
                        <p class="text-xs text-emerald-600 mt-1 font-medium">Tài khoản khách mua sắm</p>
                    </div>
                    <div class="p-2.5 bg-indigo-50 text-indigo-600 rounded-lg">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"/>
                        </svg>
                    </div>
                </div>

                <div class="bg-white p-5 rounded-xl border border-slate-200/80 shadow-sm flex justify-between items-start">
                    <div>
                        <p class="text-xs font-semibold uppercase tracking-wider text-slate-500">QUẢN TRỊ VIÊN (ADMIN)</p>
                        <h3 class="text-2xl font-bold text-slate-900 mt-2">{{ $counts['admins'] }}</h3>
                        <p class="text-xs text-slate-500 mt-1 font-medium">Tài khoản điều hành hệ thống</p>
                    </div>
                    <div class="p-2.5 bg-indigo-50 text-indigo-600 rounded-lg">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/>
                        </svg>
                    </div>
                </div>
            </div>

            <!-- Search & Filters -->
            <div class="bg-white p-4 rounded-xl border border-slate-200/80 shadow-sm mb-6">
                <form method="GET" action="{{ route($indexRouteName) }}" class="flex flex-col sm:flex-row gap-3">
                    <!-- Search Input với Icon tích hợp -->
                    <div class="relative flex-1">
                        <span class="absolute inset-y-0 left-0 flex items-center pl-3 pointer-events-none text-slate-400">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                            </svg>
                        </span>
                        <input type="text" name="search" value="{{ request('search') }}" placeholder="Tìm kiếm..." class="w-full pl-9 pr-4 py-2 border border-slate-200 rounded-lg text-sm focus:outline-none focus:border-indigo-500">
                    </div>

                    <!-- Filter Dropdown (nếu cần) -->
                    <select name="role" class="px-3 py-2 border border-slate-200 rounded-lg text-sm text-slate-600 bg-white focus:outline-none focus:border-indigo-500">
                        <option value="all" {{ (!request('role') || request('role') === 'all') ? 'selected' : '' }}>Tất cả vai trò</option>
                        <option value="customer" {{ (request('role') === 'customer' || request('role') === 'user') ? 'selected' : '' }}>Khách hàng (customer)</option>
                        <option value="staff" {{ request('role') === 'staff' ? 'selected' : '' }}>Nhân viên (staff)</option>
                        <option value="admin" {{ request('role') === 'admin' ? 'selected' : '' }}>Quản trị viên (admin)</option>
                    </select>

                    <div class="flex gap-2">
                        <button type="submit" class="px-5 py-2 bg-indigo-600 text-white rounded-lg text-sm font-semibold hover:bg-indigo-700 transition shadow-sm">
                            Tìm kiếm
                        </button>
                        @if(request('search') || (request('role') && request('role') !== 'all'))
                            <a href="{{ route($indexRouteName) }}" class="px-4 py-2 bg-gray-100 text-gray-700 rounded-lg text-sm font-medium hover:bg-gray-200 transition">
                                Xóa bộ lọc
                            </a>
                        @endif
                    </div>
                </form>
            </div>

            <!-- Customers Table -->
            <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-slate-50 border-b border-slate-200">
                            <tr>
                                <th scope="col" class="px-6 py-3.5 text-left text-xs font-semibold text-slate-500 uppercase tracking-wider">Khách hàng</th>
                                <th scope="col" class="px-6 py-3.5 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Email</th>
                                <th scope="col" class="px-6 py-3.5 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Vai trò</th>
                                <th scope="col" class="px-6 py-3.5 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Số đơn hàng</th>
                                <th scope="col" class="px-6 py-3.5 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Tổng chi tiêu</th>
                                <th scope="col" class="px-6 py-3.5 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Ngày tham gia</th>
                                <th scope="col" class="px-6 py-3.5 text-right text-xs font-semibold text-gray-500 uppercase tracking-wider">Thao tác</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-200 bg-white">
                            @forelse($customers as $customer)
                                <tr class="hover:bg-gray-50 transition">
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <div class="flex items-center">
                                            <div class="w-9 h-9 rounded-full bg-indigo-100 text-indigo-700 flex items-center justify-center font-bold text-sm mr-3">
                                                {{ mb_substr($customer->name, 0, 1) }}
                                            </div>
                                            <div>
                                                <div class="text-sm font-semibold text-gray-900">{{ $customer->name }}</div>
                                                @if(auth()->id() === $customer->id)
                                                    <span class="text-xs text-emerald-600 font-medium">(Bạn)</span>
                                                @endif
                                            </div>
                                        </div>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-600">
                                        {{ $customer->email }}
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-bold uppercase
                                            {{ $customer->role === 'admin' ? 'bg-red-100 text-red-700 border border-red-200' : ($customer->role === 'staff' ? 'bg-emerald-100 text-emerald-700 border border-emerald-200' : 'bg-blue-100 text-blue-700 border border-blue-200') }}">
                                            {{ $customer->role === 'admin' ? 'admin' : ($customer->role === 'staff' ? 'staff' : 'customer') }}
                                        </span>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-gray-100 text-gray-800">
                                            {{ $customer->orders_count ?? 0 }} đơn
                                        </span>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm font-semibold text-emerald-600">
                                        {{ number_format($customer->total_spent ?? 0, 0, ',', '.') }} ₫
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                        {{ $customer->created_at->format('d/m/Y') }}
                                    </td>
                                    <td class="px-4 py-3 whitespace-nowrap text-right text-sm font-medium">
                                        <div class="inline-flex gap-1 justify-end">
                                            <a href="{{ route($showRouteName, $customer) }}" class="px-2.5 py-1 text-xs font-medium text-slate-600 hover:bg-slate-100 rounded-md transition">
                                                Xem
                                            </a>
                                            @if(auth()->id() !== $customer->id)
                                                <form action="{{ route($destroyRouteName, $customer) }}" method="POST" onsubmit="return confirm('Bạn có chắc muốn xóa người dùng {{ $customer->name }}?');" class="inline">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="px-2.5 py-1 text-xs font-medium text-red-600 hover:bg-red-50 rounded-md transition cursor-pointer">
                                                        Xóa
                                                    </button>
                                                </form>
                                            @endif
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="7" class="px-6 py-10 text-center text-gray-500">
                                        <p class="text-base font-medium mb-1">Không tìm thấy người dùng nào</p>
                                        <p class="text-sm text-gray-400">Chưa có dữ liệu người dùng phù hợp với từ khóa.</p>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                @if($customers->hasPages())
                    <div class="p-4 border-t border-gray-200">
                        {{ $customers->links() }}
                    </div>
                @endif
            </div>
        </div>
    </div>
</x-app-layout>
