<?php

namespace App\Services;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;

class ProductImageRecognitionService
{
    /**
     * Danh sách định dạng ảnh hỗ trợ
     */
    protected array $supportedExtensions = ['jpg', 'jpeg', 'png', 'webp'];

    /**
     * Lấy đường dẫn tuyệt đối của thư mục quét ảnh
     */
    public function getScanPath(): string
    {
        $dir = config('app.product_images_dir', 'anhsanpham');

        // Nếu là đường dẫn tuyệt đối (trên Windows có thể có C:\...)
        if (preg_match('/^[a-zA-Z]:[\\\\\/]/', $dir) || str_starts_with($dir, '/') || str_starts_with($dir, '\\')) {
            return $dir;
        }

        return base_path($dir);
    }

    /**
     * Quét toàn bộ thư mục và các thư mục con, phân tích và trả về danh sách sản phẩm nhận diện
     */
    public function scanImages(?string $customPath = null): array
    {
        $scanPath = $customPath ?: $this->getScanPath();

        if (! File::exists($scanPath) || ! File::isDirectory($scanPath)) {
            File::makeDirectory($scanPath, 0755, true, true);
        }

        $allFiles = File::allFiles($scanPath);
        $categories = Category::all();

        $recognizedProducts = [];
        $totalFiles = 0;
        $canCreateCount = 0;
        $alreadyExistsCount = 0;
        $invalidImagesCount = 0;

        foreach ($allFiles as $file) {
            $ext = strtolower($file->getExtension());
            if (! in_array($ext, $this->supportedExtensions)) {
                continue;
            }

            $totalFiles++;

            // Kiểm tra tính toàn vẹn của tệp ảnh
            $filePath = $file->getRealPath();
            $fileSize = $file->getSize();
            $imageInfo = @getimagesize($filePath);

            if ($imageInfo === false || $fileSize === 0) {
                $invalidImagesCount++;
                $recognizedProducts[] = [
                    'filename' => $file->getFilename(),
                    'relative_path' => str_replace('\\', '/', $file->getRelativePathname()),
                    'full_path' => $filePath,
                    'file_size' => $fileSize,
                    'is_valid' => false,
                    'error_message' => 'Ảnh bị lỗi hoặc không thể đọc nội dung hình ảnh.',
                    'normalized_name' => $file->getFilename(),
                    'brand' => 'Chưa xác định',
                    'category_id' => null,
                    'category_name' => 'Chưa phân loại',
                    'suggested_sku' => 'INVALID-'.strtoupper(Str::random(6)),
                    'suggested_price' => 0,
                    'suggested_stock' => 0,
                    'is_duplicate' => false,
                    'existing_product' => null,
                    'preview_url' => route('admin.product-importer.preview-image', ['filename' => $file->getFilename()]),
                ];

                continue;
            }

            // Phân tích hình ảnh hợp lệ
            $analysis = $this->analyzeImage($file, $categories);

            if ($analysis['is_duplicate']) {
                $alreadyExistsCount++;
            } else {
                $canCreateCount++;
            }

            $recognizedProducts[] = $analysis;
        }

        return [
            'scan_directory' => $scanPath,
            'summary' => [
                'total_files_found' => $totalFiles,
                'can_create_count' => $canCreateCount,
                'already_exists_count' => $alreadyExistsCount,
                'invalid_images_count' => $invalidImagesCount,
            ],
            'products' => $recognizedProducts,
        ];
    }

    /**
     * Phân tích một tệp ảnh để nhận diện tên, thương hiệu, danh mục, SKU và trùng lặp
     */
    public function analyzeImage(\SplFileInfo $file, ?Collection $categories = null): array
    {
        $categories = $categories ?: Category::all();
        $filename = $file->getFilename();
        $relativePath = str_replace('\\', '/', $file instanceof \Symfony\Component\Finder\SplFileInfo ? $file->getRelativePathname() : $file->getFilename());
        $fullPath = $file->getRealPath();

        // 1. Chuẩn hóa tên sản phẩm từ tên file
        $normalizedName = $this->normalizeProductName($filename);

        // 2. Nhận diện thương hiệu
        $brand = $this->detectBrand($normalizedName, $filename);

        // 3. Nhận diện danh mục phù hợp
        $categoryInfo = $this->detectCategory($normalizedName, $filename, $categories);

        // 4. Tạo mã SKU duy nhất
        $sku = $this->generateSku($normalizedName, $filename);

        // 5. Kiểm tra trùng lặp trong cơ sở dữ liệu
        $existingProduct = Product::where('name', $normalizedName)
            ->orWhere('image', 'like', '%'.pathinfo($filename, PATHINFO_FILENAME).'%')
            ->first();

        $isDuplicate = $existingProduct !== null;

        // 6. Tạo mô tả sản phẩm tự động, chuyên nghiệp
        $description = $this->generateDescription($normalizedName, $brand, $categoryInfo['name'], $sku);

        // 7. Gợi ý giá và tồn kho mặc định an toàn
        $suggestedPrice = $existingProduct ? (float) $existingProduct->price : 0;
        $suggestedStock = $existingProduct ? (int) $existingProduct->stock : 10;

        return [
            'filename' => $filename,
            'relative_path' => $relativePath,
            'full_path' => $fullPath,
            'file_size' => $file->getSize(),
            'is_valid' => true,
            'normalized_name' => $normalizedName,
            'brand' => $brand,
            'category_id' => $categoryInfo['id'],
            'category_name' => $categoryInfo['name'],
            'suggested_sku' => $sku,
            'suggested_price' => $suggestedPrice,
            'suggested_stock' => $suggestedStock,
            'description' => $description,
            'is_duplicate' => $isDuplicate,
            'existing_product' => $existingProduct ? [
                'id' => $existingProduct->id,
                'name' => $existingProduct->name,
                'price' => $existingProduct->price,
                'stock' => $existingProduct->stock,
                'image' => $existingProduct->image,
            ] : null,
            'preview_url' => route('admin.product-importer.preview-image', ['filename' => $filename]),
        ];
    }

    /**
     * Chuẩn hóa tên sản phẩm từ tên file CamelCase / PascalCase / snake_case
     */
    public function normalizeProductName(string $rawFilename): string
    {
        $name = pathinfo($rawFilename, PATHINFO_FILENAME);

        // Thay thế các ký tự gạch nối, gạch dưới, dấu chấm thành khoảng trắng
        $name = preg_replace('/[_\-\.]+/', ' ', $name);

        // Chuẩn bị tiền tố Apple nếu dính liền
        $name = preg_replace('/^IPad/i', 'iPad ', $name);
        $name = preg_replace('/^IPhone/i', 'iPhone ', $name);

        // Tách chữ thường tiếp nối chữ hoa: DienThoai -> Dien Thoai
        $name = preg_replace('/([a-z])([A-Z])/', '$1 $2', $name);

        // Tách chuỗi chữ hoa liên tục tiếp nối chữ hoa chữ thường: USAFlag -> USA Flag
        $name = preg_replace('/([A-Z]+)([A-Z][a-z])/', '$1 $2', $name);

        // Tách chữ và số: Iphone18 -> Iphone 18
        $name = preg_replace('/([a-zA-Z])([0-9])/', '$1 $2', $name);

        // Tách số và chữ: 18Promax -> 18 Promax
        $name = preg_replace('/([0-9])([a-zA-Z])/', '$1 $2', $name);

        // Nối lại các mã chip Apple: M 1..5 -> M1..M5
        $name = preg_replace('/\bM\s+([0-9]+)\b/i', 'M$1', $name);

        // Nối lại dòng Samsung Galaxy S 20..25 -> S25
        $name = preg_replace('/\bS\s+([0-9]+)\b/i', 'S$1', $name);

        // Pro Max chuẩn hóa
        $name = preg_replace('/\bPro\s*Max\b/i', 'Pro Max', $name);

        $tokens = preg_split('/\s+/', trim($name));
        $out = [];
        $count = count($tokens);

        for ($i = 0; $i < $count; $i++) {
            $token = $tokens[$i];
            $lower = strtolower($token);

            // Kiểm tra các cụm từ tiếng Việt 2-3 từ
            if ($i < $count - 1) {
                $pair = strtolower($token.' '.$tokens[$i + 1]);
                if ($pair === 'dien thoai') {
                    $out[] = 'Điện Thoại';
                    $i++;

                    continue;
                }
                if ($pair === 'may tinh') {
                    if ($i < $count - 2 && strtolower($tokens[$i + 2]) === 'bang') {
                        $out[] = 'Máy Tính Bảng';
                        $i += 2;

                        continue;
                    }
                }
                if ($pair === 'dong ho') {
                    $out[] = 'Đồng Hồ';
                    $i++;

                    continue;
                }
                if ($pair === 'tai nghe') {
                    $out[] = 'Tai Nghe';
                    $i++;

                    continue;
                }
                if ($pair === 'phu kien') {
                    $out[] = 'Phụ Kiện';
                    $i++;

                    continue;
                }
            }

            // Từ điển chuẩn hóa từ đơn
            $dict = [
                'iphone' => 'iPhone',
                'ipad' => 'iPad',
                'macbook' => 'MacBook',
                'airpods' => 'AirPods',
                'airtag' => 'AirTag',
                'apple' => 'Apple',
                'watch' => 'Watch',
                'series' => 'Series',
                'samsung' => 'Samsung',
                'galaxy' => 'Galaxy',
                'ultra' => 'Ultra',
                'pro' => 'Pro',
                'max' => 'Max',
                'plus' => 'Plus',
                'mini' => 'Mini',
                'air' => 'Air',
                'se' => 'SE',
                'promax' => 'Pro Max',
                'dienthoai' => 'Điện Thoại',
                'maytinhbang' => 'Máy Tính Bảng',
                'dongho' => 'Đồng Hồ',
                'tainghe' => 'Tai Nghe',
                'thongminh' => 'Thông Minh',
            ];

            if (isset($dict[$lower])) {
                $out[] = $dict[$lower];
            } elseif (preg_match('/^m[0-9]+$/i', $token)) {
                $out[] = strtoupper($token); // M4, M5
            } elseif (preg_match('/^s[0-9]+$/i', $token)) {
                $out[] = strtoupper($token); // S25
            } elseif (preg_match('/^[0-9]+(gb|tb|mb)$/i', $token)) {
                $out[] = strtoupper($token); // 256GB, 1TB
            } else {
                $out[] = ucfirst($lower);
            }
        }

        $result = implode(' ', $out);

        // Dọn dẹp khoảng cách các trường hợp đặc biệt
        $result = preg_replace('/\bi\s+Pad\b/i', 'iPad', $result);
        $result = preg_replace('/\bi\s+Phone\b/i', 'iPhone', $result);
        $result = preg_replace('/\bPro\s+Max\b/i', 'Pro Max', $result);
        $result = preg_replace('/\bMac\s+Book\b/i', 'MacBook', $result);
        $result = preg_replace('/\bAir\s+Pods\b/i', 'AirPods', $result);

        return trim($result);
    }

    /**
     * Nhận diện thương hiệu từ tên sản phẩm
     */
    public function detectBrand(string $normalizedName, string $rawFilename): string
    {
        $haystack = strtolower($normalizedName.' '.$rawFilename);

        if (str_contains($haystack, 'apple') || str_contains($haystack, 'iphone') || str_contains($haystack, 'ipad') || str_contains($haystack, 'macbook') || str_contains($haystack, 'airpods') || str_contains($haystack, 'imac') || str_contains($haystack, 'airtag')) {
            return 'Apple';
        }

        if (str_contains($haystack, 'samsung') || str_contains($haystack, 'galaxy')) {
            return 'Samsung';
        }

        if (str_contains($haystack, 'sony') || str_contains($haystack, 'xperia') || str_contains($haystack, 'playstation')) {
            return 'Sony';
        }

        if (str_contains($haystack, 'dell') || str_contains($haystack, 'xps') || str_contains($haystack, 'alienware')) {
            return 'Dell';
        }

        if (str_contains($haystack, 'asus') || str_contains($haystack, 'rog') || str_contains($haystack, 'zenbook')) {
            return 'Asus';
        }

        if (str_contains($haystack, 'xiaomi') || str_contains($haystack, 'redmi')) {
            return 'Xiaomi';
        }

        return 'Khác';
    }

    /**
     * Tự động xác định danh mục phù hợp dựa theo tên sản phẩm và các danh mục hiện có trong DB
     */
    public function detectCategory(string $normalizedName, string $rawFilename, Collection $existingCategories): array
    {
        $haystack = mb_strtolower($normalizedName.' '.$rawFilename, 'UTF-8');

        // Quy tắc nhận diện theo từ khóa
        $categoryKey = null;

        // 1. Điện thoại
        if (str_contains($haystack, 'iphone') || str_contains($haystack, 'galaxy') || str_contains($haystack, 'dien thoai') || str_contains($haystack, 'điện thoại') || str_contains($haystack, 'phone') || str_contains($haystack, 'smartphone')) {
            $categoryKey = 'phone';
        }
        // 2. Laptop
        elseif (str_contains($haystack, 'macbook') || str_contains($haystack, 'laptop') || str_contains($haystack, 'notebook') || str_contains($haystack, 'thinkpad') || str_contains($haystack, 'zenbook')) {
            $categoryKey = 'laptop';
        }
        // 3. Máy tính bảng
        elseif (str_contains($haystack, 'ipad') || str_contains($haystack, 'tablet') || str_contains($haystack, 'may tinh bang') || str_contains($haystack, 'máy tính bảng') || str_contains($haystack, 'tab')) {
            $categoryKey = 'tablet';
        }
        // 4. Đồng hồ thông minh
        elseif (str_contains($haystack, 'watch') || str_contains($haystack, 'dong ho') || str_contains($haystack, 'đồng hồ') || str_contains($haystack, 'smartwatch')) {
            $categoryKey = 'watch';
        }
        // 5. Tai nghe và âm thanh
        elseif (str_contains($haystack, 'airpods') || str_contains($haystack, 'tai nghe') || str_contains($haystack, 'headphone') || str_contains($haystack, 'earbuds') || str_contains($haystack, 'loa') || str_contains($haystack, 'speaker') || str_contains($haystack, 'soundbar')) {
            $categoryKey = 'audio';
        }
        // 6. Phụ kiện
        elseif (str_contains($haystack, 'phu kien') || str_contains($haystack, 'phụ kiện') || str_contains($haystack, 'sac') || str_contains($haystack, 'sạc') || str_contains($haystack, 'cap') || str_contains($haystack, 'cáp') || str_contains($haystack, 'op lung') || str_contains($haystack, 'ốp lưng') || str_contains($haystack, 'airtag') || str_contains($haystack, 'hub') || str_contains($haystack, 'adapter')) {
            $categoryKey = 'accessory';
        }

        // Khớp với danh mục trong Database (sử dụng mb_strtolower cho tiếng Việt UTF-8)
        foreach ($existingCategories as $cat) {
            $catLower = mb_strtolower($cat->name, 'UTF-8');

            if ($categoryKey === 'phone' && (str_contains($catLower, 'thoại') || str_contains($catLower, 'phone'))) {
                return ['id' => $cat->id, 'name' => $cat->name];
            }
            if ($categoryKey === 'laptop' && (str_contains($catLower, 'laptop') || str_contains($catLower, 'máy tính'))) {
                return ['id' => $cat->id, 'name' => $cat->name];
            }
            if ($categoryKey === 'tablet' && (str_contains($catLower, 'tablet') || str_contains($catLower, 'bảng'))) {
                return ['id' => $cat->id, 'name' => $cat->name];
            }
            if ($categoryKey === 'watch' && (str_contains($catLower, 'đồng hồ') || str_contains($catLower, 'watch'))) {
                return ['id' => $cat->id, 'name' => $cat->name];
            }
            if ($categoryKey === 'audio' && (str_contains($catLower, 'âm thanh') || str_contains($catLower, 'tai nghe') || str_contains($catLower, 'audio'))) {
                return ['id' => $cat->id, 'name' => $cat->name];
            }
            if ($categoryKey === 'accessory' && (str_contains($catLower, 'phụ kiện') || str_contains($catLower, 'accessory'))) {
                return ['id' => $cat->id, 'name' => $cat->name];
            }
        }

        // Nếu DB có danh mục "Điện thoại & Tablet" thì nhóm tablet vào đó nếu chưa khớp
        if ($categoryKey === 'tablet') {
            $grouped = $existingCategories->first(fn ($c) => str_contains(strtolower($c->name), 'tablet'));
            if ($grouped) {
                return ['id' => $grouped->id, 'name' => $grouped->name];
            }
        }

        // Fallback: Lấy danh mục đầu tiên hoặc Chưa phân loại
        $firstCat = $existingCategories->first();
        if ($firstCat) {
            return ['id' => $firstCat->id, 'name' => $firstCat->name];
        }

        return ['id' => null, 'name' => 'Chưa phân loại'];
    }

    /**
     * Tạo mã SKU duy nhất cho sản phẩm
     */
    public function generateSku(string $normalizedName, string $filename): string
    {
        // Chuyển tên thành dạng mã viết tắt: Điện Thoại iPhone 18 Pro Max -> IPHONE-18-PRO-MAX
        $slug = Str::slug($normalizedName);
        $slug = preg_replace('/^(dien-thoai-|may-tinh-bang-|dong-ho-|tai-nghe-|phu-kien-)/', '', $slug);
        $code = strtoupper(substr(str_replace('-', '', $slug), 0, 10));

        $hash = strtoupper(substr(md5($filename), 0, 4));

        return 'SKU-'.($code ?: 'PROD').'-'.$hash;
    }

    /**
     * Tạo mô tả chuẩn, trung thực, không bịa đặt thông số
     */
    public function generateDescription(string $name, string $brand, string $categoryName, string $sku): string
    {
        return "Mã SKU: {$sku}. Thương hiệu: {$brand}. Phân loại: {$categoryName}. "
            .'Sản phẩm chính hãng được nhận diện tự động từ thư viện ảnh của hệ thống LYThin Store. '
            .'Thông số kỹ thuật chi tiết, màu sắc và dung lượng đang chờ quản trị viên cập nhật.';
    }

    /**
     * Thực hiện sao chép ảnh và lưu sản phẩm vào cơ sở dữ liệu
     */
    public function importProduct(array $data, bool $overwriteExisting = false): array
    {
        $filename = $data['filename'] ?? '';
        $sourcePath = $this->getScanPath().DIRECTORY_SEPARATOR.$filename;

        if (! File::exists($sourcePath)) {
            return [
                'success' => false,
                'status' => 'error',
                'message' => "Không tìm thấy tệp ảnh gốc: {$filename}",
            ];
        }

        // Kiểm tra xem sản phẩm đã tồn tại hay chưa
        $existingProduct = Product::where('name', $data['name'])->first();

        if ($existingProduct && ! $overwriteExisting) {
            return [
                'success' => true,
                'status' => 'skipped',
                'message' => "Sản phẩm '{$data['name']}' đã tồn tại trong hệ thống (bỏ qua).",
                'product' => $existingProduct,
            ];
        }

        // Chuẩn bị đường dẫn đích an toàn trong storage công khai
        $extension = strtolower(pathinfo($filename, PATHINFO_EXTENSION)) ?: 'jpg';
        $safeBase = Str::slug(pathinfo($filename, PATHINFO_FILENAME));
        $destFileName = 'import_'.time().'_'.$safeBase.'.'.$extension;

        // Lưu vào cả 2 thư mục storage/app/public/products và public/storage/products (phục vụ Laragon)
        $storageProductsDir = storage_path('app/public/products');
        $publicStorageProductsDir = public_path('storage/products');

        if (! File::exists($storageProductsDir)) {
            File::makeDirectory($storageProductsDir, 0755, true, true);
        }
        if (! File::exists($publicStorageProductsDir)) {
            File::makeDirectory($publicStorageProductsDir, 0755, true, true);
        }

        $destStoragePath = $storageProductsDir.DIRECTORY_SEPARATOR.$destFileName;
        $destPublicPath = $publicStorageProductsDir.DIRECTORY_SEPARATOR.$destFileName;

        // Sao chép an toàn (không xóa hoặc sửa ảnh gốc trong anhsanpham)
        File::copy($sourcePath, $destStoragePath);
        File::copy($sourcePath, $destPublicPath);

        $dbImagePath = 'products/'.$destFileName;

        // Thực hiện ghi Database với Transaction
        $product = DB::transaction(function () use ($existingProduct, $data, $dbImagePath) {
            $payload = [
                'name' => $data['name'],
                'category_id' => ! empty($data['category_id']) ? $data['category_id'] : null,
                'description' => $data['description'] ?? '',
                'price' => isset($data['price']) ? (float) $data['price'] : 0,
                'stock' => isset($data['stock']) ? (int) $data['stock'] : 10,
                'image' => $dbImagePath,
            ];

            if ($existingProduct) {
                $existingProduct->update($payload);

                return $existingProduct->fresh();
            }

            return Product::create($payload);
        });

        $actionStatus = $existingProduct ? 'updated' : 'created';

        Log::info("ProductImageRecognitionService: Successfully {$actionStatus} product #{$product->id} - '{$product->name}' from image '{$filename}'.");

        return [
            'success' => true,
            'status' => $actionStatus,
            'message' => $existingProduct
                ? "Đã cập nhật sản phẩm '{$product->name}' thành công!"
                : "Đã thêm mới sản phẩm '{$product->name}' vào hệ thống!",
            'product' => $product->load('category'),
        ];
    }
}
