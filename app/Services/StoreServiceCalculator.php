<?php

namespace App\Services;

class StoreServiceCalculator
{
    /**
     * Danh sách thiết bị mẫu thu cũ đổi mới theo nhóm.
     *
     * @return array<string, array<int, array{name: string, base_value: int, storages: array<int, string>}>>
     */
    public static function tradeInDevicePresets(): array
    {
        return [
            'phone' => [
                ['name' => 'iPhone 15 Pro Max', 'base_value' => 21500000, 'storages' => ['256GB', '512GB', '1TB']],
                ['name' => 'iPhone 15 Pro', 'base_value' => 18500000, 'storages' => ['128GB', '256GB', '512GB']],
                ['name' => 'iPhone 14 Pro Max', 'base_value' => 16500000, 'storages' => ['128GB', '256GB', '512GB']],
                ['name' => 'iPhone 13 Pro Max', 'base_value' => 12000000, 'storages' => ['128GB', '256GB', '512GB']],
                ['name' => 'iPhone 13', 'base_value' => 8500000, 'storages' => ['128GB', '256GB']],
                ['name' => 'Samsung Galaxy S24 Ultra', 'base_value' => 17500000, 'storages' => ['256GB', '512GB', '1TB']],
                ['name' => 'Samsung Galaxy S23 Ultra', 'base_value' => 12500000, 'storages' => ['256GB', '512GB']],
            ],
            'laptop' => [
                ['name' => 'MacBook Pro 14 M3', 'base_value' => 26000000, 'storages' => ['16GB/512GB', '18GB/512GB', '18GB/1TB']],
                ['name' => 'MacBook Air M2 13 inch', 'base_value' => 15500000, 'storages' => ['8GB/256GB', '16GB/512GB']],
                ['name' => 'MacBook Air M1 13 inch', 'base_value' => 11000000, 'storages' => ['8GB/256GB', '16GB/256GB']],
                ['name' => 'Dell XPS 13', 'base_value' => 14000000, 'storages' => ['16GB/512GB', '32GB/1TB']],
                ['name' => 'ASUS ROG Zephyrus G14', 'base_value' => 16500000, 'storages' => ['16GB/512GB', '32GB/1TB']],
            ],
            'tablet' => [
                ['name' => 'iPad Pro M2 11 inch', 'base_value' => 14500000, 'storages' => ['128GB', '256GB', '512GB']],
                ['name' => 'iPad Air M1 / Gen 5', 'base_value' => 9500000, 'storages' => ['64GB', '256GB']],
                ['name' => 'iPad Gen 10', 'base_value' => 6500000, 'storages' => ['64GB', '256GB']],
                ['name' => 'Samsung Galaxy Tab S9', 'base_value' => 10500000, 'storages' => ['128GB', '256GB']],
            ],
            'watch' => [
                ['name' => 'Apple Watch Ultra 2', 'base_value' => 12500000, 'storages' => ['49mm GPS+LTE']],
                ['name' => 'Apple Watch Series 9', 'base_value' => 6200000, 'storages' => ['41mm', '45mm']],
                ['name' => 'Apple Watch SE 2', 'base_value' => 3600000, 'storages' => ['40mm', '44mm']],
                ['name' => 'Samsung Galaxy Watch 6', 'base_value' => 3200000, 'storages' => ['40mm', '44mm']],
            ],
        ];
    }

    /**
     * Tính toán định giá thiết bị cũ & mức trợ giá lên đời (tối đa 5.000.000đ).
     *
     * @return array{estimated_value: int, subsidy_amount: int, total_credit: int}
     */
    public static function calculateTradeInValuation(
        string $deviceCategory,
        string $deviceName,
        ?string $storage,
        string $conditionGrade,
        ?int $batteryHealth = null,
        ?float $targetProductPrice = null
    ): array {
        $presets = self::tradeInDevicePresets();
        $baseValue = match ($deviceCategory) {
            'laptop' => 13000000,
            'tablet' => 8000000,
            'watch' => 4500000,
            default => 9000000,
        };

        $normalizedTarget = mb_strtolower(trim($deviceName));
        foreach ($presets[$deviceCategory] ?? [] as $item) {
            if (mb_strtolower($item['name']) === $normalizedTarget) {
                $baseValue = $item['base_value'];
                break;
            }
        }

        $storageFactor = match (true) {
            str_contains((string) $storage, '1TB') => 1.16,
            str_contains((string) $storage, '512GB') => 1.10,
            str_contains((string) $storage, '256GB') => 1.05,
            str_contains((string) $storage, '45mm'), str_contains((string) $storage, '44mm') => 1.05,
            default => 1.00,
        };

        $conditionFactor = match ($conditionGrade) {
            'grade_1' => 1.00,
            'grade_2' => 0.85,
            'grade_3' => 0.70,
            'grade_4' => 0.50,
            default => 0.80,
        };

        $batteryFactor = ($batteryHealth !== null && $batteryHealth < 80) ? 0.95 : 1.00;

        $estimatedValue = (int) (round(($baseValue * $storageFactor * $conditionFactor * $batteryFactor) / 50000) * 50000);
        $estimatedValue = max(500000, $estimatedValue);

        // Trợ giá lên đời: tối thiểu 500.000đ, 15% giá thu cũ (tăng lên 20% nếu đổi máy trên 20tr), trần 5.000.000đ
        $subsidyRate = ($targetProductPrice !== null && $targetProductPrice >= 20000000) ? 0.20 : 0.15;
        $subsidyAmount = (int) (round(($estimatedValue * $subsidyRate) / 50000) * 50000);
        $subsidyAmount = max(500000, min(5000000, $subsidyAmount));

        return [
            'estimated_value' => $estimatedValue,
            'subsidy_amount' => $subsidyAmount,
            'total_credit' => $estimatedValue + $subsidyAmount,
        ];
    }

    /**
     * Tính số tiền được giảm theo chương trình S-Student.
     */
    public static function calculateStudentDiscount(float $subtotal, int $discountPercent = 10): int
    {
        if ($subtotal <= 0 || $discountPercent <= 0) {
            return 0;
        }

        return (int) round($subtotal * ($discountPercent / 100));
    }

    /**
     * Danh sách ưu đãi ngân hàng & công ty tài chính đối tác trả góp 0%.
     *
     * @return array<int, array{code: string, name: string, type: string, min_order: int, cashback_rate: float, max_cashback: int, badge: string, description: string}>
     */
    public static function bankOffers(): array
    {
        return [
            [
                'code' => 'VPBank',
                'name' => 'VPBank Lady / StepUp / Platinum',
                'type' => 'credit_card',
                'min_order' => 10000000,
                'cashback_rate' => 0.10,
                'max_cashback' => 2000000,
                'badge' => 'Hoàn đến 2.000.000đ',
                'description' => 'Hoàn 10% tối đa 2.000.000đ cho đơn từ 10 triệu, trả góp 0% kỳ hạn đến 12 tháng.',
            ],
            [
                'code' => 'Techcombank',
                'name' => 'Techcombank Visa Signature / Spark',
                'type' => 'credit_card',
                'min_order' => 15000000,
                'cashback_rate' => 0.08,
                'max_cashback' => 1500000,
                'badge' => 'Hoàn đến 1.500.000đ',
                'description' => 'Hoàn 8% tối đa 1.500.000đ cho đơn từ 15 triệu, miễn phí chuyển đổi 3-6 tháng.',
            ],
            [
                'code' => 'HSBC',
                'name' => 'HSBC Live+ / Cash Back',
                'type' => 'credit_card',
                'min_order' => 12000000,
                'cashback_rate' => 0.08,
                'max_cashback' => 1200000,
                'badge' => 'Hoàn đến 1.200.000đ',
                'description' => 'Hoàn tiền đến 1.200.000đ cho chủ thẻ tín dụng HSBC, xét duyệt trực tuyến tức thì.',
            ],
            [
                'code' => 'VIB',
                'name' => 'VIB Cash Back / Online Plus',
                'type' => 'credit_card',
                'min_order' => 8000000,
                'cashback_rate' => 0.07,
                'max_cashback' => 1000000,
                'badge' => 'Hoàn đến 1.000.000đ',
                'description' => 'Giảm trực tiếp hoặc hoàn tiền đến 1.000.000đ cho đơn từ 8 triệu.',
            ],
            [
                'code' => 'Sacombank',
                'name' => 'Sacombank Visa / Mastercard',
                'type' => 'credit_card',
                'min_order' => 5000000,
                'cashback_rate' => 0.05,
                'max_cashback' => 500000,
                'badge' => 'Hoàn 500.000đ',
                'description' => 'Trả góp 0% lãi suất áp dụng đơn từ 3 triệu, hoàn 500.000đ đơn từ 5 triệu.',
            ],
            [
                'code' => 'Home Credit',
                'name' => 'Home Credit (Duyệt CCCD)',
                'type' => 'finance_company',
                'min_order' => 5000000,
                'cashback_rate' => 0.03,
                'max_cashback' => 300000,
                'badge' => 'Duyệt 15 phút',
                'description' => 'Không cần thẻ tín dụng, chỉ cần CCCD gắn chip, trả trước từ 20%, lãi suất 0%.',
            ],
        ];
    }

    /**
     * Tính lịch trả góp 0% và số tiền hoàn từ ngân hàng đối tác.
     *
     * @return array{product_price: int, prepay_percent: int, prepay_amount: int, loan_amount: int, term_months: int, monthly_amount: int, cashback_amount: int, effective_total: int}
     */
    public static function calculateInstallment(
        float $price,
        int $prepayPercent,
        int $termMonths,
        string $bankCode
    ): array {
        $productPrice = max(0, (int) round($price));
        $prepayPercent = max(0, min(80, $prepayPercent));
        $termMonths = in_array($termMonths, [3, 6, 9, 12], true) ? $termMonths : 6;

        $prepayAmount = (int) round($productPrice * ($prepayPercent / 100));
        $loanAmount = max(0, $productPrice - $prepayAmount);
        $monthlyAmount = $termMonths > 0 ? (int) ceil($loanAmount / $termMonths) : $loanAmount;

        $cashbackAmount = 0;
        foreach (self::bankOffers() as $offer) {
            if ($offer['code'] === $bankCode && $productPrice >= $offer['min_order']) {
                $rawCashback = (int) (round(($productPrice * $offer['cashback_rate']) / 10000) * 10000);
                $cashbackAmount = min($offer['max_cashback'], $rawCashback);
                break;
            }
        }

        return [
            'product_price' => $productPrice,
            'prepay_percent' => $prepayPercent,
            'prepay_amount' => $prepayAmount,
            'loan_amount' => $loanAmount,
            'term_months' => $termMonths,
            'monthly_amount' => $monthlyAmount,
            'cashback_amount' => $cashbackAmount,
            'effective_total' => max(0, $productPrice - $cashbackAmount),
        ];
    }
}
