<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-2">
            <div>
                <!-- Breadcrumb -->
                <p class="text-xs text-slate-500 mb-1">
                    Trang chủ / Quản trị / <span class="text-slate-800 font-medium">Nhập từ thư viện ảnh</span>
                </p>
                <!-- Title -->
                <h1 class="text-2xl font-bold text-slate-900 flex items-center gap-2.5">
                    <span class="p-2 bg-red-100 text-[#d70018] rounded-xl inline-flex items-center justify-center">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                        </svg>
                    </span>
                    NHẬP SẢN PHẨM TỪ THƯ MỤC ẢNH
                </h1>
                <!-- Subtitle -->
                <p class="text-xs sm:text-sm text-slate-500 mt-1">
                    Hệ thống tự động quét, nhận diện thương hiệu, chuẩn hóa tên gọi và nhập hàng loạt từ thư mục máy tính
                </p>
            </div>

            <!-- Quick Action Buttons -->
            <div class="flex items-center gap-2 sm:gap-3">
                <a href="{{ route('products.index') }}" class="inline-flex items-center gap-1.5 px-4 py-2 bg-white border border-slate-200/80 hover:bg-slate-50 text-slate-700 rounded-xl text-xs sm:text-sm font-semibold shadow-xs transition">
                    <svg class="w-4 h-4 text-slate-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
                    </svg>
                    Danh sách sản phẩm
                </a>
                <button type="button" onclick="triggerScan(true)" id="btnScanTop" class="inline-flex items-center gap-1.5 px-4 py-2 bg-indigo-600 hover:bg-indigo-700 text-white rounded-xl text-xs sm:text-sm font-semibold shadow-sm transition cursor-pointer">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/>
                    </svg>
                    Quét thư mục ảnh
                </button>
            </div>
        </div>
    </x-slot>

    <div class="py-6 bg-slate-50 min-h-screen">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">

            <!-- Information Directory Bar -->
            <div class="bg-white rounded-2xl border border-slate-200/80 p-4 sm:p-5 shadow-xs flex flex-col md:flex-row md:items-center md:justify-between gap-4">
                <div class="flex items-start sm:items-center gap-3">
                    <div class="w-10 h-10 rounded-xl bg-amber-50 text-amber-600 flex items-center justify-center shrink-0 border border-amber-200/60">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 7v10a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-6l-2-2H5a2 2 0 00-2 2z"/>
                        </svg>
                    </div>
                    <div>
                        <span class="block text-[11px] font-bold uppercase tracking-wider text-slate-400">Đường dẫn thư mục nguồn</span>
                        <div class="flex items-center gap-2 mt-0.5">
                            <code class="px-2.5 py-1 bg-slate-100 text-slate-800 rounded-lg text-xs font-mono font-bold select-all break-all border border-slate-200">
                                {{ $scanDirectory }}
                            </code>
                            <span class="text-[10px] text-emerald-600 font-bold bg-emerald-50 px-2 py-0.5 rounded-full border border-emerald-200">
                                ● Sẵn sàng quét
                            </span>
                        </div>
                    </div>
                </div>

                <div class="flex items-center gap-2 self-end md:self-auto">
                    <button type="button" onclick="triggerScan(true)" id="btnScanMain" class="inline-flex items-center gap-2 px-4 py-2 bg-slate-900 hover:bg-slate-800 text-white rounded-xl text-xs font-bold shadow-xs transition cursor-pointer">
                        <svg class="w-3.5 h-3.5 text-cyan-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                        </svg>
                        <span>Quét lại thư mục</span>
                    </button>
                </div>
            </div>

            <!-- 4 Thẻ KPI Thống Kê Quét Ảnh (Nexadash / Biosynthesis Style) -->
            <div class="grid grid-cols-2 lg:grid-cols-4 gap-4 sm:gap-5">
                <!-- 1. Tổng số ảnh tìm thấy -->
                <div class="bg-white p-5 rounded-xl border border-slate-200/80 shadow-sm flex justify-between items-start">
                    <div>
                        <p class="text-xs font-semibold uppercase tracking-wider text-slate-500">TỔNG SỐ ẢNH TÌM THẤY</p>
                        <h3 class="text-2xl font-bold text-slate-900 mt-2" id="kpi-total-found">
                            {{ $summary['total_files_found'] }} <span class="text-xs font-normal text-slate-500">tệp</span>
                        </h3>
                        <p class="text-xs text-slate-400 mt-1 font-medium">Định dạng JPG, PNG, WEBP</p>
                    </div>
                    <div class="p-2.5 bg-indigo-50 text-indigo-600 rounded-lg">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                        </svg>
                    </div>
                </div>

                <!-- 2. Có thể tạo mới -->
                <div class="bg-white p-5 rounded-xl border border-slate-200/80 shadow-sm flex justify-between items-start">
                    <div>
                        <p class="text-xs font-semibold uppercase tracking-wider text-slate-500">CÓ THỂ TẠO MỚI</p>
                        <h3 class="text-2xl font-bold text-emerald-600 mt-2" id="kpi-can-create">
                            {{ $summary['can_create_count'] }} <span class="text-xs font-normal text-slate-500">sản phẩm</span>
                        </h3>
                        <p class="text-xs text-emerald-600 mt-1 font-medium flex items-center gap-1">
                            <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span> Chưa có trong hệ thống
                        </p>
                    </div>
                    <div class="p-2.5 bg-emerald-50 text-emerald-600 rounded-lg">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                        </svg>
                    </div>
                </div>

                <!-- 3. Đã tồn tại (Trùng lặp) -->
                <div class="bg-white p-5 rounded-xl border border-slate-200/80 shadow-sm flex justify-between items-start">
                    <div>
                        <p class="text-xs font-semibold uppercase tracking-wider text-slate-500">ĐÃ TỒN TẠI (TRÙNG)</p>
                        <h3 class="text-2xl font-bold text-amber-600 mt-2" id="kpi-already-exists">
                            {{ $summary['already_exists_count'] }} <span class="text-xs font-normal text-slate-500">sản phẩm</span>
                        </h3>
                        <p class="text-xs text-amber-700 mt-1 font-medium flex items-center gap-1">
                            <span class="w-1.5 h-1.5 rounded-full bg-amber-500"></span> Trùng tên hoặc đường dẫn
                        </p>
                    </div>
                    <div class="p-2.5 bg-amber-50 text-amber-600 rounded-lg">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
                        </svg>
                    </div>
                </div>

                <!-- 4. Ảnh lỗi / Không hợp lệ -->
                <div class="bg-white p-5 rounded-xl border border-slate-200/80 shadow-sm flex justify-between items-start">
                    <div>
                        <p class="text-xs font-semibold uppercase tracking-wider text-slate-500">ẢNH KHÔNG HỢP LỆ</p>
                        <h3 class="text-2xl font-bold text-rose-600 mt-2" id="kpi-invalid-images">
                            {{ $summary['invalid_images_count'] }} <span class="text-xs font-normal text-slate-500">tệp</span>
                        </h3>
                        <p class="text-xs text-rose-600 mt-1 font-medium">Hư hỏng hoặc sai định dạng</p>
                    </div>
                    <div class="p-2.5 bg-rose-50 text-rose-600 rounded-lg">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                        </svg>
                    </div>
                </div>
            </div>

            <!-- Main Importer Workspace: Actions Bar & Recognized Products Table -->
            <div class="bg-white rounded-2xl border border-slate-200/80 shadow-sm overflow-hidden">
                <!-- Action Controls Header (2 Main Buttons Required) -->
                <div class="p-5 border-b border-slate-200 bg-slate-50/50 flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4">
                    <div class="space-y-1">
                        <h2 class="text-base font-bold text-slate-900">Danh sách sản phẩm được nhận diện tự động</h2>
                        <p class="text-xs text-slate-500">Quản trị viên được quyền kiểm tra, chỉnh sửa thông tin trực tiếp trước khi nhập vào hệ thống.</p>
                    </div>

                    <div class="flex flex-wrap items-center gap-3">
                        <!-- Option Checkbox: Overwrite existing duplicates -->
                        <label class="inline-flex items-center gap-2 text-xs font-medium text-slate-700 bg-white border border-slate-200 px-3 py-2 rounded-xl cursor-pointer hover:bg-slate-50">
                            <input type="checkbox" id="overwriteExistingCheckbox" class="rounded border-slate-300 text-indigo-600 focus:ring-indigo-500 w-4 h-4 cursor-pointer">
                            <span>Cập nhật ảnh nếu sản phẩm đã tồn tại</span>
                        </label>

                        <!-- Main Button 1: Xem trước danh sách -->
                        <button type="button" onclick="previewAllProducts()" class="inline-flex items-center gap-1.5 px-4 py-2.5 bg-white border border-slate-300 text-slate-700 hover:bg-slate-50 rounded-xl text-xs font-bold shadow-xs transition cursor-pointer">
                            <svg class="w-4 h-4 text-slate-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                            </svg>
                            <span>1. Xem trước danh sách</span>
                        </button>

                        <!-- Main Button 2: Xác nhận nhập sản phẩm vào hệ thống -->
                        <button type="button" onclick="executeBatchImport()" id="btnConfirmImport" class="inline-flex items-center gap-2 px-5 py-2.5 bg-[#d70018] hover:bg-red-700 text-white rounded-xl text-xs font-bold shadow-sm transition cursor-pointer">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                            </svg>
                            <span id="btnConfirmImportText">2. Xác nhận nhập vào hệ thống</span>
                            <span id="btnConfirmImportSpinner" class="hidden">
                                <svg class="animate-spin w-3.5 h-3.5 text-white" fill="none" viewBox="0 0 24 24">
                                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                                </svg>
                            </span>
                        </button>
                    </div>
                </div>

                <!-- Table Sub-bar: Filter & Row selection info -->
                <div class="px-5 py-3 bg-white border-b border-slate-100 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 text-xs">
                    <div class="flex items-center gap-2">
                        <span class="font-bold text-slate-600">Đã chọn:</span>
                        <span id="selectedCountBadge" class="px-2 py-0.5 bg-indigo-50 text-indigo-700 rounded-md font-bold">0 / {{ count($products) }}</span>
                        <button type="button" onclick="selectAllRows(true)" class="text-indigo-600 hover:underline font-semibold ml-2">Chọn tất cả</button>
                        <span class="text-slate-300">|</span>
                        <button type="button" onclick="selectAllRows(false)" class="text-slate-500 hover:underline">Bỏ chọn</button>
                    </div>

                    <div class="relative w-full sm:w-64">
                        <input type="text" id="tableFilterInput" onkeyup="filterPreviewTable()" placeholder="Lọc theo tên, tệp, hãng..." class="w-full pl-8 pr-3 py-1.5 border border-slate-200 rounded-lg text-xs focus:outline-none focus:border-indigo-500">
                        <span class="absolute inset-y-0 left-0 pl-2.5 flex items-center pointer-events-none text-slate-400">
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                        </span>
                    </div>
                </div>

                <!-- Interactive Preview Table -->
                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse" id="previewTable">
                        <thead>
                            <tr class="bg-slate-50/80 text-[11px] font-bold uppercase tracking-wider text-slate-500 border-b border-slate-200">
                                <th class="w-10 px-4 py-3 text-center">
                                    <input type="checkbox" id="masterCheckbox" onchange="toggleMasterCheckbox(this)" checked class="rounded border-slate-300 text-indigo-600 focus:ring-indigo-500 cursor-pointer">
                                </th>
                                <th class="w-20 px-4 py-3">Ảnh xem trước</th>
                                <th class="px-4 py-3">Tên sản phẩm chuẩn hóa (Có thể sửa)</th>
                                <th class="w-48 px-4 py-3">Danh mục dự kiến</th>
                                <th class="w-28 px-4 py-3">Thương hiệu</th>
                                <th class="w-32 px-4 py-3">Mã SKU</th>
                                <th class="w-32 px-4 py-3">Giá bán (VNĐ)</th>
                                <th class="w-24 px-4 py-3">Tồn kho</th>
                                <th class="w-32 px-4 py-3">Trạng thái</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100 text-xs text-slate-700" id="previewTableBody">
                            @forelse($products as $idx => $prod)
                                <tr class="preview-row hover:bg-slate-50/80 transition {{ !$prod['is_valid'] ? 'bg-rose-50/30' : ($prod['is_duplicate'] ? 'bg-amber-50/30' : '') }}"
                                    data-index="{{ $idx }}"
                                    data-filename="{{ $prod['filename'] }}"
                                    data-is-valid="{{ $prod['is_valid'] ? '1' : '0' }}"
                                    data-is-duplicate="{{ $prod['is_duplicate'] ? '1' : '0' }}">
                                    <!-- Checkbox -->
                                    <td class="px-4 py-3 text-center">
                                        <input type="checkbox" 
                                               class="row-checkbox rounded border-slate-300 text-indigo-600 focus:ring-indigo-500 cursor-pointer" 
                                               {{ $prod['is_valid'] ? 'checked' : 'disabled' }}
                                               onchange="updateSelectionCount()">
                                    </td>

                                    <!-- Thumbnail Image with click zoom -->
                                    <td class="px-4 py-3">
                                        <div class="relative w-14 h-14 rounded-xl border border-slate-200 overflow-hidden bg-slate-100 group shrink-0 cursor-pointer" 
                                             onclick="openImageModal('{{ $prod['preview_url'] }}', '{{ addslashes($prod['normalized_name']) }}')">
                                            @if($prod['is_valid'])
                                                <img src="{{ $prod['preview_url'] }}" alt="{{ $prod['filename'] }}" class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-200" onerror="this.onerror=null; this.src='https://images.unsplash.com/photo-1526170375885-4d8ecf77b99f?w=200&auto=format&fit=crop&q=80';">
                                            @else
                                                <div class="w-full h-full flex items-center justify-center text-rose-500 font-bold text-xs">
                                                    ⚠️ Lỗi
                                                </div>
                                            @endif
                                            <div class="absolute inset-0 bg-slate-900/30 opacity-0 group-hover:opacity-100 flex items-center justify-center text-white transition">
                                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                                            </div>
                                        </div>
                                    </td>

                                    <!-- Tên sản phẩm đã chuẩn hóa (Editable) -->
                                    <td class="px-4 py-3">
                                        <div class="space-y-1">
                                            <input type="text" 
                                                   class="prod-name-input w-full px-3 py-1.5 border border-slate-200 rounded-lg text-xs font-bold text-slate-900 focus:outline-none focus:border-indigo-500 transition" 
                                                   value="{{ $prod['normalized_name'] }}" 
                                                   title="Sửa tên sản phẩm nếu cần">
                                            <div class="flex items-center gap-2 text-[10px] text-slate-400">
                                                <span>Tệp: <strong class="text-slate-600 font-mono">{{ $prod['filename'] }}</strong></span>
                                                <span>• {{ number_format($prod['file_size'] / 1024, 1) }} KB</span>
                                            </div>
                                            @if(!empty($prod['error_message']))
                                                <p class="text-[10px] text-rose-600 font-semibold">{{ $prod['error_message'] }}</p>
                                            @endif
                                        </div>
                                    </td>

                                    <!-- Danh mục dự kiến (Editable Select) -->
                                    <td class="px-4 py-3">
                                        <select class="prod-category-select w-full px-2.5 py-1.5 border border-slate-200 rounded-lg text-xs font-semibold text-slate-700 bg-white focus:outline-none focus:border-indigo-500 cursor-pointer">
                                            <option value="">-- Chưa phân loại --</option>
                                            @foreach($categories as $cat)
                                                <option value="{{ $cat->id }}" {{ (string)$cat->id === (string)$prod['category_id'] ? 'selected' : '' }}>
                                                    {{ $cat->name }}
                                                </option>
                                            @endforeach
                                        </select>
                                    </td>

                                    <!-- Thương hiệu (Brand Badge) -->
                                    <td class="px-4 py-3">
                                        @php
                                            $brandColors = [
                                                'Apple' => 'bg-slate-900 text-white',
                                                'Samsung' => 'bg-blue-100 text-blue-700 border border-blue-200',
                                                'Sony' => 'bg-purple-100 text-purple-700 border border-purple-200',
                                                'Dell' => 'bg-cyan-100 text-cyan-700 border border-cyan-200',
                                                'Asus' => 'bg-indigo-100 text-indigo-700 border border-indigo-200',
                                                'Xiaomi' => 'bg-orange-100 text-orange-700 border border-orange-200',
                                            ];
                                            $bColor = $brandColors[$prod['brand']] ?? 'bg-slate-100 text-slate-700 border border-slate-200';
                                        @endphp
                                        <span class="inline-flex items-center px-2 py-0.5 rounded-md text-[11px] font-bold {{ $bColor }}">
                                            {{ $prod['brand'] }}
                                        </span>
                                    </td>

                                    <!-- SKU đề xuất -->
                                    <td class="px-4 py-3">
                                        <span class="font-mono text-[11px] text-slate-600 bg-slate-100 px-2 py-1 rounded border border-slate-200 select-all block truncate">
                                            {{ $prod['suggested_sku'] }}
                                        </span>
                                    </td>

                                    <!-- Giá bán đề xuất (Editable) -->
                                    <td class="px-4 py-3">
                                        <input type="number" 
                                               class="prod-price-input w-full px-2.5 py-1.5 border border-slate-200 rounded-lg text-xs font-semibold text-slate-900 focus:outline-none focus:border-indigo-500" 
                                               value="{{ $prod['suggested_price'] }}" 
                                               min="0" 
                                               step="10000" 
                                               placeholder="0">
                                    </td>

                                    <!-- Tồn kho (Editable) -->
                                    <td class="px-4 py-3">
                                        <input type="number" 
                                               class="prod-stock-input w-full px-2 py-1.5 border border-slate-200 rounded-lg text-xs font-semibold text-slate-900 focus:outline-none focus:border-indigo-500 text-center" 
                                               value="{{ $prod['suggested_stock'] }}" 
                                               min="0" 
                                               placeholder="10">
                                    </td>

                                    <!-- Trạng thái thông tin -->
                                    <td class="px-4 py-3">
                                        @if(!$prod['is_valid'])
                                            <span class="inline-flex items-center px-2.5 py-1 rounded-full text-[10px] font-bold bg-rose-100 text-rose-700 border border-rose-200">
                                                ● Tệp lỗi
                                            </span>
                                        @elseif($prod['is_duplicate'])
                                            <span class="inline-flex items-center px-2.5 py-1 rounded-full text-[10px] font-bold bg-amber-100 text-amber-700 border border-amber-200" title="Sản phẩm đã có trong cơ sở dữ liệu">
                                                ● Đã tồn tại (#{{ $prod['existing_product']['id'] ?? '?' }})
                                            </span>
                                        @else
                                            <span class="inline-flex items-center px-2.5 py-1 rounded-full text-[10px] font-bold bg-emerald-100 text-emerald-700 border border-emerald-200">
                                                ● Sẵn sàng tạo
                                            </span>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="9" class="px-6 py-12 text-center text-slate-500 text-xs">
                                        <div class="max-w-sm mx-auto space-y-2">
                                            <svg class="w-12 h-12 text-slate-300 mx-auto" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                                            </svg>
                                            <p class="font-bold text-slate-700 text-sm">Chưa có ảnh nào trong thư mục</p>
                                            <p class="text-slate-400 text-xs leading-relaxed">
                                                Hãy sao chép các tệp ảnh sản phẩm vào thư mục <code class="px-1.5 py-0.5 bg-slate-100 rounded text-slate-700 font-mono">{{ $scanDirectory }}</code> rồi bấm nút <strong>Quét thư mục ảnh</strong>.
                                            </p>
                                        </div>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <!-- Footer Summary info -->
                <div class="p-4 bg-slate-50 border-t border-slate-100 flex flex-col sm:flex-row items-center justify-between text-xs text-slate-500 gap-2">
                    <p>Hệ thống tự động bảo toàn tệp ảnh gốc, sao chép an toàn vào storage công khai khi xác nhận nhập.</p>
                    <div class="flex items-center gap-3">
                        <span class="inline-flex items-center gap-1.5"><span class="w-2 h-2 rounded-full bg-emerald-500"></span> Sản phẩm mới</span>
                        <span class="inline-flex items-center gap-1.5"><span class="w-2 h-2 rounded-full bg-amber-500"></span> Đã có trong DB</span>
                        <span class="inline-flex items-center gap-1.5"><span class="w-2 h-2 rounded-full bg-rose-500"></span> Ảnh không hợp lệ</span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal Xem Ảnh Phóng To (Full-resolution Preview Modal) -->
    <div id="imageZoomModal" onclick="if(event.target === this) closeImageModal()" class="fixed inset-0 z-50 bg-slate-900/80 backdrop-blur-xs flex items-center justify-center p-4 hidden">
        <div class="bg-white rounded-3xl max-w-lg w-full overflow-hidden shadow-2xl border border-slate-700 transform transition-all p-5">
            <div class="flex items-center justify-between pb-3 border-b border-slate-100 mb-3">
                <h4 id="zoomModalTitle" class="font-bold text-slate-900 text-sm truncate">Xem ảnh sản phẩm</h4>
                <button type="button" onclick="closeImageModal()" class="text-slate-400 hover:text-slate-700 p-1 text-base font-bold cursor-pointer">✕</button>
            </div>
            <div class="w-full aspect-square rounded-2xl overflow-hidden bg-slate-100 flex items-center justify-center border border-slate-200">
                <img id="zoomModalImg" src="" alt="Zoom preview" class="w-full h-full object-contain">
            </div>
        </div>
    </div>

    <!-- Modal Kết Quả Sau Khi Nhập (Import Result Modal) -->
    <div id="importResultModal" onclick="if(event.target === this) closeImportResultModal()" class="fixed inset-0 z-50 bg-slate-900/80 backdrop-blur-xs flex items-center justify-center p-4 hidden">
        <div class="bg-white rounded-3xl max-w-xl w-full p-6 sm:p-8 shadow-2xl border border-slate-200 transform transition-all space-y-5">
            <div class="flex items-center gap-3">
                <div class="w-12 h-12 rounded-2xl bg-emerald-100 text-emerald-600 flex items-center justify-center shrink-0">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                </div>
                <div>
                    <h3 class="text-lg font-black text-slate-900">Nhập Sản Phẩm Thành Công!</h3>
                    <p class="text-xs text-slate-500 mt-0.5">Dữ liệu đã được lưu an toàn vào cơ sở dữ liệu MySQL và đồng bộ ảnh.</p>
                </div>
            </div>

            <!-- Result Metrics -->
            <div class="grid grid-cols-4 gap-2 text-center p-3 rounded-2xl bg-slate-50 border border-slate-100 text-xs">
                <div>
                    <span class="block text-[10px] text-slate-400 uppercase font-bold">Tổng</span>
                    <span id="resTotal" class="text-base font-black text-slate-800">0</span>
                </div>
                <div>
                    <span class="block text-[10px] text-emerald-600 uppercase font-bold">Thêm mới</span>
                    <span id="resCreated" class="text-base font-black text-emerald-600">0</span>
                </div>
                <div>
                    <span class="block text-[10px] text-indigo-600 uppercase font-bold">Cập nhật</span>
                    <span id="resUpdated" class="text-base font-black text-indigo-600">0</span>
                </div>
                <div>
                    <span class="block text-[10px] text-amber-600 uppercase font-bold">Bỏ qua</span>
                    <span id="resSkipped" class="text-base font-black text-amber-600">0</span>
                </div>
            </div>

            <div class="space-y-2 max-h-48 overflow-y-auto pr-1 text-xs" id="resItemsList">
                <!-- Dynamic Items -->
            </div>

            <div class="flex flex-col sm:flex-row items-center justify-end gap-3 pt-3 border-t border-slate-100">
                <button type="button" onclick="closeImportResultModal(); window.location.reload();" class="w-full sm:w-auto px-4 py-2 bg-slate-100 hover:bg-slate-200 text-slate-700 font-bold rounded-xl text-xs transition cursor-pointer">
                    Đóng lại
                </button>
                <a href="{{ route('products.index') }}" class="w-full sm:w-auto px-5 py-2 bg-indigo-600 hover:bg-indigo-700 text-white font-bold rounded-xl text-xs shadow-xs transition text-center">
                    Xem Quản lý Sản phẩm &rarr;
                </a>
            </div>
        </div>
    </div>

    @push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            updateSelectionCount();
        });

        // Chọn tất cả hoặc bỏ chọn tất cả
        function selectAllRows(select) {
            document.querySelectorAll('.row-checkbox:not(:disabled)').forEach(cb => {
                cb.checked = select;
            });
            const master = document.getElementById('masterCheckbox');
            if (master) master.checked = select;
            updateSelectionCount();
        }

        function toggleMasterCheckbox(master) {
            selectAllRows(master.checked);
        }

        function updateSelectionCount() {
            const checked = document.querySelectorAll('.row-checkbox:checked').length;
            const total = document.querySelectorAll('.row-checkbox').length;
            const badge = document.getElementById('selectedCountBadge');
            if (badge) {
                badge.textContent = `${checked} / ${total}`;
            }
        }

        // Lọc nhanh bảng xem trước
        function filterPreviewTable() {
            const query = (document.getElementById('tableFilterInput')?.value || '').toLowerCase().trim();
            document.querySelectorAll('.preview-row').forEach(row => {
                const text = row.textContent.toLowerCase();
                row.style.display = text.includes(query) ? '' : 'none';
            });
        }

        // Quét lại thư mục ảnh qua AJAX
        async function triggerScan(showToast = false) {
            const btn = document.getElementById('btnScanTop');
            const btnMain = document.getElementById('btnScanMain');
            if (btn) btn.disabled = true;
            if (btnMain) btnMain.disabled = true;

            try {
                const response = await fetch('{{ route('admin.product-importer.scan') }}', {
                    method: 'POST',
                    headers: {
                        'Accept': 'application/json',
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}'
                    },
                    body: JSON.stringify({})
                });

                const data = await response.json();
                if (data.success) {
                    if (showToast) {
                        alert('Quét thư mục ảnh thành công! Trang sẽ được làm mới để hiển thị danh sách mới nhất.');
                    }
                    window.location.reload();
                } else {
                    alert('Lỗi khi quét: ' + (data.message || 'Không thể quét thư mục.'));
                }
            } catch (err) {
                console.error(err);
                alert('Lỗi kết nối khi quét thư mục ảnh: ' + err.message);
            } finally {
                if (btn) btn.disabled = false;
                if (btnMain) btnMain.disabled = false;
            }
        }

        // Xem trước danh sách sản phẩm (Nút 1)
        function previewAllProducts() {
            const rows = document.querySelectorAll('.preview-row');
            if (rows.length === 0) {
                alert('Không có ảnh nào trong danh sách nhận diện.');
                return;
            }
            alert(`Đang xem trước ${rows.length} sản phẩm được nhận diện từ thư viện ảnh. Bạn có thể chỉnh sửa tên, danh mục và giá trực tiếp trên từng dòng trước khi nhấn xác nhận nhập.`);
        }

        // Thực hiện nhập hàng loạt vào hệ thống (Nút 2)
        async function executeBatchImport() {
            const selectedRows = Array.from(document.querySelectorAll('.preview-row')).filter(row => {
                const cb = row.querySelector('.row-checkbox');
                return cb && cb.checked && !cb.disabled;
            });

            if (selectedRows.length === 0) {
                alert('Vui lòng chọn ít nhất một sản phẩm hợp lệ để nhập vào hệ thống.');
                return;
            }

            const overwriteExisting = document.getElementById('overwriteExistingCheckbox')?.checked || false;

            if (!confirm(`Bạn có chắc chắn muốn nhập ${selectedRows.length} sản phẩm đã chọn vào hệ thống bán hàng không?`)) {
                return;
            }

            const btn = document.getElementById('btnConfirmImport');
            const btnText = document.getElementById('btnConfirmImportText');
            const btnSpinner = document.getElementById('btnConfirmImportSpinner');

            btn.disabled = true;
            btnSpinner.classList.remove('hidden');
            btnText.textContent = 'ĐANG XỬ LÝ NHẬP...';

            const productsPayload = selectedRows.map(row => {
                const filename = row.getAttribute('data-filename');
                const name = row.querySelector('.prod-name-input')?.value || filename;
                const categoryId = row.querySelector('.prod-category-select')?.value || null;
                const price = parseFloat(row.querySelector('.prod-price-input')?.value || 0);
                const stock = parseInt(row.querySelector('.prod-stock-input')?.value || 10, 10);

                return {
                    filename: filename,
                    name: name.trim(),
                    category_id: categoryId,
                    price: price,
                    stock: stock,
                    description: `Sản phẩm chính hãng nhận diện từ thư viện ảnh LYThin Store. Thông số kỹ thuật đang cập nhật.`
                };
            });

            try {
                const response = await fetch('{{ route('admin.product-importer.import') }}', {
                    method: 'POST',
                    headers: {
                        'Accept': 'application/json',
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}'
                    },
                    body: JSON.stringify({
                        products: productsPayload,
                        overwrite_existing: overwriteExisting
                    })
                });

                const resData = await response.json();

                if (response.ok && resData.success) {
                    showImportResultModal(resData.data);
                } else {
                    alert('Lỗi nhập sản phẩm: ' + (resData.message || 'Không thể nhập dữ liệu.'));
                }
            } catch (err) {
                console.error(err);
                alert('Đã xảy ra lỗi kết nối: ' + err.message);
            } finally {
                btn.disabled = false;
                btnSpinner.classList.add('hidden');
                btnText.textContent = '2. Xác nhận nhập vào hệ thống';
            }
        }

        // Modal Kết quả nhập
        function showImportResultModal(data) {
            document.getElementById('resTotal').textContent = data.total || 0;
            document.getElementById('resCreated').textContent = data.created || 0;
            document.getElementById('resUpdated').textContent = data.updated || 0;
            document.getElementById('resSkipped').textContent = data.skipped || 0;

            const listEl = document.getElementById('resItemsList');
            listEl.innerHTML = '';

            (data.items || []).forEach(item => {
                const div = document.createElement('div');
                div.className = 'p-2 rounded-lg bg-white border border-slate-200 flex items-center justify-between text-xs';
                
                let badge = '';
                if (item.status === 'created') {
                    badge = '<span class="text-emerald-600 font-bold bg-emerald-50 px-2 py-0.5 rounded">Đã thêm mới</span>';
                } else if (item.status === 'updated') {
                    badge = '<span class="text-indigo-600 font-bold bg-indigo-50 px-2 py-0.5 rounded">Đã cập nhật</span>';
                } else if (item.status === 'skipped') {
                    badge = '<span class="text-amber-600 font-bold bg-amber-50 px-2 py-0.5 rounded">Bỏ qua (Trùng)</span>';
                } else {
                    badge = '<span class="text-rose-600 font-bold bg-rose-50 px-2 py-0.5 rounded">Lỗi</span>';
                }

                div.innerHTML = `
                    <span class="font-bold text-slate-800 truncate mr-2">${item.name}</span>
                    <div class="flex items-center gap-2 shrink-0">
                        ${badge}
                        ${item.product_id ? `<a href="/products/${item.product_id}" target="_blank" class="text-indigo-600 font-semibold hover:underline">Xem &rarr;</a>` : ''}
                    </div>
                `;
                listEl.appendChild(div);
            });

            document.getElementById('importResultModal').classList.remove('hidden');
        }

        function closeImportResultModal() {
            document.getElementById('importResultModal').classList.add('hidden');
        }

        // Modal Phóng To Ảnh
        function openImageModal(imgUrl, title) {
            const modal = document.getElementById('imageZoomModal');
            const modalImg = document.getElementById('zoomModalImg');
            const modalTitle = document.getElementById('zoomModalTitle');

            if (modal && modalImg) {
                modalImg.src = imgUrl;
                if (modalTitle) modalTitle.textContent = title;
                modal.classList.remove('hidden');
            }
        }

        function closeImageModal() {
            const modal = document.getElementById('imageZoomModal');
            if (modal) modal.classList.add('hidden');
        }
    </script>
    @endpush
</x-app-layout>
