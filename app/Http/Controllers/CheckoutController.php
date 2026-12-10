<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use App\Models\TradeInRequest;
use App\Services\StoreServiceCalculator;
use Exception;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class CheckoutController extends Controller
{
    /**
     * Hiển thị trang thanh toán và điền thông tin đặt hàng (kiểm tra tồn kho trước khi cho thanh toán)
     */
    public function index(): View|RedirectResponse
    {
        $cart = session()->get('cart', []);

        if (empty($cart)) {
            return redirect()->route('cart.index')->with('error', 'Giỏ hàng của bạn đang trống! Vui lòng chọn sản phẩm trước khi thanh toán.');
        }

        $subtotal = 0;
        $totalQuantity = 0;
        $stockErrors = [];

        // Kiểm tra đối chiếu số lượng trong giỏ với tồn kho thực tế trong CSDL
        $productIds = array_keys($cart);
        $products = Product::whereIn('id', $productIds)->get()->keyBy('id');

        foreach ($cart as $id => $item) {
            $product = $products->get($id);

            if (! $product || $product->stock <= 0) {
                $stockErrors[] = "Sản phẩm \"{$item['name']}\" hiện đã hết hàng trong kho. Vui lòng gỡ khỏi giỏ hàng!";

                continue;
            }

            if ($item['quantity'] > $product->stock) {
                $stockErrors[] = "Sản phẩm \"{$product->name}\" chỉ còn sẵn {$product->stock} sản phẩm trong kho (bạn đang đặt {$item['quantity']}). Vui lòng điều chỉnh lại!";
            }

            $subtotal += $item['price'] * $item['quantity'];
            $totalQuantity += $item['quantity'];
        }

        if (! empty($stockErrors)) {
            return redirect()->route('cart.index')->with('error', implode(' ', $stockErrors));
        }

        $activeStudent = StudentDealController::resolveActiveVerification();
        $studentDiscount = $activeStudent
            ? StoreServiceCalculator::calculateStudentDiscount($subtotal, (int) $activeStudent->discount_percent)
            : 0;

        $activeTradeIn = null;
        if (session('active_trade_in_id')) {
            $activeTradeIn = TradeInRequest::with('targetProduct')
                ->where('id', session('active_trade_in_id'))
                ->whereNotIn('status', ['cancelled', 'completed'])
                ->first();
        }
        $tradeInCredit = $activeTradeIn ? (int) round((float) $activeTradeIn->total_trade_in_credit) : 0;
        $activeInstallmentPlan = session('active_installment_plan');
        $bankOffers = StoreServiceCalculator::bankOffers();
        $finalTotal = max(0, $subtotal - $studentDiscount - $tradeInCredit);

        return view('checkout.index', compact(
            'cart',
            'subtotal',
            'totalQuantity',
            'activeStudent',
            'studentDiscount',
            'activeTradeIn',
            'tradeInCredit',
            'activeInstallmentPlan',
            'bankOffers',
            'finalTotal'
        ));
    }

    /**
     * Xử lý xác nhận đặt hàng, kiểm tra số lượng tồn kho và trừ kho thực tế
     */
    public function store(Request $request): RedirectResponse
    {
        $cart = session()->get('cart', []);

        if (empty($cart)) {
            return redirect()->route('cart.index')->with('error', 'Giỏ hàng của bạn đang trống!');
        }

        $validated = $request->validate([
            'customer_name' => ['required', 'string', 'min:2', 'max:255'],
            'customer_phone' => [
                'required',
                'string',
                'regex:/^(0|\+84)(3|5|7|8|9)[0-9]{8}$/',
            ],
            'customer_email' => ['nullable', 'email', 'max:255'],
            'shipping_address' => ['required', 'string', 'min:10', 'max:500'],
            'payment_method' => ['required', 'string', 'in:cod,banking,momo,vnpay,installment'],
            'installment_bank' => ['nullable', 'string', 'max:100'],
            'installment_term' => ['nullable', 'integer', 'in:3,6,9,12'],
            'note' => ['nullable', 'string', 'max:1000'],
        ], [
            'customer_name.required' => 'Vui lòng nhập họ và tên người nhận hàng.',
            'customer_name.min' => 'Họ và tên người nhận hàng tối thiểu 2 ký tự.',
            'customer_phone.required' => 'Bắt buộc phải nhập số điện thoại để liên hệ giao hàng.',
            'customer_phone.regex' => 'Số điện thoại không hợp lệ! Vui lòng nhập số điện thoại di động Việt Nam gồm 10 chữ số (bắt đầu bằng 03, 05, 07, 08, 09 hoặc +84).',
            'shipping_address.required' => 'Bắt buộc phải nhập đầy đủ địa chỉ giao hàng chi tiết.',
            'shipping_address.min' => 'Địa chỉ giao hàng quá ngắn! Vui lòng nhập đầy đủ số nhà, tên đường, phường/xã, quận/huyện để đảm bảo giao hàng chính xác.',
            'payment_method.required' => 'Vui lòng chọn phương thức thanh toán.',
            'payment_method.in' => 'Phương thức thanh toán được chọn không hợp lệ.',
        ]);

        // Nếu người dùng đã đăng nhập nhưng chưa có số điện thoại hoặc địa chỉ trong hồ sơ cá nhân, tự động lưu lại
        if (auth()->check()) {
            $user = auth()->user();
            $needsUpdate = false;
            if (empty($user->phone)) {
                $user->phone = $validated['customer_phone'];
                $needsUpdate = true;
            }
            if (empty($user->address)) {
                $user->address = $validated['shipping_address'];
                $needsUpdate = true;
            }
            if ($needsUpdate) {
                $user->save();
            }
        }

        $activeStudent = StudentDealController::resolveActiveVerification();
        $activeTradeIn = null;
        if (session('active_trade_in_id')) {
            $activeTradeIn = TradeInRequest::where('id', session('active_trade_in_id'))
                ->whereNotIn('status', ['cancelled', 'completed'])
                ->first();
        }
        $sessionInstallment = session('active_installment_plan');

        try {
            $order = DB::transaction(function () use ($validated, $cart, $activeStudent, $activeTradeIn, $sessionInstallment) {
                $subtotal = 0;
                $productsToUpdate = [];

                // 1. Khóa và kiểm tra tồn kho từng sản phẩm trong giỏ hàng
                foreach ($cart as $item) {
                    $product = Product::where('id', $item['id'])->lockForUpdate()->first();

                    if (! $product) {
                        throw new Exception("Sản phẩm \"{$item['name']}\" không tồn tại trong hệ thống.");
                    }

                    if ($product->stock <= 0) {
                        throw new Exception("Sản phẩm \"{$product->name}\" vừa hết hàng trong kho. Vui lòng bỏ sản phẩm này để tiếp tục.");
                    }

                    if ($product->stock < $item['quantity']) {
                        throw new Exception("Sản phẩm \"{$product->name}\" chỉ còn sẵn {$product->stock} sản phẩm trong kho, không đủ số lượng bạn đặt ({$item['quantity']} sản phẩm). Vui lòng cập nhật lại giỏ hàng!");
                    }

                    $subtotal += $product->price * $item['quantity'];
                    $productsToUpdate[] = [
                        'model' => $product,
                        'buy_quantity' => $item['quantity'],
                        'price' => (float) $product->price,
                        'name' => $product->name,
                    ];
                }

                $shippingFee = 0; // Miễn phí vận chuyển
                $discountAmount = $activeStudent
                    ? StoreServiceCalculator::calculateStudentDiscount($subtotal, (int) $activeStudent->discount_percent)
                    : 0;
                $tradeInCredit = $activeTradeIn ? (int) round((float) $activeTradeIn->total_trade_in_credit) : 0;
                $totalAmount = max(0, $subtotal + $shippingFee - $discountAmount - $tradeInCredit);

                $installmentInfo = null;
                if ($validated['payment_method'] === 'installment') {
                    $bankCode = $validated['installment_bank'] ?? ($sessionInstallment['bank_name'] ?? 'VPBank');
                    $termMonths = (int) ($validated['installment_term'] ?? ($sessionInstallment['term_months'] ?? 6));
                    $prepayPercent = (int) ($sessionInstallment['prepay_percent'] ?? 0);
                    $calc = StoreServiceCalculator::calculateInstallment($totalAmount, $prepayPercent, $termMonths, $bankCode);
                    $installmentInfo = array_merge($calc, [
                        'bank_name' => $bankCode,
                        'application_code' => $sessionInstallment['application_code'] ?? null,
                    ]);
                }

                // 2. Tạo đơn hàng mới
                $orderCode = 'DH'.date('ymd').strtoupper(substr(uniqid(), -4));

                $order = Order::create([
                    'order_code' => $orderCode,
                    'user_id' => auth()->id(),
                    'customer_name' => $validated['customer_name'],
                    'customer_phone' => $validated['customer_phone'],
                    'customer_email' => $validated['customer_email'] ?? (auth()->user()?->email),
                    'shipping_address' => $validated['shipping_address'],
                    'total_amount' => $totalAmount,
                    'shipping_fee' => $shippingFee,
                    'discount_amount' => $discountAmount,
                    'trade_in_credit' => $tradeInCredit,
                    'trade_in_request_id' => $activeTradeIn?->id,
                    'student_verification_id' => $activeStudent?->id,
                    'installment_info' => $installmentInfo,
                    'payment_method' => $validated['payment_method'],
                    'status' => 'pending',
                    'stock_deducted' => true,
                    'note' => $validated['note'] ?? null,
                ]);

                if ($activeTradeIn) {
                    $activeTradeIn->update(['status' => 'completed']);
                }

                // 3. Tạo chi tiết đơn hàng và TRỪ TỒN KHO THỰC TẾ
                foreach ($productsToUpdate as $info) {
                    OrderItem::create([
                        'order_id' => $order->id,
                        'product_id' => $info['model']->id,
                        'product_name' => $info['name'],
                        'price' => $info['price'],
                        'quantity' => $info['buy_quantity'],
                        'total_price' => $info['price'] * $info['buy_quantity'],
                    ]);

                    // Trừ số lượng tồn kho đúng bằng số lượng khách đã đặt (không để âm)
                    $newStock = max(0, (int) $info['model']->stock - (int) $info['buy_quantity']);
                    $info['model']->update(['stock' => $newStock]);
                }

                return $order;
            });

            // Xóa giỏ hàng và ưu đãi tạm thời sau khi đặt thành công
            session()->forget(['cart', 'active_trade_in_id', 'active_installment_plan']);

            return redirect()->route('checkout.success', $order->id)
                ->with('success', "Đặt hàng thành công! Mã đơn hàng của bạn là #{$order->order_code}.");

        } catch (Exception $e) {
            return redirect()->route('cart.index')->with('error', $e->getMessage());
        }
    }

    /**
     * Trang thông báo đặt hàng & thanh toán thành công
     */
    public function success(Order $order): View
    {
        $order->load(['items.product', 'user']);

        return view('checkout.success', compact('order'));
    }
}
