<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\TradeInRequest;
use App\Services\StoreServiceCalculator;
use Illuminate\Http\Request;

class CartController extends Controller
{
    /**
     * Hiển thị trang giỏ hàng (luôn đối chiếu với tồn kho thực tế từ Database)
     */
    public function index()
    {
        $cart = session()->get('cart', []);

        $subtotal = 0;
        $totalQuantity = 0;
        $adjustedItems = [];

        if (! empty($cart)) {
            $productIds = array_keys($cart);
            $products = Product::whereIn('id', $productIds)->get()->keyBy('id');

            foreach ($cart as $id => &$item) {
                if (isset($products[$id])) {
                    $liveStock = (int) $products[$id]->stock;
                    $item['stock'] = $liveStock;
                    $item['price'] = (float) $products[$id]->price;

                    // Nếu sản phẩm đã hết hàng trong kho
                    if ($liveStock <= 0) {
                        $adjustedItems[] = "Sản phẩm \"{$item['name']}\" hiện đã hết hàng nên được gỡ khỏi giỏ hàng.";
                        unset($cart[$id]);

                        continue;
                    }

                    // Nếu số lượng trong giỏ vượt quá tồn kho thực tế
                    if ($item['quantity'] > $liveStock) {
                        $adjustedItems[] = "Sản phẩm \"{$item['name']}\" đã được tự động điều chỉnh về số lượng tối đa còn sẵn ({$liveStock} sản phẩm).";
                        $item['quantity'] = $liveStock;
                    }
                } else {
                    $adjustedItems[] = "Sản phẩm \"{$item['name']}\" không còn tồn tại nên đã được gỡ khỏi giỏ hàng.";
                    unset($cart[$id]);

                    continue;
                }

                $subtotal += $item['price'] * $item['quantity'];
                $totalQuantity += $item['quantity'];
            }
            unset($item);

            session()->put('cart', $cart);
        }

        $warningMessage = ! empty($adjustedItems) ? implode(' ', $adjustedItems) : null;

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

        $finalTotal = max(0, $subtotal - $studentDiscount - $tradeInCredit);

        return view('cart.index', compact(
            'cart',
            'subtotal',
            'totalQuantity',
            'warningMessage',
            'activeStudent',
            'studentDiscount',
            'activeTradeIn',
            'tradeInCredit',
            'activeInstallmentPlan',
            'finalTotal'
        ));
    }

    /**
     * Thêm sản phẩm vào giỏ hàng trong session (dùng chung cho nút thêm giỏ và AI Chat)
     *
     * @return array{success: bool, status: int, message: string, cart: array<int|string, mixed>, total_quantity: int}
     */
    public static function addToSessionCart(Product $product, int $quantity = 1): array
    {
        $product->refresh();
        $cart = session()->get('cart', []);

        if ($product->stock <= 0) {
            return [
                'success' => false,
                'status' => 422,
                'message' => "Sản phẩm \"{$product->name}\" hiện tại đã hết hàng!",
                'cart' => $cart,
                'total_quantity' => array_sum(array_column($cart, 'quantity')),
            ];
        }

        if ($quantity < 1) {
            $quantity = 1;
        }

        if (isset($cart[$product->id])) {
            $currentQty = (int) $cart[$product->id]['quantity'];
            $newQuantity = $currentQty + $quantity;

            if ($newQuantity > $product->stock) {
                $remainingCanAdd = max(0, $product->stock - $currentQty);
                $msg = $remainingCanAdd > 0
                    ? "Bạn đã có {$currentQty} sản phẩm trong giỏ hàng. Chỉ có thể thêm tối đa {$remainingCanAdd} sản phẩm nữa (tồn kho còn sẵn: {$product->stock})!"
                    : "Bạn đã thêm toàn bộ số lượng sản phẩm có sẵn trong kho ({$product->stock} sản phẩm) vào giỏ hàng!";

                return [
                    'success' => false,
                    'status' => 422,
                    'message' => $msg,
                    'cart' => $cart,
                    'total_quantity' => array_sum(array_column($cart, 'quantity')),
                ];
            }

            $cart[$product->id]['quantity'] = $newQuantity;
            $cart[$product->id]['stock'] = $product->stock;
            $cart[$product->id]['price'] = (float) $product->price;
        } else {
            if ($quantity > $product->stock) {
                return [
                    'success' => false,
                    'status' => 422,
                    'message' => "Số lượng yêu cầu ({$quantity}) vượt quá số lượng còn sẵn trong kho ({$product->stock} sản phẩm)!",
                    'cart' => $cart,
                    'total_quantity' => array_sum(array_column($cart, 'quantity')),
                ];
            }

            $cart[$product->id] = [
                'id' => $product->id,
                'name' => $product->name,
                'price' => (float) $product->price,
                'image' => $product->image_url ?? $product->image,
                'quantity' => $quantity,
                'stock' => $product->stock,
            ];
        }

        session()->put('cart', $cart);

        return [
            'success' => true,
            'status' => 200,
            'message' => "Đã thêm {$quantity} sản phẩm \"{$product->name}\" vào giỏ hàng thành công!",
            'cart' => $cart,
            'total_quantity' => array_sum(array_column($cart, 'quantity')),
        ];
    }

    /**
     * Thêm sản phẩm vào giỏ hàng (kiểm tra tồn kho nghiêm ngặt)
     */
    public function add(Request $request, Product $product)
    {
        $quantity = (int) $request->input('quantity', 1);
        $result = self::addToSessionCart($product, $quantity);

        if (! $result['success']) {
            if ($request->wantsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => $result['message'],
                ], $result['status']);
            }

            return back()->with('error', $result['message']);
        }

        // Hỗ trợ nút "Mua ngay": Thêm vào giỏ và chuyển thẳng hướng tới trang Giỏ hàng
        if ($request->filled('buy_now')) {
            return redirect()->route('cart.index')->with('success', "Đã thêm \"{$product->name}\" vào giỏ hàng! Đang chuyển đến trang đặt hàng.");
        }

        if ($request->wantsJson()) {
            return response()->json([
                'success' => true,
                'message' => $result['message'],
                'cart' => $result['cart'],
                'total_quantity' => $result['total_quantity'],
            ]);
        }

        return back()->with('success', "Đã thêm \"{$product->name}\" vào giỏ hàng thành công!");
    }

    /**
     * Cập nhật số lượng sản phẩm trong giỏ hàng (chặn tuyệt đối đặt vượt quá tồn kho)
     */
    public function update(Request $request, Product $product)
    {
        $product->refresh();
        $cart = session()->get('cart', []);

        if (! isset($cart[$product->id])) {
            if ($request->wantsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Sản phẩm không tồn tại trong giỏ hàng!',
                ], 404);
            }

            return redirect()->route('cart.index')->with('error', 'Sản phẩm không tồn tại trong giỏ hàng!');
        }

        $action = $request->input('action');

        if ($action === 'increase') {
            $quantity = $cart[$product->id]['quantity'] + 1;
        } elseif ($action === 'decrease') {
            $quantity = $cart[$product->id]['quantity'] - 1;
        } elseif ($request->has('quantity')) {
            $rawQty = $request->input('quantity');
            if (! is_numeric($rawQty)) {
                if ($request->wantsJson()) {
                    return response()->json([
                        'success' => false,
                        'message' => 'Số lượng nhập vào không hợp lệ!',
                    ], 422);
                }

                return redirect()->route('cart.index')->with('error', 'Số lượng nhập vào không hợp lệ!');
            }
            $quantity = (int) $rawQty;
        } else {
            $quantity = $cart[$product->id]['quantity'];
        }

        if ($quantity <= 0) {
            unset($cart[$product->id]);
            session()->put('cart', $cart);

            if ($request->wantsJson()) {
                return response()->json([
                    'success' => true,
                    'message' => "Đã xóa \"{$product->name}\" khỏi giỏ hàng!",
                    'removed' => true,
                    'cart' => $cart,
                    'total_quantity' => array_sum(array_column($cart, 'quantity')),
                ]);
            }

            return redirect()->route('cart.index')->with('success', "Đã xóa \"{$product->name}\" khỏi giỏ hàng!");
        }

        // CHẶN VƯỢT TỒN KHO: Không được vượt quá số lượng sản phẩm có sẵn trong kho
        if ($quantity > $product->stock) {
            $cart[$product->id]['quantity'] = $product->stock;
            $cart[$product->id]['stock'] = $product->stock;
            session()->put('cart', $cart);

            $msg = "Sản phẩm \"{$product->name}\" chỉ còn sẵn {$product->stock} sản phẩm trong kho. Đã tự động điều chỉnh về số lượng tối đa!";
            if ($request->wantsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => $msg,
                    'cart' => $cart,
                    'total_quantity' => array_sum(array_column($cart, 'quantity')),
                ], 422);
            }

            return redirect()->route('cart.index')->with('error', $msg);
        }

        $cart[$product->id]['quantity'] = $quantity;
        $cart[$product->id]['stock'] = $product->stock;
        session()->put('cart', $cart);

        if ($request->wantsJson()) {
            return response()->json([
                'success' => true,
                'message' => 'Đã cập nhật số lượng thành công!',
                'cart' => $cart,
                'total_quantity' => array_sum(array_column($cart, 'quantity')),
            ]);
        }

        return redirect()->route('cart.index')->with('success', 'Đã cập nhật số lượng thành công!');
    }

    /**
     * Xóa sản phẩm khỏi giỏ hàng
     */
    public function remove(Product $product)
    {
        $cart = session()->get('cart', []);

        if (isset($cart[$product->id])) {
            $productName = $cart[$product->id]['name'];
            unset($cart[$product->id]);
            session()->put('cart', $cart);

            return redirect()->route('cart.index')->with('success', "Đã xóa \"{$productName}\" khỏi giỏ hàng!");
        }

        return redirect()->route('cart.index')->with('error', 'Sản phẩm không có trong giỏ hàng!');
    }

    /**
     * Xóa toàn bộ giỏ hàng
     */
    public function clear()
    {
        session()->forget('cart');

        return redirect()->route('cart.index')->with('success', 'Đã xóa toàn bộ sản phẩm trong giỏ hàng!');
    }
}
