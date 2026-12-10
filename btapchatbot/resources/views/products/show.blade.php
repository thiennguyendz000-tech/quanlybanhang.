@extends('layouts.app')

@section('title', 'Chi tiết sản phẩm')

@section('content')
    <h3>Thông tin chi tiết sản phẩm</h3>
    <div style="background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 6px; padding: 20px; max-width: 500px;">
        <p><strong>Mã ID:</strong> #{{ $product->id }}</p>
        <p><strong>Tên sản phẩm:</strong> {{ $product->name }}</p>
        <p><strong>Đơn giá:</strong> <span style="color: #0284c7; font-weight: bold;">{{ number_format($product->price, 0, ',', '.') }} VNĐ</span></p>
        <p><strong>Số lượng trong kho:</strong> {{ $product->stock }}</p>
        <p><strong>Mô tả chi tiết:</strong> {{ $product->description ?? 'Chưa có thông tin mô tả.' }}</p>
        <p><strong>Ngày tạo:</strong> {{ $product->created_at->format('d/m/Y H:i') }}</p>
    </div>
    <div style="margin-top: 20px;">
        <a href="{{ route('products.edit', $product->id) }}" class="btn btn-warning">Chỉnh sửa</a>
        <a href="{{ route('products.index') }}" class="btn" style="background: #e2e8f0; color: #334155;">Trở về danh sách</a>
    </div>
@endsection
