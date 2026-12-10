<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ProductController extends Controller
{
    /**
     * 1. Hiển thị danh sách sản phẩm (hỗ trợ lọc danh mục, lọc giá, tìm kiếm và sắp xếp)
     */
    public function index(Request $request)
    {
        $query = Product::with('category');

        // Tìm kiếm theo tên sản phẩm
        if ($request->filled('search')) {
            $keyword = trim($request->input('search'));
            $query->where('name', 'like', "%{$keyword}%");
        }

        // Lọc theo danh mục (hỗ trợ category hoặc category_id, theo ID hoặc slug)
        $categoryParam = $request->input('category') ?? $request->input('category_id');
        if (! empty($categoryParam) && $categoryParam !== 'all') {
            if (is_numeric($categoryParam)) {
                $query->where('category_id', $categoryParam);
            } else {
                $query->whereHas('category', function ($q) use ($categoryParam) {
                    $q->where('slug', $categoryParam);
                });
            }
        }

        // Lọc theo khoảng giá
        if ($request->filled('price_range')) {
            $priceRange = $request->input('price_range');
            if ($priceRange === 'under_10m') {
                $query->where('price', '<', 10000000);
            } elseif ($priceRange === '10m_to_20m') {
                $query->whereBetween('price', [10000000, 20000000]);
            } elseif ($priceRange === 'over_20m') {
                $query->where('price', '>', 20000000);
            }
        }

        // Lọc theo khoảng giá tuỳ chỉnh (min_price / max_price)
        if ($request->filled('min_price')) {
            $query->where('price', '>=', (float) $request->input('min_price'));
        }
        if ($request->filled('max_price')) {
            $query->where('price', '<=', (float) $request->input('max_price'));
        }

        // Sắp xếp
        $sort = $request->input('sort', 'latest');
        if ($sort === 'price_asc') {
            $query->orderBy('price', 'asc');
        } elseif ($sort === 'price_desc') {
            $query->orderBy('price', 'desc');
        } elseif ($sort === 'name_asc') {
            $query->orderBy('name', 'asc');
        } else {
            $query->latest();
        }

        $products = $query->get();
        $categories = Category::withCount('products')->get();

        if ($request->wantsJson() || $request->is('api/*')) {
            return response()->json([
                'success' => true,
                'data' => $products,
            ]);
        }

        return view('products.index', compact('products', 'categories'));
    }

    /**
     * 2. Hiển thị giao diện Form thêm sản phẩm mới
     */
    public function create()
    {
        $categories = Category::all();

        return view('products.create', compact('categories'));
    }

    /**
     * 3. Tiếp nhận, kiểm tra tính hợp lệ (Validation) và lưu sản phẩm mới
     */
    public function store(Request $request)
    {
        $imageRule = 'nullable';
        if ($request->hasFile('image')) {
            $imageRule = 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:2048';
        } elseif (is_string($request->input('image'))) {
            $imageRule = 'nullable|string|max:1000';
        }

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'category_id' => 'nullable|exists:categories,id',
            'price' => 'required|numeric|min:0',
            'stock' => 'nullable|integer|min:0',
            'description' => 'nullable|string',
            'image' => $imageRule,
            'image_url' => 'nullable|url|max:1000',
            'gallery_urls' => 'nullable|array|max:5',
            'gallery_urls.*' => 'nullable|url|max:1000',
        ], [
            'name.required' => 'Tên sản phẩm không được để trống.',
            'price.required' => 'Đơn giá không được để trống.',
            'price.numeric' => 'Đơn giá phải là số hợp lệ.',
            'stock.integer' => 'Số lượng tồn kho phải là số nguyên.',
            'image.image' => 'Tệp tải lên phải là hình ảnh.',
            'image.mimes' => 'Hình ảnh phải có định dạng: jpeg, png, jpg, gif, webp.',
            'image.max' => 'Dung lượng hình ảnh không được vượt quá 2MB.',
            'image_url.url' => 'Đường dẫn (URL) hình ảnh không hợp lệ.',
            'gallery_urls.*.url' => 'Đường dẫn (URL) hình ảnh phụ không hợp lệ.',
        ]);

        if ($request->hasFile('image')) {
            $validated['image'] = $request->file('image')->store('products', 'public');
        } elseif ($request->filled('image_url')) {
            $validated['image'] = $request->input('image_url');
        } elseif (is_string($request->input('image')) && ! empty($request->input('image'))) {
            $validated['image'] = $request->input('image');
        }
        unset($validated['image_url']);

        if (isset($validated['gallery_urls'])) {
            $filteredGallery = array_values(array_filter(
                array_map(fn ($u) => is_string($u) ? trim($u) : '', $validated['gallery_urls']),
                fn ($u) => $u !== ''
            ));
            $validated['gallery'] = $filteredGallery !== [] ? array_slice($filteredGallery, 0, 3) : null;
        }
        unset($validated['gallery_urls']);

        if (! isset($validated['stock'])) {
            $validated['stock'] = 0;
        }

        $product = Product::create($validated);

        if ($request->wantsJson() || $request->is('api/*')) {
            return response()->json([
                'success' => true,
                'message' => 'Thêm sản phẩm mới thành công!',
                'data' => $product->load('category'),
            ], 201);
        }

        return redirect()->route('products.index')->with('success', 'Thêm sản phẩm mới thành công!');
    }

    /**
     * 4. Xem chi tiết thông tin một sản phẩm
     */
    public function show($id)
    {
        $product = $id instanceof Product ? $id : Product::with('category')->findOrFail($id);

        if (request()->wantsJson() || request()->is('api/*')) {
            return response()->json([
                'success' => true,
                'data' => $product->load('category'),
            ]);
        }

        $relatedProducts = Product::with('category')
            ->where('id', '!=', $product->id)
            ->when($product->category_id, function ($q) use ($product) {
                $q->where('category_id', $product->category_id);
            })
            ->latest()
            ->take(4)
            ->get();

        return view('products.show', compact('product', 'relatedProducts'));
    }

    /**
     * 5. Hiển thị giao diện Form chỉnh sửa sản phẩm
     */
    public function edit($id)
    {
        $product = $id instanceof Product ? $id : Product::findOrFail($id);
        $categories = Category::all();

        return view('products.edit', compact('product', 'categories'));
    }

    /**
     * 6. Kiểm tra dữ liệu cập nhật và lưu thay đổi vào cơ sở dữ liệu
     */
    public function update(Request $request, $id)
    {
        $product = $id instanceof Product ? $id : Product::findOrFail($id);

        $imageRule = 'nullable';
        if ($request->hasFile('image')) {
            $imageRule = 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:2048';
        } elseif (is_string($request->input('image'))) {
            $imageRule = 'nullable|string|max:1000';
        }

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'category_id' => 'nullable|exists:categories,id',
            'price' => 'required|numeric|min:0',
            'stock' => 'nullable|integer|min:0',
            'description' => 'nullable|string',
            'image' => $imageRule,
            'image_url' => 'nullable|url|max:1000',
            'gallery_urls' => 'nullable|array|max:5',
            'gallery_urls.*' => 'nullable|url|max:1000',
        ], [
            'name.required' => 'Tên sản phẩm không được để trống.',
            'price.required' => 'Đơn giá không được để trống.',
            'price.numeric' => 'Đơn giá phải là số hợp lệ.',
            'stock.integer' => 'Số lượng tồn kho phải là số nguyên.',
            'image.image' => 'Tệp tải lên phải là hình ảnh.',
            'image.mimes' => 'Hình ảnh phải có định dạng: jpeg, png, jpg, gif, webp.',
            'image.max' => 'Dung lượng hình ảnh không được vượt quá 2MB.',
            'image_url.url' => 'Đường dẫn (URL) hình ảnh không hợp lệ.',
            'gallery_urls.*.url' => 'Đường dẫn (URL) hình ảnh phụ không hợp lệ.',
        ]);

        if ($request->hasFile('image')) {
            // Xóa ảnh cũ nếu có trong storage
            if ($product->image && ! str_starts_with($product->image, 'http') && Storage::disk('public')->exists($product->image)) {
                Storage::disk('public')->delete($product->image);
            }
            $validated['image'] = $request->file('image')->store('products', 'public');
        } elseif ($request->filled('image_url')) {
            if ($product->image && ! str_starts_with($product->image, 'http') && Storage::disk('public')->exists($product->image)) {
                Storage::disk('public')->delete($product->image);
            }
            $validated['image'] = $request->input('image_url');
        } elseif (is_string($request->input('image')) && ! empty($request->input('image'))) {
            $validated['image'] = $request->input('image');
        }
        unset($validated['image_url']);

        if ($request->has('gallery_urls')) {
            $filteredGallery = array_values(array_filter(
                array_map(fn ($u) => is_string($u) ? trim($u) : '', (array) ($validated['gallery_urls'] ?? [])),
                fn ($u) => $u !== ''
            ));
            $validated['gallery'] = $filteredGallery !== [] ? array_slice($filteredGallery, 0, 3) : null;
        }
        unset($validated['gallery_urls']);

        if (array_key_exists('stock', $validated) && $validated['stock'] === null) {
            $validated['stock'] = 0;
        }

        $product->update($validated);

        if ($request->wantsJson() || $request->is('api/*')) {
            return response()->json([
                'success' => true,
                'message' => 'Cập nhật sản phẩm thành công!',
                'data' => $product->fresh()->load('category'),
            ]);
        }

        return redirect()->route('products.index')->with('success', 'Cập nhật sản phẩm thành công!');
    }

    /**
     * 7. Xóa sản phẩm khỏi hệ thống
     */
    public function destroy($id)
    {
        $product = $id instanceof Product ? $id : Product::findOrFail($id);

        // Dọn dẹp tệp tin ảnh trong ổ đĩa trước khi xóa dữ liệu trong DB
        if ($product->image && Storage::disk('public')->exists($product->image)) {
            Storage::disk('public')->delete($product->image);
        }

        $product->delete();

        if (request()->wantsJson() || request()->is('api/*')) {
            return response()->json([
                'success' => true,
                'message' => 'Đã xóa sản phẩm thành công!',
            ]);
        }

        return redirect()->route('products.index')->with('success', 'Đã xóa sản phẩm thành công!');
    }
}
