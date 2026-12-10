<?php

namespace App\Http\Controllers;

use App\Models\InstallmentApplication;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use App\Models\StudentVerification;
use App\Models\TradeInRequest;
use Exception;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class StaffController extends Controller
{
    /**
     * Hiển thị Cổng làm việc dành cho Nhân viên (Xử lý đơn hàng, Kiểm kho, Dịch vụ & Bán tại quầy).
     */
    public function index(Request $request): View
    {
        $activeTab = $request->input('tab', 'orders');
        if (! in_array($activeTab, ['orders', 'inventory', 'services', 'pos'], true)) {
            $activeTab = 'orders';
        }

        // 1. Chỉ số tổng quan ca làm việc (KPI)
        $pendingOrdersCount = Order::where('status', 'pending')->count();
        $processingOrdersCount = Order::where('status', 'processing')->count();
        $completedTodayCount = Order::where('status', 'completed')
            ->where('updated_at', '>=', now()->startOfDay())
            ->count();
        $outOfStockCount = Product::where('stock', '<=', 0)->count();
        $lowStockCount = Product::where('stock', '>', 0)->where('stock', '<=', 5)->count();
        $pendingTradeInsCount = TradeInRequest::whereIn('status', ['pending', 'appraised'])->count();
        $pendingStudentsCount = StudentVerification::where('status', 'pending')->count();
        $pendingInstallmentsCount = InstallmentApplication::where('status', 'pending')->count();
        $pendingServicesCount = $pendingTradeInsCount + $pendingStudentsCount + $pendingInstallmentsCount;

        // 2. Danh sách đơn hàng cho nhân viên xử lý
        $orderStatus = (string) $request->input('order_status', 'all');
        $orderSearch = trim((string) $request->input('order_search', ''));

        $orders = Order::with(['items.product'])
            ->when($orderStatus !== '' && $orderStatus !== 'all', function ($q) use ($orderStatus) {
                $q->where('status', $orderStatus);
            })
            ->when($orderSearch !== '', function ($q) use ($orderSearch) {
                $clean = ltrim($orderSearch, '#');
                $q->where(function ($sub) use ($orderSearch, $clean) {
                    $sub->where('order_code', 'like', "%{$clean}%")
                        ->orWhere('customer_name', 'like', "%{$orderSearch}%")
                        ->orWhere('customer_phone', 'like', "%{$orderSearch}%")
                        ->orWhere('customer_email', 'like', "%{$orderSearch}%");
                });
            })
            ->latest()
            ->paginate(12, ['*'], 'orders_page')
            ->withQueryString();

        $orderCounts = [
            'all' => Order::count(),
            'pending' => $pendingOrdersCount,
            'processing' => $processingOrdersCount,
            'completed' => Order::where('status', 'completed')->count(),
            'cancelled' => Order::where('status', 'cancelled')->count(),
        ];

        // 3. Danh sách kho hàng để kiểm kho & nhập hàng nhanh
        $stockFilter = (string) $request->input('stock_filter', 'all');
        $productSearch = trim((string) $request->input('product_search', ''));

        $products = Product::with('category')
            ->when($stockFilter === 'out_of_stock', fn ($q) => $q->where('stock', '<=', 0))
            ->when($stockFilter === 'low_stock', fn ($q) => $q->where('stock', '>', 0)->where('stock', '<=', 5))
            ->when($stockFilter === 'in_stock', fn ($q) => $q->where('stock', '>', 5))
            ->when($productSearch !== '', function ($q) use ($productSearch) {
                $q->where('name', 'like', "%{$productSearch}%");
            })
            ->orderByRaw('CASE WHEN stock <= 0 THEN 0 WHEN stock <= 5 THEN 1 ELSE 2 END')
            ->orderBy('stock')
            ->orderBy('name')
            ->paginate(12, ['*'], 'products_page')
            ->withQueryString();

        // 4. Danh sách yêu cầu dịch vụ khách hàng
        $tradeIns = TradeInRequest::with('targetProduct')->latest()->take(15)->get();
        $students = StudentVerification::latest()->take(15)->get();
        $installments = InstallmentApplication::with('product')->latest()->take(15)->get();

        // 5. Sản phẩm còn hàng dùng cho tạo đơn tại quầy (POS)
        $posProducts = Product::where('stock', '>', 0)
            ->orderBy('name')
            ->get(['id', 'name', 'price', 'stock']);

        return view('staff.dashboard', compact(
            'activeTab',
            'pendingOrdersCount',
            'processingOrdersCount',
            'completedTodayCount',
            'outOfStockCount',
            'lowStockCount',
            'pendingTradeInsCount',
            'pendingStudentsCount',
            'pendingInstallmentsCount',
            'pendingServicesCount',
            'orderStatus',
            'orderSearch',
            'orders',
            'orderCounts',
            'stockFilter',
            'productSearch',
            'products',
            'tradeIns',
            'students',
            'installments',
            'posProducts'
        ));
    }

    /**
     * Xem chi tiết một đơn hàng trong phạm vi nhân viên.
     */
    public function showOrder(Order $order): View
    {
        $order->load(['items.product', 'user']);

        return view('orders.show', compact('order'));
    }

    /**
     * Nhân viên cập nhật trạng thái đơn hàng (Chờ xử lý -> Đang giao -> Hoàn tất / Hủy).
     */
    public function updateOrderStatus(Request $request, Order $order): RedirectResponse
    {
        $validated = $request->validate([
            'status' => ['required', 'string', 'in:pending,processing,completed,cancelled'],
        ]);

        $order->update(['status' => $validated['status']]);

        $statusLabels = [
            'pending' => 'Chờ xử lý',
            'processing' => 'Đang giao',
            'completed' => 'Hoàn tất',
            'cancelled' => 'Đã hủy',
        ];

        $label = $statusLabels[$validated['status']] ?? $validated['status'];

        return redirect()->back()
            ->with('success', "Đã cập nhật trạng thái đơn hàng #{$order->order_code} sang \"{$label}\".");
    }

    /**
     * Nhân viên cập nhật số lượng tồn kho hoặc nhập thêm hàng nhanh.
     */
    public function updateProductStock(Request $request, Product $product): RedirectResponse
    {
        if ($request->filled('add_stock')) {
            $validated = $request->validate([
                'add_stock' => ['required', 'integer', 'min:1', 'max:10000'],
            ], [
                'add_stock.min' => 'Số lượng nhập thêm tối thiểu là 1.',
                'add_stock.max' => 'Số lượng nhập thêm không vượt quá 10.000 sản phẩm mỗi lần.',
            ]);

            $newStock = max(0, (int) $product->stock) + (int) $validated['add_stock'];
            $product->update(['stock' => $newStock]);

            return redirect()->route('staff.dashboard', ['tab' => 'inventory'])
                ->with('success', "Đã nhập thêm {$validated['add_stock']} sản phẩm cho \"{$product->name}\" (Tồn kho hiện tại: {$newStock}).");
        }

        $validated = $request->validate([
            'stock' => ['required', 'integer', 'min:0', 'max:100000'],
        ], [
            'stock.required' => 'Vui lòng nhập số lượng tồn kho.',
            'stock.integer' => 'Số lượng tồn kho phải là số nguyên.',
            'stock.min' => 'Số lượng tồn kho không được âm.',
        ]);

        $product->update(['stock' => (int) $validated['stock']]);

        return redirect()->route('staff.dashboard', ['tab' => 'inventory'])
            ->with('success', "Đã cập nhật tồn kho sản phẩm \"{$product->name}\" thành {$validated['stock']} sản phẩm.");
    }

    /**
     * Nhân viên tạo đơn bán hàng trực tiếp tại quầy (POS nhanh) và tự động trừ kho.
     */
    public function quickCreateOrder(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'product_id' => ['required', 'integer', 'exists:products,id'],
            'quantity' => ['required', 'integer', 'min:1', 'max:100'],
            'customer_name' => ['required', 'string', 'min:2', 'max:255'],
            'customer_phone' => ['required', 'string', 'regex:/^(0|\+84)(3|5|7|8|9)[0-9]{8}$/'],
            'customer_email' => ['nullable', 'email', 'max:255'],
            'shipping_address' => ['required', 'string', 'min:5', 'max:500'],
            'payment_method' => ['required', 'string', 'in:cod,banking,momo,vnpay'],
            'status' => ['nullable', 'string', 'in:pending,processing,completed'],
            'note' => ['nullable', 'string', 'max:1000'],
        ], [
            'product_id.required' => 'Vui lòng chọn sản phẩm cần bán.',
            'quantity.min' => 'Số lượng tối thiểu là 1.',
            'customer_name.required' => 'Vui lòng nhập họ tên khách hàng.',
            'customer_phone.required' => 'Vui lòng nhập số điện thoại khách hàng.',
            'customer_phone.regex' => 'Số điện thoại không hợp lệ (10 chữ số Việt Nam).',
            'shipping_address.required' => 'Vui lòng nhập địa chỉ hoặc ghi chú nhận tại cửa hàng.',
            'payment_method.required' => 'Vui lòng chọn phương thức thanh toán.',
        ]);

        try {
            $order = DB::transaction(function () use ($validated) {
                $product = Product::where('id', $validated['product_id'])->lockForUpdate()->first();

                if (! $product) {
                    throw new Exception('Sản phẩm không tồn tại.');
                }

                if ($product->stock <= 0) {
                    throw new Exception("Sản phẩm \"{$product->name}\" hiện đã hết hàng.");
                }

                $quantity = (int) $validated['quantity'];
                if ($product->stock < $quantity) {
                    throw new Exception("Sản phẩm \"{$product->name}\" chỉ còn {$product->stock} sản phẩm trong kho.");
                }

                $unitPrice = (float) $product->price;
                $totalAmount = $unitPrice * $quantity;
                $orderCode = 'NV'.date('ymd').strtoupper(substr(uniqid(), -4));
                $staffName = auth()->user()?->name ?? 'Nhân viên';
                $notePrefix = "[Đơn tạo bởi NV: {$staffName}]";
                $fullNote = ! empty($validated['note']) ? "{$notePrefix} {$validated['note']}" : $notePrefix;

                $order = Order::create([
                    'order_code' => $orderCode,
                    'user_id' => null,
                    'customer_name' => $validated['customer_name'],
                    'customer_phone' => $validated['customer_phone'],
                    'customer_email' => $validated['customer_email'] ?? null,
                    'shipping_address' => $validated['shipping_address'],
                    'total_amount' => $totalAmount,
                    'shipping_fee' => 0,
                    'payment_method' => $validated['payment_method'],
                    'status' => $validated['status'] ?? 'completed',
                    'stock_deducted' => true,
                    'note' => $fullNote,
                ]);

                OrderItem::create([
                    'order_id' => $order->id,
                    'product_id' => $product->id,
                    'product_name' => $product->name,
                    'price' => $unitPrice,
                    'quantity' => $quantity,
                    'total_price' => $totalAmount,
                ]);

                $product->update(['stock' => max(0, (int) $product->stock - $quantity)]);

                return $order;
            });

            return redirect()->route('staff.dashboard', ['tab' => 'orders'])
                ->with('success', "Đã tạo đơn hàng tại quầy #{$order->order_code} thành công và tự động trừ kho!");
        } catch (Exception $e) {
            return redirect()->route('staff.dashboard', ['tab' => 'pos'])
                ->withInput()
                ->with('error', $e->getMessage());
        }
    }

    /**
     * Nhân viên cập nhật trạng thái phiếu Thu cũ Đổi mới.
     */
    public function updateTradeInStatus(Request $request, TradeInRequest $tradeInRequest): RedirectResponse
    {
        $validated = $request->validate([
            'status' => ['required', 'string', 'in:pending,appraised,approved,completed,cancelled'],
        ]);

        $tradeInRequest->update(['status' => $validated['status']]);

        return redirect()->route('staff.dashboard', ['tab' => 'services'])
            ->with('success', "Đã cập nhật trạng thái phiếu thu cũ #{$tradeInRequest->request_code}.");
    }

    /**
     * Nhân viên cập nhật trạng thái hồ sơ S-Student.
     */
    public function updateStudentStatus(Request $request, StudentVerification $studentVerification): RedirectResponse
    {
        $validated = $request->validate([
            'status' => ['required', 'string', 'in:pending,approved,rejected'],
        ]);

        $studentVerification->update([
            'status' => $validated['status'],
            'verified_at' => $validated['status'] === 'approved' ? now() : null,
        ]);

        return redirect()->route('staff.dashboard', ['tab' => 'services'])
            ->with('success', "Đã cập nhật hồ sơ S-Student #{$studentVerification->verification_code}.");
    }

    /**
     * Nhân viên cập nhật trạng thái hồ sơ Trả góp 0%.
     */
    public function updateInstallmentStatus(Request $request, InstallmentApplication $installmentApplication): RedirectResponse
    {
        $validated = $request->validate([
            'status' => ['required', 'string', 'in:pending,approved,completed,cancelled'],
        ]);

        $installmentApplication->update(['status' => $validated['status']]);

        return redirect()->route('staff.dashboard', ['tab' => 'services'])
            ->with('success', "Đã cập nhật hồ sơ trả góp #{$installmentApplication->application_code}.");
    }
}
