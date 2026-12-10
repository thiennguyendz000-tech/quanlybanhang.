<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between mb-6">
            <div>
                <!-- Breadcrumb -->
                <p class="text-xs text-slate-500 mb-1">Trang chủ / <span class="text-slate-800 font-medium">Danh mục</span></p>
                <!-- Title -->
                <h1 class="text-2xl font-bold text-slate-900">Quản lý Danh mục</h1>
                <!-- Subtitle -->
                <p class="text-sm text-slate-500 mt-1">Phân loại và quản lý các danh mục sản phẩm trong hệ thống</p>
            </div>
            <!-- Main Action Button (Nếu có) -->
            <button type="button" onclick="openAddCategoryModal()" id="btn-open-create-category-modal" class="bg-indigo-600 hover:bg-indigo-700 text-white px-4 py-2.5 rounded-lg text-sm font-medium shadow-sm transition inline-flex items-center gap-1.5 cursor-pointer">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                </svg>
                + Thêm mới
            </button>
        </div>
    </x-slot>

    <div class="py-6">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <!-- Toast notification container -->
            <div id="catToast" class="fixed top-5 right-5 z-50 hidden transition-all duration-300 transform translate-y-[-20px] opacity-0">
                <div class="flex items-center gap-3 px-4 py-3 bg-emerald-600 text-white rounded-xl shadow-xl border border-emerald-500 text-sm font-medium">
                    <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                    </svg>
                    <span id="catToastMsg">Đã cập nhật danh mục thành công!</span>
                </div>
            </div>

            <!-- 3. KHỐI TÌM KIẾM (Client/Server lọc theo Tên danh mục hoặc Mô tả ngắn) -->
            <div class="bg-white p-4 rounded-xl border border-slate-200/80 shadow-sm mb-6">
                <form method="GET" action="{{ route(request()->routeIs('admin.categories.*') ? 'admin.categories.index' : 'categories.index') }}" id="categorySearchForm" class="flex flex-col sm:flex-row gap-3">
                    <!-- Search Input với Icon tích hợp -->
                    <div class="relative flex-1">
                        <span class="absolute inset-y-0 left-0 flex items-center pl-3 pointer-events-none text-slate-400">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                            </svg>
                        </span>
                        <input type="text" 
                               name="search" 
                               id="category-search-input" 
                               value="{{ request('search') }}" 
                               placeholder="Tìm kiếm theo tên danh mục hoặc mô tả..." 
                               autocomplete="off"
                               class="w-full pl-9 pr-10 py-2 border border-slate-200 rounded-lg text-sm focus:outline-none focus:border-indigo-500">
                        @if(request('search'))
                            <a href="{{ route(request()->routeIs('admin.categories.*') ? 'admin.categories.index' : 'categories.index') }}" class="absolute inset-y-0 right-0 flex items-center pr-3 text-slate-400 hover:text-slate-600" title="Xóa từ khóa">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                                </svg>
                            </a>
                        @endif
                    </div>
                    <div class="flex gap-2">
                        <button type="submit" id="btn-search-category" class="px-5 py-2 bg-indigo-600 text-white rounded-lg text-sm font-semibold hover:bg-indigo-700 transition cursor-pointer flex items-center gap-1.5 shadow-sm">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                            </svg>
                            <span>Tìm kiếm</span>
                        </button>
                        @if(request('search'))
                            <a href="{{ route(request()->routeIs('admin.categories.*') ? 'admin.categories.index' : 'categories.index') }}" class="px-4 py-2 bg-gray-100 text-gray-700 rounded-lg text-sm font-medium hover:bg-gray-200 transition">
                                Xóa lọc
                            </a>
                        @endif
                    </div>
                </form>

                @if(request('search'))
                    <div class="mt-3 pt-3 border-t border-gray-100 flex items-center justify-between text-xs text-gray-500">
                        <div>
                            Kết quả tìm kiếm cho: <strong class="text-indigo-600 font-semibold">"{{ request('search') }}"</strong>
                            (Tìm thấy {{ $categories->total() }} danh mục)
                        </div>
                        <a href="{{ route(request()->routeIs('admin.categories.*') ? 'admin.categories.index' : 'categories.index') }}" class="text-gray-400 hover:text-red-600 hover:underline">
                            Xóa lọc
                        </a>
                    </div>
                @endif
            </div>

            <!-- Categories Table -->
            <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-slate-50 border-b border-slate-200">
                            <tr>
                                <th scope="col" class="px-6 py-3.5 text-left text-xs font-semibold text-slate-500 uppercase tracking-wider">ID</th>
                                <th scope="col" class="px-6 py-3.5 text-left text-xs font-semibold text-slate-500 uppercase tracking-wider">Tên danh mục</th>
                                <th scope="col" class="px-6 py-3.5 text-left text-xs font-semibold text-slate-500 uppercase tracking-wider">Mô tả ngắn</th>
                                <th scope="col" class="px-6 py-3.5 text-left text-xs font-semibold text-slate-500 uppercase tracking-wider">Số sản phẩm</th>
                                <th scope="col" class="px-6 py-3.5 text-right text-xs font-semibold text-slate-500 uppercase tracking-wider">Thao tác</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-200 bg-white" id="categoriesTableBody">
                            @forelse($categories as $category)
                                <tr class="hover:bg-gray-50 transition category-data-row" 
                                    id="category-row-{{ $category->id }}"
                                    data-name="{{ strtolower($category->name) }}"
                                    data-description="{{ strtolower($category->description ?? '') }}"
                                    data-slug="{{ strtolower($category->slug ?? '') }}">
                                    <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-500">
                                        #{{ $category->id }}
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <div class="text-sm font-bold text-gray-900" id="cat-name-cell-{{ $category->id }}">{{ $category->name }}</div>
                                        @if($category->slug)
                                            <div class="text-xs text-gray-400 font-mono mt-0.5" id="cat-slug-cell-{{ $category->id }}">/{{ $category->slug }}</div>
                                        @endif
                                    </td>
                                    <td class="px-6 py-4 text-sm text-gray-600 max-w-md">
                                        <span class="line-clamp-2" id="cat-desc-cell-{{ $category->id }}" title="{{ $category->description }}">
                                            {{ $category->description ?? 'Chưa có mô tả ngắn' }}
                                        </span>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <a href="{{ route(request()->routeIs('admin.categories.*') ? 'admin.products.index' : 'products.index', ['category' => $category->id]) }}" 
                                           class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-xs font-semibold bg-indigo-50 hover:bg-indigo-100 text-indigo-700 hover:text-indigo-900 border border-indigo-200 hover:border-indigo-300 transition group shadow-2xs hover:shadow-xs" 
                                            id="cat-products-count-badge-{{ $category->id }}"
                                            title="Xem {{ $category->products_count ?? $category->product_count ?? 0 }} sản phẩm thuộc danh mục {{ $category->name }}">
                                            <span>{{ $category->products_count ?? $category->product_count ?? 0 }} sản phẩm</span>
                                            <svg class="w-3 h-3 text-indigo-400 group-hover:text-indigo-700 group-hover:translate-x-0.5 transition-all" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                                            </svg>
                                        </a>
                                    </td>
                                    <td class="px-4 py-3 whitespace-nowrap text-right text-sm font-medium">
                                        <div class="inline-flex gap-1 justify-end">
                                            <!-- Nút "Sửa" mở Modal Chỉnh sửa danh mục -->
                                            <button type="button" 
                                                    onclick="openEditCategoryModal(@js([
                                                        'id' => $category->id,
                                                        'name' => $category->name,
                                                        'slug' => $category->slug,
                                                        'description' => $category->description ?? '',
                                                    ]))" 
                                                    id="btn-edit-category-{{ $category->id }}"
                                                    class="px-2.5 py-1 text-xs font-medium text-indigo-600 hover:bg-indigo-50 rounded-md transition cursor-pointer">
                                                Sửa
                                            </button>

                                            <!-- Nút "Xóa" kiểm tra số sản phẩm và mở Modal cảnh báo / xác nhận -->
                                            <button type="button" 
                                                    onclick="openDeleteCategoryModal(@js([
                                                        'id' => $category->id,
                                                        'name' => $category->name,
                                                        'products_count' => (int) ($category->products_count ?? $category->product_count ?? 0),
                                                    ]))"
                                                    id="btn-delete-category-{{ $category->id }}"
                                                    class="px-2.5 py-1 text-xs font-medium text-red-600 hover:bg-red-50 rounded-md transition cursor-pointer">
                                                Xóa
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="px-6 py-10 text-center text-gray-500">
                                        @if(request('search'))
                                            <div class="w-12 h-12 mx-auto mb-3 rounded-full bg-amber-50 text-amber-500 flex items-center justify-center">
                                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                                                </svg>
                                            </div>
                                            <p class="text-base font-bold text-gray-800 mb-1">Không tìm thấy danh mục nào phù hợp</p>
                                            <p class="text-sm text-gray-500 mb-4">Không có danh mục nào chứa từ khóa "<strong>{{ request('search') }}</strong>" trong Tên danh mục hoặc Mô tả ngắn.</p>
                                            <a href="{{ route(request()->routeIs('admin.categories.*') ? 'admin.categories.index' : 'categories.index') }}" class="inline-flex items-center px-4 py-2 bg-gray-800 hover:bg-gray-900 text-white text-xs font-semibold rounded-lg shadow-sm transition">
                                                &larr; Xem tất cả danh mục
                                            </a>
                                        @else
                                            <p class="text-base font-medium mb-1">Chưa có danh mục nào</p>
                                            <p class="text-sm text-gray-400 mb-3">Hãy thêm danh mục mới để phân loại các sản phẩm của bạn.</p>
                                            <button type="button" onclick="openAddCategoryModal()" class="inline-flex items-center px-4 py-2 bg-indigo-600 hover:bg-indigo-700 text-white text-xs font-semibold rounded-lg shadow-sm transition cursor-pointer">
                                                + Thêm danh mục mới
                                            </button>
                                        @endif
                                    </td>
                                </tr>
                            @endforelse

                            <!-- Dòng hiển thị khi lọc phía client không có kết quả trên trang này -->
                            <tr id="client-no-results-row" class="hidden">
                                <td colspan="5" class="px-6 py-10 text-center text-gray-500">
                                    <div class="w-12 h-12 mx-auto mb-3 rounded-full bg-amber-50 text-amber-500 flex items-center justify-center">
                                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                                        </svg>
                                    </div>
                                    <p class="text-base font-bold text-gray-800 mb-1">Không tìm thấy danh mục nào trên trang này</p>
                                    <p class="text-sm text-gray-500 mb-4">Không có danh mục nào trên trang hiện tại chứa từ khóa vừa nhập trong Tên danh mục hoặc Mô tả ngắn. Bạn có thể nhấn nút <strong class="text-gray-800">"Tìm kiếm"</strong> hoặc phím <kbd class="px-1.5 py-0.5 bg-gray-100 border border-gray-300 rounded text-xs font-mono">Enter</kbd> để tìm trên toàn bộ cơ sở dữ liệu.</p>
                                    <button type="submit" form="categorySearchForm" class="inline-flex items-center px-4 py-2 bg-indigo-600 hover:bg-indigo-700 text-white text-xs font-semibold rounded-lg shadow-sm transition cursor-pointer">
                                        Tìm kiếm trên toàn hệ thống &rarr;
                                    </button>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>

                @if($categories->hasPages())
                    <div class="p-4 border-t border-gray-200">
                        {{ $categories->links() }}
                    </div>
                @endif
            </div>
        </div>
    </div>

    <!-- 1. MODAL THÊM DANH MỤC MỚI -->
    <div id="addCategoryModal" onclick="if(event.target === this) closeAddCategoryModal()" class="fixed inset-0 z-50 overflow-y-auto bg-gray-900/60 backdrop-blur-xs flex items-center justify-center p-4 hidden" aria-labelledby="cat-modal-title" role="dialog" aria-modal="true">
        <div class="relative bg-white rounded-2xl max-w-lg w-full p-6 sm:p-7 shadow-2xl border border-gray-100 transform transition-all my-8">
            <!-- Modal Header -->
            <div class="flex items-center justify-between pb-4 mb-5 border-b border-gray-100">
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 rounded-xl bg-indigo-50 text-indigo-600 flex items-center justify-center shrink-0">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"/>
                        </svg>
                    </div>
                    <div>
                        <h3 class="text-lg font-bold text-gray-900" id="cat-modal-title">
                            Thêm danh mục mới
                        </h3>
                        <p class="text-xs text-gray-500 mt-0.5">
                            Gọi API <span class="font-mono text-indigo-600 font-semibold">POST /api/categories</span> để lưu bản ghi
                        </p>
                    </div>
                </div>
                <button type="button" onclick="closeAddCategoryModal()" class="text-gray-400 hover:text-gray-600 p-1.5 rounded-lg hover:bg-gray-100 transition cursor-pointer" title="Đóng modal (Esc)">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                    </svg>
                </button>
            </div>

            <!-- Modal Alert Box -->
            <div id="categoryModalAlert" class="hidden mb-4 p-3.5 rounded-xl text-sm"></div>

            <!-- Form Thêm -->
            <form id="addCategoryModalForm" onsubmit="handleCreateCategory(event)" class="space-y-4">
                @csrf

                <!-- 1. Tên danh mục (Ô nhập chữ, ví dụ: "Đồng hồ thông minh") -->
                <div>
                    <label for="modal_cat_name" class="block text-xs font-bold text-gray-700 uppercase tracking-wider mb-1.5">
                        Tên danh mục <span class="text-red-500">*</span>
                    </label>
                    <input type="text" id="modal_cat_name" name="name" required placeholder="Ví dụ: Đồng hồ thông minh" class="w-full px-3.5 py-2.5 border border-gray-300 rounded-xl text-sm focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition">
                    <p class="text-xs text-red-600 mt-1 hidden cat-field-error" id="error_cat_name"></p>
                </div>

                <!-- 2. Mã Slug (Tự động tạo ra dạng đường dẫn không dấu, ví dụ: dong-ho-thong-minh) -->
                <div>
                    <div class="flex items-center justify-between mb-1.5">
                        <label for="modal_cat_slug" class="block text-xs font-bold text-gray-700 uppercase tracking-wider">
                            Mã Slug <span class="text-gray-400 font-normal lowercase">(tự động tạo)</span>
                        </label>
                        <span class="text-[11px] text-gray-400 font-mono">Ví dụ: dong-ho-thong-minh</span>
                    </div>
                    <div class="relative rounded-xl shadow-xs">
                        <div class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3">
                            <span class="text-gray-400 text-xs font-mono">/</span>
                        </div>
                        <input type="text" id="modal_cat_slug" name="slug" placeholder="dong-ho-thong-minh" class="w-full pl-7 pr-3.5 py-2.5 border border-gray-300 rounded-xl text-sm font-mono text-gray-700 focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition bg-gray-50/50">
                    </div>
                    <p class="text-[11px] text-gray-500 mt-1">Đường dẫn tự động chuyển sang chữ thường không dấu. Bạn có thể giữ nguyên hoặc tùy chỉnh theo ý muốn.</p>
                    <p class="text-xs text-red-600 mt-1 hidden cat-field-error" id="error_cat_slug"></p>
                </div>

                <!-- 3. Mô tả ngắn (Textarea nhập thông tin mô tả danh mục) -->
                <div>
                    <label for="modal_cat_description" class="block text-xs font-bold text-gray-700 uppercase tracking-wider mb-1.5">
                        Mô tả ngắn
                    </label>
                    <textarea id="modal_cat_description" name="description" rows="3" placeholder="Nhập mô tả ngắn gọn về danh mục sản phẩm này..." class="w-full px-3.5 py-2.5 border border-gray-300 rounded-xl text-sm focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition"></textarea>
                    <p class="text-xs text-red-600 mt-1 hidden cat-field-error" id="error_cat_description"></p>
                </div>

                <!-- Nút bấm: "Hủy" và "Lưu danh mục" -->
                <div class="flex items-center justify-end gap-3 pt-4 border-t border-gray-100">
                    <button type="button" onclick="closeAddCategoryModal()" class="px-4 py-2.5 border border-gray-300 text-gray-700 text-xs font-bold uppercase tracking-wider rounded-xl hover:bg-gray-50 transition cursor-pointer">
                        Hủy
                    </button>
                    <button type="submit" id="cat_modal_submit_btn" class="inline-flex items-center gap-2 px-5 py-2.5 bg-indigo-600 hover:bg-indigo-700 active:bg-indigo-900 border border-transparent rounded-xl font-bold text-xs text-white uppercase tracking-wider focus:outline-none focus:ring-2 focus:ring-indigo-500 shadow-sm hover:shadow transition cursor-pointer disabled:opacity-50">
                        <svg id="cat_modal_spinner" class="animate-spin -ml-1 mr-1 h-4 w-4 text-white hidden" fill="none" viewBox="0 0 24 24">
                            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                            <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                        </svg>
                        <span id="cat_modal_btn_text">Lưu danh mục</span>
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- 2. MODAL SỬA DANH MỤC (BẬT KHI BẤM NÚT "SỬA" Ở BẤT KỲ DÒNG NÀO) -->
    <div id="editCategoryModal" onclick="if(event.target === this) closeEditCategoryModal()" class="fixed inset-0 z-50 overflow-y-auto bg-gray-900/60 backdrop-blur-xs flex items-center justify-center p-4 hidden" aria-labelledby="edit-cat-modal-title" role="dialog" aria-modal="true">
        <div class="relative bg-white rounded-2xl max-w-lg w-full p-6 sm:p-7 shadow-2xl border border-gray-100 transform transition-all my-8">
            <!-- Modal Header -->
            <div class="flex items-center justify-between pb-4 mb-5 border-b border-gray-100">
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 rounded-xl bg-amber-50 text-amber-600 flex items-center justify-center shrink-0">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                        </svg>
                    </div>
                    <div>
                        <h3 class="text-lg font-bold text-gray-900" id="edit-cat-modal-title">
                            Chỉnh sửa danh mục
                        </h3>
                        <p class="text-xs text-gray-500 mt-0.5">
                            Cập nhật qua API <span class="font-mono text-amber-600 font-semibold">PUT /api/categories/:id</span>
                        </p>
                    </div>
                </div>
                <button type="button" onclick="closeEditCategoryModal()" class="text-gray-400 hover:text-gray-600 p-1.5 rounded-lg hover:bg-gray-100 transition cursor-pointer" title="Đóng modal (Esc)">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                    </svg>
                </button>
            </div>

            <!-- Modal Alert Box -->
            <div id="editCategoryModalAlert" class="hidden mb-4 p-3.5 rounded-xl text-sm"></div>

            <!-- Form Sửa -->
            <form id="editCategoryModalForm" onsubmit="handleUpdateCategory(event)" class="space-y-4">
                @csrf
                <input type="hidden" id="edit_modal_cat_id" name="id">

                <!-- 1. Tên danh mục (Điền sẵn Tên hiện tại) -->
                <div>
                    <label for="edit_modal_cat_name" class="block text-xs font-bold text-gray-700 uppercase tracking-wider mb-1.5">
                        Tên danh mục <span class="text-red-500">*</span>
                    </label>
                    <input type="text" id="edit_modal_cat_name" name="name" required placeholder="Ví dụ: Đồng hồ thông minh" class="w-full px-3.5 py-2.5 border border-gray-300 rounded-xl text-sm focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition">
                    <p class="text-xs text-red-600 mt-1 hidden edit-cat-field-error" id="edit_error_cat_name"></p>
                </div>

                <!-- 2. Mã Slug (Điền sẵn Slug hiện tại) -->
                <div>
                    <div class="flex items-center justify-between mb-1.5">
                        <label for="edit_modal_cat_slug" class="block text-xs font-bold text-gray-700 uppercase tracking-wider">
                            Mã Slug <span class="text-gray-400 font-normal lowercase">(đường dẫn không dấu)</span>
                        </label>
                        <button type="button" onclick="regenerateEditSlug()" class="text-[11px] text-indigo-600 hover:text-indigo-800 font-medium hover:underline flex items-center gap-1 cursor-pointer">
                            <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/>
                            </svg>
                            Tạo lại từ tên
                        </button>
                    </div>
                    <div class="relative rounded-xl shadow-xs">
                        <div class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3">
                            <span class="text-gray-400 text-xs font-mono">/</span>
                        </div>
                        <input type="text" id="edit_modal_cat_slug" name="slug" placeholder="dong-ho-thong-minh" class="w-full pl-7 pr-3.5 py-2.5 border border-gray-300 rounded-xl text-sm font-mono text-gray-700 focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition bg-gray-50/50">
                    </div>
                    <p class="text-[11px] text-gray-500 mt-1">Đường dẫn dùng cho SEO và phân loại. Có thể chỉnh sửa theo nhu cầu.</p>
                    <p class="text-xs text-red-600 mt-1 hidden edit-cat-field-error" id="edit_error_cat_slug"></p>
                </div>

                <!-- 3. Mô tả ngắn (Điền sẵn Mô tả hiện tại) -->
                <div>
                    <label for="edit_modal_cat_description" class="block text-xs font-bold text-gray-700 uppercase tracking-wider mb-1.5">
                        Mô tả ngắn
                    </label>
                    <textarea id="edit_modal_cat_description" name="description" rows="3" placeholder="Nhập mô tả ngắn gọn về danh mục sản phẩm này..." class="w-full px-3.5 py-2.5 border border-gray-300 rounded-xl text-sm focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition"></textarea>
                    <p class="text-xs text-red-600 mt-1 hidden edit-cat-field-error" id="edit_error_cat_description"></p>
                </div>

                <!-- Nút bấm: "Hủy" và "Lưu" -->
                <div class="flex items-center justify-end gap-3 pt-4 border-t border-gray-100">
                    <button type="button" onclick="closeEditCategoryModal()" class="px-4 py-2.5 border border-gray-300 text-gray-700 text-xs font-bold uppercase tracking-wider rounded-xl hover:bg-gray-50 transition cursor-pointer">
                        Hủy
                    </button>
                    <button type="submit" id="edit_cat_modal_submit_btn" class="inline-flex items-center gap-2 px-5 py-2.5 bg-indigo-600 hover:bg-indigo-700 active:bg-indigo-900 border border-transparent rounded-xl font-bold text-xs text-white uppercase tracking-wider focus:outline-none focus:ring-2 focus:ring-indigo-500 shadow-sm hover:shadow transition cursor-pointer disabled:opacity-50">
                        <svg id="edit_cat_modal_spinner" class="animate-spin -ml-1 mr-1 h-4 w-4 text-white hidden" fill="none" viewBox="0 0 24 24">
                            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                            <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                        </svg>
                        <span id="edit_cat_modal_btn_text">Lưu</span>
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- 3. MODAL XÁC NHẬN XÓA & CẢNH BÁO RÀNG BUỘC SỐ SẢN PHẨM -->
    <div id="deleteCategoryModal" onclick="if(event.target === this) closeDeleteCategoryModal()" class="fixed inset-0 z-50 overflow-y-auto bg-gray-900/60 backdrop-blur-xs flex items-center justify-center p-4 hidden" aria-labelledby="delete-cat-modal-title" role="dialog" aria-modal="true">
        <div class="relative bg-white rounded-2xl max-w-md w-full p-6 sm:p-7 shadow-2xl border border-gray-100 transform transition-all my-8">
            <input type="hidden" id="delete_modal_cat_id">

            <!-- Alert Box trong Modal Xóa -->
            <div id="deleteCategoryModalAlert" class="hidden mb-4 p-3.5 rounded-xl text-sm"></div>

            <!-- TRƯỜNG HỢP 1: SỐ SẢN PHẨM > 0 -> CẢNH BÁO VÀ CHẶN XÓA TRỰC TIẾP -->
            <div id="delete_modal_blocked_section" class="space-y-4 hidden">
                <div class="w-14 h-14 mx-auto rounded-2xl bg-amber-100 text-amber-600 flex items-center justify-center shadow-xs">
                    <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
                    </svg>
                </div>
                <div class="text-center">
                    <h3 class="text-lg font-bold text-gray-900">
                        Không thể xóa danh mục này!
                    </h3>
                    <div class="text-xs text-amber-900 bg-amber-50 border border-amber-200 rounded-xl p-3.5 mt-3 text-left leading-relaxed">
                        <p class="font-bold mb-1">⚠️ Cảnh báo ràng buộc dữ liệu:</p>
                        <p>Danh mục này đang chứa sản phẩm. Vui lòng chuyển các sản phẩm sang danh mục khác hoặc xóa sản phẩm trước khi xóa danh mục này để tránh làm rác/lỗi CSDL.</p>
                    </div>
                    <div class="mt-3 p-3 bg-gray-50 rounded-xl text-xs text-gray-600 border border-gray-200 flex items-center justify-between">
                        <span class="truncate max-w-[200px]">Danh mục: <strong class="text-gray-900" id="delete_modal_blocked_name"></strong></span>
                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-bold bg-amber-100 text-amber-800">
                            <span id="delete_modal_products_count">0</span> sản phẩm
                        </span>
                    </div>
                </div>
                <div class="pt-4 border-t border-gray-100 flex items-center justify-end gap-3">
                    <button type="button" onclick="closeDeleteCategoryModal()" class="w-full sm:w-auto px-5 py-2.5 bg-gray-800 hover:bg-gray-900 text-white text-xs font-bold uppercase tracking-wider rounded-xl transition cursor-pointer">
                        Đã hiểu / Đóng
                    </button>
                </div>
            </div>

            <!-- TRƯỜNG HỢP 2: SỐ SẢN PHẨM == 0 -> HIỂN THỊ POPUP XÁC NHẬN XÓA -->
            <div id="delete_modal_confirm_section" class="space-y-4 hidden">
                <div class="w-14 h-14 mx-auto rounded-2xl bg-red-100 text-red-600 flex items-center justify-center shadow-xs">
                    <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                    </svg>
                </div>
                <div class="text-center">
                    <h3 class="text-lg font-bold text-gray-900">
                        Bạn có chắc muốn xóa danh mục này?
                    </h3>
                    <p class="text-sm text-gray-600 mt-2">
                        Danh mục: <strong class="text-gray-900" id="delete_modal_cat_name"></strong>
                    </p>
                    <p class="text-xs text-gray-400 mt-1">Danh mục này hiện không có sản phẩm nào liên kết. Hành động xóa này không thể hoàn tác.</p>
                </div>
                <div class="pt-4 border-t border-gray-100 flex items-center justify-end gap-3">
                    <button type="button" onclick="closeDeleteCategoryModal()" class="px-4 py-2.5 border border-gray-300 text-gray-700 text-xs font-bold uppercase tracking-wider rounded-xl hover:bg-gray-50 transition cursor-pointer">
                        Hủy
                    </button>
                    <button type="button" id="delete_cat_modal_submit_btn" onclick="confirmDeleteCategory()" class="inline-flex items-center gap-2 px-5 py-2.5 bg-red-600 hover:bg-red-700 active:bg-red-900 border border-transparent rounded-xl font-bold text-xs text-white uppercase tracking-wider focus:outline-none focus:ring-2 focus:ring-red-500 shadow-sm hover:shadow transition cursor-pointer disabled:opacity-50">
                        <svg id="delete_cat_modal_spinner" class="animate-spin -ml-1 mr-1 h-4 w-4 text-white hidden" fill="none" viewBox="0 0 24 24">
                            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                            <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                        </svg>
                        <span id="delete_cat_modal_btn_text">Xác nhận xóa</span>
                    </button>
                </div>
            </div>
        </div>
    </div>

    @push('scripts')
    <script>
        // Chuyển đổi chuỗi tiếng Việt có dấu thành dạng đường dẫn không dấu (Slug)
        // Ví dụ: "Đồng hồ thông minh" -> "dong-ho-thong-minh"
        function toVietnameseSlug(str) {
            if (!str) return '';
            let slug = str.toLowerCase();

            // Chuyển đổi các ký tự có dấu thành không dấu
            slug = slug.replace(/á|à|ả|ã|ạ|ă|ắ|ằ|ẳ|ẵ|ặ|â|ấ|ầ|ẩ|ẫ|ậ/gi, 'a');
            slug = slug.replace(/é|è|ẻ|ẽ|ẹ|ê|ế|ề|ể|ễ|ệ/gi, 'e');
            slug = slug.replace(/i|í|ì|ỉ|ĩ|ị/gi, 'i');
            slug = slug.replace(/ó|ò|ỏ|õ|ọ|ô|ố|ồ|ổ|ỗ|ộ|ơ|ớ|ờ|ở|ỡ|ợ/gi, 'o');
            slug = slug.replace(/ú|ù|ủ|ũ|ụ|ư|ứ|ừ|ử|ữ|ự/gi, 'u');
            slug = slug.replace(/ý|ỳ|ỷ|ỹ|ỵ/gi, 'y');
            slug = slug.replace(/đ/gi, 'd');

            // Xóa ký tự đặc biệt, chỉ giữ chữ cái, số và khoảng trắng / gạch ngang
            slug = slug.replace(/[^a-z0-9\s-]/g, '');

            // Thay khoảng trắng và nhiều dấu gạch ngang liên tiếp thành 1 dấu gạch ngang
            slug = slug.replace(/[\s-]+/g, '-');

            // Xóa dấu gạch ngang ở đầu và cuối
            slug = slug.replace(/^-+|-+$/g, '');

            return slug;
        }

        // ============================================
        // 1. LOGIC MODAL THÊM DANH MỤC
        // ============================================
        let isCatSlugManuallyEdited = false;
        const catNameInput = document.getElementById('modal_cat_name');
        const catSlugInput = document.getElementById('modal_cat_slug');

        // Tự động đồng bộ Slug khi người dùng gõ Tên danh mục trong Modal Thêm
        catNameInput?.addEventListener('input', function() {
            if (!isCatSlugManuallyEdited) {
                catSlugInput.value = toVietnameseSlug(this.value);
            }
        });

        catSlugInput?.addEventListener('input', function() {
            if (!this.value.trim()) {
                isCatSlugManuallyEdited = false;
                this.value = toVietnameseSlug(catNameInput.value);
            } else {
                isCatSlugManuallyEdited = true;
            }
        });

        function openAddCategoryModal() {
            const modal = document.getElementById('addCategoryModal');
            if (!modal) return;

            document.getElementById('addCategoryModalForm')?.reset();
            isCatSlugManuallyEdited = false;
            clearCatModalErrors();
            hideCatModalAlert();

            modal.classList.remove('hidden');
            document.body.style.overflow = 'hidden';

            setTimeout(() => {
                document.getElementById('modal_cat_name')?.focus();
            }, 100);
        }

        function closeAddCategoryModal() {
            const modal = document.getElementById('addCategoryModal');
            if (!modal) return;

            modal.classList.add('hidden');
            document.body.style.overflow = '';
        }

        function clearCatModalErrors() {
            document.querySelectorAll('.cat-field-error').forEach(el => {
                el.textContent = '';
                el.classList.add('hidden');
            });
            document.querySelectorAll('#addCategoryModalForm input, #addCategoryModalForm textarea').forEach(input => {
                input.classList.remove('border-red-500', 'focus:ring-red-500', 'focus:border-red-500');
            });
        }

        function showCatFieldError(field, message) {
            const errorEl = document.getElementById('error_cat_' + field);
            const inputEl = document.getElementById('modal_cat_' + field);

            if (errorEl) {
                errorEl.textContent = message;
                errorEl.classList.remove('hidden');
            }
            if (inputEl) {
                inputEl.classList.add('border-red-500', 'focus:ring-red-500', 'focus:border-red-500');
            }
        }

        function showCatModalAlert(message, type = 'error') {
            const alertBox = document.getElementById('categoryModalAlert');
            if (!alertBox) return;

            alertBox.className = 'mb-4 p-3.5 rounded-xl text-sm ' + (
                type === 'success' 
                    ? 'bg-emerald-50 text-emerald-800 border border-emerald-200' 
                    : 'bg-red-50 text-red-800 border border-red-200'
            );
            alertBox.innerHTML = message;
            alertBox.classList.remove('hidden');
        }

        function hideCatModalAlert() {
            const alertBox = document.getElementById('categoryModalAlert');
            if (alertBox) {
                alertBox.classList.add('hidden');
                alertBox.innerHTML = '';
            }
        }

        async function handleCreateCategory(event) {
            event.preventDefault();
            clearCatModalErrors();
            hideCatModalAlert();

            const name = document.getElementById('modal_cat_name').value.trim();
            const slug = document.getElementById('modal_cat_slug').value.trim();
            const description = document.getElementById('modal_cat_description').value.trim();

            if (!name) {
                showCatFieldError('name', 'Tên danh mục không được để trống.');
                return;
            }

            const submitBtn = document.getElementById('cat_modal_submit_btn');
            const btnSpinner = document.getElementById('cat_modal_spinner');
            const btnText = document.getElementById('cat_modal_btn_text');

            submitBtn.disabled = true;
            btnSpinner?.classList.remove('hidden');
            btnText.textContent = 'Đang lưu...';

            const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');

            try {
                const response = await fetch('/api/categories', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': csrfToken || ''
                    },
                    body: JSON.stringify({
                        name: name,
                        slug: slug || undefined,
                        description: description || undefined
                    })
                });

                const data = await response.json();

                if (response.ok && data.success) {
                    showCatModalAlert(data.message || 'Thêm danh mục mới thành công!', 'success');
                    showToast('Đã thêm danh mục: ' + data.data.name);

                    setTimeout(() => {
                        closeAddCategoryModal();
                        window.location.reload();
                    }, 500);
                } else if (response.status === 422) {
                    if (data.errors) {
                        if (data.errors.name) showCatFieldError('name', data.errors.name[0]);
                        if (data.errors.slug) showCatFieldError('slug', data.errors.slug[0]);
                        if (data.errors.description) showCatFieldError('description', data.errors.description[0]);
                    } else {
                        showCatModalAlert(data.message || 'Dữ liệu nhập không hợp lệ.', 'error');
                    }
                } else {
                    showCatModalAlert(data.message || 'Đã có lỗi xảy ra từ máy chủ.', 'error');
                }
            } catch (err) {
                console.error('Lỗi khi gọi API POST /api/categories:', err);
                showCatModalAlert('Không thể kết nối đến máy chủ. Vui lòng kiểm tra lại mạng!', 'error');
            } finally {
                submitBtn.disabled = false;
                btnSpinner?.classList.add('hidden');
                btnText.textContent = 'Lưu danh mục';
            }
        }

        // ============================================
        // 2. LOGIC MODAL SỬA DANH MỤC (NÚT "SỬA")
        // ============================================
        let editCatSlugAutoSync = false;
        const editCatNameInput = document.getElementById('edit_modal_cat_name');
        const editCatSlugInput = document.getElementById('edit_modal_cat_slug');

        // Bật Modal sửa, điền sẵn thông tin hiện tại của danh mục đó (Tên, Slug, Mô tả)
        function openEditCategoryModal(category) {
            const modal = document.getElementById('editCategoryModal');
            if (!modal || !category) return;

            clearEditCatModalErrors();
            hideEditCatModalAlert();

            document.getElementById('edit_modal_cat_id').value = category.id || '';
            document.getElementById('edit_modal_cat_name').value = category.name || '';
            document.getElementById('edit_modal_cat_slug').value = category.slug || '';
            document.getElementById('edit_modal_cat_description').value = category.description || '';

            editCatSlugAutoSync = false;

            modal.classList.remove('hidden');
            document.body.style.overflow = 'hidden';

            setTimeout(() => {
                document.getElementById('edit_modal_cat_name')?.focus();
            }, 100);
        }

        function closeEditCategoryModal() {
            const modal = document.getElementById('editCategoryModal');
            if (!modal) return;

            modal.classList.add('hidden');
            document.body.style.overflow = '';
        }

        function regenerateEditSlug() {
            const nameVal = document.getElementById('edit_modal_cat_name').value;
            document.getElementById('edit_modal_cat_slug').value = toVietnameseSlug(nameVal);
            editCatSlugAutoSync = false;
        }

        editCatNameInput?.addEventListener('input', function() {
            if (editCatSlugAutoSync) {
                editCatSlugInput.value = toVietnameseSlug(this.value);
            }
        });

        editCatSlugInput?.addEventListener('input', function() {
            if (!this.value.trim()) {
                editCatSlugAutoSync = true;
                this.value = toVietnameseSlug(editCatNameInput.value);
            } else {
                editCatSlugAutoSync = false;
            }
        });

        function clearEditCatModalErrors() {
            document.querySelectorAll('.edit-cat-field-error').forEach(el => {
                el.textContent = '';
                el.classList.add('hidden');
            });
            document.querySelectorAll('#editCategoryModalForm input, #editCategoryModalForm textarea').forEach(input => {
                input.classList.remove('border-red-500', 'focus:ring-red-500', 'focus:border-red-500');
            });
        }

        function showEditCatFieldError(field, message) {
            const errorEl = document.getElementById('edit_error_cat_' + field);
            const inputEl = document.getElementById('edit_modal_cat_' + field);

            if (errorEl) {
                errorEl.textContent = message;
                errorEl.classList.remove('hidden');
            }
            if (inputEl) {
                inputEl.classList.add('border-red-500', 'focus:ring-red-500', 'focus:border-red-500');
            }
        }

        function showEditCatModalAlert(message, type = 'error') {
            const alertBox = document.getElementById('editCategoryModalAlert');
            if (!alertBox) return;

            alertBox.className = 'mb-4 p-3.5 rounded-xl text-sm ' + (
                type === 'success' 
                    ? 'bg-emerald-50 text-emerald-800 border border-emerald-200' 
                    : 'bg-red-50 text-red-800 border border-red-200'
            );
            alertBox.innerHTML = message;
            alertBox.classList.remove('hidden');
        }

        function hideEditCatModalAlert() {
            const alertBox = document.getElementById('editCategoryModalAlert');
            if (alertBox) {
                alertBox.classList.add('hidden');
                alertBox.innerHTML = '';
            }
        }

        // Bấm "Lưu" -> Gửi request PUT /api/categories/:id để cập nhật Database
        async function handleUpdateCategory(event) {
            event.preventDefault();
            clearEditCatModalErrors();
            hideEditCatModalAlert();

            const id = document.getElementById('edit_modal_cat_id').value;
            const name = document.getElementById('edit_modal_cat_name').value.trim();
            const slug = document.getElementById('edit_modal_cat_slug').value.trim();
            const description = document.getElementById('edit_modal_cat_description').value.trim();

            if (!name) {
                showEditCatFieldError('name', 'Tên danh mục không được để trống.');
                return;
            }

            const submitBtn = document.getElementById('edit_cat_modal_submit_btn');
            const btnSpinner = document.getElementById('edit_cat_modal_spinner');
            const btnText = document.getElementById('edit_cat_modal_btn_text');

            submitBtn.disabled = true;
            btnSpinner?.classList.remove('hidden');
            btnText.textContent = 'Đang lưu...';

            const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');

            try {
                const response = await fetch(`/api/categories/${id}`, {
                    method: 'PUT',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': csrfToken || ''
                    },
                    body: JSON.stringify({
                        name: name,
                        slug: slug || undefined,
                        description: description || undefined
                    })
                });

                const data = await response.json();

                if (response.ok && data.success) {
                    showEditCatModalAlert(data.message || 'Đã cập nhật danh mục thành công!', 'success');
                    showToast('Đã cập nhật: ' + data.data.name);

                    // Đóng modal sau 500ms và tải lại trang để hiển thị thông tin cập nhật mới nhất
                    setTimeout(() => {
                        closeEditCategoryModal();
                        window.location.reload();
                    }, 500);
                } else if (response.status === 422) {
                    if (data.errors) {
                        if (data.errors.name) showEditCatFieldError('name', data.errors.name[0]);
                        if (data.errors.slug) showEditCatFieldError('slug', data.errors.slug[0]);
                        if (data.errors.description) showEditCatFieldError('description', data.errors.description[0]);
                    } else {
                        showEditCatModalAlert(data.message || 'Dữ liệu nhập không hợp lệ.', 'error');
                    }
                } else {
                    showEditCatModalAlert(data.message || 'Đã có lỗi xảy ra từ máy chủ.', 'error');
                }
            } catch (err) {
                console.error('Lỗi khi gọi API PUT /api/categories/:id:', err);
                showEditCatModalAlert('Không thể kết nối đến máy chủ. Vui lòng kiểm tra lại mạng!', 'error');
            } finally {
                submitBtn.disabled = false;
                btnSpinner?.classList.add('hidden');
                btnText.textContent = 'Lưu';
            }
        }

        // ============================================
        // 3. LOGIC NÚT "XÓA" & RÀNG BUỘC SỐ SẢN PHẨM
        // ============================================
        function openDeleteCategoryModal(category) {
            const modal = document.getElementById('deleteCategoryModal');
            if (!modal || !category) return;

            hideDeleteCatModalAlert();

            const id = category.id;
            const name = category.name;
            const count = parseInt(category.products_count || 0, 10);

            document.getElementById('delete_modal_cat_id').value = id;
            document.getElementById('delete_modal_cat_name').textContent = name;
            document.getElementById('delete_modal_blocked_name').textContent = name;
            document.getElementById('delete_modal_products_count').textContent = count;

            const blockedSection = document.getElementById('delete_modal_blocked_section');
            const confirmSection = document.getElementById('delete_modal_confirm_section');

            if (count > 0) {
                // NẾU SỐ SẢN PHẨM > 0: Không cho phép xóa trực tiếp và hiển thị cảnh báo
                blockedSection.classList.remove('hidden');
                confirmSection.classList.add('hidden');
            } else {
                // NẾU SỐ SẢN PHẨM == 0: Hiển thị popup xác nhận: "Bạn có chắc muốn xóa danh mục này?"
                blockedSection.classList.add('hidden');
                confirmSection.classList.remove('hidden');
            }

            modal.classList.remove('hidden');
            document.body.style.overflow = 'hidden';
        }

        function closeDeleteCategoryModal() {
            const modal = document.getElementById('deleteCategoryModal');
            if (!modal) return;

            modal.classList.add('hidden');
            document.body.style.overflow = '';
        }

        function showDeleteCatModalAlert(message, type = 'error') {
            const alertBox = document.getElementById('deleteCategoryModalAlert');
            if (!alertBox) return;

            alertBox.className = 'mb-4 p-3.5 rounded-xl text-sm ' + (
                type === 'success' 
                    ? 'bg-emerald-50 text-emerald-800 border border-emerald-200' 
                    : 'bg-red-50 text-red-800 border border-red-200'
            );
            alertBox.innerHTML = message;
            alertBox.classList.remove('hidden');
        }

        function hideDeleteCatModalAlert() {
            const alertBox = document.getElementById('deleteCategoryModalAlert');
            if (alertBox) {
                alertBox.classList.add('hidden');
                alertBox.innerHTML = '';
            }
        }

        // NẾU SỐ SẢN PHẨM == 0: Gửi request DELETE /api/categories/:id để xóa bản ghi
        async function confirmDeleteCategory() {
            const id = document.getElementById('delete_modal_cat_id').value;
            if (!id) return;

            hideDeleteCatModalAlert();

            const submitBtn = document.getElementById('delete_cat_modal_submit_btn');
            const btnSpinner = document.getElementById('delete_cat_modal_spinner');
            const btnText = document.getElementById('delete_cat_modal_btn_text');

            submitBtn.disabled = true;
            btnSpinner?.classList.remove('hidden');
            btnText.textContent = 'Đang xóa...';

            const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');

            try {
                const response = await fetch(`/api/categories/${id}`, {
                    method: 'DELETE',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': csrfToken || ''
                    }
                });

                const data = await response.json();

                if (response.ok && data.success) {
                    showToast('Đã xóa danh mục thành công!');

                    // Đóng modal và tải lại trang để cập nhật danh sách
                    setTimeout(() => {
                        closeDeleteCategoryModal();
                        window.location.reload();
                    }, 400);
                } else {
                    // Nếu máy chủ báo lỗi (ví dụ có sản phẩm phát sinh hoặc lỗi CSDL)
                    showDeleteCatModalAlert(data.message || 'Không thể xóa danh mục này.', 'error');
                }
            } catch (err) {
                console.error('Lỗi khi gọi DELETE /api/categories/:id:', err);
                showDeleteCatModalAlert('Không thể kết nối đến máy chủ. Vui lòng thử lại sau!', 'error');
            } finally {
                submitBtn.disabled = false;
                btnSpinner?.classList.add('hidden');
                btnText.textContent = 'Xác nhận xóa';
            }
        }

        // ============================================
        // 4. LOGIC TÌM KIẾM CLIENT & SERVER
        // ============================================
        const categorySearchInput = document.getElementById('category-search-input');

        function filterCategoriesClientSide(keyword) {
            const term = (keyword || '').toLowerCase().trim();
            const rows = document.querySelectorAll('.category-data-row');
            let visibleCount = 0;

            rows.forEach(row => {
                const name = row.getAttribute('data-name') || '';
                const desc = row.getAttribute('data-description') || '';
                const slug = row.getAttribute('data-slug') || '';

                if (!term || name.includes(term) || desc.includes(term) || slug.includes(term)) {
                    row.style.display = '';
                    visibleCount++;
                } else {
                    row.style.display = 'none';
                }
            });

            const noResultsRow = document.getElementById('client-no-results-row');
            if (noResultsRow) {
                if (visibleCount === 0 && rows.length > 0 && term) {
                    noResultsRow.classList.remove('hidden');
                } else {
                    noResultsRow.classList.add('hidden');
                }
            }
        }

        // Lọc tức thì phía client khi người dùng gõ từ khóa
        categorySearchInput?.addEventListener('input', function(e) {
            filterCategoriesClientSide(e.target.value);
        });

        // ============================================
        // 5. TIỆN ÍCH CHUNG
        // ============================================
        // Đóng các modal khi bấm phím Escape
        document.addEventListener('keydown', function(e) {
            if (e.key === 'Escape') {
                closeAddCategoryModal();
                closeEditCategoryModal();
                closeDeleteCategoryModal();
            }
        });

        // Hiển thị Toast thông báo nhanh
        function showToast(message) {
            const toast = document.getElementById('catToast');
            const msgEl = document.getElementById('catToastMsg');
            if (toast && msgEl) {
                msgEl.textContent = message;
                toast.classList.remove('hidden');
                setTimeout(() => {
                    toast.classList.remove('translate-y-[-20px]', 'opacity-0');
                }, 10);
                setTimeout(() => {
                    toast.classList.add('translate-y-[-20px]', 'opacity-0');
                    setTimeout(() => toast.classList.add('hidden'), 300);
                }, 3000);
            }
        }
    </script>
    @endpush
</x-app-layout>
