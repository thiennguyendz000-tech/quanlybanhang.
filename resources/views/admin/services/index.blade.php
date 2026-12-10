@extends('layouts.app')

@section('title', 'Quản lý Dịch vụ & Ưu đãi')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
    <!-- Page Header -->
    <div class="flex items-center justify-between mb-6">
        <div>
            <p class="text-xs text-slate-500 mb-1">Trang chủ / <span class="text-slate-800 font-medium">Dịch vụ & Ưu đãi</span></p>
            <h1 class="text-2xl font-bold text-slate-900">Quản lý Dịch vụ & Ưu đãi</h1>
            <p class="text-sm text-slate-500 mt-1">Theo dõi và phê duyệt hồ sơ Thu cũ Đổi mới, S-Student và Trả góp 0%.</p>
        </div>
        <a href="{{ route('dashboard') }}" class="px-4 py-2 bg-white border border-slate-200 hover:bg-slate-50 text-slate-700 rounded-lg text-sm font-medium shadow-xs transition">
            &larr; Về Bảng điều khiển
        </a>
    </div>

    <!-- KPI Cards -->
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-5 mb-6">
        <div class="bg-white p-5 rounded-xl border border-slate-200/80 shadow-sm flex justify-between items-start">
            <div>
                <p class="text-xs font-semibold uppercase tracking-wider text-slate-500">THU CŨ ĐỔI MỚI</p>
                <h3 class="text-2xl font-bold text-slate-900 mt-2">{{ number_format($counts['trade_in']) }}</h3>
                <p class="text-xs text-slate-500 mt-1">Yêu cầu định giá thiết bị</p>
            </div>
            <div class="p-2.5 bg-indigo-50 text-indigo-600 rounded-lg">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/></svg>
            </div>
        </div>
        <div class="bg-white p-5 rounded-xl border border-slate-200/80 shadow-sm flex justify-between items-start">
            <div>
                <p class="text-xs font-semibold uppercase tracking-wider text-slate-500">THẺ S-STUDENT</p>
                <h3 class="text-2xl font-bold text-slate-900 mt-2">{{ number_format($counts['student']) }}</h3>
                <p class="text-xs text-slate-500 mt-1">Hồ sơ Học sinh - Sinh viên</p>
            </div>
            <div class="p-2.5 bg-indigo-50 text-indigo-600 rounded-lg">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 14l9-5-9-5-9 5 9 5z"/></svg>
            </div>
        </div>
        <div class="bg-white p-5 rounded-xl border border-slate-200/80 shadow-sm flex justify-between items-start">
            <div>
                <p class="text-xs font-semibold uppercase tracking-wider text-slate-500">TRẢ GÓP 0%</p>
                <h3 class="text-2xl font-bold text-slate-900 mt-2">{{ number_format($counts['installment']) }}</h3>
                <p class="text-xs text-slate-500 mt-1">Hồ sơ trả góp ngân hàng</p>
            </div>
            <div class="p-2.5 bg-indigo-50 text-indigo-600 rounded-lg">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"/></svg>
            </div>
        </div>
    </div>

    <!-- Search Bar + Tabs -->
    <div class="bg-white p-4 rounded-xl border border-slate-200/80 shadow-sm mb-6 flex flex-col md:flex-row md:items-center justify-between gap-4">
        <div class="flex flex-wrap gap-2">
            <a href="{{ route('admin.services.index', ['tab' => 'trade-in', 'search' => $search]) }}"
               class="px-4 py-2 rounded-lg text-xs font-bold transition {{ $activeTab === 'trade-in' ? 'bg-indigo-600 text-white shadow-xs' : 'bg-slate-100 text-slate-700 hover:bg-slate-200' }}">
                Thu cũ Đổi mới ({{ $counts['trade_in'] }})
            </a>
            <a href="{{ route('admin.services.index', ['tab' => 's-student', 'search' => $search]) }}"
               class="px-4 py-2 rounded-lg text-xs font-bold transition {{ $activeTab === 's-student' ? 'bg-indigo-600 text-white shadow-xs' : 'bg-slate-100 text-slate-700 hover:bg-slate-200' }}">
                S-Student ({{ $counts['student'] }})
            </a>
            <a href="{{ route('admin.services.index', ['tab' => 'installment', 'search' => $search]) }}"
               class="px-4 py-2 rounded-lg text-xs font-bold transition {{ $activeTab === 'installment' ? 'bg-indigo-600 text-white shadow-xs' : 'bg-slate-100 text-slate-700 hover:bg-slate-200' }}">
                Trả góp 0% ({{ $counts['installment'] }})
            </a>
        </div>

        <form action="{{ route('admin.services.index') }}" method="GET" class="flex items-center gap-2">
            <input type="hidden" name="tab" value="{{ $activeTab }}">
            <input type="text" name="search" value="{{ $search }}" placeholder="Tìm mã hồ sơ, tên, SĐT..." class="px-3.5 py-2 border border-slate-200 rounded-lg text-sm focus:outline-none focus:border-indigo-500">
            <button type="submit" class="px-5 py-2 bg-indigo-600 hover:bg-indigo-700 text-white rounded-lg text-sm font-semibold transition cursor-pointer">Tìm kiếm</button>
        </form>
    </div>

    <!-- Tab 1: Trade-In -->
    @if ($activeTab === 'trade-in')
        <div class="bg-white rounded-xl border border-slate-200/80 shadow-sm overflow-hidden">
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-slate-200 text-sm">
                    <thead class="bg-slate-50 text-xs font-semibold text-slate-500 uppercase">
                        <tr>
                            <th class="px-5 py-3 text-left">Mã phiếu</th>
                            <th class="px-5 py-3 text-left">Khách hàng</th>
                            <th class="px-5 py-3 text-left">Thiết bị thu cũ</th>
                            <th class="px-5 py-3 text-right">Tổng ưu đãi</th>
                            <th class="px-5 py-3 text-center">Trạng thái</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse ($tradeIns as $req)
                            <tr class="hover:bg-slate-50">
                                <td class="px-5 py-3 font-bold text-slate-900">#{{ $req->request_code }}</td>
                                <td class="px-5 py-3">
                                    <div class="font-semibold text-slate-900">{{ $req->customer_name }}</div>
                                    <div class="text-xs text-slate-500">{{ $req->customer_phone }}</div>
                                </td>
                                <td class="px-5 py-3">
                                    <div class="font-semibold text-slate-800">{{ $req->device_name }} {{ $req->storage }}</div>
                                    <div class="text-xs text-slate-500">{{ $req->condition_label }}</div>
                                </td>
                                <td class="px-5 py-3 text-right font-bold text-indigo-600">
                                    {{ number_format($req->total_trade_in_credit, 0, ',', '.') }} ₫
                                    <div class="text-[11px] font-normal text-slate-500">Trợ giá: {{ number_format($req->subsidy_amount, 0, ',', '.') }} ₫</div>
                                </td>
                                <td class="px-5 py-3 text-center">
                                    <form action="{{ route('admin.services.trade-in.status', $req) }}" method="POST">
                                        @csrf
                                        @method('PATCH')
                                        <select name="status" onchange="this.form.submit()" class="rounded-lg border-slate-200 text-xs font-semibold py-1.5">
                                            @foreach (['pending' => 'Chờ thẩm định', 'appraised' => 'Đã báo giá', 'approved' => 'Đã duyệt thu cũ', 'completed' => 'Hoàn tất đổi mới', 'cancelled' => 'Đã hủy'] as $key => $label)
                                                <option value="{{ $key }}" {{ $req->status === $key ? 'selected' : '' }}>{{ $label }}</option>
                                            @endforeach
                                        </select>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="5" class="px-5 py-8 text-center text-slate-500">Chưa có yêu cầu thu cũ đổi mới nào.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <div class="px-5 py-3 border-t border-slate-100">{{ $tradeIns->links() }}</div>
        </div>
    @elseif ($activeTab === 's-student')
        <div class="bg-white rounded-xl border border-slate-200/80 shadow-sm overflow-hidden">
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-slate-200 text-sm">
                    <thead class="bg-slate-50 text-xs font-semibold text-slate-500 uppercase">
                        <tr>
                            <th class="px-5 py-3 text-left">Mã thẻ</th>
                            <th class="px-5 py-3 text-left">Học sinh / Sinh viên</th>
                            <th class="px-5 py-3 text-left">Trường & MSSV</th>
                            <th class="px-5 py-3 text-center">Mức giảm</th>
                            <th class="px-5 py-3 text-center">Trạng thái</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse ($students as $sv)
                            <tr class="hover:bg-slate-50">
                                <td class="px-5 py-3 font-bold text-slate-900">#{{ $sv->verification_code }}</td>
                                <td class="px-5 py-3">
                                    <div class="font-semibold text-slate-900">{{ $sv->full_name }}</div>
                                    <div class="text-xs text-slate-500">{{ $sv->phone }} &bull; {{ $sv->email }}</div>
                                </td>
                                <td class="px-5 py-3">
                                    <div class="font-semibold text-slate-800">{{ $sv->school_name }}</div>
                                    <div class="text-xs text-slate-500">MSSV: {{ $sv->student_id_code }} (TN {{ $sv->graduation_year }})</div>
                                </td>
                                <td class="px-5 py-3 text-center font-bold text-orange-600">-{{ $sv->discount_percent }}%</td>
                                <td class="px-5 py-3 text-center">
                                    <form action="{{ route('admin.services.s-student.status', $sv) }}" method="POST">
                                        @csrf
                                        @method('PATCH')
                                        <select name="status" onchange="this.form.submit()" class="rounded-lg border-slate-200 text-xs font-semibold py-1.5">
                                            @foreach (['approved' => 'Đã kích hoạt', 'pending' => 'Chờ xác minh', 'rejected' => 'Từ chối'] as $key => $label)
                                                <option value="{{ $key }}" {{ $sv->status === $key ? 'selected' : '' }}>{{ $label }}</option>
                                            @endforeach
                                        </select>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="5" class="px-5 py-8 text-center text-slate-500">Chưa có hồ sơ S-Student nào.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <div class="px-5 py-3 border-t border-slate-100">{{ $students->links() }}</div>
        </div>
    @else
        <div class="bg-white rounded-xl border border-slate-200/80 shadow-sm overflow-hidden">
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-slate-200 text-sm">
                    <thead class="bg-slate-50 text-xs font-semibold text-slate-500 uppercase">
                        <tr>
                            <th class="px-5 py-3 text-left">Mã hồ sơ</th>
                            <th class="px-5 py-3 text-left">Khách hàng</th>
                            <th class="px-5 py-3 text-left">Ngân hàng & Kỳ hạn</th>
                            <th class="px-5 py-3 text-right">Góp hàng tháng</th>
                            <th class="px-5 py-3 text-center">Trạng thái</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse ($installments as $ins)
                            <tr class="hover:bg-slate-50">
                                <td class="px-5 py-3 font-bold text-slate-900">#{{ $ins->application_code }}</td>
                                <td class="px-5 py-3">
                                    <div class="font-semibold text-slate-900">{{ $ins->customer_name }}</div>
                                    <div class="text-xs text-slate-500">{{ $ins->customer_phone }}</div>
                                </td>
                                <td class="px-5 py-3">
                                    <div class="font-semibold text-slate-800">{{ $ins->bank_name }} &bull; {{ $ins->term_months }} tháng</div>
                                    <div class="text-xs text-slate-500">{{ $ins->product?->name ?? 'Khoản vay tùy chỉnh' }} (Trả trước {{ $ins->prepay_percent }}%)</div>
                                </td>
                                <td class="px-5 py-3 text-right font-bold text-indigo-600">
                                    {{ number_format($ins->monthly_amount, 0, ',', '.') }} ₫/tháng
                                    @if ((float) $ins->cashback_amount > 0)
                                        <div class="text-[11px] font-semibold text-emerald-600">Hoàn {{ number_format($ins->cashback_amount, 0, ',', '.') }} ₫</div>
                                    @endif
                                </td>
                                <td class="px-5 py-3 text-center">
                                    <form action="{{ route('admin.services.installment.status', $ins) }}" method="POST">
                                        @csrf
                                        @method('PATCH')
                                        <select name="status" onchange="this.form.submit()" class="rounded-lg border-slate-200 text-xs font-semibold py-1.5">
                                            @foreach (['pending' => 'Chờ duyệt', 'approved' => 'Đã duyệt', 'completed' => 'Hoàn tất', 'cancelled' => 'Đã hủy'] as $key => $label)
                                                <option value="{{ $key }}" {{ $ins->status === $key ? 'selected' : '' }}>{{ $label }}</option>
                                            @endforeach
                                        </select>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="5" class="px-5 py-8 text-center text-slate-500">Chưa có hồ sơ trả góp nào.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <div class="px-5 py-3 border-t border-slate-100">{{ $installments->links() }}</div>
        </div>
    @endif
</div>
@endsection
