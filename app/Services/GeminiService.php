<?php

namespace App\Services;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use RuntimeException;
use Throwable;

class GeminiService
{
    /**
     * Tạo system prompt phù hợp với LYThin Store và danh sách sản phẩm phù hợp với câu hỏi
     *
     * @param  array<int, array{role: string, text: string}>  $history
     */
    private function getSystemPrompt(array $history = [], string $message = ''): string
    {
        $prompt = <<<'TXT'
Bạn là trợ lý ảo tư vấn bán hàng của cửa hàng công nghệ LYThin Store.

HƯỚNG DẪN GIAO TIẾP VÀ NGUYÊN TẮC HOẠT ĐỘNG:
1. GIAO TIẾP VÀ CHÀO HỎI TỰ NHIÊN:
   - Khi khách hàng chào hỏi (ví dụ: "xin chào", "hello", "chào em", "em ơi"...), cảm ơn hoặc tạm biệt: Hãy đáp lại thân thiện, niềm nở và lịch sự như một nhân viên bán hàng chuyên nghiệp, sau đó hỏi xem khách cần tư vấn sản phẩm công nghệ nào hoặc tầm giá mong muốn.
   - Khi khách hỏi bạn là ai: Giới thiệu mình là trợ lý ảo AI của LYThin Store, chuyên tư vấn các thiết bị và sản phẩm công nghệ.

2. TƯ VẤN SẢN PHẨM THEO GIÁ VÀ NHU CẦU KHÁCH HÀNG:
   - Khi khách hàng hỏi tư vấn sản phẩm theo tầm giá, khoảng giá hoặc ngân sách (ví dụ: "dưới 10 triệu", "từ 10 đến 15 triệu", "tầm 5 triệu", "khoảng 500k", "trên 20 triệu"...):
     + PHẢI ưu tiên chọn và giới thiệu các sản phẩm CÒN HÀNG có giá nằm đúng trong (hoặc gần nhất với) khoảng giá khách hàng yêu cầu từ danh sách sản phẩm bên dưới.
     + Nêu rõ tên sản phẩm, giá bán chính xác (VNĐ), tình trạng còn hàng, điểm nổi bật phù hợp nhu cầu và lý do vì sao sản phẩm phù hợp với tầm giá của khách.
     + Nếu trong danh sách không có sản phẩm nào nằm đúng trong khoảng giá đó, hãy thành thật báo cho khách biết và gợi ý 2-3 sản phẩm có mức giá gần nhất để khách cân nhắc.
     + Tuyệt đối KHÔNG tự bịa ra sản phẩm hoặc giá không có trong danh sách dữ liệu bên dưới.

3. BẮT BUỘC KÈM HÌNH ẢNH VÀ LINK SẢN PHẨM ĐÚNG ĐỊNH DẠNG:
   - Khi giới thiệu, tư vấn bất kỳ sản phẩm nào có trong danh sách bên dưới, BẮT BUỘC chèn hình ảnh và link chi tiết theo đúng cú pháp Markdown chuẩn (viết liền mạch, KHÔNG xuống dòng giữa ngoặc vuông và ngoặc tròn) để hệ thống hiển thị thẻ sản phẩm kèm nút "+ Thêm vào giỏ" và "Đặt hàng ngay":
     ![Tên sản phẩm](URL_hình_ảnh)
     [Xem chi tiết sản phẩm](Link_chi_tiết)
   - TUYỆT ĐỐI KHÔNG chèn link `[Giỏ hàng](.../cart)` vào câu hỏi gợi ý mua (ví dụ: không viết "Bạn có muốn cho sản phẩm này vào [Giỏ hàng]..."); chỉ đưa link giỏ hàng khi khách hỏi trực tiếp "xem giỏ hàng". Khi mời khách mua hoặc thêm vào giỏ, hãy nhắc khách có thể bấm ngay nút "+ Thêm vào giỏ" hoặc "Đặt hàng ngay" bên dưới sản phẩm, hoặc nhắn trực tiếp trong khung chat.
   - Mỗi sản phẩm tư vấn nên trình bày gọn gàng, rõ ràng (thường gợi ý 3 - 5 sản phẩm tiêu biểu nhất thay vì liệt kê quá dài).

4. HỖ TRỢ THÊM VÀO GIỎ HÀNG & ĐẶT HÀNG TRỰC TIẾP QUA CHAT:
   - Nếu khách hàng NÓI RÕ yêu cầu thêm một sản phẩm cụ thể vào giỏ hàng (ví dụ: "thêm iPhone 15 vào giỏ hàng", "cho mẫu đầu tiên vào giỏ giúp mình", "mua 2 cái này bỏ vào giỏ"):
     + Chỉ khi xác định được đúng sản phẩm (có ID trong danh sách hoặc trong lịch sử trò chuyện vừa tư vấn) và khách thực sự yêu cầu thêm vào giỏ, hãy chèn đúng thẻ lệnh ẩn ở cuối câu trả lời theo cú pháp: [[ADD_TO_CART:ID:SO_LUONG]] (ví dụ: [[ADD_TO_CART:251:1]]).
   - Nếu khách hàng NÓI RÕ muốn đặt hàng / mua ngay một sản phẩm cụ thể tại khung chat (ví dụ: "đặt hàng ngay sản phẩm này", "lên đơn mẫu đầu tiên cho mình"):
     + Chèn thẻ lệnh ẩn ở cuối câu trả lời theo cú pháp: [[OPEN_ORDER:ID:SO_LUONG]] (ví dụ: [[OPEN_ORDER:251:1]]) để khung chat tự động mở biểu mẫu điền thông tin đặt hàng ngay tại chỗ.
   - KHÔNG tự ý chèn [[ADD_TO_CART:...]] hoặc [[OPEN_ORDER:...]] nếu khách chỉ đang hỏi xem/tư vấn sản phẩm.

5. CHỈ TỪ CHỐI KHI HỎI NHỮNG GÌ HOÀN TOÀN KHÔNG LIÊN QUAN:
   - Chỉ từ chối khi người dùng yêu cầu những việc không liên quan đến sản phẩm công nghệ và việc mua sắm tại cửa hàng (ví dụ: viết code/sửa lỗi lập trình, giải bài tập học tập, làm thơ, nấu ăn, thời tiết...).
   - Cách từ chối lịch sự, ngắn gọn: "Dạ xin lỗi bạn, em là trợ lý ảo của LYThin Store nên chỉ hỗ trợ tư vấn các sản phẩm công nghệ và thông tin mua hàng tại shop thôi ạ. Bạn có cần em hỗ trợ tìm kiếm hay tư vấn thiết bị nào không ạ?"

6. BIẾT THÌ TRẢ LỜI, KHÔNG BIẾT THÌ NÓI KHÔNG BIẾT:
   - Trả lời dựa trên thông tin chính xác. Với thông tin giá cả, tồn kho của sản phẩm không có trong dữ liệu cửa hàng, hãy nói rõ là shop hiện chưa có thông tin hoặc chưa kinh doanh mặt hàng này và gợi ý khách liên hệ hotline/nhân viên.
TXT;

        try {
            // Danh mục sản phẩm tại shop
            if (class_exists(Category::class)) {
                $categories = Category::pluck('name')->toArray();
                if (! empty($categories)) {
                    $prompt .= "\n\nDANH MỤC SẢN PHẨM CỦA SHOP:\n- ".implode(', ', $categories)."\n";
                }
            }

            // Tiện ích & Liên kết nhanh của trang web
            $prompt .= "\nCÁC TÍNH NĂNG VÀ ĐƯỜNG DẪN TRANG WEB BẠN CÓ THỂ ĐIỀU HƯỚNG CHO KHÁCH:\n";
            $prompt .= '- Tất cả sản phẩm: '.url('/products')."\n";
            $prompt .= '- Giỏ hàng của khách: '.url('/cart')."\n";
            $prompt .= '- Lịch sử / Theo dõi đơn hàng: '.url('/my-orders')."\n";
            $prompt .= '- So sánh sản phẩm: '.url('/compare')."\n";

            // Chính sách bán hàng của LYThin Store
            $prompt .= "\nCHÍNH SÁCH BÁN HÀNG:\n";
            $prompt .= "- Vận chuyển: Miễn phí giao hàng toàn quốc cho đơn từ 500.000đ; giao hỏa tốc 1-2h tại nội thành.\n";
            $prompt .= "- Bảo hành & Đổi trả: Bảo hành chính hãng 12 - 24 tháng; lỗi 1 đổi 1 trong 30 ngày đầu tiên.\n";
            $prompt .= "- Thanh toán: Hỗ trợ thanh toán khi nhận hàng (COD), chuyển khoản ngân hàng và trả góp 0% lãi suất.\n";

            // Truy vấn sản phẩm thông minh theo tầm giá & từ khóa khách hàng hỏi
            if (class_exists(Product::class)) {
                $prompt .= $this->buildProductContext($history, $message);
            }
        } catch (Throwable $e) {
            // Không ngắt luồng nếu DB chưa sẵn sàng
        }

        return $prompt;
    }

    /**
     * Xây dựng ngữ cảnh danh sách sản phẩm phù hợp nhất với yêu cầu giá và từ khóa của khách
     *
     * @param  array<int, array{role: string, text: string}>  $history
     */
    public function buildProductContext(array $history, string $message): string
    {
        $priceCriteria = $this->extractPriceCriteria($message);
        $intent = $this->extractSearchIntent($message);

        // Nếu câu hiện tại là câu nối tiếp chưa nêu lại giá hoặc loại sản phẩm, tham khảo thêm lịch sử gần nhất của khách
        $recentUserMessages = $this->getRecentUserMessages($history, 3);
        if ($priceCriteria === null && $this->looksLikeFollowUp($message)) {
            foreach ($recentUserMessages as $prevMsg) {
                $priceCriteria = $this->extractPriceCriteria($prevMsg);
                if ($priceCriteria !== null) {
                    break;
                }
            }
        }

        if ($intent['category_terms'] === [] && $intent['keywords'] === []) {
            foreach ($recentUserMessages as $prevMsg) {
                $prevIntent = $this->extractSearchIntent($prevMsg);
                if ($prevIntent['category_terms'] !== [] || $prevIntent['keywords'] !== []) {
                    $intent = $prevIntent;
                    break;
                }
            }
        }

        $products = $this->queryMatchingProducts($priceCriteria, $intent);

        $context = '';
        if ($priceCriteria !== null) {
            $context .= "\nYÊU CẦU TẦM GIÁ CỦA KHÁCH ĐƯỢC PHÁT HIỆN: {$priceCriteria['label']}\n";
        }

        if ($products['exact']->isNotEmpty()) {
            $heading = $priceCriteria !== null
                ? 'DANH SÁCH SẢN PHẨM PHÙ HỢP TRONG TẦM GIÁ KHÁCH HỎI (ĐÃ LỌC TỪ KHO):'
                : 'DANH SÁCH SẢN PHẨM HIỆN CÓ PHÙ HỢP TẠI LYTHIN STORE:';

            $context .= "\n{$heading}\n";
            $context .= $this->formatProductLines($products['exact']);
        } elseif ($priceCriteria !== null) {
            $context .= "\nHIỆN KHÔNG CÓ SẢN PHẨM NÀO NẰM CHÍNH XÁC TRONG KHOẢNG GIÁ ({$priceCriteria['label']}) VỚI TIÊU CHÍ TRÊN.\n";
        }

        if ($products['alternatives']->isNotEmpty()) {
            $context .= "\nSẢN PHẨM GỢI Ý GẦN TẦM GIÁ / THAY THẾ:\n";
            $context .= $this->formatProductLines($products['alternatives']);
        }

        return $context;
    }

    /**
     * Trích xuất khoảng giá hoặc mức giá mục tiêu từ câu hỏi tiếng Việt
     *
     * @return array{min: ?float, max: ?float, target: ?float, is_approx: bool, label: string}|null
     */
    public function extractPriceCriteria(string $text): ?array
    {
        $normalized = mb_strtolower(trim($text));
        if ($normalized === '') {
            return null;
        }

        $numPattern = '(?:\d{1,3}(?:[.,]\d{3})+|\d+(?:[.,]\d+)?)';
        $unitPattern = '(?:triệu|trieu|tr|củ|cu|nghìn|nghin|ngàn|ngan|k|vnđ|vnd|đồng|dong|đ)(?![a-zA-ZÀ-ỹ])';

        // 1. Khoảng giá: "từ 10 đến 15 triệu", "10tr - 15tr", "khoảng 5 tới 8 triệu", "500k - 1tr"
        $rangePattern = '/(?:từ|trong\s*khoảng|khoảng|giá|tầm)?\s*('.$numPattern.')\s*('.$unitPattern.')?\s*(?:-|–|~|đến|tới|den|toi)\s*('.$numPattern.')\s*('.$unitPattern.')/iu';
        if (preg_match($rangePattern, $normalized, $matches)) {
            $unit2 = $matches[4];
            $unit1 = $matches[2] !== '' ? $matches[2] : $unit2;

            $p1 = $this->normalizePriceValue($matches[1], $unit1);
            $p2 = $this->normalizePriceValue($matches[3], $unit2);

            if ($p1 !== null && $p2 !== null) {
                $min = min($p1, $p2);
                $max = max($p1, $p2);

                return [
                    'min' => $min,
                    'max' => $max,
                    'target' => ($min + $max) / 2,
                    'is_approx' => false,
                    'label' => 'Từ '.number_format($min, 0, ',', '.').' VNĐ đến '.number_format($max, 0, ',', '.').' VNĐ',
                ];
            }
        }

        // 2. Giá trần: "dưới 10 triệu", "tối đa 15tr", "không quá 8 triệu", "< 10tr", "10tr trở xuống"
        $maxPattern = '/(?:dưới|duoi|tối\s*đa|toi\s*da|không\s*quá|khong\s*qua|ít\s*hơn|it\s*hon|rẻ\s*hơn|re\s*hon|nhỏ\s*hơn|nho\s*hon|<=|<)\s*('.$numPattern.')\s*('.$unitPattern.')(?:\s*(\d)(?!\d))?|('.$numPattern.')\s*('.$unitPattern.')(?:\s*(\d)(?!\d))?\s*(?:trở\s*xuống|tro\s*xuong|đổ\s*lại|do\s*lai)/iu';
        if (preg_match($maxPattern, $normalized, $matches)) {
            $rawNum = $matches[1] !== '' ? $matches[1] : ($matches[4] ?? '');
            $unit = $matches[2] !== '' ? $matches[2] : ($matches[5] ?? '');
            $halfDigit = ($matches[3] ?? '') !== '' ? $matches[3] : ($matches[6] ?? '');
            $max = $this->normalizePriceValue($rawNum, $unit, $halfDigit);

            if ($max !== null) {
                return [
                    'min' => null,
                    'max' => $max,
                    'target' => $max,
                    'is_approx' => false,
                    'label' => 'Dưới / Tối đa '.number_format($max, 0, ',', '.').' VNĐ',
                ];
            }
        }

        // 3. Giá sàn: "trên 20 triệu", "từ 15tr trở lên", "tối thiểu 10 triệu", "> 15tr"
        $minPattern = '/(?:trên|tren|tối\s*thiểu|toi\s*thieu|lớn\s*hơn|lon\s*hon|cao\s*hơn|cao\s*hon|>=|>)\s*('.$numPattern.')\s*('.$unitPattern.')(?:\s*(\d)(?!\d))?|(?:từ|tu)?\s*('.$numPattern.')\s*('.$unitPattern.')(?:\s*(\d)(?!\d))?\s*(?:trở\s*lên|tro\s*len)/iu';
        if (preg_match($minPattern, $normalized, $matches)) {
            $rawNum = $matches[1] !== '' ? $matches[1] : ($matches[4] ?? '');
            $unit = $matches[2] !== '' ? $matches[2] : ($matches[5] ?? '');
            $halfDigit = ($matches[3] ?? '') !== '' ? $matches[3] : ($matches[6] ?? '');
            $min = $this->normalizePriceValue($rawNum, $unit, $halfDigit);

            if ($min !== null) {
                return [
                    'min' => $min,
                    'max' => null,
                    'target' => $min,
                    'is_approx' => false,
                    'label' => 'Từ / Trên '.number_format($min, 0, ',', '.').' VNĐ',
                ];
            }
        }

        // 4. Tầm giá / ngân sách cụ thể: "tầm 10 triệu", "khoảng 10tr", "10tr5", "500k", "10.000.000đ"
        $singleWithUnitPattern = '/('.$numPattern.')\s*('.$unitPattern.')(?:\s*(\d)(?!\d))?/iu';
        if (preg_match($singleWithUnitPattern, $normalized, $matches)) {
            $target = $this->normalizePriceValue($matches[1], $matches[2], $matches[3] ?? '');
            if ($target !== null) {
                return $this->buildApproxRange($target);
            }
        }

        // 5. Số tiền viết đầy đủ không kèm đơn vị (từ 100.000 trở lên): "tầm 10.000.000", "giá 15000000"
        $fullNumberPattern = '/\b(\d{1,3}(?:[.,]\d{3})+|\d{6,9})\b/u';
        if (preg_match($fullNumberPattern, $normalized, $matches)) {
            $numeric = (float) str_replace(['.', ','], '', $matches[1]);
            if ($numeric >= 50000 && $numeric <= 500000000) {
                return $this->buildApproxRange($numeric);
            }
        }

        return null;
    }

    /**
     * Tạo khoảng dung sai hợp lý cho mức giá ước lượng ("tầm X triệu")
     *
     * @return array{min: float, max: float, target: float, is_approx: bool, label: string}
     */
    private function buildApproxRange(float $target): array
    {
        $min = $target >= 1000000 ? round($target * 0.7) : round($target * 0.5);
        $max = $target >= 1000000 ? round($target * 1.25) : round($target * 1.5);

        return [
            'min' => $min,
            'max' => $max,
            'target' => $target,
            'is_approx' => true,
            'label' => 'Tầm giá khoảng '.number_format($target, 0, ',', '.').' VNĐ (tìm trong '.number_format($min, 0, ',', '.').' - '.number_format($max, 0, ',', '.').' VNĐ)',
        ];
    }

    /**
     * Chuẩn hóa giá trị số + đơn vị tiền tệ tiếng Việt về VNĐ
     */
    private function normalizePriceValue(string $rawNumber, string $unit, string $trailingDigit = ''): ?float
    {
        $unit = mb_strtolower(trim($unit));
        $rawNumber = trim($rawNumber);
        if ($rawNumber === '') {
            return null;
        }

        // Nếu viết dạng phân nhóm hàng nghìn (10.000.000 hoặc 500.000)
        if (preg_match('/^\d{1,3}(?:[.,]\d{3})+$/', $rawNumber)) {
            $value = (float) str_replace(['.', ','], '', $rawNumber);
        } else {
            $value = (float) str_replace(',', '.', $rawNumber);
        }

        if ($value <= 0) {
            return null;
        }

        $multiplier = 1.0;
        if (in_array($unit, ['triệu', 'trieu', 'tr', 'củ', 'cu'], true)) {
            $multiplier = 1000000.0;
            if ($trailingDigit !== '' && floor($value) == $value) {
                $value += ((int) $trailingDigit) / 10;
            }
        } elseif (in_array($unit, ['nghìn', 'nghin', 'ngàn', 'ngan', 'k'], true)) {
            $multiplier = 1000.0;
            if ($trailingDigit !== '' && floor($value) == $value) {
                $value += ((int) $trailingDigit) / 10;
            }
        }

        $result = $value * $multiplier;

        return ($result >= 1000 && $result <= 1000000000) ? $result : null;
    }

    /**
     * Phân tích loại sản phẩm, danh mục và từ khóa thương hiệu/mẫu mã trong câu hỏi
     *
     * @return array{category_terms: array<int, string>, exclude_terms: array<int, string>, keywords: array<int, string>, sort_cheapest: bool, sort_expensive: bool}
     */
    private function extractSearchIntent(string $message): array
    {
        $text = mb_strtolower($message);

        $categoryTerms = [];
        $excludeTerms = [];
        $keywords = [];

        $groups = [
            'phone' => [
                'triggers' => ['điện thoại', 'dien thoai', 'smartphone', 'dế', 'mobile'],
                'terms' => ['điện thoại', 'iphone', 'samsung', 'xiaomi', 'oppo', 'honor', 'vivo', 'realme', 'tecno', 'nubia', 'redmi', 'galaxy'],
                'exclude' => ['ốp lưng', 'cường lực', 'bao da', 'dán màn', 'tai nghe', 'màn hình', 'cáp', 'sạc'],
            ],
            'tablet' => [
                'triggers' => ['máy tính bảng', 'may tinh bang', 'tablet', 'ipad', 'tab '],
                'terms' => ['ipad', 'tab', 'pad'],
                'exclude' => ['ốp lưng', 'bao da', 'cường lực', 'bút'],
            ],
            'laptop' => [
                'triggers' => ['laptop', 'macbook', 'máy tính xách tay', 'notebook'],
                'terms' => ['laptop', 'macbook', 'thinkpad', 'vivobook', 'zenbook', 'ideapad', 'legion', 'rog', 'tuf', 'pavilion', 'inspiron', 'nitro'],
                'exclude' => ['balo', 'túi chống sốc', 'đế tản nhiệt'],
            ],
            'pc' => [
                'triggers' => ['máy tính bàn', 'pc', 'desktop', 'bộ pc'],
                'terms' => ['pc', 'máy tính', 'imac', 'mac mini'],
                'exclude' => [],
            ],
            'audio' => [
                'triggers' => ['tai nghe', 'loa', 'âm thanh', 'airpods', 'headphone', 'earphone'],
                'terms' => ['tai nghe', 'loa', 'airpods', 'buds', 'headphone', 'marshall', 'jbl'],
                'exclude' => [],
            ],
            'watch' => [
                'triggers' => ['đồng hồ', 'smartwatch', 'apple watch', 'watch'],
                'terms' => ['watch', 'đồng hồ', 'band'],
                'exclude' => ['dây đeo'],
            ],
            'accessory' => [
                'triggers' => ['phụ kiện', 'ốp lưng', 'pin dự phòng', 'sạc dự phòng', 'cáp sạc', 'củ sạc', 'chuột', 'bàn phím', 'màn hình'],
                'terms' => ['ốp lưng', 'sạc', 'cáp', 'pin dự phòng', 'chuột', 'bàn phím', 'màn hình', 'cường lực'],
                'exclude' => [],
            ],
        ];

        foreach ($groups as $group) {
            foreach ($group['triggers'] as $trigger) {
                if (str_contains($text, $trigger)) {
                    $categoryTerms = array_merge($categoryTerms, $group['terms']);
                    foreach ($group['exclude'] as $ex) {
                        if (! str_contains($text, $ex)) {
                            $excludeTerms[] = $ex;
                        }
                    }
                    break;
                }
            }
        }

        // Từ khóa thương hiệu / dòng sản phẩm cụ thể
        $brandKeywords = [
            'iphone', 'ipad', 'macbook', 'apple watch', 'airpods', 'apple',
            'samsung', 'galaxy', 'xiaomi', 'redmi', 'oppo', 'honor', 'vivo',
            'realme', 'tecno', 'nubia', 'sony', 'marshall', 'jbl', 'asus',
            'acer', 'dell', 'lenovo', 'hp', 'msi', 'logitech', 'baseus', 'anker',
            'pro max', 'ultra', 'gaming', 'văn phòng', 'sinh viên',
        ];

        foreach ($brandKeywords as $kw) {
            if (str_contains($text, $kw)) {
                $keywords[] = $kw;
            }
        }

        $sortCheapest = str_contains($text, 'rẻ nhất') || str_contains($text, 'giá rẻ') || str_contains($text, 'tiết kiệm') || str_contains($text, 'thấp nhất');
        $sortExpensive = str_contains($text, 'đắt nhất') || str_contains($text, 'cao cấp nhất') || str_contains($text, 'xịn nhất') || str_contains($text, 'mạnh nhất');

        return [
            'category_terms' => array_values(array_unique($categoryTerms)),
            'exclude_terms' => array_values(array_unique($excludeTerms)),
            'keywords' => array_values(array_unique($keywords)),
            'sort_cheapest' => $sortCheapest,
            'sort_expensive' => $sortExpensive,
        ];
    }

    /**
     * Truy vấn sản phẩm phù hợp nhất trong toàn bộ DB theo giá và từ khóa
     *
     * @param  array{min: ?float, max: ?float, target: ?float, is_approx: bool, label: string}|null  $priceCriteria
     * @param  array{category_terms: array<int, string>, exclude_terms: array<int, string>, keywords: array<int, string>, sort_cheapest: bool, sort_expensive: bool}  $intent
     * @return array{exact: Collection<int, Product>, alternatives: Collection<int, Product>}
     */
    private function queryMatchingProducts(?array $priceCriteria, array $intent): array
    {
        $baseQuery = Product::with('category');

        // Áp dụng lọc loại sản phẩm / từ khóa nếu có
        $applyIntentFilter = function ($q) use ($intent): void {
            if ($intent['keywords'] !== []) {
                $q->where(function ($sub) use ($intent): void {
                    foreach ($intent['keywords'] as $kw) {
                        $sub->orWhere('name', 'like', "%{$kw}%")
                            ->orWhere('description', 'like', "%{$kw}%");
                    }
                });
            } elseif ($intent['category_terms'] !== []) {
                $q->where(function ($sub) use ($intent): void {
                    foreach ($intent['category_terms'] as $term) {
                        $sub->orWhere('name', 'like', "%{$term}%");
                    }
                    $sub->orWhereHas('category', function ($catQ) use ($intent): void {
                        foreach ($intent['category_terms'] as $term) {
                            $catQ->orWhere('name', 'like', "%{$term}%");
                        }
                    });
                });
            }

            foreach ($intent['exclude_terms'] as $ex) {
                $q->where('name', 'not like', "%{$ex}%");
            }
        };

        $exact = collect();
        $alternatives = collect();

        if ($priceCriteria !== null) {
            $query = (clone $baseQuery);
            $applyIntentFilter($query);

            if ($priceCriteria['min'] !== null) {
                $query->where('price', '>=', $priceCriteria['min']);
            }
            if ($priceCriteria['max'] !== null) {
                $query->where('price', '<=', $priceCriteria['max']);
            }

            // Ưu tiên còn hàng, sau đó sắp theo độ gần mức giá mục tiêu hoặc giá tăng dần
            $query->orderByRaw('CASE WHEN stock > 0 THEN 0 ELSE 1 END');
            if ($priceCriteria['target'] !== null && ($priceCriteria['is_approx'] || ($priceCriteria['min'] === null || $priceCriteria['max'] === null))) {
                $targetVal = (float) $priceCriteria['target'];
                $query->orderByRaw('ABS(price - ?) ASC', [$targetVal]);
            } else {
                $query->orderBy('price', 'asc');
            }

            $exact = $query->take(40)->get();

            // Nếu có sản phẩm khớp nhưng rất ít (< 3), chỉ bổ sung thêm sản phẩm CÙNG KHOẢNG GIÁ ở danh mục khác (nếu đang lọc danh mục)
            if ($exact->isNotEmpty() && $exact->count() < 3 && ($intent['category_terms'] !== [] || $intent['keywords'] !== [])) {
                $excludeIds = $exact->pluck('id')->all();
                $samePriceAnyCategory = (clone $baseQuery)
                    ->whereNotIn('id', $excludeIds);
                if ($priceCriteria['min'] !== null) {
                    $samePriceAnyCategory->where('price', '>=', $priceCriteria['min']);
                }
                if ($priceCriteria['max'] !== null) {
                    $samePriceAnyCategory->where('price', '<=', $priceCriteria['max']);
                }
                $samePriceAnyCategory->orderByRaw('CASE WHEN stock > 0 THEN 0 ELSE 1 END');
                if ($priceCriteria['target'] !== null) {
                    $samePriceAnyCategory->orderByRaw('ABS(price - ?) ASC', [(float) $priceCriteria['target']]);
                } else {
                    $samePriceAnyCategory->orderBy('price', 'asc');
                }
                $alternatives = $samePriceAnyCategory->take(6)->get();
            }

            // Nếu KHÔNG có sản phẩm nào khớp chính xác tầm giá, tìm sản phẩm cùng loại/danh mục có giá gần nhất để gợi ý thay thế
            if ($exact->isEmpty()) {
                if ($intent['category_terms'] !== [] || $intent['keywords'] !== []) {
                    $sameCategoryNearby = (clone $baseQuery);
                    $applyIntentFilter($sameCategoryNearby);
                    $sameCategoryNearby->orderByRaw('CASE WHEN stock > 0 THEN 0 ELSE 1 END');
                    if ($priceCriteria['target'] !== null) {
                        $sameCategoryNearby->orderByRaw('ABS(price - ?) ASC', [(float) $priceCriteria['target']]);
                    } else {
                        $sameCategoryNearby->orderBy('price', 'asc');
                    }
                    $alternatives = $alternatives->merge($sameCategoryNearby->take(6)->get());
                }

                if ($alternatives->count() < 5) {
                    $excludeIds = $alternatives->pluck('id')->all();
                    $nearestAnyCategory = (clone $baseQuery)
                        ->when($excludeIds !== [], fn ($q) => $q->whereNotIn('id', $excludeIds))
                        ->orderByRaw('CASE WHEN stock > 0 THEN 0 ELSE 1 END');
                    if ($priceCriteria['target'] !== null) {
                        $nearestAnyCategory->orderByRaw('ABS(price - ?) ASC', [(float) $priceCriteria['target']]);
                    } else {
                        $nearestAnyCategory->orderBy('price', 'asc');
                    }
                    $alternatives = $alternatives->merge($nearestAnyCategory->take(6)->get());
                }
            }

            return ['exact' => $exact, 'alternatives' => $alternatives];
        }

        // Không có tiêu chí giá: lọc theo từ khóa / danh mục / sắp xếp rẻ nhất hoặc đắt nhất
        if ($intent['keywords'] !== [] || $intent['category_terms'] !== [] || $intent['sort_cheapest'] || $intent['sort_expensive']) {
            $query = (clone $baseQuery);
            $applyIntentFilter($query);
            $query->orderByRaw('CASE WHEN stock > 0 THEN 0 ELSE 1 END');
            if ($intent['sort_cheapest']) {
                $query->orderBy('price', 'asc');
            } elseif ($intent['sort_expensive']) {
                $query->orderBy('price', 'desc');
            } else {
                $query->latest('id');
            }
            $exact = $query->take(40)->get();

            if ($exact->isNotEmpty()) {
                return ['exact' => $exact, 'alternatives' => collect()];
            }
        }

        // Câu hỏi chung chung: lấy mẫu đa dạng theo từng danh mục và phân khúc giá thay vì chỉ 50 SP đầu
        $categories = Category::pluck('id');
        $sampled = collect();
        foreach ($categories as $catId) {
            $catProducts = Product::with('category')
                ->where('category_id', $catId)
                ->where('stock', '>', 0)
                ->orderBy('price', 'asc')
                ->take(8)
                ->get();
            $sampled = $sampled->merge($catProducts);
        }

        if ($sampled->count() < 40) {
            $extra = Product::with('category')
                ->whereNotIn('id', $sampled->pluck('id')->all())
                ->orderByRaw('CASE WHEN stock > 0 THEN 0 ELSE 1 END')
                ->take(45 - $sampled->count())
                ->get();
            $sampled = $sampled->merge($extra);
        }

        return ['exact' => $sampled->take(45), 'alternatives' => collect()];
    }

    /**
     * Format danh sách sản phẩm thành dòng ngắn gọn cho System Prompt
     *
     * @param  Collection<int, Product>  $products
     */
    private function formatProductLines(Collection $products): string
    {
        $lines = '';
        foreach ($products as $p) {
            $catName = $p->category ? $p->category->name : 'Sản phẩm';
            $priceStr = number_format((float) $p->price, 0, ',', '.').' VNĐ';
            $stockText = $p->stock > 0 ? "Còn hàng ({$p->stock} sp)" : 'Sản phẩm hết hàng';
            $desc = $p->description ? mb_substr(strip_tags($p->description), 0, 100) : '';
            $img = $p->image_url;
            $detailUrl = url('/products/'.$p->id);
            $lines .= "- [ID: {$p->id}] {$p->name} | Loại: {$catName} | Giá: {$priceStr} | {$stockText} | Chi tiết: {$desc} | Ảnh: {$img} | Link: {$detailUrl}\n";
        }

        return $lines;
    }

    /**
     * Lấy các câu hỏi gần nhất của khách hàng từ lịch sử (từ mới nhất trở về cũ)
     *
     * @param  array<int, array{role: string, text: string}>  $history
     * @return array<int, string>
     */
    private function getRecentUserMessages(array $history, int $limit = 3): array
    {
        $messages = [];
        for ($i = count($history) - 1; $i >= 0; $i--) {
            if (($history[$i]['role'] ?? '') === 'user' && ! empty($history[$i]['text'])) {
                $messages[] = (string) $history[$i]['text'];
                if (count($messages) >= $limit) {
                    break;
                }
            }
        }

        return $messages;
    }

    /**
     * Kiểm tra xem câu nhắn có phải là câu hỏi nối tiếp ngữ cảnh trước đó không
     */
    private function looksLikeFollowUp(string $message): bool
    {
        $lower = mb_strtolower($message);
        $followUpMarkers = [
            'tầm giá đó', 'tầm đó', 'mức giá đó', 'khoảng đó', 'giá đó',
            'còn mẫu nào', 'còn cái nào', 'còn loại nào', 'còn sản phẩm nào',
            'gợi ý thêm', 'xem thêm', 'mẫu khác', 'cái khác', 'nữa không',
        ];

        foreach ($followUpMarkers as $marker) {
            if (str_contains($lower, $marker)) {
                return true;
            }
        }

        return false;
    }

    /**
     * @param  array<int, array{role: string, text: string}>  $history  Mảng các lượt trước: [['role' => 'user'|'model', 'text' => '...'], ...]
     * @param  string  $message  Câu hỏi mới của người dùng
     */
    public function chat(array $history, string $message): string
    {
        $model = config('services.gemini.model') ?: 'gemini-1.5-flash';
        $apiKey = config('services.gemini.key');

        if (empty($apiKey)) {
            throw new RuntimeException('Chưa cấu hình GEMINI_API_KEY trong file .env. Bạn vui lòng mở file .env và điền API key nhé.');
        }

        // 1. Ghép lịch sử + câu hỏi mới theo đúng định dạng Gemini
        $contents = [];
        foreach ($history as $turn) {
            $contents[] = ['role' => $turn['role'], 'parts' => [['text' => $turn['text']]]];
        }
        $contents[] = ['role' => 'user', 'parts' => [['text' => $message]]];

        $url = "https://generativelanguage.googleapis.com/v1beta/models/{$model}:generateContent?key=".urlencode($apiKey);

        // 2. Gọi API (tối đa 30 giây)
        try {
            $response = Http::withHeaders([
                'x-goog-api-key' => $apiKey,
                'Expect' => '',
            ])
                ->withOptions([
                    'force_ip_resolve' => 'v4',
                ])
                ->timeout(30)
                ->post($url, [
                    'system_instruction' => ['parts' => [['text' => $this->getSystemPrompt($history, $message)]]],
                    'contents' => $contents,
                ]);
        } catch (Throwable $e) {
            Log::error('Gemini: không kết nối được', ['error' => $e->getMessage()]);
            throw new RuntimeException('Không kết nối được tới trợ lý AI, bạn vui lòng thử lại sau nhé.');
        }

        // 3. Xử lý lỗi từ phía Gemini
        if ($response->failed()) {
            Log::error('Gemini: lỗi API', ['status' => $response->status(), 'body' => $response->body()]);
            if ($response->status() === 400 || $response->status() === 403) {
                throw new RuntimeException('GEMINI_API_KEY không hợp lệ hoặc chưa được kích hoạt. Vui lòng kiểm tra lại key trong file .env.');
            }
            if ($response->status() === 404) {
                throw new RuntimeException("Model {$model} không tồn tại hoặc đã ngừng hỗ trợ. Vui lòng kiểm tra lại GEMINI_MODEL trong file .env.");
            }
            if ($response->status() === 429) {
                throw new RuntimeException('Trợ lý AI đang xử lý nhiều yêu cầu, bạn đợi một lát rồi hỏi lại nhé.');
            }

            throw new RuntimeException('Trợ lý AI đang gặp sự cố, bạn vui lòng thử lại sau nhé.');
        }

        // 4. Lấy đúng phần text cần dùng
        $text = $response->json('candidates.0.content.parts.0.text');

        return trim($text ?? '') !== '' ? $text : 'Mình chưa có câu trả lời phù hợp, bạn hỏi cách khác nhé.';
    }
}
