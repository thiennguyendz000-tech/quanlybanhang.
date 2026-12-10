<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Quản lý Sản phẩm')</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 30px; background-color: #f8fafc; color: #1e293b; }
        .container { max-width: 960px; margin: 0 auto; background: #fff; padding: 25px; border-radius: 8px; box-shadow: 0 1px 3px rgba(0,0,0,0.1); }
        header { border-bottom: 2px solid #e2e8f0; padding-bottom: 15px; margin-bottom: 20px; }
        header h2 { margin: 0 0 10px 0; color: #0f172a; }
        nav a { color: #0284c7; text-decoration: none; font-weight: bold; margin-right: 15px; }
        table { width: 100%; border-collapse: collapse; margin-top: 15px; }
        table, th, td { border: 1px solid #e2e8f0; }
        th, td { padding: 10px 14px; text-align: left; }
        th { background-color: #f1f5f9; color: #334155; }
        .btn { display: inline-block; padding: 7px 14px; text-decoration: none; border-radius: 5px; font-size: 13px; font-weight: bold; cursor: pointer; border: none; }
        .btn-primary { background: #0284c7; color: #fff; }
        .btn-warning { background: #eab308; color: #fff; }
        .btn-danger { background: #ef4444; color: #fff; }
        .form-group { margin-bottom: 15px; }
        .form-group label { display: block; margin-bottom: 5px; font-weight: bold; }
        .form-control { width: 100%; max-width: 450px; padding: 8px 10px; border: 1px solid #cbd5e1; border-radius: 4px; box-sizing: border-box; }
        footer { margin-top: 30px; padding-top: 15px; border-top: 1px solid #e2e8f0; font-size: 13px; color: #64748b; text-align: center; }
    </style>
</head>
<body>
    <div class="container">
        <header>
            <h2>HỆ THỐNG QUẢN LÝ SẢN PHẨM</h2>
            <nav>
                <a href="{{ route('products.index') }}">Danh sách sản phẩm</a>
                <a href="{{ route('products.create') }}">+ Thêm sản phẩm mới</a>
                <a href="{{ route('chatbot') }}">Trợ lý ảo AI</a>
            </nav>
        </header>
        <main>
            @yield('content')
        </main>
        <footer>
            Bản quyền &copy; 2026 - Khoa Công nghệ Thông tin - Trường Cao đẳng Kỹ thuật – Du lịch Sài Gòn
        </footer>
    </div>

    @include('partials.chat-bubble')
</body>
</html>
