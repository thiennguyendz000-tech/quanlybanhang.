<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use App\Services\GeminiService;
use Exception;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use RuntimeException;

class ChatbotController extends Controller
{
    /**
     * Hiển thị trang giao diện Chatbot chuyên dụng
     */
    public function index()
    {
        return view('chatbot');
    }

    /**
     * Nhận câu hỏi, gọi Google Gemini API, xử lý thêm giỏ hàng / mở form đặt hàng (nếu có) và trả kết quả JSON
     */
    public function send(Request $request, GeminiService $gemini): JsonResponse
    {
        $data = $request->validate([
            'message' => 'required|string|max:1000',
        ], [
            'message.required' => 'Bạn chưa nhập câu hỏi.',
            'message.max' => 'Câu hỏi tối đa 1000 ký tự.',
        ]);

        $history = session('chat_history', []);

        try {
            $rawReply = $gemini->chat($history, $data['message']);
        } catch (RuntimeException $e) {
            return response()->json(['reply' => $e->getMessage()], 503);
        }

        $processed = $this->processChatActions($rawReply);
        $reply = $processed['reply'];

        // Lưu lịch sử chat phiên làm việc (giữ 10 lượt gần nhất)
        $history[] = ['role' => 'user', 'text' => $data['message']];
        $history[] = ['role' => 'model', 'text' => $reply];
        session(['chat_history' => array_slice($history, -10)]);

        return response()->json([
            'reply' => $reply,
            'cart_updated' => $processed['cart_updated'],
            'total_quantity' => $processed['total_quantity'],
            'open_order' => $processed['open_order'],
        ]);
    }

    /**
     * Lấy thông tin tồn kho và giá mới nhất của sản phẩm để đặt hàng nhanh tại Chat AI
     */
    public function productInfo(Product $product): JsonResponse
    {
        $product->refresh();

        return response()->json([
            'id' => $product->id,
            'name' => $product->name,
            'price' => (float) $product->price,
            'stock' => (int) $product->stock,
            'image_url' => $product->image_url,
        ]);
    }

    /**
     * Đặt hàng nhanh trực tiếp từ khung Chat AI (kiểm tra tồn kho và trừ kho trong Transaction)
     */
    public function quickOrder(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'product_id' => ['required', 'integer', 'exists:products,id'],
            'quantity' => ['required', 'integer', 'min:1'],
            'customer_name' => ['required', 'string', 'min:2', 'max:255'],
            'customer_phone' => [
                'required',
                'string',
                'regex:/^(0|\+84)(3|5|7|8|9)[0-9]{8}$/',
            ],
            'customer_email' => ['nullable', 'email', 'max:255'],
            'shipping_address' => ['required', 'string', 'min:10', 'max:500'],
            'payment_method' => ['required', 'string', 'in:cod,banking,momo,vnpay'],
            'note' => ['nullable', 'string', 'max:1000'],
        ], [
            'product_id.required' => 'Thiếu thông tin sản phẩm cần đặt.',
            'product_id.exists' => 'Sản phẩm không tồn tại trong hệ thống.',
            'quantity.required' => 'Vui lòng nhập số lượng đặt mua.',
            'quantity.min' => 'Số lượng đặt mua tối thiểu là 1.',
            'customer_name.required' => 'Vui lòng nhập họ và tên người nhận hàng.',
            'customer_name.min' => 'Họ và tên người nhận hàng tối thiểu 2 ký tự.',
            'customer_phone.required' => 'Vui lòng nhập số điện thoại liên hệ.',
            'customer_phone.regex' => 'Số điện thoại không hợp lệ! Vui lòng nhập số di động Việt Nam 10 chữ số (bắt đầu bằng 03, 05, 07, 08, 09 hoặc +84).',
            'customer_email.email' => 'Địa chỉ email không hợp lệ.',
            'shipping_address.required' => 'Vui lòng nhập địa chỉ giao hàng chi tiết.',
            'shipping_address.min' => 'Địa chỉ giao hàng tối thiểu 10 ký tự (số nhà, đường, phường/xã, quận/huyện...).',
            'payment_method.required' => 'Vui lòng chọn phương thức thanh toán.',
            'payment_method.in' => 'Phương thức thanh toán không hợp lệ.',
        ]);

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

        try {
            $result = DB::transaction(function () use ($validated) {
                $product = Product::where('id', $validated['product_id'])->lockForUpdate()->first();

                if (! $product) {
                    throw new Exception('Sản phẩm không tồn tại trong hệ thống.');
                }

                if ($product->stock <= 0) {
                    throw new Exception("Sản phẩm \"{$product->name}\" hiện đã hết hàng trong kho.");
                }

                $quantity = (int) $validated['quantity'];
                if ($product->stock < $quantity) {
                    throw new Exception("Sản phẩm \"{$product->name}\" chỉ còn sẵn {$product->stock} sản phẩm trong kho.");
                }

                $unitPrice = (float) $product->price;
                $totalAmount = $unitPrice * $quantity;
                $orderCode = 'DH'.date('ymd').strtoupper(substr(uniqid(), -4));

                $order = Order::create([
                    'order_code' => $orderCode,
                    'user_id' => auth()->id(),
                    'customer_name' => $validated['customer_name'],
                    'customer_phone' => $validated['customer_phone'],
                    'customer_email' => $validated['customer_email'] ?? (auth()->user()?->email),
                    'shipping_address' => $validated['shipping_address'],
                    'total_amount' => $totalAmount,
                    'shipping_fee' => 0,
                    'payment_method' => $validated['payment_method'],
                    'status' => 'pending',
                    'stock_deducted' => true,
                    'note' => $validated['note'] ?? null,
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

                return [
                    'order' => $order,
                    'product' => $product,
                    'quantity' => $quantity,
                    'total_amount' => $totalAmount,
                ];
            });

            $order = $result['order'];

            return response()->json([
                'success' => true,
                'message' => "Đặt hàng thành công! Mã đơn hàng của bạn là #{$order->order_code}.",
                'order' => [
                    'id' => $order->id,
                    'order_code' => $order->order_code,
                    'product_name' => $result['product']->name,
                    'quantity' => $result['quantity'],
                    'total_amount' => $result['total_amount'],
                    'success_url' => route('checkout.success', $order->id),
                ],
            ]);
        } catch (Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage(),
            ], 422);
        }
    }

    /**
     * Xóa lịch sử chat, bắt đầu cuộc trò chuyện mới
     */
    public function reset(): JsonResponse
    {
        session()->forget('chat_history');

        return response()->json(['ok' => true]);
    }

    /**
     * Xử lý lệnh ẩn [[ADD_TO_CART:ID:QTY]] và [[OPEN_ORDER:ID:QTY]] từ AI
     *
     * @return array{reply: string, cart_updated: bool, total_quantity: int, open_order: ?array{product_id: int, quantity: int}}
     */
    private function processChatActions(string $reply): array
    {
        $cartUpdated = false;
        $cart = session('cart', []);
        $totalQuantity = array_sum(array_column($cart, 'quantity'));
        $notes = [];
        $openOrder = null;

        if (preg_match_all('/\[\[ADD_TO_CART:(\d+)(?::(\d+))?\]\]/i', $reply, $matches, PREG_SET_ORDER)) {
            $reply = trim((string) preg_replace('/\[\[ADD_TO_CART:\d+(?::\d+)?\]\]/i', '', $reply));

            foreach ($matches as $match) {
                $productId = (int) $match[1];
                $quantity = isset($match[2]) ? max(1, (int) $match[2]) : 1;

                $product = Product::find($productId);
                if (! $product) {
                    $notes[] = '⚠️ Không tìm thấy sản phẩm để thêm vào giỏ hàng.';

                    continue;
                }

                $result = CartController::addToSessionCart($product, $quantity);
                $totalQuantity = $result['total_quantity'];

                if ($result['success']) {
                    $cartUpdated = true;
                    $notes[] = '🛒 '.$result['message'];
                } else {
                    $notes[] = '⚠️ '.$result['message'];
                }
            }
        }

        if (preg_match('/\[\[OPEN_ORDER:(\d+)(?::(\d+))?\]\]/i', $reply, $orderMatch)) {
            $reply = trim((string) preg_replace('/\[\[OPEN_ORDER:\d+(?::\d+)?\]\]/i', '', $reply));
            $orderProduct = Product::find((int) $orderMatch[1]);
            if ($orderProduct) {
                $openOrder = [
                    'product_id' => $orderProduct->id,
                    'quantity' => isset($orderMatch[2]) ? max(1, (int) $orderMatch[2]) : 1,
                ];
            }
        }

        if ($notes !== []) {
            $reply = trim($reply."\n\n".implode("\n", $notes));
        }

        return [
            'reply' => $reply,
            'cart_updated' => $cartUpdated,
            'total_quantity' => $totalQuantity,
            'open_order' => $openOrder,
        ];
    }
}
