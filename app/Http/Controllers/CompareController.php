<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CompareController extends Controller
{
    /**
     * Hiển thị trang so sánh sản phẩm.
     */
    public function index(Request $request): View
    {
        $rawIds = $request->input('ids', session('compare_products', []));

        if (is_string($rawIds)) {
            $productIds = array_filter(array_map('intval', explode(',', $rawIds)));
        } elseif (is_array($rawIds)) {
            $productIds = array_filter(array_map('intval', $rawIds));
        } else {
            $productIds = [];
        }

        // Giới hạn tối đa 4 sản phẩm để bố cục so sánh trực quan và đẹp mắt nhất
        $productIds = array_slice(array_unique($productIds), 0, 4);

        $selectedProducts = collect();
        if (! empty($productIds)) {
            $fetched = Product::with('category')->whereIn('id', $productIds)->get()->keyBy('id');
            // Giữ đúng thứ tự sắp xếp theo danh sách người dùng chọn
            foreach ($productIds as $id) {
                if (isset($fetched[$id])) {
                    $selectedProducts->push($fetched[$id]);
                }
            }
        }

        // Lấy danh sách tất cả sản phẩm để chọn thêm vào bảng so sánh
        $allProducts = Product::with('category')->orderBy('category_id')->orderBy('name')->get();
        $categories = Category::withCount('products')->get();

        return view('compare.index', compact('selectedProducts', 'allProducts', 'categories', 'productIds'));
    }

    /**
     * Thêm sản phẩm vào danh sách so sánh.
     */
    public function add(Request $request, Product $product): JsonResponse|RedirectResponse
    {
        $compareList = session('compare_products', []);

        if (! in_array($product->id, $compareList, true)) {
            if (count($compareList) >= 4) {
                if ($request->wantsJson() || $request->ajax()) {
                    return response()->json([
                        'success' => false,
                        'message' => 'Bạn chỉ có thể so sánh tối đa 4 sản phẩm cùng lúc.',
                        'ids' => $compareList,
                    ], 422);
                }

                return back()->with('error', 'Bạn chỉ có thể so sánh tối đa 4 sản phẩm cùng lúc.');
            }

            $compareList[] = $product->id;
            session(['compare_products' => $compareList]);
        }

        if ($request->wantsJson() || $request->ajax()) {
            return response()->json([
                'success' => true,
                'message' => 'Đã thêm "'.$product->name.'" vào danh sách so sánh.',
                'count' => count($compareList),
                'ids' => $compareList,
            ]);
        }

        return redirect()->route('compare.index', ['ids' => implode(',', $compareList)])
            ->with('success', 'Đã thêm sản phẩm vào danh sách so sánh.');
    }

    /**
     * Xóa một sản phẩm khỏi danh sách so sánh.
     */
    public function remove(Request $request, Product $product): JsonResponse|RedirectResponse
    {
        $compareList = session('compare_products', []);
        $compareList = array_values(array_filter($compareList, fn ($id) => (int) $id !== (int) $product->id));
        session(['compare_products' => $compareList]);

        if ($request->wantsJson() || $request->ajax()) {
            return response()->json([
                'success' => true,
                'message' => 'Đã xóa sản phẩm khỏi danh sách so sánh.',
                'count' => count($compareList),
                'ids' => $compareList,
            ]);
        }

        return redirect()->route('compare.index', ! empty($compareList) ? ['ids' => implode(',', $compareList)] : [])
            ->with('success', 'Đã xóa sản phẩm khỏi bảng so sánh.');
    }

    /**
     * Xóa sạch toàn bộ danh sách so sánh.
     */
    public function clear(Request $request): JsonResponse|RedirectResponse
    {
        session()->forget('compare_products');

        if ($request->wantsJson() || $request->ajax()) {
            return response()->json([
                'success' => true,
                'message' => 'Đã làm trống danh sách so sánh.',
                'count' => 0,
                'ids' => [],
            ]);
        }

        return redirect()->route('compare.index')
            ->with('success', 'Đã xóa tất cả sản phẩm khỏi bảng so sánh.');
    }
}
