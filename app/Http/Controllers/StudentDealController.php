<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\StudentVerification;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class StudentDealController extends Controller
{
    /**
     * Lấy hồ sơ S-Student đang hoạt động trong phiên hoặc tài khoản hiện tại.
     */
    public static function resolveActiveVerification(): ?StudentVerification
    {
        if (session('student_discount_disabled')) {
            return null;
        }

        $sessionId = session('active_student_verification_id');
        if ($sessionId) {
            $found = StudentVerification::where('id', $sessionId)
                ->where('status', 'approved')
                ->first();
            if ($found) {
                return $found;
            }
        }

        if (auth()->check()) {
            return StudentVerification::where('user_id', auth()->id())
                ->where('status', 'approved')
                ->latest()
                ->first();
        }

        return null;
    }

    /**
     * Hiển thị trang đăng ký và danh sách ưu đãi S-Student (Giảm thêm 10%).
     */
    public function index(): View
    {
        $activeVerification = self::resolveActiveVerification();
        $featuredProducts = Product::with('category')
            ->where('stock', '>', 0)
            ->latest()
            ->take(12)
            ->get();

        $myVerifications = collect();
        if (auth()->check()) {
            $myVerifications = StudentVerification::where('user_id', auth()->id())
                ->latest()
                ->get();
        } elseif ($activeVerification) {
            $myVerifications = collect([$activeVerification]);
        }

        return view('services.s-student', compact('activeVerification', 'featuredProducts', 'myVerifications'));
    }

    /**
     * Đăng ký và kích hoạt thẻ ưu đãi S-Student (giảm 10% giá niêm yết).
     */
    public function store(Request $request): RedirectResponse
    {
        $maxYear = (int) date('Y') + 8;
        $minYear = (int) date('Y');

        $validated = $request->validate([
            'full_name' => ['required', 'string', 'min:2', 'max:255'],
            'phone' => ['required', 'string', 'regex:/^(0|\+84)(3|5|7|8|9)[0-9]{8}$/'],
            'email' => ['required', 'email', 'max:255'],
            'school_name' => ['required', 'string', 'min:3', 'max:255'],
            'student_id_code' => ['required', 'string', 'min:3', 'max:50'],
            'graduation_year' => ['required', 'integer', "min:{$minYear}", "max:{$maxYear}"],
            'student_card' => ['nullable', 'image', 'max:2048'],
        ], [
            'full_name.required' => 'Vui lòng nhập họ và tên học sinh / sinh viên.',
            'phone.required' => 'Vui lòng nhập số điện thoại liên hệ.',
            'phone.regex' => 'Số điện thoại không hợp lệ (10 chữ số Việt Nam).',
            'email.required' => 'Vui lòng nhập email trường hoặc email cá nhân.',
            'school_name.required' => 'Vui lòng nhập tên trường đang theo học.',
            'student_id_code.required' => 'Vui lòng nhập mã số học sinh / sinh viên.',
        ]);

        $cardPath = null;
        if ($request->hasFile('student_card')) {
            $cardPath = $request->file('student_card')->store('student-cards', 'public');
        }

        $verificationCode = 'SV'.date('ymd').strtoupper(substr(uniqid(), -4));

        $verification = StudentVerification::create([
            'verification_code' => $verificationCode,
            'user_id' => auth()->id(),
            'full_name' => $validated['full_name'],
            'phone' => $validated['phone'],
            'email' => $validated['email'],
            'school_name' => $validated['school_name'],
            'student_id_code' => strtoupper(trim($validated['student_id_code'])),
            'graduation_year' => (int) $validated['graduation_year'],
            'student_card_path' => $cardPath,
            'discount_percent' => 10,
            'status' => 'approved',
            'verified_at' => now(),
        ]);

        session()->forget('student_discount_disabled');
        session()->put('active_student_verification_id', $verification->id);

        if ($request->boolean('redirect_to_cart')) {
            return redirect()->route('cart.index')
                ->with('success', "Kích hoạt ưu đãi S-Student #{$verification->verification_code} thành công! Bạn được giảm thêm 10% giá niêm yết.");
        }

        return redirect()->route('s-student.index')
            ->with('success', "Đăng ký S-Student thành công! Mã ưu đãi của bạn là #{$verification->verification_code} (giảm thêm 10% đã được kích hoạt).");
    }

    /**
     * Kích hoạt lại mã S-Student đã đăng ký vào giỏ hàng.
     */
    public function applyToCart(Request $request): RedirectResponse
    {
        $verification = null;

        if ($request->filled('verification_code')) {
            $code = ltrim(trim((string) $request->input('verification_code')), '#');
            $verification = StudentVerification::where('verification_code', $code)
                ->where('status', 'approved')
                ->first();
        } elseif (auth()->check()) {
            $verification = StudentVerification::where('user_id', auth()->id())
                ->where('status', 'approved')
                ->latest()
                ->first();
        }

        if (! $verification) {
            return redirect()->back()->with('error', 'Không tìm thấy mã S-Student hợp lệ hoặc hồ sơ chưa được duyệt.');
        }

        session()->forget('student_discount_disabled');
        session()->put('active_student_verification_id', $verification->id);

        return redirect()->route('cart.index')
            ->with('success', "Đã áp dụng ưu đãi S-Student #{$verification->verification_code} (giảm 10%) vào giỏ hàng!");
    }

    /**
     * Tạm tắt ưu đãi S-Student trong giỏ hàng hiện tại.
     */
    public function removeFromCart(): RedirectResponse
    {
        session()->forget('active_student_verification_id');
        session()->put('student_discount_disabled', true);

        return redirect()->back()->with('success', 'Đã gỡ ưu đãi S-Student khỏi giỏ hàng.');
    }
}
