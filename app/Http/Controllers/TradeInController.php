<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\TradeInRequest;
use App\Services\StoreServiceCalculator;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class TradeInController extends Controller
{
    /**
     * Hiển thị trang Thu cũ Đổi mới & công cụ định giá thiết bị.
     */
    public function index(Request $request): View
    {
        $products = Product::where('stock', '>', 0)
            ->orderBy('name')
            ->get(['id', 'name', 'price', 'image', 'stock']);

        $presets = StoreServiceCalculator::tradeInDevicePresets();
        $selectedTargetProductId = $request->integer('target_product_id') ?: null;

        $myRequestIds = session()->get('my_trade_in_ids', []);
        $recentRequests = TradeInRequest::with('targetProduct')
            ->when(auth()->check(), function ($q) use ($myRequestIds) {
                $q->where(function ($sub) use ($myRequestIds) {
                    $sub->where('user_id', auth()->id());
                    if (! empty($myRequestIds)) {
                        $sub->orWhereIn('id', $myRequestIds);
                    }
                });
            }, function ($q) use ($myRequestIds) {
                if (! empty($myRequestIds)) {
                    $q->whereIn('id', $myRequestIds);
                } else {
                    $q->whereRaw('1 = 0');
                }
            })
            ->latest()
            ->take(10)
            ->get();

        $lookupResult = null;
        if ($request->filled('lookup')) {
            $lookup = trim((string) $request->input('lookup'));
            $lookupResult = TradeInRequest::with('targetProduct')
                ->where('request_code', $lookup)
                ->orWhere('customer_phone', $lookup)
                ->latest()
                ->first();
        }

        return view('services.trade-in', compact(
            'products',
            'presets',
            'selectedTargetProductId',
            'recentRequests',
            'lookupResult'
        ));
    }

    /**
     * API tính toán định giá thiết bị cũ theo thời gian thực.
     */
    public function estimate(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'device_category' => ['required', 'string', 'in:phone,laptop,tablet,watch'],
            'device_name' => ['required', 'string', 'max:255'],
            'storage' => ['nullable', 'string', 'max:100'],
            'condition_grade' => ['required', 'string', 'in:grade_1,grade_2,grade_3,grade_4'],
            'battery_health' => ['nullable', 'integer', 'min:1', 'max:100'],
            'target_product_id' => ['nullable', 'integer', 'exists:products,id'],
        ]);

        $targetProduct = ! empty($validated['target_product_id'])
            ? Product::find($validated['target_product_id'])
            : null;

        $valuation = StoreServiceCalculator::calculateTradeInValuation(
            $validated['device_category'],
            $validated['device_name'],
            $validated['storage'] ?? null,
            $validated['condition_grade'],
            $validated['battery_health'] ?? null,
            $targetProduct ? (float) $targetProduct->price : null
        );

        $targetPrice = $targetProduct ? (int) round((float) $targetProduct->price) : 0;
        $amountToPay = $targetProduct ? max(0, $targetPrice - $valuation['total_credit']) : null;

        return response()->json([
            'success' => true,
            'data' => array_merge($valuation, [
                'target_product_price' => $targetPrice,
                'amount_to_pay' => $amountToPay,
            ]),
        ]);
    }

    /**
     * Lưu yêu cầu định giá thu cũ đổi mới và tùy chọn áp dụng ngay vào giỏ hàng.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'customer_name' => ['required', 'string', 'min:2', 'max:255'],
            'customer_phone' => ['required', 'string', 'regex:/^(0|\+84)(3|5|7|8|9)[0-9]{8}$/'],
            'device_category' => ['required', 'string', 'in:phone,laptop,tablet,watch'],
            'device_name' => ['required', 'string', 'min:2', 'max:255'],
            'storage' => ['nullable', 'string', 'max:100'],
            'condition_grade' => ['required', 'string', 'in:grade_1,grade_2,grade_3,grade_4'],
            'battery_health' => ['nullable', 'integer', 'min:1', 'max:100'],
            'target_product_id' => ['nullable', 'integer', 'exists:products,id'],
            'note' => ['nullable', 'string', 'max:1000'],
            'apply_to_cart' => ['nullable', 'boolean'],
        ], [
            'customer_name.required' => 'Vui lòng nhập họ tên của bạn.',
            'customer_phone.required' => 'Vui lòng nhập số điện thoại liên hệ.',
            'customer_phone.regex' => 'Số điện thoại Việt Nam không hợp lệ (10 số bắt đầu bằng 03, 05, 07, 08, 09 hoặc +84).',
            'device_name.required' => 'Vui lòng chọn hoặc nhập tên thiết bị cũ cần thu đổi.',
        ]);

        $targetProduct = ! empty($validated['target_product_id'])
            ? Product::find($validated['target_product_id'])
            : null;

        $valuation = StoreServiceCalculator::calculateTradeInValuation(
            $validated['device_category'],
            $validated['device_name'],
            $validated['storage'] ?? null,
            $validated['condition_grade'],
            $validated['battery_health'] ?? null,
            $targetProduct ? (float) $targetProduct->price : null
        );

        $requestCode = 'TC'.date('ymd').strtoupper(substr(uniqid(), -4));

        $tradeIn = TradeInRequest::create([
            'request_code' => $requestCode,
            'user_id' => auth()->id(),
            'target_product_id' => $targetProduct?->id,
            'customer_name' => $validated['customer_name'],
            'customer_phone' => $validated['customer_phone'],
            'device_category' => $validated['device_category'],
            'device_name' => $validated['device_name'],
            'storage' => $validated['storage'] ?? null,
            'condition_grade' => $validated['condition_grade'],
            'battery_health' => $validated['battery_health'] ?? null,
            'estimated_value' => $valuation['estimated_value'],
            'subsidy_amount' => $valuation['subsidy_amount'],
            'total_trade_in_credit' => $valuation['total_credit'],
            'status' => 'appraised',
            'note' => $validated['note'] ?? null,
        ]);

        $myIds = session()->get('my_trade_in_ids', []);
        $myIds[] = $tradeIn->id;
        session()->put('my_trade_in_ids', array_values(array_unique($myIds)));

        if ($request->boolean('apply_to_cart')) {
            if ($targetProduct && $targetProduct->stock > 0) {
                $cart = session()->get('cart', []);
                if (! isset($cart[$targetProduct->id])) {
                    CartController::addToSessionCart($targetProduct, 1);
                }
            }
            session()->put('active_trade_in_id', $tradeIn->id);

            return redirect()->route('cart.index')
                ->with('success', "Đã tạo phiếu thu cũ #{$tradeIn->request_code} (tổng ưu đãi ".number_format($valuation['total_credit'], 0, ',', '.').' ₫) và áp dụng vào giỏ hàng!');
        }

        return redirect()->route('trade-in.index')
            ->with('success', "Đã định giá thiết bị thành công! Mã phiếu của bạn là #{$tradeIn->request_code} với tổng giá trị thu đổi ".number_format($valuation['total_credit'], 0, ',', '.').' ₫.');
    }

    /**
     * Áp dụng phiếu thu cũ đổi mới vào giỏ hàng hiện tại.
     */
    public function applyToCart(TradeInRequest $tradeInRequest): RedirectResponse
    {
        $myIds = session()->get('my_trade_in_ids', []);
        $isOwner = (auth()->check() && $tradeInRequest->user_id === auth()->id())
            || in_array($tradeInRequest->id, $myIds, true)
            || (auth()->check() && auth()->user()->isAdmin());

        if (! $isOwner) {
            abort(403);
        }

        if ($tradeInRequest->status === 'cancelled') {
            return redirect()->back()->with('error', 'Phiếu thu cũ này đã bị hủy.');
        }

        if ($tradeInRequest->targetProduct && $tradeInRequest->targetProduct->stock > 0) {
            $cart = session()->get('cart', []);
            if (! isset($cart[$tradeInRequest->targetProduct->id])) {
                CartController::addToSessionCart($tradeInRequest->targetProduct, 1);
            }
        }

        session()->put('active_trade_in_id', $tradeInRequest->id);

        return redirect()->route('cart.index')
            ->with('success', "Đã áp dụng phiếu thu cũ #{$tradeInRequest->request_code} vào giỏ hàng.");
    }

    /**
     * Gỡ phiếu thu cũ đổi mới khỏi giỏ hàng.
     */
    public function removeFromCart(): RedirectResponse
    {
        session()->forget('active_trade_in_id');

        return redirect()->back()->with('success', 'Đã gỡ ưu đãi Thu cũ Đổi mới khỏi giỏ hàng.');
    }
}
