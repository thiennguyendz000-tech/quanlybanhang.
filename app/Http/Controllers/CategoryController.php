<?php

namespace App\Http\Controllers;

use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class CategoryController extends Controller
{
    /**
     * Danh sách danh mục sản phẩm
     */
    public function index(Request $request)
    {
        // Kết hợp đếm (COUNT) số sản phẩm tương đương SQL: COUNT(p.id) AS product_count
        $query = Category::withCount(['products', 'products as product_count']);

        if ($request->filled('search')) {
            $search = trim($request->input('search'));
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('description', 'like', "%{$search}%")
                    ->orWhere('slug', 'like', "%{$search}%");
            });
        }

        $categories = $query->latest()->paginate(10)->withQueryString();

        if ($request->wantsJson() || $request->is('api/*') || $request->ajax()) {
            return response()->json([
                'success' => true,
                'data' => $categories,
            ]);
        }

        return view('categories.index', compact('categories'));
    }

    /**
     * Hiển thị chi tiết danh mục
     */
    public function show(Category $category)
    {
        if (request()->wantsJson() || request()->is('api/*')) {
            return response()->json([
                'success' => true,
                'data' => $category->loadCount(['products', 'products as product_count']),
            ]);
        }

        return redirect()->route('categories.index');
    }

    /**
     * Form tạo mới danh mục
     */
    public function create()
    {
        return view('categories.create');
    }

    /**
     * Lưu danh mục mới (Hỗ trợ cả Web Form và RESTful API POST /api/categories)
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255|unique:categories,name',
            'slug' => 'nullable|string|max:255|unique:categories,slug',
            'description' => 'nullable|string|max:1000',
        ], [
            'name.required' => 'Tên danh mục không được để trống.',
            'name.unique' => 'Tên danh mục này đã tồn tại.',
            'slug.unique' => 'Mã Slug này đã tồn tại.',
            'description.max' => 'Mô tả không được vượt quá 1000 ký tự.',
        ]);

        if (empty($validated['slug'])) {
            $validated['slug'] = Str::slug($validated['name']);
        } else {
            $validated['slug'] = Str::slug($validated['slug']);
        }

        // Tự động đảm bảo tính duy nhất của slug nếu tự động sinh ra
        $originalSlug = $validated['slug'];
        $count = 1;
        while (Category::where('slug', $validated['slug'])->exists()) {
            $validated['slug'] = "{$originalSlug}-{$count}";
            $count++;
        }

        $category = Category::create($validated);

        if ($request->wantsJson() || $request->is('api/*') || $request->ajax()) {
            return response()->json([
                'success' => true,
                'message' => 'Thêm danh mục mới thành công!',
                'data' => $category,
            ], 201);
        }

        $redirectRoute = request()->is('admin/*') ? 'admin.categories.index' : 'categories.index';

        return redirect()->route($redirectRoute)->with('success', 'Đã thêm danh mục mới thành công!');
    }

    /**
     * Form chỉnh sửa danh mục
     */
    public function edit(Category $category)
    {
        return view('categories.edit', compact('category'));
    }

    /**
     * Cập nhật danh mục
     */
    public function update(Request $request, Category $category)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255|unique:categories,name,'.$category->id,
            'slug' => 'nullable|string|max:255|unique:categories,slug,'.$category->id,
            'description' => 'nullable|string|max:1000',
        ], [
            'name.required' => 'Tên danh mục không được để trống.',
            'name.unique' => 'Tên danh mục này đã tồn tại.',
            'slug.unique' => 'Mã Slug này đã tồn tại.',
            'description.max' => 'Mô tả không được vượt quá 1000 ký tự.',
        ]);

        if (empty($validated['slug'])) {
            $validated['slug'] = Str::slug($validated['name']);
        } else {
            $validated['slug'] = Str::slug($validated['slug']);
        }

        // Tự động đảm bảo tính duy nhất của slug ngoại trừ chính nó
        $originalSlug = $validated['slug'];
        $count = 1;
        while (Category::where('slug', $validated['slug'])->where('id', '!=', $category->id)->exists()) {
            $validated['slug'] = "{$originalSlug}-{$count}";
            $count++;
        }

        $category->update($validated);

        if ($request->wantsJson() || $request->is('api/*') || $request->ajax()) {
            return response()->json([
                'success' => true,
                'message' => 'Đã cập nhật danh mục thành công!',
                'data' => $category,
            ]);
        }

        $redirectRoute = request()->is('admin/*') ? 'admin.categories.index' : 'categories.index';

        return redirect()->route($redirectRoute)->with('success', 'Đã cập nhật danh mục thành công!');
    }

    /**
     * Xóa danh mục (Kiểm tra ràng buộc dữ liệu: Không cho phép xóa nếu có sản phẩm)
     */
    public function destroy(Category $category)
    {
        $productsCount = $category->products()->count();

        // Ràng buộc dữ liệu: Nếu số sản phẩm > 0 thì không cho phép xóa trực tiếp
        if ($productsCount > 0) {
            $message = 'Danh mục này đang chứa sản phẩm. Vui lòng chuyển các sản phẩm sang danh mục khác hoặc xóa sản phẩm trước khi xóa danh mục này để tránh làm rác/lỗi CSDL.';

            if (request()->wantsJson() || request()->is('api/*') || request()->ajax()) {
                return response()->json([
                    'success' => false,
                    'message' => $message,
                    'products_count' => $productsCount,
                ], 422);
            }

            $redirectRoute = request()->is('admin/*') ? 'admin.categories.index' : 'categories.index';

            return redirect()->route($redirectRoute)->with('error', $message);
        }

        // Nếu số sản phẩm == 0: Thực hiện xóa bản ghi
        $category->delete();

        if (request()->wantsJson() || request()->is('api/*') || request()->ajax()) {
            return response()->json([
                'success' => true,
                'message' => 'Đã xóa danh mục thành công!',
            ]);
        }

        $redirectRoute = request()->is('admin/*') ? 'admin.categories.index' : 'categories.index';

        return redirect()->route($redirectRoute)->with('success', 'Đã xóa danh mục thành công!');
    }

    /**
     * Danh sách danh mục sản phẩm dành cho khách hàng & người dùng
     */
    public function userIndex(Request $request)
    {
        $query = Category::withCount(['products', 'products as product_count'])
            ->with(['products' => function ($q) {
                $q->select('id', 'category_id', 'name', 'price', 'image', 'stock')->latest()->take(4);
            }]);

        if ($request->filled('search')) {
            $search = trim($request->input('search'));
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('description', 'like', "%{$search}%");
            });
        }

        $categories = $query->orderBy('name', 'asc')->get();

        if ($request->wantsJson() || $request->is('api/*') || $request->ajax()) {
            return response()->json([
                'success' => true,
                'data' => $categories,
            ]);
        }

        return view('categories.user', compact('categories'));
    }
}
