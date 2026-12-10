@extends('layouts.app')

@section('title', 'Danh mục sản phẩm')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-4 sm:py-6">
    <!-- Header: Breadcrumb & Title (Dòng chữ ngang rộng rãi) -->
    <div class="mb-5">
        <p class="text-xs text-slate-500 mb-1">
            <a href="{{ route('dashboard') }}" class="hover:text-indigo-600 transition">Trang chủ</a> 
            <span class="mx-1 text-slate-400">/</span> 
            <span class="text-slate-800 font-semibold">Danh mục sản phẩm</span>
        </p>
        <h1 class="text-2xl font-bold text-slate-900">Danh mục sản phẩm</h1>
        <p class="text-sm text-slate-500 mt-1">Khám phá các dòng thiết bị Apple và phụ kiện công nghệ chính hãng theo từng phân loại</p>
    </div>

    <!-- Search & Summary Bar -->
    <div class="bg-white p-3 rounded-xl border border-slate-200/80 shadow-xs mb-5 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
        <div class="flex items-center gap-2 text-xs font-bold text-slate-700">
            <span class="w-2 h-2 rounded-full bg-indigo-600"></span>
            <span>Tất cả phân loại ({{ $categories->count() }})</span>
        </div>

        <div style="width: 280px; max-width: 100%;">
            <form method="GET" action="{{ route('user.categories') }}" class="relative">
                <span class="absolute inset-y-0 left-0 flex items-center pl-3 pointer-events-none text-slate-400">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                    </svg>
                </span>
                <input type="text" 
                       name="search" 
                       value="{{ request('search') }}" 
                       placeholder="Tìm kiếm danh mục..." 
                       class="w-full pl-9 pr-8 py-1.5 bg-slate-50 hover:bg-white focus:bg-white border border-slate-200 rounded-lg text-xs focus:outline-none focus:border-indigo-500 shadow-xs transition">
                @if(request('search'))
                    <a href="{{ route('user.categories') }}" class="absolute inset-y-0 right-0 flex items-center pr-2.5 text-slate-400 hover:text-slate-600" title="Xóa từ khóa">
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                        </svg>
                    </a>
                @endif
            </form>
        </div>
    </div>

    @if($categories->isEmpty())
        <!-- Empty State -->
        <div class="bg-white rounded-xl border border-slate-200/80 p-8 text-center shadow-xs">
            <div class="w-12 h-12 bg-slate-100 text-slate-400 rounded-full flex items-center justify-center mx-auto mb-3">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4"/>
                </svg>
            </div>
            <h3 class="text-sm font-bold text-slate-800 mb-1">Không tìm thấy danh mục phù hợp</h3>
            <p class="text-xs text-slate-500 mb-4">Không có danh mục nào khớp với từ khóa "{{ request('search') }}".</p>
            <a href="{{ route('user.categories') }}" class="inline-flex items-center gap-1 px-3 py-1.5 bg-indigo-600 hover:bg-indigo-700 text-white rounded-lg text-xs font-semibold transition">
                <span>Xem lại tất cả danh mục</span>
            </a>
        </div>
    @else
        <!-- Grid of Category Cards (Thu nhỏ gọn gàng, 3 hoặc 4 cột) -->
        <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-4 mb-8">
            @php
                $curatedImages = [
                    'dien-thoai' => 'https://images.unsplash.com/photo-1695048133142-1a20484d2569?w=500&auto=format&fit=crop&q=80',
                    'tablet' => 'https://images.unsplash.com/photo-1544244015-0df4b3ffc6b0?w=500&auto=format&fit=crop&q=80',
                    'laptop' => 'https://images.unsplash.com/photo-1517336714731-489689fd1ca8?w=500&auto=format&fit=crop&q=80',
                    'macbook' => 'https://images.unsplash.com/photo-1517336714731-489689fd1ca8?w=500&auto=format&fit=crop&q=80',
                    'dong-ho' => 'https://images.unsplash.com/photo-1546868871-7041f2a55e12?w=500&auto=format&fit=crop&q=80',
                    'am-thanh' => 'https://images.unsplash.com/photo-1505740420928-5e560c06d30e?w=500&auto=format&fit=crop&q=80',
                    'tai-nghe' => 'https://images.unsplash.com/photo-1505740420928-5e560c06d30e?w=500&auto=format&fit=crop&q=80',
                    'phu-kien' => 'https://images.unsplash.com/photo-1583394838336-acd977736f90?w=500&auto=format&fit=crop&q=80',
                ];
            @endphp

            @foreach($categories as $category)
                @php
                    $prodCount = $category->products_count ?? $category->product_count ?? 0;
                    $nameLower = mb_strtolower($category->name);
                    $slug = $category->slug ?? \Illuminate\Support\Str::slug($category->name);

                    // Image selection
                    $coverImage = null;
                    if (!empty($category->products) && $category->products->isNotEmpty()) {
                        $firstWithImg = $category->products->first(fn($p) => !empty($p->image));
                        if ($firstWithImg) {
                            $coverImage = $firstWithImg->image;
                        }
                    }

                    if (!$coverImage) {
                        foreach ($curatedImages as $key => $imgUrl) {
                            if (str_contains($slug, $key) || str_contains($nameLower, $key)) {
                                $coverImage = $imgUrl;
                                break;
                            }
                        }
                    }

                    if (!$coverImage) {
                        $coverImage = 'https://images.unsplash.com/photo-1519389950473-47ba0277781c?w=500&auto=format&fit=crop&q=80';
                    }
                @endphp

                <div class="group bg-white rounded-xl border border-slate-200/80 shadow-2xs hover:shadow-md hover:-translate-y-0.5 transition-all duration-200 flex flex-col justify-between overflow-hidden">
                    <!-- Photo Header (Thu nhỏ chiều cao h-32) -->
                    <div class="h-32 w-full bg-slate-100 relative overflow-hidden flex items-center justify-center border-b border-slate-100">
                        <img src="{{ $coverImage }}" 
                             alt="{{ $category->name }}" 
                             class="w-full h-full object-cover object-center group-hover:scale-105 transition-transform duration-300 ease-out"
                             loading="lazy">
                        
                        <div class="absolute top-2.5 left-2.5">
                            <span class="inline-flex items-center px-2 py-0.5 rounded-md text-[11px] font-bold bg-white/95 backdrop-blur-md text-slate-800 border border-slate-200/70 shadow-2xs">
                                 {{ $category->name }}
                            </span>
                        </div>

                        <div class="absolute bottom-2.5 right-2.5">
                            <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-md text-[11px] font-medium bg-white/95 backdrop-blur-md text-slate-700 border border-slate-200/70 shadow-2xs">
                                <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>
                                {{ $prodCount }} sản phẩm
                            </span>
                        </div>
                    </div>

                    <!-- Body (Gọn gàng) -->
                    <div class="p-3.5 flex-1 flex flex-col justify-between">
                        <div>
                            <h3 class="text-sm font-bold text-slate-900 group-hover:text-indigo-600 transition truncate">
                                <a href="{{ route('products.index', ['category' => $category->id]) }}">
                                    {{ $category->name }}
                                </a>
                            </h3>
                            <p class="text-xs text-slate-500 mt-1 line-clamp-1">
                                {{ $category->description ?: 'Các sản phẩm ' . $category->name . ' chính hãng.' }}
                            </p>
                        </div>

                        <!-- CTA Button nhỏ gọn -->
                        <div class="mt-3 pt-2.5 border-t border-slate-100">
                            <a href="{{ route('products.index', ['category' => $category->id]) }}" 
                               class="w-full inline-flex items-center justify-center gap-1.5 py-2 px-3 bg-indigo-600 hover:bg-indigo-700 text-white rounded-lg text-xs font-semibold shadow-2xs transition cursor-pointer">
                                <span>Xem sản phẩm</span>
                                <svg class="w-3.5 h-3.5 group-hover:translate-x-0.5 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"/>
                                </svg>
                            </a>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

        <!-- Service Commitments (Thu gọn 1 hàng 4 thẻ) -->
        <div class="grid grid-cols-2 md:grid-cols-4 gap-3 mb-6">
            <div class="bg-white p-3 rounded-lg border border-slate-200/80 shadow-2xs flex items-center gap-2.5">
                <div class="w-7 h-7 rounded-md bg-indigo-50 text-indigo-600 flex items-center justify-center shrink-0">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/>
                    </svg>
                </div>
                <div>
                    <h4 class="text-xs font-bold text-slate-800">100% Chính Hãng</h4>
                    <p class="text-[10px] text-slate-500">Nguyên seal Apple</p>
                </div>
            </div>

            <div class="bg-white p-3 rounded-lg border border-slate-200/80 shadow-2xs flex items-center gap-2.5">
                <div class="w-7 h-7 rounded-md bg-emerald-50 text-emerald-600 flex items-center justify-center shrink-0">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 8h14M5 8a2 2 0 110-4h14a2 2 0 110 4M5 8v10a2 2 0 002 2h10a2 2 0 002-2V8m-9 4h4"/>
                    </svg>
                </div>
                <div>
                    <h4 class="text-xs font-bold text-slate-800">Giao Hỏa Tốc</h4>
                    <p class="text-[10px] text-slate-500">Toàn quốc</p>
                </div>
            </div>

            <div class="bg-white p-3 rounded-lg border border-slate-200/80 shadow-2xs flex items-center gap-2.5">
                <div class="w-7 h-7 rounded-md bg-amber-50 text-amber-600 flex items-center justify-center shrink-0">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/>
                    </svg>
                </div>
                <div>
                    <h4 class="text-xs font-bold text-slate-800">Đổi Mới 30 Ngày</h4>
                    <p class="text-[10px] text-slate-500">Lỗi do NSX</p>
                </div>
            </div>

            <div class="bg-white p-3 rounded-lg border border-slate-200/80 shadow-2xs flex items-center gap-2.5">
                <div class="w-7 h-7 rounded-md bg-purple-50 text-purple-600 flex items-center justify-center shrink-0">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"/>
                    </svg>
                </div>
                <div>
                    <h4 class="text-xs font-bold text-slate-800">Trả Góp 0%</h4>
                    <p class="text-[10px] text-slate-500">Thẻ tín dụng</p>
                </div>
            </div>
        </div>
    @endif
</div>
@endsection
