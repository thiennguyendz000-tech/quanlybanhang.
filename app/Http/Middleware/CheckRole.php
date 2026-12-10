<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class CheckRole
{
    /**
     * Xử lý và kiểm soát request đi qua Middleware
     *
     * @param  Closure(Request): (Response)  $next
     * @param  string  ...$roles  Danh sách các vai trò được phép truy cập
     */
    public function handle(Request $request, Closure $next, string ...$roles): Response
    {
        // 1. Nếu chưa đăng nhập: chuyển hướng về trang Đăng nhập
        if (! Auth::check()) {
            if ($request->expectsJson()) {
                return response()->json(['message' => 'Unauthenticated.'], 401);
            }

            return redirect()->guest(route('login'))->with('error', 'Vui lòng đăng nhập để tiếp tục.');
        }

        // 2. Nếu đã đăng nhập và vai trò nằm trong danh sách được phép: cho phép tiếp tục
        if (in_array(Auth::user()->role, $roles, true)) {
            return $next($request);
        }

        // 3. Nếu khách hàng (role customer/user) cố tình nhập URL trang Admin:
        // Hệ thống tự động chuyển hướng (redirect) về trang chủ Khách hàng (/products)
        if ($request->expectsJson()) {
            return response()->json(['message' => 'Bạn không có quyền truy cập trang quản trị.'], 403);
        }

        return redirect()->route('products.index')->with('error', 'Bạn không có quyền truy cập trang quản trị Admin.');
    }
}
