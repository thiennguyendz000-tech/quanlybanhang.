@extends('layouts.app')

@section('title', 'So sánh sản phẩm - LYThin Store')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-4">
    <!-- Header & Breadcrumb -->
    <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4 mb-6">
        <div>
            <p class="text-xs text-slate-500 mb-1">
                <a href="{{ route('products.index') }}" class="hover:text-indigo-600 transition">Trang chủ</a> / 
                <span class="text-slate-800 font-medium">So sánh sản phẩm</span>
            </p>
            <div class="flex items-center gap-3">
                <h1 class="text-2xl font-bold text-slate-900">Bảng So Sánh Thiết Bị</h1>
                <span class="px-2.5 py-0.5 rounded-full text-xs font-bold bg-cyan-50 text-cyan-700 border border-cyan-200">
                    LYThin Compare
                </span>
            </div>
            <p class="text-sm text-slate-500 mt-1">
                Đặt các thiết bị lên bàn cân để đối chiếu giá bán, cấu hình, tình trạng kho và chọn ra sản phẩm ưng ý nhất.
            </p>
        </div>

        <div class="flex flex-wrap items-center gap-2.5">
            @if($selectedProducts->count() > 0)
                <button type="button" 
                        onclick="copyShareLink()" 
                        class="inline-flex items-center gap-1.5 px-3.5 py-2 bg-white border border-slate-200 hover:bg-slate-50 text-slate-700 rounded-xl text-xs font-semibold shadow-xs transition cursor-pointer">
                    <svg class="w-4 h-4 text-slate-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8.684 13.342C8.886 12.938 9 12.482 9 12c0-.482-.114-.938-.316-1.342m0 2.684a3 3 0 110-2.684m0 2.684l6.632 3.316m-6.632-6l6.632-3.316m0 0a3 3 0 105.367-2.684 3 3 0 00-5.367 2.684zm0 9.316a3 3 0 105.368 2.684 3 3 0 00-5.368-2.684z"/>
                    </svg>
                    Chia sẻ liên kết
                </button>

                <form action="{{ route('compare.clear') }}" method="POST" class="inline">
                    @csrf
                    <button type="submit" 
                            onclick="return confirm('Bạn có chắc muốn xóa tất cả sản phẩm đang so sánh?')"
                            class="inline-flex items-center gap-1.5 px-3.5 py-2 bg-white border border-rose-200 hover:bg-rose-50 text-rose-600 rounded-xl text-xs font-semibold shadow-xs transition cursor-pointer">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                        </svg>
                        Xóa tất cả
                    </button>
                </form>
            @endif

            <a href="{{ route('products.index') }}" 
               class="inline-flex items-center gap-1.5 px-4 py-2 bg-indigo-600 hover:bg-indigo-700 text-white rounded-xl text-xs font-semibold shadow-sm transition">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"/>
                </svg>
                Xem thêm sản phẩm
            </a>
        </div>
    </div>

    @if($selectedProducts->count() >= 1)
        <!-- Thanh công cụ so sánh nhanh (Quick Bar) -->
        <div class="bg-white p-4 rounded-2xl border border-slate-200/80 shadow-xs mb-6 flex flex-col sm:flex-row items-start sm:items-center justify-between gap-3">
            <div class="flex items-center gap-2">
                <span class="w-2.5 h-2.5 rounded-full bg-emerald-500"></span>
                <span class="text-xs font-semibold text-slate-700">
                    Đang so sánh: <strong class="text-slate-900">{{ $selectedProducts->count() }}/4</strong> sản phẩm
                </span>
                @if($selectedProducts->count() < 4)
                    <span class="text-xs text-slate-400">(Có thể thêm tối đa {{ 4 - $selectedProducts->count() }} sản phẩm nữa)</span>
                @endif
            </div>

            <div class="flex items-center gap-3">
                <!-- Chọn thêm sản phẩm từ dropdown -->
                @if($selectedProducts->count() < 4)
                    <div class="relative" x-data="{ open: false }">
                        <button @click="open = !open" 
                                class="inline-flex items-center gap-1.5 px-3 py-1.5 bg-slate-100 hover:bg-slate-200 text-slate-700 rounded-lg text-xs font-semibold transition cursor-pointer">
                            <svg class="w-3.5 h-3.5 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                            </svg>
                            + Thêm sản phẩm so sánh
                        </button>
                        <div x-show="open" 
                             @click.outside="open = false" 
                             x-cloak
                             class="absolute right-0 mt-2 w-72 max-h-80 overflow-y-auto bg-white rounded-xl shadow-xl border border-slate-200 py-2 z-50">
                            <p class="px-3 py-1.5 text-[11px] font-bold text-slate-400 uppercase tracking-wider">Chọn sản phẩm:</p>
                            @foreach($allProducts as $p)
                                @if(!$selectedProducts->contains('id', $p->id))
                                    <form action="{{ route('compare.add', $p->id) }}" method="POST">
                                        @csrf
                                        <button type="submit" class="w-full text-left px-3 py-2 text-xs hover:bg-slate-50 transition flex items-center gap-2.5 cursor-pointer">
                                            @if(!empty($p->image))
                                                <img src="{{ $p->image }}" alt="{{ $p->name }}" class="w-8 h-8 rounded object-cover border border-slate-200 shrink-0">
                                            @else
                                                <div class="w-8 h-8 rounded bg-slate-100 text-slate-400 flex items-center justify-center font-bold text-xs shrink-0"></div>
                                            @endif
                                            <div class="min-w-0 flex-1">
                                                <p class="font-semibold text-slate-800 truncate">{{ $p->name }}</p>
                                                <p class="text-[11px] text-indigo-600 font-bold">{{ number_format($p->price, 0, ',', '.') }} đ</p>
                                            </div>
                                        </button>
                                    </form>
                                @endif
                            @endforeach
                        </div>
                    </div>
                @endif

                <!-- Toggle làm nổi bật điểm khác nhau -->
                <label class="inline-flex items-center gap-2 cursor-pointer select-none text-xs font-medium text-slate-600">
                    <input type="checkbox" id="toggle-diff" onchange="toggleDifferences(this)" class="rounded text-indigo-600 focus:ring-indigo-500 w-4 h-4">
                    <span>Làm nổi bật điểm khác biệt</span>
                </label>
            </div>
        </div>

        <!-- BẢNG SO SÁNH MA TRẬN (COMPARISON MATRIX) -->
        <div class="bg-white rounded-2xl border border-slate-200/80 shadow-sm overflow-hidden mb-8">
            <div class="overflow-x-auto">
                <table class="w-full border-collapse">
                    <!-- HÀNG 1: THẺ SẢN PHẨM & ẢNH -->
                    <thead>
                        <tr class="border-b border-slate-200 bg-slate-50/50">
                            <th class="p-4 sm:p-5 w-44 sm:w-56 text-left align-top bg-slate-100/60 border-r border-slate-200">
                                <span class="text-xs font-bold uppercase tracking-wider text-slate-500">Sản phẩm đối chiếu</span>
                                <p class="text-[11px] text-slate-400 mt-1 font-normal">Thông tin tổng quát & đặt mua</p>
                            </th>
                            @php
                                $basePrice = $selectedProducts->first()->price ?? 0;
                            @endphp
                            @foreach($selectedProducts as $index => $product)
                            <th class="p-4 sm:p-5 min-w-[240px] max-w-[280px] text-left align-top border-r border-slate-200/80 last:border-r-0 relative group">
                                <!-- Nút xóa sản phẩm khỏi so sánh -->
                                <form action="{{ route('compare.remove', $product->id) }}" method="POST" class="absolute top-3 right-3 z-10">
                                    @csrf
                                    <button type="submit" 
                                            title="Xóa sản phẩm này" 
                                            class="w-7 h-7 rounded-full bg-slate-100 hover:bg-rose-100 text-slate-400 hover:text-rose-600 flex items-center justify-center transition cursor-pointer">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                                        </svg>
                                    </button>
                                </form>

                                <!-- Khối ảnh sản phẩm -->
                                <div class="relative w-full h-44 rounded-xl bg-slate-50 p-2 flex items-center justify-center border border-slate-200/70 mb-3 overflow-hidden">
                                    @if(!empty($product->image))
                                        <img src="{{ $product->image_url }}" alt="{{ $product->name }}" class="max-h-full max-w-full object-contain {{ $product->stock <= 0 ? 'opacity-55 grayscale-[40%]' : 'group-hover:scale-105' }} transition duration-300">
                                    @else
                                        <div class="text-5xl text-slate-300 {{ $product->stock <= 0 ? 'opacity-55' : '' }}"></div>
                                    @endif
                                    @if($product->stock <= 0)
                                        <div class="absolute inset-0 bg-slate-900/35 flex items-center justify-center p-2 pointer-events-none">
                                            <span class="px-3 py-1 rounded-lg bg-[#d70018] text-white text-[11px] font-extrabold uppercase tracking-wide shadow-md">
                                                Sản phẩm hết hàng
                                            </span>
                                        </div>
                                    @endif
                                </div>

                                <!-- Danh mục -->
                                <span class="inline-block text-[11px] font-semibold text-indigo-600 bg-indigo-50 px-2 py-0.5 rounded-md mb-1.5">
                                    {{ $product->category->name ?? 'Apple Center' }}
                                </span>

                                <!-- Tên sản phẩm -->
                                <h3 class="text-sm font-bold text-slate-900 line-clamp-2 min-h-[40px] leading-snug">
                                    <a href="{{ route('products.show', $product->id) }}" class="hover:text-indigo-600 transition">
                                        {{ $product->name }}
                                    </a>
                                </h3>

                                <!-- Giá bán -->
                                <div class="mt-2 mb-3">
                                    <span class="text-lg font-extrabold text-indigo-600 block">
                                        {{ number_format($product->price, 0, ',', '.') }} đ
                                    </span>
                                    @if($index > 0 && $basePrice > 0)
                                        @php
                                            $diff = $product->price - $basePrice;
                                        @endphp
                                        @if($diff > 0)
                                            <span class="text-[11px] font-medium text-rose-600">
                                                + {{ number_format($diff, 0, ',', '.') }} đ (Cao hơn SP 1)
                                            </span>
                                        @elseif($diff < 0)
                                            <span class="text-[11px] font-medium text-emerald-600">
                                                - {{ number_format(abs($diff), 0, ',', '.') }} đ (Tiết kiệm hơn SP 1)
                                            </span>
                                        @else
                                            <span class="text-[11px] font-medium text-slate-400">
                                                Bằng giá SP 1
                                            </span>
                                        @endif
                                    @else
                                        <span class="text-[11px] font-medium text-slate-400">Sản phẩm mốc so sánh</span>
                                    @endif
                                </div>

                                <!-- Nút mua nhanh -->
                                <div class="flex items-center gap-2">
                                    @if($product->stock > 0)
                                        <form action="{{ route('cart.add', $product->id) }}" method="POST" class="flex-1">
                                            @csrf
                                            <button type="submit" 
                                                    class="w-full py-2 px-3 bg-indigo-600 hover:bg-indigo-700 text-white rounded-lg text-xs font-semibold shadow-xs transition flex items-center justify-center gap-1.5 cursor-pointer">
                                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"/>
                                                </svg>
                                                Thêm giỏ hàng
                                            </button>
                                        </form>
                                    @else
                                        <button type="button" disabled class="flex-1 py-2 px-3 bg-red-50 text-red-700 border border-red-200 rounded-lg text-xs font-bold cursor-not-allowed">
                                            Sản phẩm hết hàng
                                        </button>
                                    @endif
                                    <a href="{{ route('products.show', $product->id) }}" 
                                       title="Xem chi tiết" 
                                       class="p-2 border border-slate-200 hover:bg-slate-100 rounded-lg text-slate-600 transition">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                                        </svg>
                                    </a>
                                </div>
                            </th>
                            @endforeach

                            <!-- Cột trống gợi ý thêm sản phẩm -->
                            @if($selectedProducts->count() < 4)
                            <th class="p-5 min-w-[200px] border-dashed border-2 border-slate-200 m-2 rounded-xl text-center align-middle bg-slate-50/40">
                                <div class="py-10">
                                    <div class="w-12 h-12 rounded-full bg-indigo-50 text-indigo-600 flex items-center justify-center mx-auto mb-2 text-xl font-bold">
                                        +
                                    </div>
                                    <p class="text-xs font-bold text-slate-700">Thêm sản phẩm</p>
                                    <p class="text-[11px] text-slate-400 mt-1">So sánh tối đa 4 máy</p>
                                </div>
                            </th>
                            @endif
                        </tr>
                    </thead>

                    <!-- PHẦN CHI TIẾT THÔNG SỐ (SPECIFICATION ROWS) -->
                    <tbody class="divide-y divide-slate-100 text-xs">
                        <!-- 1. TÌNH TRẠNG KHO -->
                        <tr class="hover:bg-slate-50/60 transition diff-row">
                            <td class="p-3.5 sm:px-5 font-bold text-slate-700 bg-slate-50/80 border-r border-slate-200">
                                Tình trạng kho hàng
                            </td>
                            @foreach($selectedProducts as $product)
                            <td class="p-3.5 sm:px-5 border-r border-slate-200/80 last:border-r-0">
                                @if($product->stock > 0)
                                    <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-xs font-semibold bg-emerald-50 text-emerald-700 border border-emerald-200">
                                        <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>
                                        Còn hàng ({{ $product->stock }} máy)
                                    </span>
                                @else
                                    <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-xs font-semibold bg-rose-50 text-rose-700 border border-rose-200">
                                        <span class="w-1.5 h-1.5 rounded-full bg-rose-500"></span>
                                        Sản phẩm hết hàng
                                    </span>
                                @endif
                            </td>
                            @endforeach
                            @if($selectedProducts->count() < 4) <td></td> @endif
                        </tr>

                        <!-- 2. PHÂN LOẠI DANH MỤC -->
                        <tr class="hover:bg-slate-50/60 transition diff-row">
                            <td class="p-3.5 sm:px-5 font-bold text-slate-700 bg-slate-50/80 border-r border-slate-200">
                                Phân khúc & Danh mục
                            </td>
                            @foreach($selectedProducts as $product)
                            <td class="p-3.5 sm:px-5 border-r border-slate-200/80 last:border-r-0 font-medium text-slate-800">
                                {{ $product->category->name ?? 'Thiết bị công nghệ' }}
                            </td>
                            @endforeach
                            @if($selectedProducts->count() < 4) <td></td> @endif
                        </tr>

                        <!-- 3. MÔ TẢ & TÍNH NĂNG NỔI BẬT -->
                        <tr class="hover:bg-slate-50/60 transition diff-row">
                            <td class="p-3.5 sm:px-5 font-bold text-slate-700 bg-slate-50/80 border-r border-slate-200">
                                Cấu hình & Tính năng
                            </td>
                            @foreach($selectedProducts as $product)
                            <td class="p-3.5 sm:px-5 border-r border-slate-200/80 last:border-r-0 leading-relaxed text-slate-600 align-top">
                                @if(!empty($product->description))
                                    <div class="line-clamp-6 text-xs whitespace-pre-line">
                                        {{ $product->description }}
                                    </div>
                                    <a href="{{ route('products.show', $product->id) }}" class="text-indigo-600 font-semibold text-[11px] mt-1.5 inline-block hover:underline">
                                        Xem đầy đủ thông số →
                                    </a>
                                @else
                                    <span class="text-slate-400 italic">Đang cập nhật thông số</span>
                                @endif
                            </td>
                            @endforeach
                            @if($selectedProducts->count() < 4) <td></td> @endif
                        </tr>

                        <!-- 4. CHÍNH SÁCH BẢO HÀNH & HẬU MÃI TẠI LYTHIN STORE -->
                        <tr class="hover:bg-slate-50/60 transition">
                            <td class="p-3.5 sm:px-5 font-bold text-slate-700 bg-slate-50/80 border-r border-slate-200">
                                Chính sách bảo hành
                            </td>
                            @foreach($selectedProducts as $product)
                            <td class="p-3.5 sm:px-5 border-r border-slate-200/80 last:border-r-0 text-slate-700">
                                <ul class="space-y-1 text-[11px]">
                                    <li class="flex items-center gap-1.5 text-emerald-700">
                                        <svg class="w-3.5 h-3.5 shrink-0" fill="currentColor" viewBox="0 0 20 20">
                                            <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/>
                                        </svg>
                                        Bảo hành 12 tháng chính hãng
                                    </li>
                                    <li class="flex items-center gap-1.5 text-emerald-700">
                                        <svg class="w-3.5 h-3.5 shrink-0" fill="currentColor" viewBox="0 0 20 20">
                                            <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/>
                                        </svg>
                                        1 đổi 1 trong 30 ngày nếu lỗi NSX
                                    </li>
                                </ul>
                            </td>
                            @endforeach
                            @if($selectedProducts->count() < 4) <td></td> @endif
                        </tr>

                        <!-- 5. ƯU ĐÃI & GIAO HÀNG -->
                        <tr class="hover:bg-slate-50/60 transition">
                            <td class="p-3.5 sm:px-5 font-bold text-slate-700 bg-slate-50/80 border-r border-slate-200">
                                Vận chuyển & Ưu đãi
                            </td>
                            @foreach($selectedProducts as $product)
                            <td class="p-3.5 sm:px-5 border-r border-slate-200/80 last:border-r-0 text-slate-700">
                                <ul class="space-y-1 text-[11px]">
                                    <li class="flex items-center gap-1.5 text-slate-600">
                                        <span class="w-1.5 h-1.5 rounded-full bg-indigo-500"></span>
                                        Miễn phí giao hàng hỏa tốc 2H
                                    </li>
                                    <li class="flex items-center gap-1.5 text-slate-600">
                                        <span class="w-1.5 h-1.5 rounded-full bg-indigo-500"></span>
                                        Hỗ trợ trả góp 0% qua thẻ tín dụng
                                    </li>
                                    <li class="flex items-center gap-1.5 text-slate-600">
                                        <span class="w-1.5 h-1.5 rounded-full bg-indigo-500"></span>
                                        Trợ giá thu cũ đổi mới (Trade-in)
                                    </li>
                                </ul>
                            </td>
                            @endforeach
                            @if($selectedProducts->count() < 4) <td></td> @endif
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    @else
        <!-- GIAO DIỆN KHI CHƯA CHỌN ĐỦ SẢN PHẨM (INITIAL / LAUNCHER STATE) -->
        <div class="bg-white rounded-2xl border border-slate-200/80 shadow-sm p-6 sm:p-10 text-center max-w-3xl mx-auto my-6">
            <div class="w-16 h-16 rounded-2xl bg-indigo-50 text-indigo-600 flex items-center justify-center mx-auto mb-4">
                <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/>
                </svg>
            </div>

            <h2 class="text-xl sm:text-2xl font-bold text-slate-900 mb-2">
                Bắt đầu so sánh sản phẩm tại LYThin Store
            </h2>
            <p class="text-sm text-slate-500 max-w-md mx-auto mb-6">
                Chọn từ 2 đến 4 sản phẩm công nghệ bên dưới để đặt lên bảng so sánh chi tiết về giá cả, chức năng và ưu đãi.
            </p>

            <!-- Gợi ý các cặp so sánh nhanh phổ biến -->
            <div class="mb-8">
                <p class="text-xs font-bold text-slate-400 uppercase tracking-wider mb-3">Gợi ý so sánh nhanh:</p>
                <div class="flex flex-wrap justify-center gap-2">
                    @php
                        $samplePairs = [
                            ['2,3', 'iPhone 15 Pro Max vs Samsung S24 Ultra'],
                            ['2,4', 'iPhone 15 Pro Max vs MacBook Air M3'],
                            ['4,6', 'MacBook Air M3 vs Apple Watch S9'],
                            ['5,6', 'Tai nghe Sony vs Apple Watch S9'],
                        ];
                    @endphp
                    @foreach($samplePairs as $pair)
                        <a href="{{ route('compare.index', ['ids' => $pair[0]]) }}" 
                           class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg text-xs font-semibold bg-slate-100 hover:bg-indigo-50 hover:text-indigo-600 transition border border-slate-200">
                            <span>⚖️ {{ $pair[1] }}</span>
                        </a>
                    @endforeach
                </div>
            </div>

            <!-- Lưới chọn trực tiếp sản phẩm để so sánh -->
            <div class="text-left border-t border-slate-100 pt-6">
                <h3 class="text-sm font-bold text-slate-900 mb-4">Hoặc chọn sản phẩm từ kho cửa hàng:</h3>
                <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-3">
                    @foreach($allProducts->take(6) as $item)
                        <div class="p-3 rounded-xl border border-slate-200/80 hover:border-indigo-400 hover:shadow-xs transition flex items-center justify-between gap-3 bg-slate-50/50">
                            <div class="flex items-center gap-2.5 min-w-0">
                                @if(!empty($item->image))
                                    <img src="{{ $item->image }}" alt="{{ $item->name }}" class="w-10 h-10 rounded-lg object-cover border border-slate-200 shrink-0">
                                @else
                                    <div class="w-10 h-10 rounded-lg bg-white flex items-center justify-center font-bold text-slate-400 shrink-0 border border-slate-200"></div>
                                @endif
                                <div class="min-w-0">
                                    <h4 class="text-xs font-bold text-slate-900 truncate">{{ $item->name }}</h4>
                                    <p class="text-[11px] text-indigo-600 font-extrabold">{{ number_format($item->price, 0, ',', '.') }} đ</p>
                                </div>
                            </div>
                            <form action="{{ route('compare.add', $item->id) }}" method="POST">
                                @csrf
                                <button type="submit" class="px-2.5 py-1.5 bg-indigo-600 hover:bg-indigo-700 text-white rounded-lg text-xs font-medium transition cursor-pointer">
                                    + So sánh
                                </button>
                            </form>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    @endif
</div>

<script>
    // Copy link so sánh để chia sẻ cho bạn bè hoặc khách hàng
    function copyShareLink() {
        const url = window.location.href;
        navigator.clipboard.writeText(url).then(() => {
            alert('Đã sao chép liên kết so sánh vào bộ nhớ tạm!');
        }).catch(() => {
            alert('Không thể sao chép liên kết, vui lòng copy từ thanh địa chỉ trình duyệt.');
        });
    }

    // Làm nổi bật hoặc ẩn các dòng có thông tin tương đồng
    function toggleDifferences(checkbox) {
        const rows = document.querySelectorAll('.diff-row');
        rows.forEach(row => {
            if (checkbox.checked) {
                row.classList.add('bg-amber-50/30');
            } else {
                row.classList.remove('bg-amber-50/30');
            }
        });
    }
</script>
@endsection
