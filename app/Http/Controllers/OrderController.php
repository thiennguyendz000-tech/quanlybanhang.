<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    /**
     * Danh sách đơn hàng
     */
    public function index(Request $request)
    {
        $query = Order::query();

        // Lọc theo trạng thái (hỗ trợ cả mã tiếng Anh và alias tiếng Việt: cho_xu_ly, dang_giao, hoan_tat, huy)
        if ($request->filled('status') && $request->input('status') !== 'all') {
            $status = $request->input('status');
            $statusMap = [
                'cho_xu_ly' => 'pending',
                'dang_giao' => 'processing',
                'hoan_tat' => 'completed',
                'huy' => 'cancelled',
            ];
            if (isset($statusMap[$status])) {
                $status = $statusMap[$status];
            }
            $query->where('status', $status);
        }

        // Lọc danh sách đơn hàng theo điều kiện: Mã đơn chứa từ khóa OR Tên khách chứa từ khóa OR Số điện thoại chứa từ khóa OR Email chứa từ khóa
        if ($request->filled('search')) {
            $rawSearch = trim($request->input('search'));
            $cleanSearch = ltrim($rawSearch, '#');

            $query->where(function ($q) use ($rawSearch, $cleanSearch) {
                $q->where('order_code', 'like', "%{$rawSearch}%")
                    ->orWhere('order_code', 'like', "%{$cleanSearch}%")
                    ->orWhere('customer_name', 'like', "%{$rawSearch}%")
                    ->orWhere('customer_name', 'like', "%{$cleanSearch}%")
                    ->orWhere('customer_phone', 'like', "%{$rawSearch}%")
                    ->orWhere('customer_phone', 'like', "%{$cleanSearch}%")
                    ->orWhere('customer_email', 'like', "%{$rawSearch}%")
                    ->orWhere('customer_email', 'like', "%{$cleanSearch}%");
            });
        }

        $orders = $query->latest()->paginate(25)->withQueryString();

        // Đếm theo trạng thái
        $counts = [
            'all' => Order::count(),
            'pending' => Order::where('status', 'pending')->count(),
            'processing' => Order::where('status', 'processing')->count(),
            'completed' => Order::where('status', 'completed')->count(),
            'cancelled' => Order::where('status', 'cancelled')->count(),
        ];

        if ($request->wantsJson() || $request->is('api/*')) {
            return response()->json([
                'success' => true,
                'data' => $orders,
                'counts' => $counts,
            ]);
        }

        return view('orders.index', compact('orders', 'counts'));
    }

    /**
     * Chi tiết đơn hàng
     */
    public function show(Request $request, $order)
    {
        if (! $order instanceof Order) {
            $order = Order::findOrFail($order);
        }

        $order->load(['items.product', 'user']);

        if ($request->wantsJson() || $request->is('api/*') || $request->ajax()) {
            return response()->json([
                'success' => true,
                'data' => $order,
            ]);
        }

        return view('orders.show', compact('order'));
    }

    /**
     * Cập nhật trạng thái đơn hàng
     */
    public function updateStatus(Request $request, $order)
    {
        if (! $order instanceof Order) {
            $order = Order::findOrFail($order);
        }

        $validated = $request->validate([
            'status' => 'required|in:pending,processing,completed,cancelled',
        ]);

        $order->update($validated);

        if ($request->wantsJson() || $request->is('api/*') || $request->ajax()) {
            $counts = [
                'all' => Order::count(),
                'pending' => Order::where('status', 'pending')->count(),
                'processing' => Order::where('status', 'processing')->count(),
                'completed' => Order::where('status', 'completed')->count(),
                'cancelled' => Order::where('status', 'cancelled')->count(),
            ];

            return response()->json([
                'success' => true,
                'message' => 'Cập nhật trạng thái thành công',
                'order' => $order->fresh(),
                'counts' => $counts,
            ]);
        }

        return back()->with('success', "Cập nhật trạng thái đơn hàng #{$order->order_code} thành công!");
    }

    /**
     * Xóa / Hủy đơn hàng
     */
    public function destroy(Request $request, $order)
    {
        if (! $order instanceof Order) {
            $order = Order::findOrFail($order);
        }

        $code = $order->order_code;

        // Xóa vĩnh viễn khỏi CSDL nếu có cờ force / hard / permanent hoặc ?action=delete
        if ($request->boolean('force') || $request->boolean('hard') || $request->input('action') === 'delete') {
            $order->delete();
            $message = "Đã xóa vĩnh viễn đơn hàng #{$code} thành công!";
            $action = 'deleted';
        } else {
            // Mẹo thiết kế: Đơn hàng chuyển sang trạng thái "Hủy" để lưu vết quản lý và hoàn tồn kho
            $order->update(['status' => 'cancelled']);
            $message = "Đã xóa/hủy đơn hàng #{$code} thành công!";
            $action = 'cancelled';
        }

        if ($request->wantsJson() || $request->is('api/*') || $request->ajax()) {
            $counts = [
                'all' => Order::count(),
                'pending' => Order::where('status', 'pending')->count(),
                'processing' => Order::where('status', 'processing')->count(),
                'completed' => Order::where('status', 'completed')->count(),
                'cancelled' => Order::where('status', 'cancelled')->count(),
            ];

            return response()->json([
                'success' => true,
                'message' => $message,
                'action' => $action,
                'order' => $action === 'deleted' ? null : $order->fresh(),
                'counts' => $counts,
            ]);
        }

        $redirectRoute = request()->is('admin/*') ? 'admin.orders.index' : 'orders.index';

        return redirect()->route($redirectRoute)->with('success', $message);
    }

    /**
     * Danh sách đơn hàng của người dùng hiện tại
     */
    public function userOrders(Request $request)
    {
        $user = auth()->user();

        $query = Order::with(['items.product', 'user'])
            ->where(function ($q) use ($user) {
                $q->where('user_id', $user->id);
                if (! empty($user->email)) {
                    $q->orWhere('customer_email', $user->email);
                }
            });

        // Lọc theo trạng thái đơn hàng (hỗ trợ cả mã tiếng Anh và alias tiếng Việt)
        if ($request->filled('status') && $request->input('status') !== 'all') {
            $status = $request->input('status');
            $statusMap = [
                'cho_xu_ly' => 'pending',
                'dang_giao' => 'processing',
                'hoan_tat' => 'completed',
                'huy' => 'cancelled',
            ];
            if (isset($statusMap[$status])) {
                $status = $statusMap[$status];
            }
            $query->where('status', $status);
        }

        // Lọc theo từ khóa tìm kiếm (mã đơn)
        if ($request->filled('search')) {
            $rawSearch = trim($request->input('search'));
            $cleanSearch = ltrim($rawSearch, '#');

            $query->where(function ($q) use ($rawSearch, $cleanSearch) {
                $q->where('order_code', 'like', "%{$rawSearch}%")
                    ->orWhere('order_code', 'like', "%{$cleanSearch}%");
            });
        }

        $orders = $query->latest()->paginate(10)->withQueryString();

        $baseCountQuery = Order::where(function ($q) use ($user) {
            $q->where('user_id', $user->id);
            if (! empty($user->email)) {
                $q->orWhere('customer_email', $user->email);
            }
        });

        $counts = [
            'all' => (clone $baseCountQuery)->count(),
            'pending' => (clone $baseCountQuery)->where('status', 'pending')->count(),
            'processing' => (clone $baseCountQuery)->where('status', 'processing')->count(),
            'completed' => (clone $baseCountQuery)->where('status', 'completed')->count(),
            'cancelled' => (clone $baseCountQuery)->where('status', 'cancelled')->count(),
        ];

        if ($request->wantsJson() || $request->is('api/*') || $request->ajax()) {
            return response()->json([
                'success' => true,
                'data' => $orders,
                'counts' => $counts,
            ]);
        }

        return view('orders.user', compact('orders', 'counts'));
    }

    /**
     * Chi tiết đơn hàng của người dùng hiện tại
     */
    public function userShow(Request $request, $order)
    {
        if (! $order instanceof Order) {
            $order = Order::findOrFail($order);
        }

        $user = auth()->user();
        $isOwner = ($order->user_id === $user->id) || ($user->email && $order->customer_email === $user->email);

        if (! $isOwner && $user->role !== 'admin') {
            abort(403, 'Bạn không có quyền truy cập đơn hàng này.');
        }

        $order->load(['items.product', 'user']);

        if ($request->wantsJson() || $request->is('api/*') || $request->ajax()) {
            return response()->json([
                'success' => true,
                'data' => $order,
            ]);
        }

        return view('checkout.success', compact('order'));
    }
}
