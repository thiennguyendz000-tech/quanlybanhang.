<?php

namespace App\Http\Controllers;

use App\Models\InstallmentApplication;
use App\Models\Product;
use App\Services\StoreServiceCalculator;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class InstallmentController extends Controller
{
    /**
     * Hiển thị trang Ưu đãi Ngân hàng - Trả góp 0% Lãi suất & Hoàn tiền đến 2 triệu.
     */
    public function index(Request $request): View
    {
        $products = Product::where('stock', '>', 0)
            ->orderBy('name')
            ->get(['id', 'name', 'price', 'image', 'stock']);

        $bankOffers = StoreServiceCalculator::bankOffers();
        $selectedProductId = $request->integer('product_id') ?: ($products->first()?->id);

        $myIds = session()->get('my_installment_ids', []);
        $recentApplications = InstallmentApplication::with('product')
            ->when(auth()->check(), function ($q) use ($myIds) {
                $q->where(function ($sub) use ($myIds) {
                    $sub->where('user_id', auth()->id());
                    if (! empty($myIds)) {
                        $sub->orWhereIn('id', $myIds);
                    }
                });
            }, function ($q) use ($myIds) {
                if (! empty($myIds)) {
                    $q->whereIn('id', $myIds);
                } else {
                    $q->whereRaw('1 = 0');
                }
            })
            ->latest()
            ->take(10)
            ->get();

        return view('services.installment', compact(
            'products',
            'bankOffers',
            'selectedProductId',
            'recentApplications'
        ));
    }

    /**
     * Lưu hồ sơ đăng ký trả góp 0% và tùy chọn chuyển thẳng sang thanh toán trả góp.
     */
    public function store(Request $request): RedirectResponse
    {
        $validBanks = array_column(StoreServiceCalculator::bankOffers(), 'code');

        $validated = $request->validate([
            'product_id' => ['nullable', 'integer', 'exists:products,id'],
            'custom_amount' => ['nullable', 'numeric', 'min:3000000', 'max:500000000'],
            'customer_name' => ['required', 'string', 'min:2', 'max:255'],
            'customer_phone' => ['required', 'string', 'regex:/^(0|\+84)(3|5|7|8|9)[0-9]{8}$/'],
            'customer_email' => ['nullable', 'email', 'max:255'],
            'installment_type' => ['required', 'string', 'in:credit_card,finance_company'],
            'bank_name' => ['required', 'string', 'in:'.implode(',', $validBanks)],
            'term_months' => ['required', 'integer', 'in:3,6,9,12'],
            'prepay_percent' => ['required', 'integer', 'in:0,20,30,50'],
            'note' => ['nullable', 'string', 'max:1000'],
            'proceed_checkout' => ['nullable', 'boolean'],
        ], [
            'customer_name.required' => 'Vui lòng nhập họ và tên người đứng tên trả góp.',
            'customer_phone.required' => 'Vui lòng nhập số điện thoại liên hệ.',
            'customer_phone.regex' => 'Số điện thoại không hợp lệ (10 chữ số Việt Nam).',
            'bank_name.in' => 'Ngân hàng / đơn vị tài chính đối tác không hợp lệ.',
        ]);

        $product = ! empty($validated['product_id']) ? Product::find($validated['product_id']) : null;
        $price = $product ? (float) $product->price : (float) ($validated['custom_amount'] ?? 0);

        if ($price <= 0) {
            return redirect()->back()
                ->withInput()
                ->with('error', 'Vui lòng chọn sản phẩm hoặc nhập số tiền cần trả góp (tối thiểu 3.000.000đ).');
        }

        $calc = StoreServiceCalculator::calculateInstallment(
            $price,
            (int) $validated['prepay_percent'],
            (int) $validated['term_months'],
            $validated['bank_name']
        );

        $applicationCode = 'TG'.date('ymd').strtoupper(substr(uniqid(), -4));

        $application = InstallmentApplication::create([
            'application_code' => $applicationCode,
            'user_id' => auth()->id(),
            'product_id' => $product?->id,
            'customer_name' => $validated['customer_name'],
            'customer_phone' => $validated['customer_phone'],
            'customer_email' => $validated['customer_email'] ?? auth()->user()?->email,
            'installment_type' => $validated['installment_type'],
            'bank_name' => $validated['bank_name'],
            'term_months' => $calc['term_months'],
            'prepay_percent' => $calc['prepay_percent'],
            'product_price' => $calc['product_price'],
            'prepay_amount' => $calc['prepay_amount'],
            'loan_amount' => $calc['loan_amount'],
            'monthly_amount' => $calc['monthly_amount'],
            'cashback_amount' => $calc['cashback_amount'],
            'status' => 'pending',
            'note' => $validated['note'] ?? null,
        ]);

        $myIds = session()->get('my_installment_ids', []);
        $myIds[] = $application->id;
        session()->put('my_installment_ids', array_values(array_unique($myIds)));

        if ($request->boolean('proceed_checkout') && $product && $product->stock > 0) {
            $cart = session()->get('cart', []);
            if (! isset($cart[$product->id])) {
                CartController::addToSessionCart($product, 1);
            }

            session()->put('active_installment_plan', [
                'application_id' => $application->id,
                'application_code' => $application->application_code,
                'installment_type' => $application->installment_type,
                'bank_name' => $application->bank_name,
                'term_months' => $application->term_months,
                'prepay_percent' => $application->prepay_percent,
                'monthly_amount' => $calc['monthly_amount'],
                'cashback_amount' => $calc['cashback_amount'],
            ]);

            return redirect()->route('checkout.index')
                ->with('success', "Đã chọn gói trả góp 0% {$application->bank_name} ({$application->term_months} tháng). Vui lòng hoàn tất thông tin đặt hàng!");
        }

        return redirect()->route('installment.index')
            ->with('success', "Đăng ký hồ sơ trả góp 0% #{$application->application_code} thành công! Góp dự kiến ".number_format($calc['monthly_amount'], 0, ',', '.').' ₫/tháng.');
    }

    /**
     * Xóa cấu hình trả góp đang gắn với phiên thanh toán.
     */
    public function clearSessionPlan(): RedirectResponse
    {
        session()->forget('active_installment_plan');

        return redirect()->back()->with('success', 'Đã hủy chọn gói trả góp 0% trong phiên thanh toán.');
    }
}
