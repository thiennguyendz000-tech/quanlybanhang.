@extends('layouts.app')

@section('title', 'Giỏ hàng của bạn')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
    <div class="flex items-center justify-between mb-6">
      <div>
        <!-- Breadcrumb -->
        <p class="text-xs text-slate-500 mb-1">Trang chủ / <span class="text-slate-800 font-medium">Giỏ hàng</span></p>
        <!-- Title -->
        <h1 class="text-2xl font-bold text-slate-900">Giỏ hàng của bạn</h1>
        <!-- Subtitle -->
        <p class="text-sm text-slate-500 mt-1">Quản lý và xem lại danh sách các sản phẩm bạn đã chọn trước khi đặt hàng.</p>
      </div>
      @if (!empty($cart))
        <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold bg-indigo-50 text-indigo-700 border border-indigo-200">
          {{ $totalQuantity }} sản phẩm
        </span>
      @endif
    </div>

    @if (!empty($warningMessage))
        <div class="mb-6 p-4 rounded-xl bg-amber-50 border border-amber-200 text-amber-800 text-sm flex items-center gap-3">
            <svg class="w-5 h-5 text-amber-600 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
            </svg>
            <span>{{ $warningMessage }}</span>
        </div>
    @endif

    @if (empty($cart))
        <!-- Empty Cart State -->
        <div class="bg-white rounded-2xl border border-gray-200 shadow-sm p-12 text-center max-w-xl mx-auto my-8">
            <h3 class="text-xl font-bold text-slate-900 mb-2">Giỏ hàng của bạn đang trống</h3>
            <p class="text-slate-500 text-sm mb-6 max-w-md mx-auto">Chưa có sản phẩm nào được thêm vào giỏ hàng. Hãy khám phá danh mục sản phẩm của chúng tôi ngay nhé!</p>
            <a href="{{ route('products.index') }}" class="inline-flex items-center justify-center px-6 py-3 bg-indigo-600 text-white text-sm font-semibold rounded-xl hover:bg-indigo-700 shadow-sm transition">
                Khám phá sản phẩm ngay
            </a>
        </div>
    @else
        <!-- Cart Layout Grid -->
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8 items-start">
            <!-- Left: Items Table List -->
            <div class="lg:col-span-2 space-y-4">
                <div class="bg-white rounded-2xl border border-gray-200 shadow-sm overflow-hidden">
                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-gray-200">
                            <thead class="bg-gray-50">
                                <tr>
                                    <th class="px-6 py-3.5 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Sản phẩm</th>
                                    <th class="px-4 py-3.5 text-center text-xs font-semibold text-gray-500 uppercase tracking-wider">Đơn giá</th>
                                    <th class="px-4 py-3.5 text-center text-xs font-semibold text-gray-500 uppercase tracking-wider">Số lượng</th>
                                    <th class="px-4 py-3.5 text-right text-xs font-semibold text-gray-500 uppercase tracking-wider">Thành tiền</th>
                                    <th class="px-4 py-3.5 text-center text-xs font-semibold text-gray-500 uppercase tracking-wider">Thao tác</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-100 bg-white">
                                @foreach ($cart as $id => $item)
                                    <tr class="hover:bg-gray-50/60 transition">
                                        <!-- Product Info -->
                                        <td class="px-6 py-4">
                                            <div class="flex items-center gap-3">
                                                @php
                                                    $itemImgUrl = !empty($item['image']) ? (str_starts_with($item['image'], 'http') ? $item['image'] : asset('storage/' . $item['image'])) : null;
                                                @endphp
                                                @if ($itemImgUrl)
                                                    <img src="{{ $itemImgUrl }}" alt="{{ $item['name'] }}" class="w-14 h-14 object-cover rounded-lg border border-gray-200 shrink-0" onerror="this.onerror=null; this.src='https://placehold.co/100x100?text=No+Img';">
                                                @else
                                                    <div class="w-14 h-14 rounded-lg bg-gray-100 border border-gray-200 flex items-center justify-center text-xs text-gray-400 shrink-0">
                                                        No img
                                                    </div>
                                                @endif
                                                <div>
                                                    <a href="{{ route('products.show', $item['id']) }}" class="text-sm font-bold text-gray-900 hover:text-indigo-600 transition block">
                                                        {{ $item['name'] }}
                                                    </a>
                                                    <span class="text-xs text-gray-500">Mã SP: #{{ $item['id'] }}</span>
                                                </div>
                                            </div>
                                        </td>

                                        <!-- Unit Price -->
                                        <td class="px-4 py-4 whitespace-nowrap text-center text-sm font-semibold text-gray-700">
                                            {{ number_format($item['price'], 0, ',', '.') }} ₫
                                        </td>

                                        <!-- Quantity Controls -->
                                        <td class="px-4 py-4 whitespace-nowrap text-center">
                                            <form action="{{ route('cart.update', $item['id']) }}" method="POST" class="inline-flex items-center border border-gray-300 rounded-lg overflow-hidden bg-white shadow-sm focus-within:ring-2 focus-within:ring-indigo-500 focus-within:border-indigo-500">
                                                @csrf
                                                @method('PATCH')
                                                <button type="button" 
                                                        onclick="changeCartQuantity(this, -1)" 
                                                        class="w-8 h-8 flex items-center justify-center text-gray-600 font-bold hover:bg-gray-100 transition active:bg-gray-200 cursor-pointer" 
                                                        title="Giảm 1">
                                                    -
                                                </button>

                                                <input type="number" 
                                                       name="quantity" 
                                                       value="{{ $item['quantity'] }}" 
                                                       min="1" 
                                                       max="{{ $item['stock'] }}"
                                                       step="1"
                                                       data-old-val="{{ $item['quantity'] }}"
                                                       data-max-stock="{{ $item['stock'] }}"
                                                       onfocus="this.select()"
                                                       onkeydown="if(event.key === 'Enter') { event.preventDefault(); this.blur(); }"
                                                       onchange="handleCartQuantityInput(this)"
                                                       class="w-16 h-8 text-center text-sm font-bold text-gray-900 border-0 border-x border-gray-200 bg-white p-0 focus:ring-0 focus:outline-none [-moz-appearance:textfield] [&::-webkit-outer-spin-button]:m-0 [&::-webkit-outer-spin-button]:appearance-none [&::-webkit-inner-spin-button]:m-0 [&::-webkit-inner-spin-button]:appearance-none"
                                                       title="Tối đa {{ $item['stock'] }} sản phẩm còn sẵn"
                                                       aria-label="Số lượng sản phẩm">

                                                <button type="button" 
                                                        onclick="changeCartQuantity(this, 1)" 
                                                        @if($item['quantity'] >= $item['stock']) disabled @endif
                                                        class="w-8 h-8 flex items-center justify-center text-gray-600 font-bold hover:bg-gray-100 transition active:bg-gray-200 cursor-pointer disabled:opacity-40 disabled:cursor-not-allowed" 
                                                        title="{{ $item['quantity'] >= $item['stock'] ? 'Đã đạt tối đa số lượng có sẵn trong kho' : 'Tăng 1' }}">
                                                    +
                                                </button>
                                            </form>
                                            <div class="text-[11px] text-gray-500 mt-1">
                                                Còn sẵn: <span class="font-bold {{ $item['stock'] <= 5 ? 'text-amber-600' : 'text-gray-700' }}">{{ $item['stock'] }}</span>
                                            </div>
                                        </td>

                                        <!-- Line Total -->
                                        <td class="px-4 py-4 whitespace-nowrap text-right text-sm font-bold text-indigo-600">
                                            {{ number_format($item['price'] * $item['quantity'], 0, ',', '.') }} ₫
                                        </td>

                                        <!-- Delete Action -->
                                        <td class="px-4 py-3 whitespace-nowrap text-center">
                                            <div class="inline-flex gap-1 justify-center">
                                                <form action="{{ route('cart.remove', $item['id']) }}" method="POST" class="inline" onsubmit="return confirm('Bạn có chắc muốn bỏ sản phẩm này khỏi giỏ hàng?');">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="px-2.5 py-1 text-xs font-medium text-red-600 hover:bg-red-50 rounded-md transition cursor-pointer" title="Xóa">
                                                        Xóa
                                                    </button>
                                                </form>
                                            </div>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>

                <!-- Action Links below items -->
                <div class="flex flex-col sm:flex-row items-center justify-between gap-4 pt-2">
                    <a href="{{ route('products.index') }}" class="text-sm font-semibold text-indigo-600 hover:text-indigo-800">
                        &larr; Tiếp tục mua hàng
                    </a>

                    <form action="{{ route('cart.clear') }}" method="POST" onsubmit="return confirm('Bạn có chắc chắn muốn xóa toàn bộ sản phẩm trong giỏ hàng?');">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="text-xs font-semibold text-red-600 hover:text-red-800 bg-red-50 hover:bg-red-100 border border-red-200 px-3.5 py-2 rounded-lg transition">
                            Xóa toàn bộ giỏ hàng
                        </button>
                    </form>
                </div>
            </div>

            <!-- Right: Order Summary Card -->
            <div class="lg:col-span-1">
                <div class="bg-white rounded-2xl border border-gray-200 shadow-sm p-6 space-y-5 sticky top-8">
                    <h2 class="text-lg font-bold text-gray-900 pb-3 border-b border-gray-100">Tóm tắt đơn hàng</h2>

                    <div class="space-y-3 text-sm">
                        <div class="flex justify-between text-gray-600">
                            <span>Tạm tính ({{ $totalQuantity }} món):</span>
                            <span class="font-semibold text-gray-900">{{ number_format($subtotal, 0, ',', '.') }} ₫</span>
                        </div>
                        <div class="flex justify-between text-gray-600">
                            <span>Phí vận chuyển:</span>
                            <span class="text-green-600 font-semibold">Miễn phí</span>
                        </div>

                        @if (!empty($activeStudent) && ($studentDiscount ?? 0) > 0)
                            <div class="flex justify-between items-center text-orange-700 bg-orange-50 px-3 py-2 rounded-xl border border-orange-200 text-xs">
                                <div>
                                    <span class="font-bold block">Ưu đãi S-Student (-{{ $activeStudent->discount_percent }}%)</span>
                                    <span class="text-[11px] text-orange-600">Mã: #{{ $activeStudent->verification_code }}</span>
                                </div>
                                <div class="text-right">
                                    <span class="font-bold block">-{{ number_format($studentDiscount, 0, ',', '.') }} ₫</span>
                                    <form action="{{ route('s-student.remove-from-cart') }}" method="POST" class="inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="text-[10px] underline text-slate-500 hover:text-red-600 cursor-pointer">Gỡ bỏ</button>
                                    </form>
                                </div>
                            </div>
                        @endif

                        @if (!empty($activeTradeIn) && ($tradeInCredit ?? 0) > 0)
                            <div class="flex justify-between items-center text-rose-700 bg-rose-50 px-3 py-2 rounded-xl border border-rose-200 text-xs">
                                <div>
                                    <span class="font-bold block">Thu cũ Đổi mới ({{ $activeTradeIn->device_name }})</span>
                                    <span class="text-[11px] text-rose-600">Phiếu #{{ $activeTradeIn->request_code }} (gồm trợ giá {{ number_format($activeTradeIn->subsidy_amount, 0, ',', '.') }}đ)</span>
                                </div>
                                <div class="text-right">
                                    <span class="font-bold block">-{{ number_format($tradeInCredit, 0, ',', '.') }} ₫</span>
                                    <form action="{{ route('trade-in.remove-from-cart') }}" method="POST" class="inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="text-[10px] underline text-slate-500 hover:text-red-600 cursor-pointer">Gỡ bỏ</button>
                                    </form>
                                </div>
                            </div>
                        @endif

                        @if (!empty($activeInstallmentPlan))
                            <div class="flex justify-between items-center text-indigo-700 bg-indigo-50 px-3 py-2 rounded-xl border border-indigo-200 text-xs">
                                <div>
                                    <span class="font-bold block">Trả góp 0% ({{ $activeInstallmentPlan['bank_name'] }})</span>
                                    <span class="text-[11px] text-indigo-600">Kỳ hạn {{ $activeInstallmentPlan['term_months'] }} tháng &bull; Góp ~{{ number_format($activeInstallmentPlan['monthly_amount'], 0, ',', '.') }}đ/tháng</span>
                                </div>
                                <form action="{{ route('installment.clear-plan') }}" method="POST" class="inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-[10px] underline text-slate-500 hover:text-red-600 cursor-pointer">Hủy</button>
                                </form>
                            </div>
                        @endif
                    </div>

                    <!-- Quick Service Links inside Cart -->
                    <div class="pt-3 border-t border-gray-100 space-y-2">
                        @if (empty($activeStudent))
                            <a href="{{ route('s-student.index') }}" class="flex items-center justify-between px-3 py-2 rounded-xl bg-amber-50/70 hover:bg-amber-100/70 border border-amber-200/80 text-xs text-amber-900 transition">
                                <span class="font-semibold">Bạn là Học sinh - Sinh viên?</span>
                                <span class="font-bold text-orange-700">Giảm thêm 10% &rarr;</span>
                            </a>
                        @endif
                        @if (empty($activeTradeIn))
                            <a href="{{ route('trade-in.index') }}" class="flex items-center justify-between px-3 py-2 rounded-xl bg-rose-50/70 hover:bg-rose-100/70 border border-rose-200/80 text-xs text-rose-900 transition">
                                <span class="font-semibold">Có thiết bị cũ muốn lên đời?</span>
                                <span class="font-bold text-[#d70018]">Định giá ngay &rarr;</span>
                            </a>
                        @endif
                    </div>

                    <div class="pt-4 border-t border-gray-200 flex justify-between items-baseline">
                        <span class="text-base font-bold text-gray-900">Tổng thanh toán:</span>
                        <span class="text-2xl font-extrabold text-indigo-600">{{ number_format($finalTotal ?? $subtotal, 0, ',', '.') }} ₫</span>
                    </div>

                    <a href="{{ route('checkout.index') }}" class="w-full py-3.5 bg-indigo-600 hover:bg-indigo-700 text-white font-bold text-sm rounded-xl shadow-md hover:shadow-lg transition block text-center flex items-center justify-center gap-2 group">
                        <span>Tiến hành đặt hàng</span>
                        <svg class="w-4 h-4 transition-transform group-hover:translate-x-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"/>
                        </svg>
                    </a>

                    <!-- Trust badges -->
                    <div class="pt-4 border-t border-gray-100 grid grid-cols-2 gap-3 text-xs text-gray-500 text-center">
                        <div>
                            <span>Giao hàng miễn phí</span>
                        </div>
                        <div>
                            <span>Bảo mật 100%</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    @endif
</div>
@endsection

@push('scripts')
<script>
    function handleCartQuantityInput(input) {
        const oldVal = parseInt(input.getAttribute('data-old-val'), 10) || 1;
        const maxStock = parseInt(input.getAttribute('data-max-stock'), 10) || 999999;
        const valStr = input.value.trim();

        // Nếu để trống hoặc không phải số
        if (valStr === '' || isNaN(valStr)) {
            input.value = oldVal;
            return;
        }

        let val = parseInt(valStr, 10);

        // Nếu nhập số 0 hoặc số âm
        if (val <= 0) {
            if (confirm('Bạn có chắc muốn xóa sản phẩm này khỏi giỏ hàng?')) {
                input.value = 0;
                input.form.submit();
            } else {
                input.value = oldVal;
            }
            return;
        }

        // Chặn nhập vượt quá tồn kho còn sẵn
        if (val > maxStock) {
            alert(`Sản phẩm này chỉ còn sẵn tối đa ${maxStock} sản phẩm trong kho!`);
            input.value = maxStock;
            if (maxStock === oldVal) {
                return;
            }
            input.form.submit();
            return;
        }

        // Nếu giá trị không đổi thì không cần submit lại
        if (val === oldVal) {
            return;
        }

        input.value = val;
        input.form.submit();
    }

    function changeCartQuantity(btn, delta) {
        const form = btn.closest('form');
        const input = form.querySelector('input[name="quantity"]');
        const oldVal = parseInt(input.getAttribute('data-old-val'), 10) || 1;
        const maxStock = parseInt(input.getAttribute('data-max-stock'), 10) || 999999;
        let currentVal = parseInt(input.value, 10) || oldVal;
        let newVal = currentVal + delta;

        if (newVal <= 0) {
            if (confirm('Bạn có chắc muốn xóa sản phẩm này khỏi giỏ hàng?')) {
                input.value = 0;
                form.submit();
            }
            return;
        }

        // Chặn tăng vượt quá tồn kho còn sẵn
        if (newVal > maxStock) {
            alert(`Sản phẩm này chỉ còn sẵn tối đa ${maxStock} sản phẩm trong kho! Không thể đặt thêm.`);
            return;
        }

        input.value = newVal;
        form.submit();
    }
</script>
@endpush
