@extends('layouts.app')

@section('title', 'Danh sách sản phẩm')

@section('content')
    <div style="display: flex; justify-content: space-between; align-items: center;">
        <h3>Danh mục sản phẩm</h3>
        <a href="{{ route('products.create') }}" class="btn btn-primary">+ Thêm mới</a>
    </div>

    <table>
        <thead>
            <tr>
                <th style="width: 50px;">ID</th>
                <th>Tên sản phẩm</th>
                <th>Giá bán</th>
                <th>Tồn kho</th>
                <th style="width: 200px;">Hành động</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($products as $product)
                <tr>
                    <td>{{ $product->id }}</td>
                    <td><strong>{{ $product->name }}</strong></td>
                    <td>{{ number_format($product->price, 0, ',', '.') }} VNĐ</td>
                    <td>{{ $product->stock }}</td>
                    <td>
                        <a href="{{ route('products.show', $product->id) }}" class="btn" style="background: #64748b; color: white;">Xem</a>
                        <a href="{{ route('products.edit', $product->id) }}" class="btn btn-warning">Sửa</a>
                        <form action="{{ route('products.destroy', $product->id) }}" method="POST" style="display: inline-block;" onsubmit="return confirm('Bạn có chắc chắn muốn xóa sản phẩm này?');">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger">Xóa</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="5" style="text-align: center; color: #94a3b8; padding: 20px;">Chưa có dữ liệu sản phẩm nào trong hệ thống.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
@endsection
