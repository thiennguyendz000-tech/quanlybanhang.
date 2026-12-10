<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;

class CustomerController extends Controller
{
    /**
     * Danh sách khách hàng
     */
    public function index(Request $request)
    {
        $query = User::withCount('orders')
            ->withSum(['orders as total_spent' => function ($query) {
                $query->where('status', 'completed');
            }], 'total_amount');

        if ($request->filled('search')) {
            $search = $request->input('search');
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%");
            });
        }

        if ($request->filled('role') && $request->input('role') !== 'all') {
            $role = $request->input('role');
            if ($role === 'customer' || $role === 'user') {
                $query->whereIn('role', ['customer', 'user']);
            } else {
                $query->where('role', $role);
            }
        }

        $customers = $query->latest()->paginate(10)->withQueryString();

        $counts = [
            'total' => User::count(),
            'customers' => User::whereIn('role', ['user', 'customer'])->count(),
            'admins' => User::where('role', 'admin')->count(),
        ];

        return view('customers.index', compact('customers', 'counts'));
    }

    /**
     * Chi tiết khách hàng
     */
    public function show(User $customer)
    {
        $customer->load(['orders' => function ($query) {
            $query->latest();
        }]);

        $totalSpent = $customer->orders()->where('status', 'completed')->sum('total_amount');

        return view('customers.show', compact('customer', 'totalSpent'));
    }

    /**
     * Xóa khách hàng
     */
    public function destroy(User $customer)
    {
        if (auth()->id() === $customer->id) {
            return back()->with('error', 'Không thể xóa chính tài khoản đang đăng nhập!');
        }

        if ($customer->role === 'admin' && User::where('role', 'admin')->count() <= 1) {
            return back()->with('error', 'Không thể xóa Quản trị viên duy nhất của hệ thống!');
        }

        $name = $customer->name;
        $customer->delete();

        $redirectRoute = request()->is('admin/*') ? 'admin.customers.index' : 'customers.index';

        return redirect()->route($redirectRoute)->with('success', "Đã xóa người dùng {$name} thành công!");
    }
}
