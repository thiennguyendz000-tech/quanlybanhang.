@extends('layouts.app')

@section('title', 'Thanh toán & Đặt hàng')

@section('content')
    <!-- Breadcrumb & Title -->
    <div class="mb-6">
        <p class="text-xs text-slate-500 mb-1">
            <a href="{{ route('products.index') }}" class="hover:text-indigo-600 transition">Trang chủ</a> / 
            <a href="{{ route('cart.index') }}" class="hover:text-indigo-600 transition">Giỏ hàng</a> / 
            <span class="text-slate-800 font-medium">Thanh toán</span>
        </p>
        <h1 class="text-2xl font-bold text-slate-900">Thanh toán & Đặt hàng</h1>
        <p class="text-sm text-slate-500 mt-1">Vui lòng điền thông tin người nhận và lựa chọn phương thức thanh toán phù hợp.</p>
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

    <form action="{{ route('checkout.store') }}" method="POST">
        @csrf
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8 items-start">
            <!-- Left: Checkout Information (2 cols) -->
            <div class="lg:col-span-2 space-y-6">
                <!-- 1. Thông tin giao hàng -->
                <div class="bg-white rounded-2xl border border-gray-200 shadow-sm p-6 sm:p-7">
                    <div class="flex items-center gap-3 pb-4 mb-5 border-b border-gray-100">
                        <span class="w-8 h-8 rounded-full bg-indigo-50 text-indigo-600 font-bold flex items-center justify-center text-sm">1</span>
                        <div>
                            <h2 class="text-lg font-bold text-gray-900">Thông tin nhận hàng</h2>
                            <p class="text-xs text-gray-500">Bắt buộc nhập đầy đủ số điện thoại và địa chỉ nhận hàng để hoàn tất đơn</p>
                        </div>
                    </div>

                    @auth
                        @if(empty(auth()->user()->phone) || empty(auth()->user()->address))
                            <div class="mb-5 p-3.5 rounded-xl bg-amber-50 border border-amber-200 text-amber-900 text-xs flex items-start gap-2.5">
                                <svg class="w-4 h-4 text-amber-600 shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                                </svg>
                                <div>
                                    <span class="font-bold">Lưu ý:</span> Bạn chưa lưu đầy đủ số điện thoại hoặc địa chỉ trong hồ sơ cá nhân. Khi đặt hàng thành công, hệ thống sẽ tự động đồng bộ và lưu thông tin này vào hồ sơ của bạn!
                                </div>
                            </div>
                        @endif
                    @endauth

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <!-- Họ tên -->
                        <div class="sm:col-span-1">
                            <label for="customer_name" class="block text-xs font-bold text-gray-700 uppercase tracking-wider mb-1.5">
                                Họ và tên người nhận <span class="text-red-500">*</span>
                            </label>
                            <input type="text" 
                                   id="customer_name" 
                                   name="customer_name" 
                                   value="{{ old('customer_name', auth()->user()?->name) }}" 
                                   placeholder="Ví dụ: Nguyễn Văn A"
                                   required 
                                   class="w-full px-4 py-2.5 rounded-xl border border-gray-300 text-sm text-gray-900 focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition shadow-xs @error('customer_name') border-red-500 @enderror">
                            @error('customer_name')
                                <p class="text-red-600 text-xs mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Số điện thoại -->
                        <div class="sm:col-span-1">
                            <label for="customer_phone" class="block text-xs font-bold text-gray-700 uppercase tracking-wider mb-1.5">
                                Số điện thoại liên hệ <span class="text-red-500">*</span>
                            </label>
                            <input type="tel" 
                                   id="customer_phone" 
                                   name="customer_phone" 
                                   value="{{ old('customer_phone', auth()->user()?->phone) }}" 
                                   placeholder="Ví dụ: 0912345678"
                                   required 
                                   pattern="^(0|\+84)(3|5|7|8|9)[0-9]{8}$"
                                   title="Vui lòng nhập số điện thoại di động Việt Nam gồm 10 chữ số (bắt đầu bằng 03, 05, 07, 08, 09 hoặc +84)"
                                   class="w-full px-4 py-2.5 rounded-xl border border-gray-300 text-sm text-gray-900 focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition shadow-xs @error('customer_phone') border-red-500 @enderror">
                            <p class="text-[11px] text-gray-500 mt-1">Bắt buộc: 10 chữ số (VD: 0987654321) để nhân viên giao hàng liên hệ.</p>
                            @error('customer_phone')
                                <p class="text-red-600 text-xs mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Email -->
                        <div class="sm:col-span-2">
                            <label for="customer_email" class="block text-xs font-bold text-gray-700 uppercase tracking-wider mb-1.5">
                                Địa chỉ Email <span class="text-xs font-normal text-gray-400 lowercase">(nhận thông báo đơn hàng)</span>
                            </label>
                            <input type="email" 
                                   id="customer_email" 
                                   name="customer_email" 
                                   value="{{ old('customer_email', auth()->user()?->email) }}" 
                                   placeholder="nguyenvana@example.com"
                                   class="w-full px-4 py-2.5 rounded-xl border border-gray-300 text-sm text-gray-900 focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition shadow-xs @error('customer_email') border-red-500 @enderror">
                            @error('customer_email')
                                <p class="text-red-600 text-xs mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Địa chỉ nhận hàng -->
                        <div class="sm:col-span-2">
                            <label for="shipping_address" class="block text-xs font-bold text-gray-700 uppercase tracking-wider mb-1.5">
                                Địa chỉ giao hàng chi tiết <span class="text-red-500">*</span>
                            </label>
                            <textarea id="shipping_address" 
                                      name="shipping_address" 
                                      rows="2" 
                                      minlength="10" 
                                      maxlength="500" 
                                      placeholder="Số nhà, tên đường, phường/xã, quận/huyện, tỉnh/thành phố..."
                                      required 
                                      class="w-full px-4 py-2.5 rounded-xl border border-gray-300 text-sm text-gray-900 focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition shadow-xs @error('shipping_address') border-red-500 @enderror">{{ old('shipping_address', auth()->user()?->address) }}</textarea>
                            <p class="text-[11px] text-gray-500 mt-1">Bắt buộc: Nhập đầy đủ số nhà, tên đường, phường/xã để shipper giao tận tay (tối thiểu 10 ký tự).</p>
                            @error('shipping_address')
                                <p class="text-red-600 text-xs mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Ghi chú đơn hàng -->
                        <div class="sm:col-span-2">
                            <label for="note" class="block text-xs font-bold text-gray-700 uppercase tracking-wider mb-1.5">
                                Ghi chú đơn hàng <span class="text-xs font-normal text-gray-400 lowercase">(tùy chọn)</span>
                            </label>
                            <textarea id="note" 
                                      name="note" 
                                      rows="2" 
                                      placeholder="Giao giờ hành chính, gọi trước khi giao, v.v..." 
                                      class="w-full px-4 py-2.5 rounded-xl border border-gray-300 text-sm text-gray-900 focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition shadow-xs">{{ old('note') }}</textarea>
                        </div>
                    </div>
                </div>

                <!-- 2. Phương thức thanh toán -->
                <div class="bg-white rounded-2xl border border-gray-200 shadow-sm p-6 sm:p-7">
                    <div class="flex items-center gap-3 pb-4 mb-5 border-b border-gray-100">
                        <span class="w-8 h-8 rounded-full bg-indigo-50 text-indigo-600 font-bold flex items-center justify-center text-sm">2</span>
                        <div>
                            <h2 class="text-lg font-bold text-gray-900">Phương thức thanh toán</h2>
                            <p class="text-xs text-gray-500">Chọn hình thức thanh toán thuận tiện nhất cho bạn</p>
                        </div>
                    </div>

                    <div class="space-y-3">
                        <!-- COD -->
                        <label class="relative flex items-center justify-between p-4 rounded-xl border border-gray-200 cursor-pointer hover:border-indigo-300 hover:bg-indigo-50/30 transition has-[:checked]:border-indigo-600 has-[:checked]:bg-indigo-50/50 has-[:checked]:ring-1 has-[:checked]:ring-indigo-600">
                            <div class="flex items-center gap-3.5">
                                <input type="radio" 
                                       name="payment_method" 
                                       value="cod" 
                                       class="w-4 h-4 text-indigo-600 focus:ring-indigo-500 border-gray-300"
                                       {{ old('payment_method', 'cod') === 'cod' ? 'checked' : '' }}>
                                <div>
                                    <div class="text-sm font-bold text-gray-900">Thanh toán khi nhận hàng (COD)</div>
                                    <div class="text-xs text-gray-500">Khách hàng kiểm tra hàng trước và thanh toán tiền mặt cho nhân viên giao hàng.</div>
                                </div>
                            </div>
                            <span class="text-xs font-semibold px-2.5 py-1 bg-green-50 text-green-700 rounded-full border border-green-200 shrink-0">Phổ biến</span>
                        </label>

                        <!-- Banking -->
                        <label class="relative flex items-center justify-between p-4 rounded-xl border border-gray-200 cursor-pointer hover:border-indigo-300 hover:bg-indigo-50/30 transition has-[:checked]:border-indigo-600 has-[:checked]:bg-indigo-50/50 has-[:checked]:ring-1 has-[:checked]:ring-indigo-600">
                            <div class="flex items-center gap-3.5">
                                <input type="radio" 
                                       name="payment_method" 
                                       value="banking" 
                                       class="w-4 h-4 text-indigo-600 focus:ring-indigo-500 border-gray-300"
                                       {{ old('payment_method') === 'banking' ? 'checked' : '' }}>
                                <div>
                                    <div class="text-sm font-bold text-gray-900">Chuyển khoản ngân hàng (QR Code / Internet Banking)</div>
                                    <div class="text-xs text-gray-500">Quét mã QR VietQR chuyển khoản nhanh 24/7 không cần nhập thông tin tài khoản.</div>
                                </div>
                            </div>
                            <span class="text-xs font-semibold px-2.5 py-1 bg-blue-50 text-blue-700 rounded-full border border-blue-200 shrink-0">Khuyên dùng</span>
                        </label>

                        <!-- MoMo -->
                        <label class="relative flex items-center justify-between p-4 rounded-xl border border-gray-200 cursor-pointer hover:border-indigo-300 hover:bg-indigo-50/30 transition has-[:checked]:border-indigo-600 has-[:checked]:bg-indigo-50/50 has-[:checked]:ring-1 has-[:checked]:ring-indigo-600">
                            <div class="flex items-center gap-3.5">
                                <input type="radio" 
                                       name="payment_method" 
                                       value="momo" 
                                       class="w-4 h-4 text-indigo-600 focus:ring-indigo-500 border-gray-300"
                                       {{ old('payment_method') === 'momo' ? 'checked' : '' }}>
                                <div>
                                    <div class="text-sm font-bold text-gray-900">Ví MoMo (Quét mã thanh toán tức thì)</div>
                                    <div class="text-xs text-gray-500">Thanh toán tiện lợi qua ứng dụng Ví điện tử MoMo trên điện thoại.</div>
                                </div>
                            </div>
                            <span class="text-xs font-semibold px-2.5 py-1 bg-pink-50 text-pink-700 rounded-full border border-pink-200 shrink-0">Ví điện tử</span>
                        </label>

                        <!-- VNPAY -->
                        <label class="relative flex items-center justify-between p-4 rounded-xl border border-gray-200 cursor-pointer hover:border-indigo-300 hover:bg-indigo-50/30 transition has-[:checked]:border-indigo-600 has-[:checked]:bg-indigo-50/50 has-[:checked]:ring-1 has-[:checked]:ring-indigo-600">
                            <div class="flex items-center gap-3.5">
                                <input type="radio" 
                                       name="payment_method" 
                                       value="vnpay" 
                                       class="w-4 h-4 text-indigo-600 focus:ring-indigo-500 border-gray-300"
                                       {{ old('payment_method') === 'vnpay' ? 'checked' : '' }}>
                                <div>
                                    <div class="text-sm font-bold text-gray-900">VNPAY (Thẻ ATM nội địa / Visa / Master / JCB)</div>
                                    <div class="text-xs text-gray-500">Cổng thanh toán điện tử quốc gia hỗ trợ mọi ngân hàng Việt Nam.</div>
                                </div>
                            </div>
                            <span class="text-xs font-semibold px-2.5 py-1 bg-amber-50 text-amber-700 rounded-full border border-amber-200 shrink-0">Thẻ ATM / Visa</span>
                        </label>

                        <!-- Trả góp 0% Ngân hàng -->
                        <div class="rounded-xl border border-gray-200 p-4 hover:border-indigo-300 transition" x-data="{ selectedInstallment: {{ (old('payment_method') === 'installment' || !empty($activeInstallmentPlan)) ? 'true' : 'false' }} }">
                            <label class="flex items-center justify-between cursor-pointer">
                                <div class="flex items-center gap-3.5">
                                    <input type="radio"
                                           name="payment_method"
                                           value="installment"
                                           @change="selectedInstallment = true"
                                           class="w-4 h-4 text-indigo-600 focus:ring-indigo-500 border-gray-300"
                                           {{ (old('payment_method') === 'installment' || !empty($activeInstallmentPlan)) ? 'checked' : '' }}>
                                    <div>
                                        <div class="text-sm font-bold text-gray-900">Trả góp 0% Lãi suất (Thẻ tín dụng / Ngân hàng đối tác)</div>
                                        <div class="text-xs text-gray-500">Kỳ hạn 3 - 12 tháng, hoàn tiền ngân hàng đến 2.000.000đ.</div>
                                    </div>
                                </div>
                                <span class="text-xs font-semibold px-2.5 py-1 bg-indigo-50 text-indigo-700 rounded-full border border-indigo-200 shrink-0">0% Lãi suất</span>
                            </label>
                            <div class="mt-3 pt-3 border-t border-gray-100 grid grid-cols-1 sm:grid-cols-2 gap-3 text-xs">
                                <div>
                                    <label for="installment_bank" class="block font-semibold text-gray-700 mb-1">Ngân hàng đối tác</label>
                                    <select name="installment_bank" id="installment_bank" class="w-full rounded-lg border-gray-300 text-xs focus:ring-indigo-500 focus:border-indigo-500">
                                        @foreach (($bankOffers ?? []) as $offer)
                                            <option value="{{ $offer['code'] }}" {{ old('installment_bank', $activeInstallmentPlan['bank_name'] ?? 'VPBank') === $offer['code'] ? 'selected' : '' }}>
                                                {{ $offer['code'] }} ({{ $offer['badge'] }})
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                                <div>
                                    <label for="installment_term" class="block font-semibold text-gray-700 mb-1">Kỳ hạn trả góp</label>
                                    <select name="installment_term" id="installment_term" class="w-full rounded-lg border-gray-300 text-xs focus:ring-indigo-500 focus:border-indigo-500">
                                        @foreach ([3, 6, 9, 12] as $months)
                                            <option value="{{ $months }}" {{ (int) old('installment_term', $activeInstallmentPlan['term_months'] ?? 6) === $months ? 'selected' : '' }}>
                                                {{ $months }} tháng (0% lãi suất)
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                        </div>
                    </div>

                    @error('payment_method')
                        <p class="text-red-600 text-xs mt-2">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <!-- Right: Order Summary Sidebar (1 col) -->
            <div class="lg:col-span-1">
                <div class="bg-white rounded-2xl border border-gray-200 shadow-sm p-6 space-y-5 sticky top-8">
                    <div class="flex items-center justify-between pb-3 border-b border-gray-100">
                        <h2 class="text-lg font-bold text-gray-900">Đơn hàng của bạn</h2>
                        <a href="{{ route('cart.index') }}" class="text-xs font-semibold text-indigo-600 hover:text-indigo-800 transition">
                            Sửa giỏ hàng
                        </a>
                    </div>

                    <!-- Danh sách sản phẩm rút gọn -->
                    <div class="divide-y divide-gray-100 max-h-72 overflow-y-auto pr-1">
                        @foreach ($cart as $item)
                            <div class="py-3 flex items-center gap-3">
                                @php
                                    $itemImgUrl = !empty($item['image']) ? (str_starts_with($item['image'], 'http') ? $item['image'] : asset('storage/' . $item['image'])) : null;
                                @endphp
                                @if ($itemImgUrl)
                                    <img src="{{ $itemImgUrl }}" alt="{{ $item['name'] }}" class="w-12 h-12 object-cover rounded-lg border border-gray-200 shrink-0" onerror="this.onerror=null; this.src='https://placehold.co/100x100?text=SP';">
                                @else
                                    <div class="w-12 h-12 rounded-lg bg-gray-100 border border-gray-200 flex items-center justify-center text-xs text-gray-400 shrink-0">
                                        SP
                                    </div>
                                @endif
                                <div class="flex-1 min-w-0">
                                    <h4 class="text-xs font-bold text-gray-900 truncate" title="{{ $item['name'] }}">{{ $item['name'] }}</h4>
                                    <p class="text-xs text-gray-500 mt-0.5">SL: <span class="font-bold text-gray-800">{{ $item['quantity'] }}</span> &times; {{ number_format($item['price'], 0, ',', '.') }} ₫</p>
                                </div>
                                <div class="text-xs font-bold text-gray-900 shrink-0">
                                    {{ number_format($item['price'] * $item['quantity'], 0, ',', '.') }} ₫
                                </div>
                            </div>
                        @endforeach
                    </div>

                    <!-- Chi tiết số tiền -->
                    <div class="space-y-3 pt-3 border-t border-gray-100 text-sm">
                        <div class="flex justify-between text-gray-600">
                            <span>Tạm tính ({{ $totalQuantity }} sản phẩm):</span>
                            <span class="font-semibold text-gray-900">{{ number_format($subtotal, 0, ',', '.') }} ₫</span>
                        </div>
                        <div class="flex justify-between text-gray-600">
                            <span>Phí vận chuyển:</span>
                            <span class="text-green-600 font-semibold">Miễn phí toàn quốc</span>
                        </div>
                        @if (!empty($activeStudent) && ($studentDiscount ?? 0) > 0)
                            <div class="flex justify-between text-orange-700">
                                <span>Giảm giá S-Student (-{{ $activeStudent->discount_percent }}%):</span>
                                <span class="font-bold">-{{ number_format($studentDiscount, 0, ',', '.') }} ₫</span>
                            </div>
                        @endif
                        @if (!empty($activeTradeIn) && ($tradeInCredit ?? 0) > 0)
                            <div class="flex justify-between text-rose-700">
                                <span>Thu cũ Đổi mới (#{{ $activeTradeIn->request_code }}):</span>
                                <span class="font-bold">-{{ number_format($tradeInCredit, 0, ',', '.') }} ₫</span>
                            </div>
                        @endif
                    </div>

                    <div class="pt-4 border-t border-gray-200 flex justify-between items-baseline">
                        <span class="text-base font-bold text-gray-900">Tổng thanh toán:</span>
                        <span class="text-2xl font-extrabold text-indigo-600">{{ number_format($finalTotal ?? $subtotal, 0, ',', '.') }} ₫</span>
                    </div>

                    <!-- Nút xác nhận đặt hàng -->
                    <button type="submit" 
                            class="w-full py-4 bg-indigo-600 hover:bg-indigo-700 text-white font-bold text-base rounded-xl shadow-md hover:shadow-lg transition flex items-center justify-center gap-2 cursor-pointer">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                        </svg>
                        <span>Xác nhận đặt hàng</span>
                    </button>

                    <p class="text-center text-xs text-gray-400">
                        Bằng việc bấm xác nhận, bạn đồng ý với các điều khoản mua bán của chúng tôi.
                    </p>

                    <!-- Trust badges -->
                    <div class="pt-4 border-t border-gray-100 grid grid-cols-2 gap-3 text-xs text-gray-500 text-center">
                        <div class="flex items-center justify-center gap-1.5">
                            <svg class="w-4 h-4 text-green-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/>
                            </svg>
                            <span>Bảo mật 100%</span>
                        </div>
                        <div class="flex items-center justify-center gap-1.5">
                            <svg class="w-4 h-4 text-indigo-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                            <span>Giao hàng 24-48h</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </form>
</div>
@endsection
