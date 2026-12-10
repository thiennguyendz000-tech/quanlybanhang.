@extends('layouts.app')

@section('title', 'Thu cũ Đổi mới - Trợ giá đến 5.000.000đ')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
    <!-- Hero Banner -->
    <div class="rounded-3xl bg-gradient-to-br from-rose-600 via-[#d70018] to-red-900 text-white p-6 sm:p-10 mb-8 shadow-lg relative overflow-hidden">
        <div class="max-w-3xl relative z-10">
            <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-white/15 border border-white/25 text-[11px] font-bold uppercase tracking-wider text-amber-200 mb-3">
                Dịch vụ số 1 tại LYThin Store
            </span>
            <h1 class="text-2xl sm:text-4xl font-extrabold text-white tracking-tight">Thu cũ Đổi mới — Lên đời siêu phẩm</h1>
            <p class="text-sm sm:text-base text-rose-100 mt-2 leading-relaxed">
                Định giá minh bạch chỉ trong 30 giây. <strong class="text-amber-300">Trợ giá lên đến 5.000.000đ</strong> khi nâng cấp lên thiết bị mới tại cửa hàng và áp dụng trực tiếp vào đơn hàng.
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

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start"
         x-data="tradeInEstimator({
             presets: @js($presets),
             products: @js($products->map(fn ($p) => ['id' => $p->id, 'name' => $p->name, 'price' => (int) $p->price])),
             initialTargetId: @js(old('target_product_id', $selectedTargetProductId)),
             estimateUrl: '{{ route('trade-in.estimate') }}',
             csrfToken: '{{ csrf_token() }}'
         })">
        <!-- Left Form: Công cụ định giá & Gửi yêu cầu (7 cols) -->
        <div class="lg:col-span-7 bg-white rounded-3xl border border-slate-200 shadow-sm p-6 sm:p-8">
            <h2 class="text-xl font-bold text-slate-900 mb-1">Công cụ định giá thiết bị cũ</h2>
            <p class="text-xs text-slate-500 mb-6">Chọn thông tin thiết bị hiện tại của bạn để nhận báo giá thu mua và mức trợ giá ngay lập tức.</p>

            <form action="{{ route('trade-in.store') }}" method="POST" class="space-y-5">
                @csrf

                <!-- 1. Nhóm thiết bị -->
                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-2">1. Loại thiết bị cũ</label>
                    <div class="grid grid-cols-2 sm:grid-cols-4 gap-2.5">
                        <template x-for="cat in categories" :key="cat.key">
                            <button type="button"
                                    @click="selectCategory(cat.key)"
                                    :class="deviceCategory === cat.key ? 'bg-red-50 border-[#d70018] text-[#d70018] ring-1 ring-[#d70018]' : 'bg-slate-50 border-slate-200 text-slate-700 hover:bg-slate-100'"
                                    class="px-3 py-2.5 rounded-xl border text-xs font-bold transition cursor-pointer text-center"
                                    x-text="cat.label">
                            </button>
                        </template>
                    </div>
                    <input type="hidden" name="device_category" x-model="deviceCategory">
                </div>

                <!-- 2. Dòng máy & Dung lượng -->
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label for="device_preset" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">Dòng máy gợi ý</label>
                        <select id="device_preset" x-model="selectedPresetName" @change="onPresetChange()" class="w-full rounded-xl border-slate-300 text-sm focus:ring-[#d70018] focus:border-[#d70018]">
                            <template x-for="item in currentPresets" :key="item.name">
                                <option :value="item.name" x-text="item.name"></option>
                            </template>
                            <option value="__custom__">Thiết bị khác (tự nhập tên)...</option>
                        </select>
                    </div>

                    <div>
                        <label for="device_name" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">Tên thiết bị chính xác <span class="text-red-500">*</span></label>
                        <input type="text" id="device_name" name="device_name" x-model="deviceName" @input.debounce.350ms="fetchEstimate()" required placeholder="VD: iPhone 14 Pro Max" class="w-full rounded-xl border-slate-300 text-sm focus:ring-[#d70018] focus:border-[#d70018]">
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label for="storage" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">Dung lượng / Phiên bản</label>
                        <input type="text" id="storage" name="storage" x-model="storage" @input.debounce.350ms="fetchEstimate()" list="storage-options" placeholder="VD: 256GB hoặc 16GB/512GB" class="w-full rounded-xl border-slate-300 text-sm focus:ring-[#d70018] focus:border-[#d70018]">
                        <datalist id="storage-options">
                            <template x-for="st in currentStorages" :key="st">
                                <option :value="st"></option>
                            </template>
                        </datalist>
                    </div>

                    <div>
                        <label for="battery_health" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">Tình trạng Pin (%)</label>
                        <input type="number" id="battery_health" name="battery_health" x-model="batteryHealth" @input.debounce.350ms="fetchEstimate()" min="1" max="100" placeholder="VD: 90" class="w-full rounded-xl border-slate-300 text-sm focus:ring-[#d70018] focus:border-[#d70018]">
                    </div>
                </div>

                <!-- 3. Ngoại hình & Tình trạng -->
                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-2">2. Tình trạng ngoại hình & chức năng</label>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-2.5">
                        <template x-for="grade in grades" :key="grade.value">
                            <label :class="conditionGrade === grade.value ? 'border-[#d70018] bg-red-50/70 ring-1 ring-[#d70018]' : 'border-slate-200 hover:bg-slate-50'"
                                   class="p-3 rounded-xl border cursor-pointer transition flex items-start gap-2.5">
                                <input type="radio" name="condition_grade" :value="grade.value" x-model="conditionGrade" @change="fetchEstimate()" class="mt-0.5 text-[#d70018] focus:ring-[#d70018]">
                                <div>
                                    <div class="text-xs font-bold text-slate-900" x-text="grade.title"></div>
                                    <div class="text-[11px] text-slate-500" x-text="grade.desc"></div>
                                </div>
                            </label>
                        </template>
                    </div>
                </div>

                <!-- 4. Sản phẩm muốn lên đời -->
                <div>
                    <label for="target_product_id" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">3. Sản phẩm mới muốn lên đời (tùy chọn)</label>
                    <select id="target_product_id" name="target_product_id" x-model="targetProductId" @change="fetchEstimate()" class="w-full rounded-xl border-slate-300 text-sm focus:ring-[#d70018] focus:border-[#d70018]">
                        <option value="">-- Chỉ định giá thiết bị cũ (chưa chọn máy mới) --</option>
                        @foreach ($products as $prod)
                            <option value="{{ $prod->id }}">{{ $prod->name }} — {{ number_format($prod->price, 0, ',', '.') }} ₫</option>
                        @endforeach
                    </select>
                </div>

                <!-- 5. Thông tin khách hàng -->
                <div class="pt-4 border-t border-slate-100 grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label for="customer_name" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">Họ và tên <span class="text-red-500">*</span></label>
                        <input type="text" id="customer_name" name="customer_name" value="{{ old('customer_name', auth()->user()?->name) }}" required placeholder="Nguyễn Văn A" class="w-full rounded-xl border-slate-300 text-sm focus:ring-[#d70018] focus:border-[#d70018]">
                    </div>
                    <div>
                        <label for="customer_phone" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">Số điện thoại <span class="text-red-500">*</span></label>
                        <input type="tel" id="customer_phone" name="customer_phone" value="{{ old('customer_phone', auth()->user()?->phone) }}" required pattern="^(0|\+84)(3|5|7|8|9)[0-9]{8}$" placeholder="0912345678" class="w-full rounded-xl border-slate-300 text-sm focus:ring-[#d70018] focus:border-[#d70018]">
                    </div>
                    <div class="sm:col-span-2">
                        <label for="note" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">Ghi chú thêm về máy</label>
                        <textarea id="note" name="note" rows="2" placeholder="Còn hộp, cáp sạc zin, bảo hành hãng..." class="w-full rounded-xl border-slate-300 text-sm focus:ring-[#d70018] focus:border-[#d70018]">{{ old('note') }}</textarea>
                    </div>
                </div>

                <div class="flex flex-col sm:flex-row gap-3 pt-2">
                    <button type="submit" name="apply_to_cart" value="0" class="flex-1 py-3 px-5 bg-slate-900 hover:bg-slate-800 text-white rounded-xl text-sm font-bold shadow-sm transition cursor-pointer">
                        Lưu phiếu định giá
                    </button>
                    <button type="submit" name="apply_to_cart" value="1" class="flex-1 py-3 px-5 bg-[#d70018] hover:bg-red-700 text-white rounded-xl text-sm font-bold shadow-md transition cursor-pointer">
                        Định giá & Áp dụng vào Giỏ hàng &rarr;
                    </button>
                </div>
            </form>
        </div>

        <!-- Right Sidebar: Kết quả định giá trực tiếp & Tra cứu (5 cols) -->
        <div class="lg:col-span-5 space-y-6">
            <!-- Live Valuation Box -->
            <div class="bg-white rounded-3xl border border-slate-200 shadow-sm p-6 sticky top-24">
                <div class="flex items-center justify-between pb-3 mb-4 border-b border-slate-100">
                    <h3 class="text-base font-bold text-slate-900">Bảng ước tính giá trị thu cũ</h3>
                    <span x-show="loading" class="text-xs text-[#d70018] font-semibold">Đang tính...</span>
                </div>

                <div class="space-y-3 text-sm">
                    <div class="flex justify-between text-slate-600">
                        <span>Thiết bị:</span>
                        <span class="font-bold text-slate-900 text-right" x-text="deviceName || 'Chưa nhập'"></span>
                    </div>
                    <div class="flex justify-between text-slate-600">
                        <span>Giá thu mua dự kiến:</span>
                        <span class="font-bold text-slate-900" x-text="formatMoney(estimatedValue)"></span>
                    </div>
                    <div class="flex justify-between text-emerald-700 bg-emerald-50 px-3 py-2 rounded-xl border border-emerald-200">
                        <span class="font-semibold">Trợ giá lên đời (tối đa 5M):</span>
                        <span class="font-extrabold" x-text="'+' + formatMoney(subsidyAmount)"></span>
                    </div>
                    <div class="pt-3 border-t border-slate-200 flex justify-between items-baseline">
                        <span class="text-sm font-bold text-slate-900">Tổng giá trị thu đổi:</span>
                        <span class="text-2xl font-black text-[#d70018]" x-text="formatMoney(totalCredit)"></span>
                    </div>

                    <template x-if="targetProductPrice > 0">
                        <div class="mt-3 p-4 rounded-2xl bg-indigo-50/70 border border-indigo-200 space-y-2">
                            <div class="flex justify-between text-xs text-slate-600">
                                <span>Giá máy mới niêm yết:</span>
                                <span class="font-bold text-slate-900" x-text="formatMoney(targetProductPrice)"></span>
                            </div>
                            <div class="flex justify-between items-baseline text-sm pt-1 border-t border-indigo-200/70">
                                <span class="font-bold text-indigo-900">Số tiền cần bù thêm:</span>
                                <span class="text-xl font-black text-indigo-600" x-text="formatMoney(amountToPay)"></span>
                            </div>
                        </div>
                    </template>
                </div>

                <!-- Lookup Box -->
                <div class="mt-6 pt-5 border-t border-slate-100">
                    <h4 class="text-xs font-bold text-slate-800 uppercase tracking-wider mb-2">Tra cứu phiếu thu cũ</h4>
                    <form action="{{ route('trade-in.index') }}" method="GET" class="flex gap-2">
                        <input type="text" name="lookup" value="{{ request('lookup') }}" placeholder="Nhập mã phiếu (TC...) hoặc SĐT..." class="flex-1 rounded-xl border-slate-300 text-xs focus:ring-indigo-500 focus:border-indigo-500">
                        <button type="submit" class="px-3.5 py-2 bg-indigo-600 hover:bg-indigo-700 text-white rounded-xl text-xs font-bold transition cursor-pointer">Tra cứu</button>
                    </form>

                    @if ($lookupResult)
                        <div class="mt-3 p-3.5 rounded-xl bg-slate-50 border border-slate-200 text-xs space-y-1.5">
                            <div class="flex justify-between">
                                <span class="font-bold text-slate-900">#{{ $lookupResult->request_code }}</span>
                                <span class="px-2 py-0.5 rounded-full bg-indigo-100 text-indigo-700 font-bold text-[10px]">{{ $lookupResult->status_label }}</span>
                            </div>
                            <div class="text-slate-600">Máy: <strong>{{ $lookupResult->device_name }}</strong></div>
                            <div class="text-rose-700 font-bold">Tổng ưu đãi: {{ number_format($lookupResult->total_trade_in_credit, 0, ',', '.') }} ₫</div>
                        </div>
                    @elseif (request()->filled('lookup'))
                        <p class="mt-2 text-xs text-rose-600">Không tìm thấy phiếu thu cũ khớp với "{{ request('lookup') }}".</p>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <!-- Recent Trade-in Requests -->
    @if ($recentRequests->isNotEmpty())
        <div class="mt-10 bg-white rounded-3xl border border-slate-200 shadow-sm overflow-hidden">
            <div class="px-6 py-4 bg-slate-50 border-b border-slate-200 flex items-center justify-between">
                <h3 class="text-sm font-bold text-slate-900 uppercase tracking-wider">Phiếu thu cũ đổi mới gần đây của bạn</h3>
                <span class="text-xs text-slate-500">{{ $recentRequests->count() }} phiếu</span>
            </div>
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-slate-100 text-sm">
                    <thead class="bg-slate-50/50 text-xs font-semibold text-slate-500 uppercase">
                        <tr>
                            <th class="px-5 py-3 text-left">Mã phiếu</th>
                            <th class="px-5 py-3 text-left">Thiết bị cũ</th>
                            <th class="px-5 py-3 text-left">Lên đời sản phẩm</th>
                            <th class="px-5 py-3 text-right">Tổng ưu đãi</th>
                            <th class="px-5 py-3 text-center">Trạng thái</th>
                            <th class="px-5 py-3 text-right">Thao tác</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @foreach ($recentRequests as $item)
                            <tr class="hover:bg-slate-50/70">
                                <td class="px-5 py-3 font-bold text-slate-900">#{{ $item->request_code }}</td>
                                <td class="px-5 py-3">
                                    <div class="font-semibold text-slate-800">{{ $item->device_name }} {{ $item->storage }}</div>
                                    <div class="text-xs text-slate-500">{{ $item->condition_label }}</div>
                                </td>
                                <td class="px-5 py-3 text-xs text-slate-600">
                                    {{ $item->targetProduct?->name ?? 'Chưa chọn máy mới' }}
                                </td>
                                <td class="px-5 py-3 text-right font-bold text-[#d70018]">
                                    {{ number_format($item->total_trade_in_credit, 0, ',', '.') }} ₫
                                </td>
                                <td class="px-5 py-3 text-center">
                                    <span class="px-2.5 py-1 rounded-full text-xs font-bold bg-indigo-50 text-indigo-700">{{ $item->status_label }}</span>
                                </td>
                                <td class="px-5 py-3 text-right">
                                    @if ($item->status !== 'cancelled' && $item->status !== 'completed')
                                        <form action="{{ route('trade-in.apply', $item) }}" method="POST" class="inline">
                                            @csrf
                                            <button type="submit" class="px-3 py-1.5 bg-[#d70018] hover:bg-red-700 text-white rounded-lg text-xs font-bold transition cursor-pointer">
                                                Áp dụng vào giỏ
                                            </button>
                                        </form>
                                    @else
                                        <span class="text-xs text-slate-400">Đã xử lý</span>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    @endif
</div>
@endsection

@push('scripts')
<script>
function tradeInEstimator(config) {
    return {
        presets: config.presets,
        products: config.products,
        estimateUrl: config.estimateUrl,
        csrfToken: config.csrfToken,
        categories: [
            { key: 'phone', label: 'Điện thoại' },
            { key: 'laptop', label: 'Laptop' },
            { key: 'tablet', label: 'Tablet' },
            { key: 'watch', label: 'Đồng hồ' }
        ],
        grades: [
            { value: 'grade_1', title: 'Loại 1 - Đẹp như mới', desc: 'Không cấn móp, hoạt động hoàn hảo' },
            { value: 'grade_2', title: 'Loại 2 - Trầy xước nhẹ', desc: 'Xước dăm nhẹ, chức năng bình thường' },
            { value: 'grade_3', title: 'Loại 3 - Cấn móp nhẹ', desc: 'Có vết cấn hoặc pin dưới 80%' },
            { value: 'grade_4', title: 'Loại 4 - Lỗi màn / Hỏng nhẹ', desc: 'Ám màn hoặc cần thay linh kiện nhỏ' }
        ],
        deviceCategory: 'phone',
        selectedPresetName: '',
        deviceName: '',
        storage: '',
        batteryHealth: 92,
        conditionGrade: 'grade_1',
        targetProductId: config.initialTargetId ? String(config.initialTargetId) : '',
        estimatedValue: 0,
        subsidyAmount: 0,
        totalCredit: 0,
        targetProductPrice: 0,
        amountToPay: 0,
        loading: false,

        get currentPresets() {
            return this.presets[this.deviceCategory] || [];
        },

        get currentStorages() {
            const match = this.currentPresets.find(p => p.name === this.selectedPresetName);
            return match ? match.storages : ['128GB', '256GB', '512GB'];
        },

        init() {
            this.selectCategory('phone');
        },

        selectCategory(cat) {
            this.deviceCategory = cat;
            const list = this.currentPresets;
            if (list.length > 0) {
                this.selectedPresetName = list[0].name;
                this.deviceName = list[0].name;
                this.storage = list[0].storages[0] || '';
            }
            this.fetchEstimate();
        },

        onPresetChange() {
            if (this.selectedPresetName === '__custom__') {
                this.deviceName = '';
                return;
            }
            this.deviceName = this.selectedPresetName;
            const match = this.currentPresets.find(p => p.name === this.selectedPresetName);
            if (match && match.storages.length > 0) {
                this.storage = match.storages[0];
            }
            this.fetchEstimate();
        },

        async fetchEstimate() {
            if (!this.deviceName.trim()) {
                return;
            }
            this.loading = true;
            try {
                const res = await fetch(this.estimateUrl, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': this.csrfToken
                    },
                    body: JSON.stringify({
                        device_category: this.deviceCategory,
                        device_name: this.deviceName,
                        storage: this.storage,
                        condition_grade: this.conditionGrade,
                        battery_health: this.batteryHealth ? parseInt(this.batteryHealth, 10) : null,
                        target_product_id: this.targetProductId ? parseInt(this.targetProductId, 10) : null
                    })
                });
                if (res.ok) {
                    const payload = await res.json();
                    if (payload.success && payload.data) {
                        this.estimatedValue = payload.data.estimated_value;
                        this.subsidyAmount = payload.data.subsidy_amount;
                        this.totalCredit = payload.data.total_credit;
                        this.targetProductPrice = payload.data.target_product_price || 0;
                        this.amountToPay = payload.data.amount_to_pay || 0;
                    }
                }
            } finally {
                this.loading = false;
            }
        },

        formatMoney(val) {
            return new Intl.NumberFormat('vi-VN').format(val || 0) + ' ₫';
        }
    };
}
</script>
@endpush
