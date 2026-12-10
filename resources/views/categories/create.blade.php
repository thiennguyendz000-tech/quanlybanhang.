<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between mb-6">
            <div>
                <!-- Breadcrumb -->
                <p class="text-xs text-slate-500 mb-1">
                    <a href="{{ route(request()->routeIs('admin.categories.*') ? 'admin.categories.index' : 'categories.index') }}" class="hover:text-indigo-600">Danh mục</a> / <span class="text-slate-800 font-medium">Thêm mới</span>
                </p>
                <!-- Title -->
                <h1 class="text-2xl font-bold text-slate-900">Thêm Danh mục mới</h1>
                <!-- Subtitle -->
                <p class="text-sm text-slate-500 mt-1">Tạo danh mục mới để phân loại và quản lý sản phẩm trong hệ thống</p>
            </div>
            <!-- Main Action Button (Nếu có) -->
            <a href="{{ route(request()->routeIs('admin.categories.*') ? 'admin.categories.index' : 'categories.index') }}" class="bg-indigo-600 hover:bg-indigo-700 text-white px-4 py-2.5 rounded-lg text-sm font-medium shadow-sm transition inline-flex items-center gap-1.5">
                &larr; Quay lại
            </a>
        </div>
    </x-slot>

    <div class="py-6">
        <div class="max-w-2xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white p-6 rounded-xl shadow-sm border border-gray-200">
                <form action="{{ route(request()->routeIs('admin.categories.*') ? 'admin.categories.store' : 'categories.store') }}" method="POST" class="space-y-5">
                    @csrf

                    <div>
                        <label for="name" class="block text-sm font-semibold text-gray-700 mb-1">
                            Tên danh mục <span class="text-red-500">*</span>
                        </label>
                        <input type="text" name="name" id="name" value="{{ old('name') }}" required placeholder="Ví dụ: Đồng hồ thông minh" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-indigo-500 focus:border-indigo-500 text-sm @error('name') border-red-500 @enderror">
                        @error('name')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <div class="flex items-center justify-between mb-1">
                            <label for="slug" class="block text-sm font-semibold text-gray-700">
                                Mã Slug (Đường dẫn) <span class="text-gray-400 font-normal text-xs">(tự động tạo)</span>
                            </label>
                            <span class="text-xs text-gray-400 font-mono">Ví dụ: dong-ho-thong-minh</span>
                        </div>
                        <div class="relative rounded-lg shadow-xs">
                            <div class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3">
                                <span class="text-gray-400 text-sm font-mono">/</span>
                            </div>
                            <input type="text" name="slug" id="slug" value="{{ old('slug') }}" placeholder="dong-ho-thong-minh" class="w-full pl-7 pr-4 py-2 border border-gray-300 rounded-lg focus:ring-indigo-500 focus:border-indigo-500 text-sm font-mono bg-gray-50/50 @error('slug') border-red-500 @enderror">
                        </div>
                        <p class="text-xs text-gray-500 mt-1">Tự động sinh từ tên danh mục dạng không dấu.</p>
                        @error('slug')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="description" class="block text-sm font-semibold text-gray-700 mb-1">
                            Mô tả danh mục
                        </label>
                        <textarea name="description" id="description" rows="4" placeholder="Mô tả ngắn gọn về nhóm danh mục này (ví dụ: Các dòng sản phẩm chính hãng, linh phụ kiện công nghệ)..." class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-indigo-500 focus:border-indigo-500 text-sm @error('description') border-red-500 @enderror">{{ old('description') }}</textarea>
                        @error('description')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="flex items-center justify-end gap-3 pt-4 border-t border-gray-100">
                        <a href="{{ route(request()->routeIs('admin.categories.*') ? 'admin.categories.index' : 'categories.index') }}" class="px-4 py-2 bg-gray-100 text-gray-700 rounded-lg text-sm font-medium hover:bg-gray-200 transition">
                            Hủy bỏ
                        </a>
                        <button type="submit" class="px-5 py-2 bg-indigo-600 hover:bg-indigo-700 text-white rounded-lg text-sm font-semibold shadow-sm transition">
                            Lưu danh mục
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    @push('scripts')
    <script>
        function toVietnameseSlug(str) {
            if (!str) return '';
            let slug = str.toLowerCase();
            slug = slug.replace(/á|à|ả|ã|ạ|ă|ắ|ằ|ẳ|ẵ|ặ|â|ấ|ầ|ẩ|ẫ|ậ/gi, 'a');
            slug = slug.replace(/é|è|ẻ|ẽ|ẹ|ê|ế|ề|ể|ễ|ệ/gi, 'e');
            slug = slug.replace(/i|í|ì|ỉ|ĩ|ị/gi, 'i');
            slug = slug.replace(/ó|ò|ỏ|õ|ọ|ô|ố|ồ|ổ|ỗ|ộ|ơ|ớ|ờ|ở|ỡ|ợ/gi, 'o');
            slug = slug.replace(/ú|ù|ủ|ũ|ụ|ư|ứ|ừ|ử|ữ|ự/gi, 'u');
            slug = slug.replace(/ý|ỳ|ỷ|ỹ|ỵ/gi, 'y');
            slug = slug.replace(/đ/gi, 'd');
            slug = slug.replace(/[^a-z0-9\s-]/g, '');
            slug = slug.replace(/[\s-]+/g, '-');
            slug = slug.replace(/^-+|-+$/g, '');
            return slug;
        }

        const nameInput = document.getElementById('name');
        const slugInput = document.getElementById('slug');
        let isSlugEdited = slugInput && slugInput.value.trim().length > 0;

        nameInput?.addEventListener('input', function() {
            if (!isSlugEdited && slugInput) {
                slugInput.value = toVietnameseSlug(this.value);
            }
        });

        slugInput?.addEventListener('input', function() {
            if (!this.value.trim()) {
                isSlugEdited = false;
                this.value = toVietnameseSlug(nameInput.value);
            } else {
                isSlugEdited = true;
            }
        });
    </script>
    @endpush
</x-app-layout>
