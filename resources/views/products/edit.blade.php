@extends('layouts.app') 
 
@section('title', 'Chỉnh sửa: ' . $product->name) 
 
@section('content') 
    <div class="max-w-3xl mx-auto bg-white p-8 rounded-xl border border-gray-200 shadow-sm"> 
        <h1 class="text-xl font-bold text-slate-900 mb-6 pb-3 border-b border-gray-100">Chỉnh sửa sản phẩm #{{ $product->id }}</h1> 
 
        <form id="editProductForm" action="{{ route('products.update', $product->id) }}" method="POST" enctype="multipart/form-data" class="space-y-5"> 
            @csrf 
            @method('PUT') 
 
            <div> 
                <label for="name" class="block text-sm font-semibold text-gray-700 mb-1">Tên sản phẩm (*):</label> 
                <input type="text" name="name" id="name" value="{{ old('name', $product->name) }}" required class="w-full px-3.5 py-2.5 border border-gray-300 rounded-lg text-sm focus:ring-indigo-500 focus:border-indigo-500"> 
                @error('name') <p class="text-xs text-red-600 mt-1">{{ $message }}</p> @enderror 
            </div> 

            <div> 
                <label for="category_id" class="block text-sm font-semibold text-gray-700 mb-1">Danh mục sản phẩm:</label> 
                <select name="category_id" id="category_id" class="w-full px-3.5 py-2.5 border border-gray-300 rounded-lg text-sm focus:ring-indigo-500 focus:border-indigo-500">
                    <option value="">-- Chọn danh mục (Không bắt buộc) --</option>
                    @foreach($categories ?? [] as $category)
                        <option value="{{ $category->id }}" {{ old('category_id', $product->category_id) == $category->id ? 'selected' : '' }}>
                            {{ $category->name }}
                        </option>
                    @endforeach
                </select>
                @error('category_id') <p class="text-xs text-red-600 mt-1">{{ $message }}</p> @enderror 
            </div> 

            <div> 
                <label class="block text-sm font-semibold text-gray-700 mb-1">Hình ảnh sản phẩm:</label> 
                <div class="p-4 rounded-xl border border-gray-200 bg-gray-50/50 space-y-4">
                    <div class="flex flex-col sm:flex-row items-start sm:items-center gap-4">
                        <!-- Preview Thumbnail -->
                        <div class="w-24 h-24 rounded-xl border border-gray-200 overflow-hidden bg-white flex items-center justify-center shrink-0 shadow-xs">
                            @if ($product->image_url)
                                <img id="image-preview" src="{{ $product->image_url }}" alt="{{ $product->name }}" class="w-full h-full object-cover">
                                <div id="image-placeholder" class="text-center p-2 text-gray-400 hidden">
                                    <svg class="w-6 h-6 mx-auto mb-1 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                                    </svg>
                                    <span class="text-[10px] block">Xem trước</span>
                                </div>
                            @else
                                <img id="image-preview" src="#" alt="Xem trước ảnh" class="w-full h-full object-cover hidden">
                                <div id="image-placeholder" class="text-center p-2 text-gray-400">
                                    <svg class="w-6 h-6 mx-auto mb-1 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                                    </svg>
                                    <span class="text-[10px] block">Chưa có ảnh</span>
                                </div>
                            @endif
                        </div>

                        <!-- 2 options: File upload OR Image URL -->
                        <div class="flex-1 w-full space-y-3">
                            <div>
                                <label for="image" class="block text-xs font-semibold text-gray-600 mb-1">Cách 1: Tải ảnh mới từ máy tính</label>
                                <input type="file" name="image" id="image" accept="image/*" class="w-full px-3 py-1.5 bg-white border border-gray-300 rounded-lg text-xs focus:ring-indigo-500 focus:border-indigo-500 file:mr-3 file:py-1 file:px-3 file:rounded-md file:border-0 file:text-xs file:font-semibold file:bg-indigo-50 file:text-indigo-700 hover:file:bg-indigo-100 cursor-pointer">
                                <p class="text-[11px] text-gray-500 mt-0.5">Chọn file mới nếu bạn muốn tải lên thay thế ảnh hiện tại.</p>
                            </div>

                            <div class="relative flex items-center justify-center">
                                <div class="border-t border-gray-200 w-full"></div>
                                <span class="bg-gray-50 px-2 text-[10px] font-bold uppercase text-gray-400 absolute">HOẶC</span>
                            </div>

                            <div>
                                <label for="image_url" class="block text-xs font-semibold text-gray-600 mb-1">Cách 2: Dán đường dẫn URL ảnh</label>
                                @php
                                    $defaultUrl = (str_starts_with($product->image ?? '', 'http')) ? $product->image : '';
                                @endphp
                                <input type="url" name="image_url" id="image_url" value="{{ old('image_url', $defaultUrl) }}" placeholder="https://example.com/hinh-anh.jpg" class="w-full px-3 py-2 bg-white border border-gray-300 rounded-lg text-sm focus:ring-indigo-500 focus:border-indigo-500">
                                <p class="text-[11px] text-gray-500 mt-0.5">Dán liên kết hình ảnh trực tiếp từ internet.</p>
                            </div>
                        </div>
                    </div>
                </div>
                @error('image') <p class="text-xs text-red-600 mt-1">{{ $message }}</p> @enderror 
                @error('image_url') <p class="text-xs text-red-600 mt-1">{{ $message }}</p> @enderror 
            </div> 

            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-1">Bộ sưu tập hình ảnh phụ (2-3 ảnh sản phẩm):</label>
                <div class="p-4 rounded-xl border border-gray-200 bg-gray-50/50 space-y-2.5">
                    @php
                        $existingGallery = is_array($product->gallery) ? $product->gallery : $product->gallery_urls;
                    @endphp
                    @for ($gIdx = 0; $gIdx < 3; $gIdx++)
                        <div class="flex items-center gap-2">
                            <span class="text-xs font-semibold text-gray-500 w-14 shrink-0">Ảnh {{ $gIdx + 1 }}:</span>
                            <input type="url" name="gallery_urls[]" value="{{ old("gallery_urls.{$gIdx}", $existingGallery[$gIdx] ?? '') }}" placeholder="https://example.com/anh-phu-{{ $gIdx + 1 }}.jpg" class="w-full px-3 py-2 bg-white border border-gray-300 rounded-lg text-xs focus:ring-indigo-500 focus:border-indigo-500">
                        </div>
                    @endfor
                    @error('gallery_urls.*') <p class="text-xs text-red-600 mt-1">{{ $message }}</p> @enderror
                </div>
            </div> 
 
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4"> 
                <div> 
                    <label for="price" class="block text-sm font-semibold text-gray-700 mb-1">Đơn giá (VNĐ) (*):</label> 
                    <input type="number" name="price" id="price" value="{{ old('price', $product->price) }}" required min="0" step="1000" class="w-full px-3.5 py-2.5 border border-gray-300 rounded-lg text-sm focus:ring-indigo-500 focus:border-indigo-500"> 
                    @error('price') <p class="text-xs text-red-600 mt-1">{{ $message }}</p> @enderror 
                </div> 
                <div> 
                    <label for="stock" class="block text-sm font-semibold text-gray-700 mb-1">Số lượng tồn kho:</label> 
                    <input type="number" name="stock" id="stock" value="{{ old('stock', $product->stock) }}" min="0" class="w-full px-3.5 py-2.5 border border-gray-300 rounded-lg text-sm focus:ring-indigo-500 focus:border-indigo-500"> 
                    @error('stock') <p class="text-xs text-red-600 mt-1">{{ $message }}</p> @enderror 
                </div> 
            </div> 
 
            <div> 
                <label for="description" class="block text-sm font-semibold text-gray-700 mb-1">Mô tả sản phẩm:</label> 
                <textarea name="description" id="description" rows="4" class="w-full px-3.5 py-2.5 border border-gray-300 rounded-lg text-sm focus:ring-indigo-500 focus:border-indigo-500">{{ old('description', $product->description) }}</textarea> 
                @error('description') <p class="text-xs text-red-600 mt-1">{{ $message }}</p> @enderror 
            </div> 
 
            <div class="flex items-center justify-end gap-3 pt-4 border-t border-gray-100"> 
                <a href="{{ route('products.index') }}" class="px-4 py-2 border border-gray-300 text-gray-700 text-sm font-semibold rounded-lg hover:bg-gray-50">Quay lại</a> 
                <button type="submit" class="px-5 py-2 bg-indigo-600 text-white text-sm font-semibold rounded-lg hover:bg-indigo-700 shadow-sm">Cập nhật thay đổi</button> 
            </div> 
        </form> 
    </div> 
@endsection 
 
@push('scripts') 
<script> 
    const fileInput = document.getElementById('image');
    const urlInput = document.getElementById('image_url');
    const preview = document.getElementById('image-preview');
    const placeholder = document.getElementById('image-placeholder');
    const originalSrc = "{{ $product->image_url ?? '' }}";

    function updatePreviewFromUrl(url) {
        if (url && (url.startsWith('http://') || url.startsWith('https://'))) {
            preview.src = url;
            preview.classList.remove('hidden');
            if (placeholder) placeholder.classList.add('hidden');
        } else if (!fileInput.files[0]) {
            if (originalSrc) {
                preview.src = originalSrc;
                preview.classList.remove('hidden');
                if (placeholder) placeholder.classList.add('hidden');
            } else {
                preview.src = '#';
                preview.classList.add('hidden');
                if (placeholder) placeholder.classList.remove('hidden');
            }
        }
    }

    fileInput?.addEventListener('change', function(e) { 
        const file = e.target.files[0]; 
        if (file) { 
            const reader = new FileReader(); 
            reader.onload = function(event) { 
                preview.src = event.target.result; 
                preview.classList.remove('hidden'); 
                if (placeholder) placeholder.classList.add('hidden'); 
            } 
            reader.readAsDataURL(file); 
            if (urlInput) urlInput.value = '';
        } else {
            updatePreviewFromUrl(urlInput ? urlInput.value.trim() : '');
        } 
    }); 

    urlInput?.addEventListener('input', function(e) {
        const url = e.target.value.trim();
        if (url) {
            if (fileInput) fileInput.value = '';
            updatePreviewFromUrl(url);
        } else {
            updatePreviewFromUrl('');
        }
    });

    // Submit handler via PUT /api/products/:id
    document.getElementById('editProductForm')?.addEventListener('submit', async function(e) {
        e.preventDefault();
        const form = this;
        const submitBtn = form.querySelector('button[type="submit"]');
        submitBtn.disabled = true;
        submitBtn.textContent = 'Đang lưu qua API...';

        const formData = new FormData(form);
        formData.append('_method', 'PUT');

        try {
            const res = await fetch('/api/products/{{ $product->id }}', {
                method: 'POST',
                headers: {
                    'Accept': 'application/json',
                    'X-Requested-With': 'XMLHttpRequest',
                    'X-HTTP-Method-Override': 'PUT'
                },
                body: formData
            });

            const data = await res.json();

            if (res.ok && (res.status === 200 || res.status === 201 || data.success)) {
                window.location.href = "{{ route('products.index') }}";
            } else {
                form.submit();
            }
        } catch (err) {
            form.submit();
        }
    });
</script> 
@endpush
