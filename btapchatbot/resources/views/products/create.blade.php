@extends('layouts.app')

@section('title', 'Thêm mới sản phẩm')

@section('content')
    <h3>Thêm mới sản phẩm</h3>
    <form action="{{ route('products.store') }}" method="POST">
        @csrf
        <div class="form-group">
            <label>Tên sản phẩm (*):</label>
            <input type="text" name="name" class="form-control" placeholder="Nhập tên sản phẩm..." required>
        </div>
        <div class="form-group">
            <label>Giá tiền (VNĐ) (*):</label>
            <input type="number" name="price" step="0.01" class="form-control" placeholder="Ví dụ: 150000" required>
        </div>
        <div class="form-group">
            <label>Số lượng tồn kho:</label>
            <input type="number" name="stock" value="0" class="form-control">
        </div>
        <div class="form-group">
            <label>Mô tả tóm tắt:</label>
            <textarea name="description" rows="4" class="form-control" placeholder="Nhập mô tả sản phẩm..."></textarea>
        </div>
        <button type="submit" class="btn btn-primary">Lưu dữ liệu</button>
        <a href="{{ route('products.index') }}" class="btn" style="background: #e2e8f0; color: #334155;">Hủy bỏ</a>
    </form>
@endsection
