<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Services\ProductImageRecognitionService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Log;

class ProductImporterController extends Controller
{
    protected ProductImageRecognitionService $recognitionService;

    public function __construct(ProductImageRecognitionService $recognitionService)
    {
        $this->recognitionService = $recognitionService;
    }

    /**
     * Giao diện chính: Nhập sản phẩm từ thư mục ảnh
     */
    public function index(Request $request)
    {
        $categories = Category::all();
        $scanResult = $this->recognitionService->scanImages();

        return view('admin.product-importer.index', [
            'scanDirectory' => $scanResult['scan_directory'],
            'summary' => $scanResult['summary'],
            'products' => $scanResult['products'],
            'categories' => $categories,
        ]);
    }

    /**
     * API quét lại thư mục ảnh theo yêu cầu
     */
    public function scan(Request $request)
    {
        try {
            $customPath = $request->input('directory_path');
            $scanResult = $this->recognitionService->scanImages($customPath);

            return response()->json([
                'success' => true,
                'message' => 'Quét thư mục ảnh thành công!',
                'data' => $scanResult,
            ]);
        } catch (\Throwable $e) {
            Log::error('ProductImporterController::scan error: '.$e->getMessage(), ['trace' => $e->getTraceAsString()]);

            return response()->json([
                'success' => false,
                'message' => 'Lỗi khi quét thư mục ảnh: '.$e->getMessage(),
            ], 500);
        }
    }

    /**
     * Xác nhận nhập danh sách sản phẩm đã duyệt vào hệ thống
     */
    public function import(Request $request)
    {
        $request->validate([
            'products' => 'required|array|min:1',
            'products.*.name' => 'required|string|max:255',
            'products.*.filename' => 'required|string',
            'products.*.category_id' => 'nullable|exists:categories,id',
            'products.*.price' => 'nullable|numeric|min:0',
            'products.*.stock' => 'nullable|integer|min:0',
            'products.*.description' => 'nullable|string',
            'overwrite_existing' => 'nullable|boolean',
        ], [
            'products.required' => 'Vui lòng chọn ít nhất một sản phẩm để nhập.',
            'products.*.name.required' => 'Tên sản phẩm không được để trống.',
        ]);

        $productsData = $request->input('products', []);
        $overwriteExisting = $request->boolean('overwrite_existing', false);

        $results = [
            'total' => count($productsData),
            'created' => 0,
            'updated' => 0,
            'skipped' => 0,
            'errors' => 0,
            'items' => [],
        ];

        foreach ($productsData as $item) {
            try {
                $importRes = $this->recognitionService->importProduct($item, $overwriteExisting);
                $status = $importRes['status'] ?? 'error';

                if ($status === 'created') {
                    $results['created']++;
                } elseif ($status === 'updated') {
                    $results['updated']++;
                } elseif ($status === 'skipped') {
                    $results['skipped']++;
                } else {
                    $results['errors']++;
                }

                $results['items'][] = [
                    'name' => $item['name'],
                    'filename' => $item['filename'],
                    'status' => $status,
                    'message' => $importRes['message'] ?? '',
                    'product_id' => $importRes['product']->id ?? null,
                ];
            } catch (\Throwable $e) {
                Log::error("Import error for {$item['name']}: ".$e->getMessage());
                $results['errors']++;
                $results['items'][] = [
                    'name' => $item['name'],
                    'filename' => $item['filename'],
                    'status' => 'error',
                    'message' => 'Lỗi: '.$e->getMessage(),
                    'product_id' => null,
                ];
            }
        }

        if ($request->wantsJson() || $request->is('api/*')) {
            return response()->json([
                'success' => true,
                'message' => "Hoàn tất nhập sản phẩm: Tạo mới {$results['created']}, Cập nhật {$results['updated']}, Bỏ qua {$results['skipped']}, Lỗi {$results['errors']}.",
                'data' => $results,
            ]);
        }

        return redirect()->route('admin.product-importer.index')->with('success', "Đã hoàn tất nhập dữ liệu: Tạo mới {$results['created']} sản phẩm, Cập nhật {$results['updated']}, Bỏ qua {$results['skipped']}.");
    }

    /**
     * Phục vụ ảnh xem trước an toàn trực tiếp từ thư mục ảnh (ngăn chặn Directory Traversal)
     */
    public function previewImage(Request $request, string $filename)
    {
        $scanPath = realpath($this->recognitionService->getScanPath());

        if (! $scanPath || ! File::isDirectory($scanPath)) {
            abort(404, 'Thư mục ảnh không tồn tại.');
        }

        // Loại bỏ mọi ký tự nguy hiểm trong tên tệp
        $sanitizedFilename = basename($filename);
        $filePath = realpath($scanPath.DIRECTORY_SEPARATOR.$sanitizedFilename);

        // Kiểm tra an toàn: Tệp phải nằm chính xác trong scanPath và tồn tại
        if (! $filePath || ! str_starts_with($filePath, $scanPath) || ! File::exists($filePath)) {
            abort(404, 'Không tìm thấy hình ảnh.');
        }

        $mimeType = File::mimeType($filePath) ?: 'image/jpeg';

        return response()->file($filePath, [
            'Content-Type' => $mimeType,
            'Cache-Control' => 'public, max-age=86400',
        ]);
    }
}
