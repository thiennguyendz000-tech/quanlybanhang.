@extends('layouts.app')

@section('title', 'Trả góp 0% Lãi suất - Hoàn tiền ngân hàng đến 2.000.000đ')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
    <!-- Hero Banner -->
    <div class="rounded-3xl bg-gradient-to-br from-slate-800 via-indigo-900 to-slate-900 text-white p-6 sm:p-10 mb-8 shadow-lg relative overflow-hidden">
        <div class="max-w-3xl relative z-10">
            <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-indigo-500/25 border border-indigo-400/30 text-[11px] font-bold uppercase tracking-wider text-indigo-200 mb-3">
                Ưu đãi Ngân hàng đối tác
            </span>
            <h1 class="text-2xl sm:text-4xl font-extrabold text-white tracking-tight">Trả góp 0% Lãi suất — Duyệt siêu tốc</h1>
            <p class="text-sm sm:text-base text-indigo-100 mt-2 leading-relaxed">
                Linh hoạt kỳ hạn 3 - 12 tháng qua Thẻ tín dụng hoặc CCCD. <strong class="text-amber-300">Hoàn tiền lên đến 2.000.000đ</strong> từ các ngân hàng đối tác VPBank, Techcombank, HSBC, VIB, Sacombank.
            </p>
        </div>
    </div>

    @if ($errors->any())
        <div class="mb-6 p-4 rounded-xl bg-red-50 border border-red-200 text-red-700 text-sm">
            <div class="font-bold mb-1">Vui lòng kiểm tra lại thông tin:</div>
            <ul class="list-disc list-inside space-y-1">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <!-- Bank Offers Cards -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4 mb-8">
        @foreach ($bankOffers as $offer)
            <div class="bg-white rounded-2xl border border-slate-200 p-5 shadow-xs flex flex-col justify-between">
                <div>
                    <div class="flex items-center justify-between gap-2 mb-2">
                        <span class="text-base font-extrabold text-slate-900">{{ $offer['code'] }}</span>
                        <span class="px-2.5 py-0.5 rounded-full text-[11px] font-bold bg-indigo-50 text-indigo-700 border border-indigo-200">
                            {{ $offer['badge'] }}
                        </span>
                    </div>
                    <div class="text-xs font-semibold text-slate-700 mb-1.5">{{ $offer['name'] }}</div>
                    <p class="text-xs text-slate-500 leading-relaxed">{{ $offer['description'] }}</p>
                </div>
                <div class="mt-4 pt-3 border-t border-slate-100 flex items-center justify-between text-[11px] text-slate-500">
                    <span>Đơn tối thiểu: <strong class="text-slate-800">{{ number_format($offer['min_order'], 0, ',', '.') }}đ</strong></span>
                    <span class="font-semibold text-emerald-600">0% Lãi suất</span>
                </div>
            </div>
        @endforeach
    </div>

    <!-- Interactive Calculator + Application Form -->
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start"
         x-data="installmentCalculator({
             products: @js($products->map(fn ($p) => ['id' => $p->id, 'name' => $p->name, 'price' => (int) $p->price])),
             bankOffers: @js($bankOffers),
             initialProductId: @js(old('product_id', $selectedProductId)),
             initialCustomAmount: @js((int) old('custom_amount', 20000000)),
             initialBank: @js(old('bank_name', 'VPBank')),
             initialTerm: @js((int) old('term_months', 6)),
             initialPrepay: @js((int) old('prepay_percent', 20))
         })">
        <!-- Left Form (7 cols) -->
        <div class="lg:col-span-7 bg-white rounded-3xl border border-slate-200 shadow-sm p-6 sm:p-8">
            <h2 class="text-xl font-bold text-slate-900 mb-1">Tính toán & Đăng ký Trả góp 0%</h2>
            <p class="text-xs text-slate-500 mb-6">Chọn sản phẩm, ngân hàng và kỳ hạn để xem số tiền góp mỗi tháng và mức hoàn tiền.</p>

            <form action="{{ route('installment.store') }}" method="POST" class="space-y-5">
                @csrf

                <!-- 1. Chọn sản phẩm hoặc nhập số tiền -->
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label for="product_id" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">Sản phẩm muốn trả góp</label>
                        <select id="product_id" name="product_id" x-model="productId" class="w-full rounded-xl border-slate-300 text-sm focus:ring-indigo-500 focus:border-indigo-500">
                            <option value="">-- Nhập số tiền tùy chỉnh --</option>
                            @foreach ($products as $prod)
                                <option value="{{ $prod->id }}">{{ $prod->name }} — {{ number_format($prod->price, 0, ',', '.') }} ₫</option>
                            @endforeach
                        </select>
                    </div>

                    <div x-show="!productId">
                        <label for="custom_amount" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">Số tiền mua hàng (VNĐ)</label>
                        <input type="number" id="custom_amount" name="custom_amount" x-model.number="customAmount" min="3000000" step="100000" class="w-full rounded-xl border-slate-300 text-sm focus:ring-indigo-500 focus:border-indigo-500">
                    </div>

                    <div x-show="productId">
                        <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">Giá niêm yết</label>
                        <div class="px-4 py-2.5 rounded-xl bg-slate-50 border border-slate-200 text-sm font-bold text-indigo-700" x-text="formatMoney(activePrice)"></div>
                    </div>
                </div>

                <!-- 2. Hình thức & Ngân hàng -->
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">Hình thức trả góp</label>
                        <div class="grid grid-cols-2 gap-2">
                            <button type="button" @click="setInstallmentType('credit_card')" :class="installmentType === 'credit_card' ? 'bg-indigo-50 border-indigo-600 text-indigo-700' : 'bg-slate-50 border-slate-200 text-slate-700'" class="py-2.5 px-3 rounded-xl border text-xs font-bold cursor-pointer transition">
                                Thẻ tín dụng
                            </button>
                            <button type="button" @click="setInstallmentType('finance_company')" :class="installmentType === 'finance_company' ? 'bg-indigo-50 border-indigo-600 text-indigo-700' : 'bg-slate-50 border-slate-200 text-slate-700'" class="py-2.5 px-3 rounded-xl border text-xs font-bold cursor-pointer transition">
                                Công ty tài chính
                            </button>
                        </div>
                        <input type="hidden" name="installment_type" x-model="installmentType">
                    </div>

                    <div>
                        <label for="bank_name" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">Ngân hàng / Đối tác</label>
                        <select id="bank_name" name="bank_name" x-model="bankName" class="w-full rounded-xl border-slate-300 text-sm focus:ring-indigo-500 focus:border-indigo-500">
                            @foreach ($bankOffers as $offer)
                                <option value="{{ $offer['code'] }}">{{ $offer['code'] }} — {{ $offer['badge'] }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <!-- 3. Trả trước & Kỳ hạn -->
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">Trả trước (%)</label>
                        <div class="grid grid-cols-4 gap-2">
                            @foreach ([0, 20, 30, 50] as $pct)
                                <button type="button" @click="prepayPercent = {{ $pct }}" :class="prepayPercent === {{ $pct }} ? 'bg-indigo-600 text-white border-indigo-600' : 'bg-white text-slate-700 border-slate-200 hover:bg-slate-50'" class="py-2 rounded-xl border text-xs font-bold cursor-pointer transition">
                                    {{ $pct }}%
                                </button>
                            @endforeach
                        </div>
                        <input type="hidden" name="prepay_percent" x-model="prepayPercent">
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">Kỳ hạn (0% lãi suất)</label>
                        <div class="grid grid-cols-4 gap-2">
                            @foreach ([3, 6, 9, 12] as $months)
                                <button type="button" @click="termMonths = {{ $months }}" :class="termMonths === {{ $months }} ? 'bg-indigo-600 text-white border-indigo-600' : 'bg-white text-slate-700 border-slate-200 hover:bg-slate-50'" class="py-2 rounded-xl border text-xs font-bold cursor-pointer transition">
                                    {{ $months }} tháng
                                </button>
                            @endforeach
                        </div>
                        <input type="hidden" name="term_months" x-model="termMonths">
                    </div>
                </div>

                <!-- 4. Thông tin người đăng ký -->
                <div class="pt-4 border-t border-slate-100 grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label for="customer_name" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">Họ và tên <span class="text-red-500">*</span></label>
                        <input type="text" id="customer_name" name="customer_name" value="{{ old('customer_name', auth()->user()?->name) }}" required placeholder="Nguyễn Văn A" class="w-full rounded-xl border-slate-300 text-sm focus:ring-indigo-500 focus:border-indigo-500">
                    </div>
                    <div>
                        <label for="customer_phone" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">Số điện thoại <span class="text-red-500">*</span></label>
                        <input type="tel" id="customer_phone" name="customer_phone" value="{{ old('customer_phone', auth()->user()?->phone) }}" required pattern="^(0|\+84)(3|5|7|8|9)[0-9]{8}$" placeholder="0912345678" class="w-full rounded-xl border-slate-300 text-sm focus:ring-indigo-500 focus:border-indigo-500">
                    </div>
                    <div class="sm:col-span-2">
                        <label for="customer_email" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">Email (tùy chọn)</label>
                        <input type="email" id="customer_email" name="customer_email" value="{{ old('customer_email', auth()->user()?->email) }}" placeholder="email@example.com" class="w-full rounded-xl border-slate-300 text-sm focus:ring-indigo-500 focus:border-indigo-500">
                    </div>
                </div>

                <div class="flex flex-col sm:flex-row gap-3 pt-2">
                    <button type="submit" name="proceed_checkout" value="0" class="flex-1 py-3 px-5 bg-slate-900 hover:bg-slate-800 text-white rounded-xl text-sm font-bold shadow-sm transition cursor-pointer">
                        Gửi hồ sơ trả góp
                    </button>
                    <button type="submit" name="proceed_checkout" value="1" x-show="productId" class="flex-1 py-3 px-5 bg-indigo-600 hover:bg-indigo-700 text-white rounded-xl text-sm font-bold shadow-md transition cursor-pointer">
                        Mua trả góp 0% ngay &rarr;
                    </button>
                </div>
            </form>
        </div>

        <!-- Right Summary (5 cols) -->
        <div class="lg:col-span-5 bg-white rounded-3xl border border-slate-200 shadow-sm p-6 sticky top-24 space-y-4">
            <h3 class="text-base font-bold text-slate-900 pb-3 border-b border-slate-100">Bảng tính Trả góp 0% dự kiến</h3>

            <div class="space-y-3 text-sm">
                <div class="flex justify-between text-slate-600">
                    <span>Giá trị đơn hàng:</span>
                    <span class="font-bold text-slate-900" x-text="formatMoney(activePrice)"></span>
                </div>
                <div class="flex justify-between text-slate-600">
                    <span>Trả trước (<span x-text="prepayPercent"></span>%):</span>
                    <span class="font-semibold text-slate-900" x-text="formatMoney(prepayAmount)"></span>
                </div>
                <div class="flex justify-between text-slate-600">
                    <span>Số tiền trả góp (0% lãi suất):</span>
                    <span class="font-semibold text-slate-900" x-text="formatMoney(loanAmount)"></span>
                </div>
                <div class="flex justify-between items-center bg-indigo-50 px-3.5 py-2.5 rounded-xl border border-indigo-200">
                    <span class="font-bold text-indigo-900">Góp mỗi tháng (<span x-text="termMonths"></span> tháng):</span>
                    <span class="text-lg font-black text-indigo-700" x-text="formatMoney(monthlyAmount) + '/tháng'"></span>
                </div>
                <div class="flex justify-between items-center bg-emerald-50 px-3.5 py-2.5 rounded-xl border border-emerald-200 text-emerald-800">
                    <span class="font-semibold text-xs">Hoàn tiền ngân hàng (<span x-text="bankName"></span>):</span>
                    <span class="font-extrabold" x-text="cashbackAmount > 0 ? ('+' + formatMoney(cashbackAmount)) : 'Chưa đủ hạn mức'"></span>
                </div>
                <div class="pt-3 border-t border-slate-200 flex justify-between items-baseline">
                    <span class="text-sm font-bold text-slate-900">Chi phí thực tế sau hoàn tiền:</span>
                    <span class="text-xl font-black text-[#d70018]" x-text="formatMoney(effectiveTotal)"></span>
                </div>
            </div>

            @if ($recentApplications->isNotEmpty())
                <div class="pt-4 border-t border-slate-100">
                    <h4 class="text-xs font-bold text-slate-800 uppercase tracking-wider mb-2">Hồ sơ trả góp gần đây</h4>
                    <div class="space-y-2 max-h-60 overflow-y-auto">
                        @foreach ($recentApplications as $app)
                            <div class="p-3 rounded-xl bg-slate-50 border border-slate-200 text-xs space-y-1">
                                <div class="flex justify-between">
                                    <span class="font-bold text-slate-900">#{{ $app->application_code }} &bull; {{ $app->bank_name }}</span>
                                    <span class="px-2 py-0.5 rounded-full bg-indigo-100 text-indigo-700 font-bold text-[10px]">{{ $app->status_label }}</span>
                                </div>
                                <div class="text-slate-600">{{ $app->product?->name ?? 'Đơn hàng tùy chỉnh' }} ({{ $app->term_months }} tháng)</div>
                                <div class="font-bold text-indigo-700">{{ number_format($app->monthly_amount, 0, ',', '.') }} ₫/tháng</div>
                            </div>
                        @endforeach
                    </div>
                </div>
            @endif
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
function installmentCalculator(config) {
    return {
        products: config.products,
        bankOffers: config.bankOffers,
        productId: config.initialProductId ? String(config.initialProductId) : '',
        customAmount: config.initialCustomAmount || 20000000,
        installmentType: 'credit_card',
        bankName: config.initialBank || 'VPBank',
        termMonths: config.initialTerm || 6,
        prepayPercent: config.initialPrepay ?? 20,

        get activePrice() {
            if (this.productId) {
                const found = this.products.find(p => String(p.id) === String(this.productId));
                if (found) return found.price;
            }
            return Math.max(0, Number(this.customAmount) || 0);
        },

        get prepayAmount() {
            return Math.round(this.activePrice * (this.prepayPercent / 100));
        },

        get loanAmount() {
            return Math.max(0, this.activePrice - this.prepayAmount);
        },

        get monthlyAmount() {
            return this.termMonths > 0 ? Math.ceil(this.loanAmount / this.termMonths) : this.loanAmount;
        },

        get cashbackAmount() {
            const offer = this.bankOffers.find(o => o.code === this.bankName);
            if (!offer || this.activePrice < offer.min_order) {
                return 0;
            }
            const raw = Math.round((this.activePrice * offer.cashback_rate) / 10000) * 10000;
            return Math.min(offer.max_cashback, raw);
        },

        get effectiveTotal() {
            return Math.max(0, this.activePrice - this.cashbackAmount);
        },

        setInstallmentType(type) {
            this.installmentType = type;
            if (type === 'finance_company') {
                this.bankName = 'Home Credit';
                if (this.prepayPercent === 0) this.prepayPercent = 20;
            } else if (this.bankName === 'Home Credit') {
                this.bankName = 'VPBank';
            }
        },

        formatMoney(val) {
            return new Intl.NumberFormat('vi-VN').format(val || 0) + ' ₫';
        }
    };
}
</script>
@endpush
