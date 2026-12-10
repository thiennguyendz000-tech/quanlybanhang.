@extends('layouts.app')

@section('title', 'Đặt hàng thành công')

@section('content')
<div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-4 sm:py-8">
    <!-- Success Banner Card -->
    <div class="bg-white rounded-3xl border border-gray-200 shadow-sm p-6 sm:p-10 text-center mb-8">
        <div class="w-16 h-16 sm:w-20 sm:h-20 bg-green-100 text-green-600 rounded-full flex items-center justify-center mx-auto mb-4 sm:mb-5 shadow-inner">
            <svg class="w-8 h-8 sm:w-10 sm:h-10" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/>
            </svg>
        </div>
        <h1 class="text-2xl sm:text-3xl font-extrabold text-gray-900 mb-2">Đặt hàng thành công!</h1>
        <p class="text-gray-500 text-sm max-w-md mx-auto mb-4">
            Cảm ơn bạn đã mua hàng. Đơn hàng của bạn đã được tiếp nhận và nhân viên chăm sóc khách hàng sẽ liên hệ xác nhận sớm nhất.
        </p>
        <div class="inline-flex items-center gap-2 px-4 py-2 bg-indigo-50 border border-indigo-200 rounded-full text-indigo-700 font-bold text-sm">
            <span>Mã đơn hàng:</span>
            <span class="tracking-wide">#{{ $order->order_code }}</span>
        </div>
    </div>

    <!-- Order Info Grid -->
    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-8">
        <!-- Thông tin người nhận -->
        <div class="bg-white rounded-2xl border border-gray-200 shadow-sm p-6 space-y-4">
            <h3 class="text-base font-bold text-gray-900 pb-3 border-b border-gray-100 flex items-center gap-2">
                <svg class="w-5 h-5 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                </svg>
                <span>Thông tin nhận hàng</span>
            </h3>
            <div class="space-y-2.5 text-sm">
                <div class="flex justify-between">
                    <span class="text-gray-500">Người nhận:</span>
                    <span class="font-bold text-gray-900">{{ $order->customer_name }}</span>
                </div>
                <div class="flex justify-between">
                    <span class="text-gray-500">Số điện thoại:</span>
                    <span class="font-semibold text-gray-900">{{ $order->customer_phone }}</span>
                </div>
                @if ($order->customer_email)
                    <div class="flex justify-between">
                        <span class="text-gray-500">Email:</span>
                        <span class="font-medium text-gray-900">{{ $order->customer_email }}</span>
                    </div>
                @endif
                <div class="flex justify-between items-start gap-4">
                    <span class="text-gray-500 shrink-0">Địa chỉ giao:</span>
                    <span class="font-medium text-gray-900 text-right">{{ $order->shipping_address }}</span>
                </div>
                @if ($order->note)
                    <div class="flex justify-between items-start gap-4 pt-2 border-t border-gray-100">
                        <span class="text-gray-500 shrink-0">Ghi chú:</span>
                        <span class="text-gray-700 italic text-right">{{ $order->note }}</span>
                    </div>
                @endif
            </div>
        </div>

        <!-- Thông tin thanh toán -->
        <div class="bg-white rounded-2xl border border-gray-200 shadow-sm p-6 space-y-4">
            <h3 class="text-base font-bold text-gray-900 pb-3 border-b border-gray-100 flex items-center gap-2">
                <svg class="w-5 h-5 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"/>
                </svg>
                <span>Phương thức thanh toán</span>
            </h3>
            <div class="space-y-2.5 text-sm">
                <div class="flex justify-between">
                    <span class="text-gray-500">Hình thức:</span>
                    <span class="font-bold text-indigo-600">
                        @if ($order->payment_method === 'installment' && is_array($order->installment_info))
                    <div class="mt-3 p-3.5 bg-indigo-50/70 border border-indigo-200 rounded-xl space-y-1.5 text-xs">
                        <div class="font-bold text-indigo-900">Thông tin kế hoạch Trả góp 0%:</div>
                        <div class="flex justify-between text-indigo-800">
                            <span>Ngân hàng / Đối tác:</span>
                            <span class="font-bold">{{ $order->installment_info['bank_name'] ?? 'VPBank' }}</span>
                        </div>
                        <div class="flex justify-between text-indigo-800">
                            <span>Kỳ hạn góp:</span>
                            <span class="font-bold">{{ $order->installment_info['term_months'] ?? 6 }} tháng (0% lãi suất)</span>
                        </div>
                        <div class="flex justify-between text-indigo-800">
                            <span>Góp dự kiến mỗi tháng:</span>
                            <span class="font-bold">{{ number_format($order->installment_info['monthly_amount'] ?? 0, 0, ',', '.') }} ₫/tháng</span>
                        </div>
                        @if (($order->installment_info['cashback_amount'] ?? 0) > 0)
                            <div class="flex justify-between text-emerald-700 pt-1 border-t border-indigo-200/60">
                                <span>Hoàn tiền ngân hàng dự kiến:</span>
                                <span class="font-bold">{{ number_format($order->installment_info['cashback_amount'], 0, ',', '.') }} ₫</span>
                            </div>
                        @endif
                    </div>
                @endif

                @if ($order->payment_method === 'banking')
                            Chuyển khoản ngân hàng (QR Code)
                        @elseif ($order->payment_method === 'momo')
                            Ví điện tử MoMo
                        @elseif ($order->payment_method === 'vnpay')
                            Cổng thanh toán VNPAY
                        @elseif ($order->payment_method === 'installment')
                            Trả góp 0% Lãi suất
                        @else
                            Thanh toán khi nhận hàng (COD)
                        @endif
                    </span>
                </div>
                <div class="flex justify-between">
                    <span class="text-gray-500">Trạng thái đơn:</span>
                    <span class="px-2.5 py-0.5 rounded-full text-xs font-bold bg-amber-100 text-amber-800">
                        Chờ xử lý
                    </span>
                </div>
                <div class="flex justify-between">
                    <span class="text-gray-500">Ngày đặt hàng:</span>
                    <span class="font-medium text-gray-900">{{ $order->created_at->format('d/m/Y H:i') }}</span>
                </div>

                @if ($order->payment_method === 'installment' && is_array($order->installment_info))
                    <div class="mt-3 p-3.5 bg-indigo-50/70 border border-indigo-200 rounded-xl space-y-1.5 text-xs">
                        <div class="font-bold text-indigo-900">Thông tin kế hoạch Trả góp 0%:</div>
                        <div class="flex justify-between text-indigo-800">
                            <span>Ngân hàng / Đối tác:</span>
                            <span class="font-bold">{{ $order->installment_info['bank_name'] ?? 'VPBank' }}</span>
                        </div>
                        <div class="flex justify-between text-indigo-800">
                            <span>Kỳ hạn góp:</span>
                            <span class="font-bold">{{ $order->installment_info['term_months'] ?? 6 }} tháng (0% lãi suất)</span>
                        </div>
                        <div class="flex justify-between text-indigo-800">
                            <span>Góp dự kiến mỗi tháng:</span>
                            <span class="font-bold">{{ number_format($order->installment_info['monthly_amount'] ?? 0, 0, ',', '.') }} ₫/tháng</span>
                        </div>
                        @if (($order->installment_info['cashback_amount'] ?? 0) > 0)
                            <div class="flex justify-between text-emerald-700 pt-1 border-t border-indigo-200/60">
                                <span>Hoàn tiền ngân hàng dự kiến:</span>
                                <span class="font-bold">{{ number_format($order->installment_info['cashback_amount'], 0, ',', '.') }} ₫</span>
                            </div>
                        @endif
                    </div>
                @endif

                @if ($order->payment_method === 'banking')
                    <!-- Khung hướng dẫn chuyển khoản -->
                    <div class="mt-3 p-3.5 bg-blue-50/70 border border-blue-200 rounded-xl space-y-1.5 text-xs">
                        <div class="font-bold text-blue-900">Thông tin tài khoản thụ hưởng:</div>
                        <div class="flex justify-between text-blue-800">
                            <span>Ngân hàng:</span>
                            <span class="font-bold">MB Bank (Quân Đội)</span>
                        </div>
                        <div class="flex justify-between text-blue-800">
                            <span>Số tài khoản:</span>
                            <span class="font-bold tracking-wider">999988886666</span>
                        </div>
                        <div class="flex justify-between text-blue-800">
                            <span>Chủ tài khoản:</span>
                            <span class="font-bold uppercase">CÔNG TY QUẢN LÝ BÁN HÀNG</span>
                        </div>
                        <div class="flex justify-between text-blue-800 pt-1 border-t border-blue-200/60">
                            <span>Nội dung chuyển:</span>
                            <span class="font-bold text-indigo-700 bg-white px-1.5 py-0.5 rounded border border-blue-200">{{ $order->order_code }}</span>
                        </div>
                    </div>
                @endif
            </div>
        </div>
    </div>

    <!-- Items Detail Table -->
    <div class="bg-white rounded-2xl border border-gray-200 shadow-sm overflow-hidden mb-8">
        <div class="px-6 py-4 bg-gray-50 border-b border-gray-200 flex justify-between items-center">
            <h3 class="font-bold text-gray-900 text-sm uppercase tracking-wider">Chi tiết sản phẩm đã đặt</h3>
            <span class="text-xs text-gray-500">{{ $order->items->count() }} món hàng</span>
        </div>
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-100">
                <thead class="bg-gray-50/50 text-xs font-semibold text-gray-500 uppercase">
                    <tr>
                        <th class="px-6 py-3 text-left">Sản phẩm</th>
                        <th class="px-4 py-3 text-center">Đơn giá</th>
                        <th class="px-4 py-3 text-center">Số lượng</th>
                        <th class="px-6 py-3 text-right">Thành tiền</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100 text-sm">
                    @foreach ($order->items as $item)
                        <tr>
                            <td class="px-6 py-4">
                                <div class="font-bold text-gray-900">{{ $item->product_name }}</div>
                                @if ($item->product_id)
                                    <div class="text-xs text-gray-400">Mã SP: #{{ $item->product_id }}</div>
                                @endif
                            </td>
                            <td class="px-4 py-4 text-center font-medium text-gray-700">
                                {{ number_format($item->price, 0, ',', '.') }} ₫
                            </td>
                            <td class="px-4 py-4 text-center font-bold text-gray-900">
                                &times; {{ $item->quantity }}
                            </td>
                            <td class="px-6 py-4 text-right font-bold text-gray-900">
                                {{ number_format($item->total_price, 0, ',', '.') }} ₫
                            </td>
                        </tr>
                    @endforeach
                </tbody>
                <tfoot class="bg-gray-50/70 border-t border-gray-200">
                    @if ((float) ($order->discount_amount ?? 0) > 0)
                        <tr>
                            <td colspan="3" class="px-6 py-3 text-right text-sm font-semibold text-orange-700">Ưu đãi S-Student (-10%):</td>
                            <td class="px-6 py-3 text-right text-sm font-bold text-orange-700">-{{ number_format($order->discount_amount, 0, ',', '.') }} ₫</td>
                        </tr>
                    @endif
                    @if ((float) ($order->trade_in_credit ?? 0) > 0)
                        <tr>
                            <td colspan="3" class="px-6 py-3 text-right text-sm font-semibold text-rose-700">Thu cũ Đổi mới (kèm trợ giá):</td>
                            <td class="px-6 py-3 text-right text-sm font-bold text-rose-700">-{{ number_format($order->trade_in_credit, 0, ',', '.') }} ₫</td>
                        </tr>
                    @endif
                    <tr>
                        <td colspan="3" class="px-6 py-3 text-right text-sm font-semibold text-gray-600">Phí vận chuyển:</td>
                        <td class="px-6 py-3 text-right text-sm font-bold text-green-600">Miễn phí</td>
                    </tr>
                    <tr>
                        <td colspan="3" class="px-6 py-4 text-right text-base font-bold text-gray-900">Tổng thanh toán:</td>
                        <td class="px-6 py-4 text-right text-xl font-extrabold text-indigo-600">
                            {{ number_format($order->total_amount, 0, ',', '.') }} ₫
                        </td>
                    </tr>
                </tfoot>
            </table>
        </div>
    </div>

    <!-- Action Buttons -->
    <div class="flex flex-col sm:flex-row items-center justify-center gap-4">
        <a href="{{ route('products.index') }}" 
           class="w-full sm:w-auto px-8 py-3.5 bg-indigo-600 hover:bg-indigo-700 text-white font-bold text-sm rounded-xl shadow-md hover:shadow-lg transition text-center">
            &larr; Tiếp tục mua sắm
        </a>
        <button type="button" onclick="window.print();" class="w-full sm:w-auto px-6 py-3.5 bg-white border border-gray-300 hover:bg-gray-50 text-gray-700 font-semibold text-sm rounded-xl shadow-xs transition text-center cursor-pointer flex items-center justify-center gap-2">
            <svg class="w-4 h-4 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"/>
            </svg>
            <span>In đơn hàng</span>
        </button>
    </div>
</div>
@endsection
