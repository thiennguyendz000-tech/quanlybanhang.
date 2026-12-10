<?php

namespace App\Http\Controllers;

use App\Models\InstallmentApplication;
use App\Models\StudentVerification;
use App\Models\TradeInRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AdminServiceController extends Controller
{
    /**
     * Quản lý tổng hợp 3 dịch vụ: Thu cũ Đổi mới, S-Student và Trả góp 0%.
     */
    public function index(Request $request): View
    {
        $activeTab = $request->input('tab', 'trade-in');
        $search = trim((string) $request->input('search', ''));

        $tradeIns = TradeInRequest::with(['user', 'targetProduct'])
            ->when($search !== '', function ($q) use ($search) {
                $q->where(function ($sub) use ($search) {
                    $sub->where('request_code', 'like', "%{$search}%")
                        ->orWhere('customer_name', 'like', "%{$search}%")
                        ->orWhere('customer_phone', 'like', "%{$search}%")
                        ->orWhere('device_name', 'like', "%{$search}%");
                });
            })
            ->latest()
            ->paginate(15, ['*'], 'trade_in_page')
            ->withQueryString();

        $students = StudentVerification::with('user')
            ->when($search !== '', function ($q) use ($search) {
                $q->where(function ($sub) use ($search) {
                    $sub->where('verification_code', 'like', "%{$search}%")
                        ->orWhere('full_name', 'like', "%{$search}%")
                        ->orWhere('phone', 'like', "%{$search}%")
                        ->orWhere('school_name', 'like', "%{$search}%")
                        ->orWhere('student_id_code', 'like', "%{$search}%");
                });
            })
            ->latest()
            ->paginate(15, ['*'], 'student_page')
            ->withQueryString();

        $installments = InstallmentApplication::with(['user', 'product'])
            ->when($search !== '', function ($q) use ($search) {
                $q->where(function ($sub) use ($search) {
                    $sub->where('application_code', 'like', "%{$search}%")
                        ->orWhere('customer_name', 'like', "%{$search}%")
                        ->orWhere('customer_phone', 'like', "%{$search}%")
                        ->orWhere('bank_name', 'like', "%{$search}%");
                });
            })
            ->latest()
            ->paginate(15, ['*'], 'installment_page')
            ->withQueryString();

        $counts = [
            'trade_in' => TradeInRequest::count(),
            'student' => StudentVerification::count(),
            'installment' => InstallmentApplication::count(),
        ];

        return view('admin.services.index', compact(
            'activeTab',
            'search',
            'tradeIns',
            'students',
            'installments',
            'counts'
        ));
    }

    public function updateTradeInStatus(Request $request, TradeInRequest $tradeInRequest): RedirectResponse
    {
        $validated = $request->validate([
            'status' => ['required', 'string', 'in:pending,appraised,approved,completed,cancelled'],
        ]);

        $tradeInRequest->update(['status' => $validated['status']]);

        return redirect()->route('admin.services.index', ['tab' => 'trade-in'])
            ->with('success', "Đã cập nhật trạng thái phiếu thu cũ #{$tradeInRequest->request_code}.");
    }

    public function updateStudentStatus(Request $request, StudentVerification $studentVerification): RedirectResponse
    {
        $validated = $request->validate([
            'status' => ['required', 'string', 'in:pending,approved,rejected'],
        ]);

        $studentVerification->update([
            'status' => $validated['status'],
            'verified_at' => $validated['status'] === 'approved' ? now() : null,
        ]);

        return redirect()->route('admin.services.index', ['tab' => 's-student'])
            ->with('success', "Đã cập nhật trạng thái hồ sơ S-Student #{$studentVerification->verification_code}.");
    }

    public function updateInstallmentStatus(Request $request, InstallmentApplication $installmentApplication): RedirectResponse
    {
        $validated = $request->validate([
            'status' => ['required', 'string', 'in:pending,approved,completed,cancelled'],
        ]);

        $installmentApplication->update(['status' => $validated['status']]);

        return redirect()->route('admin.services.index', ['tab' => 'installment'])
            ->with('success', "Đã cập nhật trạng thái hồ sơ trả góp #{$installmentApplication->application_code}.");
    }
}
