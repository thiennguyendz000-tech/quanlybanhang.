<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    // 1. Hiển thị danh sách sản phẩm
    public function index()
    {
        $products = Product::all();

        return view('products.index', compact('products'));
    }

    // 2. Hiển thị form tạo mới sản phẩm
    public function create()
    {
        return view('products.create');
    }

    // 3. Lưu sản phẩm mới vào CSDL
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|max:255',
            'price' => 'required|numeric|min:0',
            'stock' => 'nullable|integer|min:0',
        ]);

        Product::create($request->all());

        return redirect()->route('products.index');
    }

    // 4. Hiển thị chi tiết 1 sản phẩm
    public function show(string $id)
    {
        $product = Product::findOrFail($id);

        return view('products.show', compact('product'));
    }

    // 5. Hiển thị form cập nhật sản phẩm
    public function edit(string $id)
    {
        $product = Product::findOrFail($id);

        return view('products.edit', compact('product'));
    }

    // 6. Cập nhật dữ liệu chỉnh sửa vào CSDL
    public function update(Request $request, string $id)
    {
        $request->validate([
            'name' => 'required|max:255',
            'price' => 'required|numeric|min:0',
            'stock' => 'nullable|integer|min:0',
        ]);

        $product = Product::findOrFail($id);
        $product->update($request->all());

        return redirect()->route('products.index');
    }

    // 7. Xóa sản phẩm khỏi CSDL
    public function destroy(string $id)
    {
        $product = Product::findOrFail($id);
        $product->delete();

        return redirect()->route('products.index');
    }
}
