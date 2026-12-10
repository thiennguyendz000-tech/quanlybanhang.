@extends('layouts.app')

@section('title', 'Chỉnh sửa thông tin sản phẩm')

@section('content')
    <h3>Chỉnh sửa sản phẩm #{{ $product->id }}</h3>
    <form action="{{ route('products.update', $product->id) }}" method="POST">
        @csrf
        @method('PUT')
        <div class="form-group">
            <label>Tên sản phẩm (*):</label>
            <input type="text" name="name" value="{{ $product->name }}" class="form-control" required>
        </div>
        <div class="form-group">
            <label>Giá tiền (VNĐ) (*):</label>
            <input type="number" name="price" step="0.01" value="{{ $product->price }}" class="form-control" required>
        </div>
        <div class="form-group">
            <label>Số lượng tồn kho:</label>
            <input type="number" name="stock" value="{{ $product->stock }}" class="form-control">
        </div>
        <div class="form-group">
            <label>Mô tả tóm tắt:</label>
            <textarea name="description" rows="4" class="form-control">{{ $product->description }}</textarea>
        </div>
        <button type="submit" class="btn btn-warning">Cập nhật thay đổi</button>
        <a href="{{ route('products.index') }}" class="btn" style="background: #e2e8f0; color: #334155;">Quay lại</a>
    </form>
@endsection
