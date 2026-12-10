<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'category_id',
        'description',
        'image',
        'gallery',
        'price',
        'stock',
    ];

    protected $casts = [
        'gallery' => 'array',
    ];

    protected $appends = ['image_url'];

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    /**
     * Get primary image URL (handles both stored uploads and pasted external URLs)
     */
    public function getImageUrlAttribute(): ?string
    {
        return self::resolveImageUrl($this->image);
    }

    /**
     * Chuẩn hóa đường dẫn ảnh thành URL đầy đủ
     */
    public static function resolveImageUrl(?string $path): string
    {
        if (empty($path)) {
            return 'https://images.unsplash.com/photo-1526170375885-4d8ecf77b99f?w=400&auto=format&fit=crop&q=80';
        }

        if (filter_var($path, FILTER_VALIDATE_URL) || str_starts_with($path, 'http://') || str_starts_with($path, 'https://')) {
            return $path;
        }

        return asset('storage/'.$path);
    }

    /**
     * Danh sách 3 hình ảnh chi tiết của sản phẩm (ưu tiên gallery đã lưu, tự bổ sung ảnh cùng dòng/loại nếu thiếu)
     *
     * @return array<int, string>
     */
    public function getGalleryUrlsAttribute(): array
    {
        $urls = [];
        $primary = $this->image_url;
        if (! empty($primary)) {
            $urls[] = $primary;
        }

        if (is_array($this->gallery)) {
            foreach ($this->gallery as $item) {
                if (is_string($item) && trim($item) !== '') {
                    $resolved = self::resolveImageUrl(trim($item));
                    if (! in_array($resolved, $urls, true)) {
                        $urls[] = $resolved;
                    }
                }
                if (count($urls) >= 3) {
                    break;
                }
            }
        }

        if (count($urls) < 3) {
            $profile = $this->display_profile;
            $type = $profile['type'];
            $brand = mb_strtolower($profile['brand']);

            // Tìm thêm ảnh từ các sản phẩm cùng hãng / cùng loại trong hệ thống (tránh N+1)
            static $categoryPoolCache = [];
            $poolKey = (string) ($this->category_id ?? 0);
            if (! isset($categoryPoolCache[$poolKey])) {
                $categoryPoolCache[$poolKey] = self::query()
                    ->whereNotNull('image')
                    ->where('image', '!=', '')
                    ->when($this->category_id, fn ($q) => $q->where('category_id', $this->category_id))
                    ->take(100)
                    ->get(['id', 'name', 'image']);
            }

            $pool = $categoryPoolCache[$poolKey];
            // Ưu tiên sản phẩm cùng hãng trước, sau đó cùng danh mục
            $ordered = $pool->sortByDesc(function ($item) use ($brand) {
                return ($brand !== 'chính hãng' && str_contains(mb_strtolower($item->name), $brand)) ? 1 : 0;
            });

            foreach ($ordered as $cand) {
                if ($cand->id === $this->id) {
                    continue;
                }
                $candUrl = $cand->image_url;
                if (! empty($candUrl) && ! in_array($candUrl, $urls, true)) {
                    $urls[] = $candUrl;
                }
                if (count($urls) >= 3) {
                    break;
                }
            }

            if (count($urls) < 3) {
                foreach (self::fallbackGalleryByType($type) as $fallback) {
                    if (! in_array($fallback, $urls, true)) {
                        $urls[] = $fallback;
                    }
                    if (count($urls) >= 3) {
                        break;
                    }
                }
            }
        }

        return array_slice($urls, 0, 3);
    }

    /**
     * Trả về thông số, màu sắc và tùy chọn phiên bản chính xác theo đúng sản phẩm đang hiển thị
     *
     * @return array{
     *   type: string,
     *   brand: string,
     *   condition: string,
     *   warranty: string,
     *   colors: array<int, array{key: string, label: string, hex: string}>,
     *   default_color: string,
     *   option_label: string,
     *   options: array<int, array{key: string, label: string, sub: string}>,
     *   default_option: string,
     *   highlights: array<int, string>
     * }
     */
    public function getDisplayProfileAttribute(): array
    {
        $name = (string) ($this->name ?? '');
        $lower = mb_strtolower($name);
        $catName = mb_strtolower((string) ($this->category?->name ?? ''));

        $type = $this->detectProductType($lower, $catName);
        $brand = $this->detectBrand($lower);
        $condition = $this->detectCondition($lower);
        $warranty = str_contains($condition, 'Mới 100%')
            ? 'Bảo hành chính hãng 12 - 24 tháng'
            : 'Bảo hành 6 - 12 tháng tại LYThin Store';

        $colors = $this->resolveColorsForType($type, $lower, $brand);
        $defaultColor = $this->detectColorKeyInName($lower, $colors) ?? $colors[0]['key'];

        [$optionLabel, $options, $defaultOption] = $this->resolveOptionsForType($type, $lower, $name);
        $highlights = $this->resolveHighlights($type, $brand, $condition, $warranty);

        return [
            'type' => $type,
            'brand' => $brand,
            'condition' => $condition,
            'warranty' => $warranty,
            'colors' => $colors,
            'default_color' => $defaultColor,
            'option_label' => $optionLabel,
            'options' => $options,
            'default_option' => $defaultOption,
            'highlights' => $highlights,
        ];
    }

    private function detectProductType(string $lower, string $catName): string
    {
        if (str_contains($lower, 'ốp lưng') || str_contains($lower, 'bao da') || str_contains($lower, 'cường lực')) {
            return 'case';
        }
        if (str_contains($lower, 'máy lạnh') || str_contains($lower, 'điều hòa') || str_contains($lower, 'quạt')) {
            return 'appliance';
        }
        if (str_contains($lower, 'màn hình')) {
            return 'monitor';
        }
        if (str_contains($lower, 'bàn phím')) {
            return 'keyboard';
        }
        if (str_contains($lower, 'chuột')) {
            return 'mouse';
        }
        if (str_contains($lower, 'pin dự phòng') || str_contains($lower, 'hộp pin') || str_contains($lower, 'cáp') || str_contains($lower, 'củ sạc') || str_contains($lower, 'sạc dự phòng') || str_contains($lower, 'bộ sạc')) {
            return 'power';
        }
        if (str_contains($lower, 'lens') || str_contains($lower, 'ống kính') || str_contains($lower, 'máy ảnh') || str_contains($lower, 'osmo') || str_contains($lower, 'insta360')) {
            return 'camera';
        }
        if (str_contains($lower, 'micro')) {
            return 'micro';
        }
        if (str_contains($lower, 'loa ') || str_starts_with($lower, 'loa') || str_contains($lower, 'marshall') || str_contains($lower, 'soundbar')) {
            return 'speaker';
        }
        if (str_contains($lower, 'tai nghe') || str_contains($lower, 'airpods') || str_contains($lower, 'buds') || str_contains($lower, 'headphone')) {
            return 'headphone';
        }
        if (str_contains($lower, 'apple watch') || str_contains($lower, 'đồng hồ') || str_contains($lower, 'watch') || str_contains($lower, 'coros') || str_contains($lower, 'amazfit') || str_contains($lower, 'myfirst') || str_contains($catName, 'đồng hồ')) {
            return 'watch';
        }
        if (str_contains($lower, 'macbook')) {
            return 'macbook';
        }
        if (str_contains($lower, 'laptop') || str_contains($lower, 'thinkpad') || str_contains($lower, 'vivobook') || str_contains($lower, 'zenbook') || str_contains($lower, 'tuf') || str_contains($lower, 'nitro')) {
            return 'laptop';
        }
        if (str_starts_with($lower, 'pc ') || str_contains($lower, 'máy tính bàn') || str_contains($lower, 'imac') || str_contains($lower, 'mac mini')) {
            return 'pc';
        }
        if (str_contains($lower, 'ipad')) {
            return 'ipad';
        }
        if (str_contains($lower, 'tablet') || str_contains($lower, 'galaxy tab') || str_contains($lower, 'redmi pad') || str_contains($lower, 'honor pad') || str_contains($lower, 'máy tính bảng')) {
            return 'tablet';
        }
        if (str_contains($lower, 'iphone') || str_starts_with($lower, 'ip')) {
            return 'iphone';
        }
        if (str_contains($catName, 'điện thoại')) {
            return 'phone';
        }
        if (str_contains($catName, 'laptop') || str_contains($catName, 'máy tính')) {
            return 'laptop';
        }
        if (str_contains($catName, 'âm thanh')) {
            return 'headphone';
        }

        return 'accessory';
    }

    private function detectBrand(string $lower): string
    {
        $brands = [
            'sigma' => 'Sigma',
            'dji' => 'DJI',
            'insta360' => 'Insta360',
            'casper' => 'Casper',
            'jisulife' => 'Jisulife',
            'benks' => 'Benks',
            'coros' => 'COROS',
            'amazfit' => 'Amazfit',
            'keychron' => 'Keychron',
            'logitech' => 'Logitech',
            'marshall' => 'Marshall',
            'jbl' => 'JBL',
            'anker' => 'Anker',
            'baseus' => 'Baseus',
            'havit' => 'Havit',
            'apple' => 'Apple',
            'iphone' => 'Apple',
            'ipad' => 'Apple',
            'macbook' => 'Apple',
            'airpods' => 'Apple',
            'samsung' => 'Samsung',
            'galaxy' => 'Samsung',
            'asus' => 'ASUS',
            'acer' => 'Acer',
            'dell' => 'Dell',
            'lenovo' => 'Lenovo',
            'msi' => 'MSI',
            'xiaomi' => 'Xiaomi',
            'redmi' => 'Xiaomi',
            'honor' => 'HONOR',
            'oppo' => 'OPPO',
            'tecno' => 'TECNO',
            'nubia' => 'Nubia',
            'realme' => 'Realme',
            'sony' => 'Sony',
        ];

        foreach ($brands as $needle => $label) {
            if (str_contains($lower, $needle)) {
                return $label;
            }
        }

        if (preg_match('/\bhp\b/iu', $lower)) {
            return 'HP';
        }
        if (preg_match('/\blg\b/iu', $lower)) {
            return 'LG';
        }
        if (preg_match('/\bip\d+/iu', $lower)) {
            return 'Apple';
        }

        return 'Chính hãng';
    }

    private function detectCondition(string $lower): string
    {
        if (str_contains($lower, 'cũ đẹp')) {
            return 'Máy cũ đẹp 99% (Đã kiểm định)';
        }
        if (str_contains($lower, 'cũ trầy xước') || str_contains($lower, 'cũ xước cấn') || str_contains($lower, '- cũ')) {
            return 'Máy cũ (Ngoại hình trầy nhẹ, nguyên bản)';
        }
        if (str_contains($lower, 'đã kích hoạt')) {
            return 'Đã kích hoạt bảo hành • Đổi mới 30 ngày';
        }

        return 'Mới 100% Nguyên Seal';
    }

    /**
     * @return array<int, array{key: string, label: string, hex: string}>
     */
    private function resolveColorsForType(string $type, string $lower, string $brand): array
    {
        return match ($type) {
            'iphone' => str_contains($lower, 'pro') ? [
                ['key' => 'titan-desert', 'label' => 'Titan Sa Mạc', 'hex' => '#c5a992'],
                ['key' => 'titan-natural', 'label' => 'Titan Tự Nhiên', 'hex' => '#9a9994'],
                ['key' => 'titan-white', 'label' => 'Titan Trắng', 'hex' => '#f2f1ed'],
                ['key' => 'titan-black', 'label' => 'Titan Đen', 'hex' => '#3c3b37'],
            ] : [
                ['key' => 'black', 'label' => 'Đen (Black)', 'hex' => '#1f2937'],
                ['key' => 'white', 'label' => 'Trắng (White)', 'hex' => '#f8fafc'],
                ['key' => 'ultramarine', 'label' => 'Xanh Lưu Ly', 'hex' => '#3b82f6'],
                ['key' => 'pink', 'label' => 'Hồng (Pink)', 'hex' => '#f472b6'],
            ],
            'phone', 'ipad', 'tablet' => [
                ['key' => 'black', 'label' => 'Đen Obsidian', 'hex' => '#1e293b'],
                ['key' => 'silver', 'label' => 'Bạc Titan', 'hex' => '#cbd5e1'],
                ['key' => 'blue', 'label' => 'Xanh Dương', 'hex' => '#2563eb'],
                ['key' => 'gray', 'label' => 'Xám Khoáng', 'hex' => '#64748b'],
            ],
            'macbook' => [
                ['key' => 'silver', 'label' => 'Bạc (Silver)', 'hex' => '#e2e8f0'],
                ['key' => 'space-gray', 'label' => 'Xám Không Gian', 'hex' => '#64748b'],
                ['key' => 'midnight', 'label' => 'Xanh Đêm (Midnight)', 'hex' => '#1e293b'],
                ['key' => 'starlight', 'label' => 'Ánh Sao (Starlight)', 'hex' => '#ede6d6'],
            ],
            'laptop', 'pc' => str_contains($lower, 'gaming') || in_array($brand, ['ASUS', 'MSI', 'Acer'], true) ? [
                ['key' => 'eclipse-black', 'label' => 'Đen Gaming', 'hex' => '#18181b'],
                ['key' => 'mecha-gray', 'label' => 'Xám Titan', 'hex' => '#52525b'],
                ['key' => 'silver', 'label' => 'Bạc Nhôm', 'hex' => '#d4d4d8'],
            ] : [
                ['key' => 'silver', 'label' => 'Bạc (Silver)', 'hex' => '#e2e8f0'],
                ['key' => 'space-gray', 'label' => 'Xám (Gray)', 'hex' => '#64748b'],
                ['key' => 'black', 'label' => 'Đen Nhám', 'hex' => '#1e293b'],
            ],
            'monitor' => [
                ['key' => 'matte-black', 'label' => 'Đen Nhám', 'hex' => '#18181b'],
                ['key' => 'silver-white', 'label' => 'Trắng Bạc', 'hex' => '#f1f5f9'],
            ],
            'watch' => [
                ['key' => 'midnight', 'label' => 'Đen Midnight', 'hex' => '#1e293b'],
                ['key' => 'starlight', 'label' => 'Bạc Starlight', 'hex' => '#eae6dd'],
                ['key' => 'titanium', 'label' => 'Titan Tự Nhiên', 'hex' => '#a1a1aa'],
                ['key' => 'sport-orange', 'label' => 'Cam Thể Thao', 'hex' => '#ea580c'],
            ],
            'headphone', 'speaker', 'micro', 'keyboard', 'mouse', 'camera', 'power', 'case', 'accessory' => [
                ['key' => 'black', 'label' => 'Đen Carbon', 'hex' => '#18181b'],
                ['key' => 'white', 'label' => 'Trắng Sứ', 'hex' => '#f8fafc'],
                ['key' => 'gray', 'label' => 'Xám Titan', 'hex' => '#71717a'],
                ['key' => 'navy', 'label' => 'Xanh Navy', 'hex' => '#1e3a8a'],
            ],
            'appliance' => [
                ['key' => 'pearl-white', 'label' => 'Trắng Ngọc Trai', 'hex' => '#f8fafc'],
                ['key' => 'silver', 'label' => 'Xám Bạc', 'hex' => '#cbd5e1'],
            ],
        };
    }

    /**
     * @param  array<int, array{key: string, label: string, hex: string}>  $colors
     */
    private function detectColorKeyInName(string $lower, array $colors): ?string
    {
        $map = [
            'titan sa mạc' => ['titan-desert'],
            'titan tự nhiên' => ['titan-natural', 'titanium'],
            'titan trắng' => ['titan-white', 'white'],
            'titan đen' => ['titan-black', 'black'],
            'black' => ['black', 'matte-black', 'eclipse-black', 'midnight'],
            'đen' => ['black', 'matte-black', 'eclipse-black', 'midnight'],
            'trắng' => ['white', 'silver-white', 'pearl-white'],
            'white' => ['white', 'silver-white', 'pearl-white'],
            'bạc' => ['silver', 'starlight'],
            'silver' => ['silver'],
            'xám' => ['space-gray', 'gray', 'mecha-gray'],
            'xanh' => ['blue', 'navy', 'ultramarine', 'midnight'],
            'hồng' => ['pink'],
            'cam' => ['sport-orange'],
        ];

        $availableKeys = array_column($colors, 'key');
        foreach ($map as $needle => $candidateKeys) {
            if (str_contains($lower, $needle)) {
                foreach ($candidateKeys as $ck) {
                    if (in_array($ck, $availableKeys, true)) {
                        return $ck;
                    }
                }
            }
        }

        return null;
    }

    /**
     * @return array{0: string, 1: array<int, array{key: string, label: string, sub: string}>, 2: string}
     */
    private function resolveOptionsForType(string $type, string $lower, string $rawName): array
    {
        if (in_array($type, ['iphone', 'phone', 'ipad', 'tablet'], true)) {
            $options = [
                ['key' => '128gb', 'label' => '128 GB', 'sub' => 'Tiêu chuẩn'],
                ['key' => '256gb', 'label' => '256 GB', 'sub' => 'Phổ biến nhất'],
                ['key' => '512gb', 'label' => '512 GB', 'sub' => 'Chuyên nghiệp'],
                ['key' => '1tb', 'label' => '1 TB', 'sub' => 'Tối đa'],
            ];
            if (str_contains($lower, '64gb')) {
                array_unshift($options, ['key' => '64gb', 'label' => '64 GB', 'sub' => 'Tiết kiệm']);
                $options = array_slice($options, 0, 4);
            } elseif (str_contains($lower, '2tb')) {
                $options[3] = ['key' => '2tb', 'label' => '2 TB', 'sub' => 'Siêu dung lượng'];
            }

            $default = '256gb';
            foreach (['2tb', '1tb', '512gb', '256gb', '128gb', '64gb'] as $cap) {
                if (str_contains($lower, $cap)) {
                    $default = $cap;
                    break;
                }
            }

            return ['Chọn dung lượng bộ nhớ', $options, $default];
        }

        if (in_array($type, ['macbook', 'laptop', 'pc'], true)) {
            $options = [
                ['key' => '8gb-512gb', 'label' => '8GB / 512GB', 'sub' => 'Văn phòng'],
                ['key' => '16gb-512gb', 'label' => '16GB / 512GB', 'sub' => 'Tối ưu nhất'],
                ['key' => '16gb-1tb', 'label' => '16GB / 1TB', 'sub' => 'Lưu trữ lớn'],
                ['key' => '32gb-1tb', 'label' => '32GB / 1TB', 'sub' => 'Đồ họa / Pro'],
            ];
            $default = str_contains($lower, '32gb') ? '32gb-1tb' : (str_contains($lower, '8gb') ? '8gb-512gb' : '16gb-512gb');

            return ['Chọn cấu hình RAM / SSD', $options, $default];
        }

        if ($type === 'monitor') {
            $options = [
                ['key' => '24inch', 'label' => '24 inch', 'sub' => 'Full HD 100Hz'],
                ['key' => '27inch', 'label' => '27 inch', 'sub' => '2K / 180Hz'],
                ['key' => '32inch', 'label' => '32 inch', 'sub' => '4K Smart'],
            ];
            $default = str_contains($lower, '32') ? '32inch' : (str_contains($lower, '24') ? '24inch' : '27inch');

            return ['Chọn kích thước màn hình', $options, $default];
        }

        if ($type === 'watch') {
            $options = [
                ['key' => '40mm', 'label' => '40mm / 41mm', 'sub' => 'Cổ tay nhỏ'],
                ['key' => '42mm', 'label' => '42mm', 'sub' => 'Cân đối'],
                ['key' => '45mm', 'label' => '44mm / 45mm', 'sub' => 'Phổ biến nhất'],
                ['key' => '49mm', 'label' => '46mm / 49mm', 'sub' => 'Bản lớn / Ultra'],
            ];
            $default = str_contains($lower, '42mm') ? '42mm' : (str_contains($lower, '40mm') || str_contains($lower, '41mm') ? '40mm' : (str_contains($lower, '49mm') || str_contains($lower, '46mm') ? '49mm' : '45mm'));

            return ['Chọn kích thước mặt', $options, $default];
        }

        if ($type === 'keyboard') {
            return ['Chọn loại Switch', [
                ['key' => 'red', 'label' => 'Red Switch', 'sub' => 'Gõ êm, ít ồn'],
                ['key' => 'brown', 'label' => 'Brown Switch', 'sub' => 'Cân bằng'],
                ['key' => 'blue', 'label' => 'Blue Switch', 'sub' => 'Clicky nảy tay'],
            ], 'brown'];
        }

        if ($type === 'mouse') {
            return ['Chọn chuẩn kết nối', [
                ['key' => 'dual', 'label' => 'Bluetooth + 2.4G', 'sub' => 'Đa thiết bị'],
                ['key' => 'silent', 'label' => 'Silent Wireless', 'sub' => 'Chống ồn click'],
                ['key' => 'pro', 'label' => 'Pro Receiver', 'sub' => 'Độ trễ thấp'],
            ], 'dual'];
        }

        if ($type === 'camera') {
            if (str_contains($lower, 'lens') || str_contains($lower, 'ống kính')) {
                $default = str_contains($lower, 'canon') ? 'canon' : (str_contains($lower, 'fuji') ? 'fuji' : 'sony');

                return ['Chọn ngàm ống kính', [
                    ['key' => 'sony', 'label' => 'Ngàm Sony E', 'sub' => 'Phổ biến'],
                    ['key' => 'canon', 'label' => 'Ngàm Canon RF', 'sub' => 'Chính hãng'],
                    ['key' => 'fuji', 'label' => 'Ngàm Fujifilm X', 'sub' => 'Gọn nhẹ'],
                ], $default];
            }

            return ['Chọn gói phụ kiện', [
                ['key' => 'standard', 'label' => 'Bản Tiêu Chuẩn', 'sub' => 'Fullbox nguyên hộp'],
                ['key' => 'creator', 'label' => 'Creator Combo', 'sub' => 'Kèm pin & tay cầm'],
            ], 'standard'];
        }

        if ($type === 'case') {
            return ['Chọn dòng sản phẩm', [
                ['key' => 'magsafe-clear', 'label' => 'MagSafe Trong', 'sub' => 'Chống ố vàng'],
                ['key' => 'magsafe-matte', 'label' => 'MagSafe Nhám', 'sub' => 'Chống bám vân'],
                ['key' => 'armor', 'label' => 'Viền Chống Sốc', 'sub' => 'Bảo vệ Camera'],
            ], 'magsafe-matte'];
        }

        if ($type === 'power') {
            return ['Chọn phiên bản công suất', [
                ['key' => 'std', 'label' => 'Bản Tiêu Chuẩn', 'sub' => 'Sạc nhanh an toàn'],
                ['key' => 'pro', 'label' => 'Bản Sạc Nhanh PD', 'sub' => 'Tối ưu tốc độ'],
                ['key' => 'bundle', 'label' => 'Kèm Cáp Type-C', 'sub' => 'Tiết kiệm hơn'],
            ], 'pro'];
        }

        if ($type === 'appliance') {
            $default = str_contains($lower, '2.0') ? '2hp' : (str_contains($lower, '1.5') ? '1.5hp' : '1hp');

            return ['Chọn công suất / phiên bản', [
                ['key' => '1hp', 'label' => '1.0 HP / Tiêu chuẩn', 'sub' => 'Phòng nhỏ gọn'],
                ['key' => '1.5hp', 'label' => '1.5 HP', 'sub' => 'Phổ biến nhất'],
                ['key' => '2hp', 'label' => '2.0 HP', 'sub' => 'Công suất lớn'],
            ], $default];
        }

        return ['Chọn phiên bản sản phẩm', [
            ['key' => 'standard', 'label' => 'Bản Tiêu Chuẩn', 'sub' => 'Chính hãng'],
            ['key' => 'plus', 'label' => 'Bản Nâng Cao', 'sub' => 'Kèm phụ kiện'],
        ], 'standard'];
    }

    /**
     * @return array<int, string>
     */
    private function resolveHighlights(string $type, string $brand, string $condition, string $warranty): array
    {
        $first = str_contains($condition, 'Mới 100%')
            ? "Sản phẩm {$brand} phân phối chính hãng 100%, nguyên seal, đầy đủ phụ kiện đi kèm."
            : "Sản phẩm {$brand} tình trạng {$condition}, đã được đội ngũ kỹ thuật kiểm định 21 bước.";

        $typeSpecific = match ($type) {
            'iphone', 'phone' => 'Hiệu năng mượt mà, màn hình sắc nét, kết nối 5G ổn định cùng cụm camera chất lượng cao.',
            'ipad', 'tablet' => 'Màn hình lớn độ phân giải cao, pin bền bỉ, đáp ứng xuất sắc nhu cầu học tập, giải trí và làm việc.',
            'macbook', 'laptop', 'pc' => 'Xử lý đa nhiệm nhanh chóng, tối ưu cho công việc văn phòng, lập trình, thiết kế và giải trí.',
            'monitor' => 'Tấm nền sắc nét chuẩn màu, tần số quét mượt mà giúp bảo vệ mắt khi làm việc dài giờ.',
            'watch' => 'Theo dõi sức khỏe, nhịp tim, giấc ngủ và luyện tập thể thao thông minh với cảm biến chính xác.',
            'headphone', 'speaker', 'micro' => 'Chất âm sống động, âm bass chắc khỏe, kết nối ổn định và lọc ồn hiệu quả.',
            'keyboard', 'mouse' => 'Độ phản hồi nhạy bén, thiết kế công thái học thoải mái khi sử dụng liên tục.',
            default => 'Thiết kế hoàn thiện tinh xảo, độ bền cao và tương thích tốt với nhiều thiết bị công nghệ hiện đại.',
        };

        return [
            $first,
            $typeSpecific,
            'Hỗ trợ 1 đổi 1 trong 30 ngày đầu nếu phát sinh lỗi phần cứng từ nhà sản xuất.',
            "{$warranty}, hỗ trợ trả góp 0% và giao hàng nhanh toàn quốc.",
        ];
    }

    /**
     * Ảnh dự phòng chuẩn theo loại thiết bị (dùng khi CSDL chưa có ảnh phụ cùng loại)
     *
     * @return array<int, string>
     */
    private static function fallbackGalleryByType(string $type): array
    {
        return match ($type) {
            'iphone', 'phone' => [
                'https://images.unsplash.com/photo-1695048133142-1a20484d2569?w=600&auto=format&fit=crop&q=80',
                'https://images.unsplash.com/photo-1610945265064-0e34e5519bbf?w=600&auto=format&fit=crop&q=80',
                'https://images.unsplash.com/photo-1592750475338-74b7b21085ab?w=600&auto=format&fit=crop&q=80',
            ],
            'ipad', 'tablet' => [
                'https://images.unsplash.com/photo-1544244015-0df4b3ffc6b0?w=600&auto=format&fit=crop&q=80',
                'https://images.unsplash.com/photo-1585790050230-5dd28404ccb9?w=600&auto=format&fit=crop&q=80',
                'https://images.unsplash.com/photo-1561154464-82e9adf32764?w=600&auto=format&fit=crop&q=80',
            ],
            'macbook', 'laptop', 'pc', 'monitor' => [
                'https://images.unsplash.com/photo-1517336714731-489689fd1ca8?w=600&auto=format&fit=crop&q=80',
                'https://images.unsplash.com/photo-1496181133206-80ce9b88a853?w=600&auto=format&fit=crop&q=80',
                'https://images.unsplash.com/photo-1525547719571-a2d4ac8945e2?w=600&auto=format&fit=crop&q=80',
            ],
            'watch' => [
                'https://images.unsplash.com/photo-1546868871-7041f2a55e12?w=600&auto=format&fit=crop&q=80',
                'https://images.unsplash.com/photo-1579586337278-3befd40fd17a?w=600&auto=format&fit=crop&q=80',
                'https://images.unsplash.com/photo-1508685096489-7aacd43bd3b1?w=600&auto=format&fit=crop&q=80',
            ],
            'headphone', 'speaker', 'micro' => [
                'https://images.unsplash.com/photo-1505740420928-5e560c06d30e?w=600&auto=format&fit=crop&q=80',
                'https://images.unsplash.com/photo-1583394838336-acd977736f90?w=600&auto=format&fit=crop&q=80',
                'https://images.unsplash.com/photo-1546435770-a3e426bf472b?w=600&auto=format&fit=crop&q=80',
            ],
            default => [
                'https://images.unsplash.com/photo-1526170375885-4d8ecf77b99f?w=600&auto=format&fit=crop&q=80',
                'https://images.unsplash.com/photo-1587829741301-dc798b83add3?w=600&auto=format&fit=crop&q=80',
                'https://images.unsplash.com/photo-1615663245857-ac93bb7c39e7?w=600&auto=format&fit=crop&q=80',
            ],
        };
    }
}
