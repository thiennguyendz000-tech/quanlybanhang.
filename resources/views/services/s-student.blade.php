@extends('layouts.app')

@section('title', 'S-Student Deal - Học sinh Sinh viên giảm thêm 10%')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
    <!-- Hero Banner -->
    <div class="rounded-3xl bg-gradient-to-br from-amber-500 via-orange-500 to-orange-700 text-white p-6 sm:p-10 mb-8 shadow-lg relative overflow-hidden">
        <div class="max-w-3xl relative z-10">
            <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-white/20 border border-white/25 text-[11px] font-bold uppercase tracking-wider text-white mb-3">
                S-Student Deal
            </span>
            <h1 class="text-2xl sm:text-4xl font-extrabold text-white tracking-tight">Ưu đãi Học sinh - Sinh viên</h1>
            <p class="text-sm sm:text-base text-amber-50 mt-2 leading-relaxed">
                Đăng ký thẻ thành viên <strong class="text-white">S-Student</strong> để được <strong class="text-white underline">giảm thêm đến 10% giá niêm yết</strong> cho toàn bộ Laptop, Tablet, Điện thoại và Phụ kiện học tập.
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

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start mb-10">
        <!-- Left: Registration Form (7 cols) -->
        <div class="lg:col-span-7 bg-white rounded-3xl border border-slate-200 shadow-sm p-6 sm:p-8">
            <h2 class="text-xl font-bold text-slate-900 mb-1">Đăng ký & Kích hoạt S-Student</h2>
            <p class="text-xs text-slate-500 mb-6">Điền thông tin trường học và mã số sinh viên để nhận mã ưu đãi giảm 10% áp dụng ngay vào giỏ hàng.</p>

            <form action="{{ route('s-student.store') }}" method="POST" enctype="multipart/form-data" class="space-y-4">
                @csrf
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label for="full_name" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">Họ và tên HSSV <span class="text-red-500">*</span></label>
                        <input type="text" id="full_name" name="full_name" value="{{ old('full_name', auth()->user()?->name) }}" required placeholder="Nguyễn Văn A" class="w-full rounded-xl border-slate-300 text-sm focus:ring-orange-500 focus:border-orange-500">
                    </div>
                    <div>
                        <label for="phone" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">Số điện thoại <span class="text-red-500">*</span></label>
                        <input type="tel" id="phone" name="phone" value="{{ old('phone', auth()->user()?->phone) }}" required pattern="^(0|\+84)(3|5|7|8|9)[0-9]{8}$" placeholder="0912345678" class="w-full rounded-xl border-slate-300 text-sm focus:ring-orange-500 focus:border-orange-500">
                    </div>
                    <div>
                        <label for="email" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">Email (.edu.vn hoặc cá nhân) <span class="text-red-500">*</span></label>
                        <input type="email" id="email" name="email" value="{{ old('email', auth()->user()?->email) }}" required placeholder="sinhvien@university.edu.vn" class="w-full rounded-xl border-slate-300 text-sm focus:ring-orange-500 focus:border-orange-500">
                    </div>
                    <div>
                        <label for="graduation_year" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">Năm dự kiến tốt nghiệp <span class="text-red-500">*</span></label>
                        <select id="graduation_year" name="graduation_year" required class="w-full rounded-xl border-slate-300 text-sm focus:ring-orange-500 focus:border-orange-500">
                            @for ($y = (int) date('Y'); $y <= (int) date('Y') + 6; $y++)
                                <option value="{{ $y }}" {{ (int) old('graduation_year', (int) date('Y') + 2) === $y ? 'selected' : '' }}>Năm {{ $y }}</option>
                            @endfor
                        </select>
                    </div>
                    <div>
                        <label for="school_name" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">Tên Trường học / Đại học <span class="text-red-500">*</span></label>
                        <input type="text" id="school_name" name="school_name" value="{{ old('school_name') }}" required placeholder="VD: ĐH Bách Khoa TP.HCM" class="w-full rounded-xl border-slate-300 text-sm focus:ring-orange-500 focus:border-orange-500">
                    </div>
                    <div>
                        <label for="student_id_code" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">Mã số Học sinh / Sinh viên <span class="text-red-500">*</span></label>
                        <input type="text" id="student_id_code" name="student_id_code" value="{{ old('student_id_code') }}" required placeholder="VD: 2212345" class="w-full rounded-xl border-slate-300 text-sm focus:ring-orange-500 focus:border-orange-500">
                    </div>
                    <div class="sm:col-span-2">
                        <label for="student_card" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">Ảnh thẻ Học sinh / Sinh viên (tùy chọn)</label>
                        <input type="file" id="student_card" name="student_card" accept="image/*" class="w-full text-xs text-slate-500 file:mr-4 file:py-2 file:px-4 file:rounded-xl file:border-0 file:text-xs file:font-bold file:bg-orange-50 file:text-orange-700 hover:file:bg-orange-100">
                    </div>
                </div>

                <div class="flex flex-col sm:flex-row gap-3 pt-2">
                    <button type="submit" name="redirect_to_cart" value="0" class="flex-1 py-3 px-5 bg-orange-600 hover:bg-orange-700 text-white rounded-xl text-sm font-bold shadow-sm transition cursor-pointer">
                        Đăng ký S-Student ngay
                    </button>
                    <button type="submit" name="redirect_to_cart" value="1" class="flex-1 py-3 px-5 bg-slate-900 hover:bg-slate-800 text-white rounded-xl text-sm font-bold shadow-sm transition cursor-pointer">
                        Đăng ký & Giảm 10% trong Giỏ hàng &rarr;
                    </button>
                </div>
            </form>
        </div>

        <!-- Right: Active S-Student Card & Lookup (5 cols) -->
        <div class="lg:col-span-5 space-y-6">
            @if ($activeVerification)
                <div class="rounded-3xl bg-gradient-to-br from-slate-900 via-slate-800 to-orange-950 text-white p-6 shadow-md border border-slate-800">
                    <div class="flex items-center justify-between mb-4">
                        <span class="px-2.5 py-1 rounded-full bg-emerald-500/20 text-emerald-300 text-[11px] font-bold border border-emerald-400/30">
                            Đang kích hoạt (-{{ $activeVerification->discount_percent }}%)
                        </span>
                        <span class="text-xs font-mono text-amber-300">#{{ $activeVerification->verification_code }}</span>
                    </div>
                    <h3 class="text-xl font-extrabold text-white">{{ $activeVerification->full_name }}</h3>
                    <p class="text-xs text-slate-300 mt-1">{{ $activeVerification->school_name }} &bull; MSSV: <strong>{{ $activeVerification->student_id_code }}</strong></p>

                    <div class="mt-5 pt-4 border-t border-white/10 flex items-center justify-between gap-3">
                        <a href="{{ route('cart.index') }}" class="px-4 py-2 bg-orange-500 hover:bg-orange-600 text-white rounded-xl text-xs font-bold transition">
                            Vào giỏ hàng áp dụng ngay &rarr;
                        </a>
                        <form action="{{ route('s-student.remove-from-cart') }}" method="POST">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="text-xs text-slate-400 hover:text-white underline cursor-pointer">Tạm tắt</button>
                        </form>
                    </div>
                </div>
            @else
                <div class="bg-white rounded-3xl border border-slate-200 shadow-sm p-6 space-y-4">
                    <h3 class="text-base font-bold text-slate-900">Đã có mã S-Student?</h3>
                    <p class="text-xs text-slate-500">Nhập mã ưu đãi (VD: <code class="px-1.5 py-0.5 bg-slate-100 rounded">SV261129XXXX</code>) để kích hoạt lại giảm giá 10% cho giỏ hàng hiện tại.</p>
                    <form action="{{ route('s-student.apply') }}" method="POST" class="flex gap-2">
                        @csrf
                        <input type="text" name="verification_code" placeholder="Nhập mã S-Student..." required class="flex-1 rounded-xl border-slate-300 text-xs focus:ring-orange-500 focus:border-orange-500">
                        <button type="submit" class="px-4 py-2 bg-orange-600 hover:bg-orange-700 text-white rounded-xl text-xs font-bold transition cursor-pointer">Áp dụng</button>
                    </form>
                </div>
            @endif

            <div class="bg-white rounded-3xl border border-slate-200 shadow-sm p-6 space-y-3">
                <h3 class="text-sm font-bold text-slate-900 uppercase tracking-wider">Quyền lợi S-Student Deal</h3>
                <ul class="space-y-2 text-xs text-slate-600">
                    <li class="flex items-start gap-2">
                        <span class="w-4 h-4 rounded-full bg-orange-100 text-orange-700 flex items-center justify-center font-bold shrink-0">✓</span>
                        <span>Giảm thêm <strong>10% giá niêm yết</strong> trực tiếp vào tổng đơn hàng trong giỏ.</span>
                    </li>
                    <li class="flex items-start gap-2">
                        <span class="w-4 h-4 rounded-full bg-orange-100 text-orange-700 flex items-center justify-center font-bold shrink-0">✓</span>
                        <span>Cộng gộp được với ưu đãi <strong>Thu cũ Đổi mới</strong> và <strong>Trả góp 0%</strong>.</span>
                    </li>
                    <li class="flex items-start gap-2">
                        <span class="w-4 h-4 rounded-full bg-orange-100 text-orange-700 flex items-center justify-center font-bold shrink-0">✓</span>
                        <span>Áp dụng cho học sinh THPT, sinh viên Đại học / Cao đẳng toàn quốc.</span>
                    </li>
                </ul>
            </div>
        </div>
    </div>

    <!-- Product Catalog with S-Student Prices -->
    <div class="bg-white rounded-3xl border border-slate-200 shadow-sm p-6 sm:p-8">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2 mb-6">
            <div>
                <h2 class="text-xl font-bold text-slate-900">Bảng giá S-Student Deal (-10%)</h2>
                <p class="text-xs text-slate-500">Giá dự kiến sau khi áp dụng ưu đãi Học sinh - Sinh viên.</p>
            </div>
            <a href="{{ route('products.index') }}" class="text-xs font-bold text-orange-600 hover:underline">Xem toàn bộ sản phẩm &rarr;</a>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">
            @foreach ($featuredProducts as $prod)
                @php
                    $studentPrice = (int) round($prod->price * 0.9);
                @endphp
                <div class="rounded-2xl border border-slate-200 p-4 flex flex-col justify-between hover:shadow-md transition">
                    <div>
                        <a href="{{ route('products.show', $prod) }}" class="block aspect-[4/3] bg-slate-50 rounded-xl overflow-hidden mb-3">
                            <img src="{{ $prod->image_url }}" alt="{{ $prod->name }}" class="w-full h-full object-contain p-2">
                        </a>
                        <a href="{{ route('products.show', $prod) }}" class="text-sm font-bold text-slate-900 hover:text-orange-600 line-clamp-2">{{ $prod->name }}</a>
                        <div class="mt-2 flex items-baseline gap-2">
                            <span class="text-base font-black text-orange-600">{{ number_format($studentPrice, 0, ',', '.') }} ₫</span>
                            <span class="text-xs text-slate-400 line-through">{{ number_format($prod->price, 0, ',', '.') }} ₫</span>
                        </div>
                        <span class="inline-block mt-1 px-2 py-0.5 rounded bg-orange-50 text-orange-700 text-[10px] font-bold">Giá S-Student (-10%)</span>
                    </div>

                    <form action="{{ route('cart.add', $prod) }}" method="POST" class="mt-4">
                        @csrf
                        <input type="hidden" name="quantity" value="1">
                        <button type="submit" class="w-full py-2 bg-orange-600 hover:bg-orange-700 text-white rounded-xl text-xs font-bold transition cursor-pointer">
                            Thêm vào giỏ hàng
                        </button>
                    </form>
                </div>
            @endforeach
        </div>
    </div>
</div>
@endsection
