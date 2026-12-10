<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Product;
use App\Models\User;
use App\Services\ProductImageRecognitionService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ProductImageImporterTest extends TestCase
{
    use RefreshDatabase;

    protected User $admin;

    protected User $user;

    protected Category $phoneCat;

    protected Category $laptopCat;

    protected Category $watchCat;

    protected Category $audioCat;

    protected function setUp(): void
    {
        parent::setUp();

        $this->admin = User::factory()->create([
            'email' => 'admin@lythin.test',
            'role' => 'admin',
        ]);

        $this->user = User::factory()->create([
            'email' => 'customer@lythin.test',
            'role' => 'user',
        ]);

        $this->phoneCat = Category::create([
            'name' => 'Điện thoại & Tablet',
            'slug' => 'dien-thoai-tablet',
        ]);

        $this->laptopCat = Category::create([
            'name' => 'Laptop & Máy tính',
            'slug' => 'laptop-may-tinh',
        ]);

        $this->watchCat = Category::create([
            'name' => 'Đồng hồ thông minh',
            'slug' => 'dong-ho-thong-minh',
        ]);

        $this->audioCat = Category::create([
            'name' => 'Thiết bị âm thanh',
            'slug' => 'thiet-bi-am-thanh',
        ]);
    }

    public function test_guest_cannot_access_product_importer_page(): void
    {
        $response = $this->get('/admin/product-importer');
        $response->assertRedirect('/login');
    }

    public function test_regular_user_cannot_access_product_importer_page(): void
    {
        $response = $this->actingAs($this->user)->get('/admin/product-importer');
        $response->assertRedirect(route('products.index'));

        $jsonResponse = $this->actingAs($this->user)->getJson('/admin/product-importer');
        $jsonResponse->assertStatus(403);
    }

    public function test_admin_can_access_product_importer_page(): void
    {
        $response = $this->actingAs($this->admin)->get('/admin/product-importer');
        $response->assertStatus(200);
        $response->assertSee('NHẬP SẢN PHẨM TỪ THƯ MỤC ẢNH');
        $response->assertSee('TỔNG SỐ ẢNH TÌM THẤY');
        $response->assertSee('CÓ THỂ TẠO MỚI');
        $response->assertSee('ĐÃ TỒN TẠI (TRÙNG)');
        $response->assertSee('Xác nhận nhập vào hệ thống');
    }

    public function test_product_name_normalization_accurately_converts_all_user_examples(): void
    {
        $service = new ProductImageRecognitionService;

        $testCases = [
            'DienThoaiIphone18Promax.jpg' => 'Điện Thoại iPhone 18 Pro Max',
            'DienThoaiIphone17Promax.jpg' => 'Điện Thoại iPhone 17 Pro Max',
            'DienThoaiIphone16.jpg' => 'Điện Thoại iPhone 16',
            'MacbookAirM4.jpg' => 'MacBook Air M4',
            'MacbookProM4.jpg' => 'MacBook Pro M4',
            'AppleWatchSeries11.jpg' => 'Apple Watch Series 11',
            'AirPodsPro3.jpg' => 'AirPods Pro 3',
            'IPadProM5.jpg' => 'iPad Pro M5',
            'SamsungGalaxyS25Ultra.jpg' => 'Samsung Galaxy S25 Ultra',
        ];

        foreach ($testCases as $raw => $expected) {
            $normalized = $service->normalizeProductName($raw);
            $this->assertEquals($expected, $normalized, "Failed normalizing '{$raw}'");
        }
    }

    public function test_category_and_brand_detection(): void
    {
        $service = new ProductImageRecognitionService;
        $categories = Category::all();

        // 1. Phone -> Điện thoại & Tablet
        $catPhone = $service->detectCategory('Điện Thoại iPhone 18 Pro Max', 'DienThoaiIphone18Promax.jpg', $categories);
        $this->assertEquals($this->phoneCat->id, $catPhone['id']);
        $this->assertEquals('Apple', $service->detectBrand('Điện Thoại iPhone 18 Pro Max', 'DienThoaiIphone18Promax.jpg'));

        // 2. Laptop -> Laptop & Máy tính
        $catLaptop = $service->detectCategory('MacBook Pro M4', 'MacbookProM4.jpg', $categories);
        $this->assertEquals($this->laptopCat->id, $catLaptop['id']);
        $this->assertEquals('Apple', $service->detectBrand('MacBook Pro M4', 'MacbookProM4.jpg'));

        // 3. Watch -> Đồng hồ thông minh
        $catWatch = $service->detectCategory('Apple Watch Series 11', 'AppleWatchSeries11.jpg', $categories);
        $this->assertEquals($this->watchCat->id, $catWatch['id']);

        // 4. Audio -> Thiết bị âm thanh
        $catAudio = $service->detectCategory('AirPods Pro 3', 'AirPodsPro3.jpg', $categories);
        $this->assertEquals($this->audioCat->id, $catAudio['id']);

        // 5. Samsung
        $this->assertEquals('Samsung', $service->detectBrand('Samsung Galaxy S25 Ultra', 'SamsungGalaxyS25Ultra.jpg'));
    }

    public function test_admin_can_scan_directory_via_api(): void
    {
        $response = $this->actingAs($this->admin)->postJson('/admin/product-importer/scan');

        $response->assertStatus(200);
        $response->assertJson([
            'success' => true,
        ]);
        $response->assertJsonStructure([
            'success',
            'data' => [
                'summary' => [
                    'total_files_found',
                    'can_create_count',
                    'already_exists_count',
                    'invalid_images_count',
                ],
                'products',
            ],
        ]);
    }

    public function test_admin_can_import_products_into_database(): void
    {
        $payload = [
            'overwrite_existing' => false,
            'products' => [
                [
                    'filename' => 'DienThoaiIphone18Promax.jpg',
                    'name' => 'Điện Thoại iPhone 18 Pro Max',
                    'category_id' => $this->phoneCat->id,
                    'price' => 39990000,
                    'stock' => 15,
                    'description' => 'Flagship iPhone 18 Pro Max Titanium nhận diện tự động từ thư viện ảnh.',
                ],
                [
                    'filename' => 'MacbookAirM4.jpg',
                    'name' => 'MacBook Air M4',
                    'category_id' => $this->laptopCat->id,
                    'price' => 28990000,
                    'stock' => 8,
                    'description' => 'MacBook Air M4 mỏng nhẹ cao cấp nhận diện tự động.',
                ],
            ],
        ];

        $response = $this->actingAs($this->admin)->postJson('/admin/product-importer/import', $payload);

        $response->assertStatus(200);
        $response->assertJson([
            'success' => true,
            'data' => [
                'total' => 2,
                'created' => 2,
                'updated' => 0,
                'skipped' => 0,
                'errors' => 0,
            ],
        ]);

        // Kiểm tra cơ sở dữ liệu MySQL
        $this->assertDatabaseHas('products', [
            'name' => 'Điện Thoại iPhone 18 Pro Max',
            'category_id' => $this->phoneCat->id,
            'price' => 39990000,
            'stock' => 15,
        ]);

        $this->assertDatabaseHas('products', [
            'name' => 'MacBook Air M4',
            'category_id' => $this->laptopCat->id,
            'price' => 28990000,
            'stock' => 8,
        ]);

        // Kiểm tra hình ảnh được lưu hợp lệ
        $importedProduct = Product::where('name', 'Điện Thoại iPhone 18 Pro Max')->first();
        $this->assertNotNull($importedProduct);
        $this->assertStringContainsString('products/', $importedProduct->image);
        $this->assertStringContainsString('storage/products/', $importedProduct->image_url);

        // Kiểm tra sản phẩm xuất hiện trên trang chủ Store
        $storeResponse = $this->get('/products');
        $storeResponse->assertStatus(200);
        $storeResponse->assertSee('Điện Thoại iPhone 18 Pro Max');
        $storeResponse->assertSee('39.990.000');

        // Kiểm tra xem chi tiết sản phẩm
        $detailResponse = $this->get("/products/{$importedProduct->id}");
        $detailResponse->assertStatus(200);
        $detailResponse->assertSee('Điện Thoại iPhone 18 Pro Max');
        $detailResponse->assertSee($importedProduct->image_url);
    }

    public function test_duplicate_handling_logic(): void
    {
        // 1. Tạo sẵn sản phẩm
        Product::create([
            'name' => 'Điện Thoại iPhone 18 Pro Max',
            'category_id' => $this->phoneCat->id,
            'price' => 35000000,
            'stock' => 5,
            'image' => 'products/existing.jpg',
            'description' => 'Bản ghi cũ',
        ]);

        // 2. Nhập lại khi overwrite = false -> Bỏ qua
        $payloadSkip = [
            'overwrite_existing' => false,
            'products' => [
                [
                    'filename' => 'DienThoaiIphone18Promax.jpg',
                    'name' => 'Điện Thoại iPhone 18 Pro Max',
                    'category_id' => $this->phoneCat->id,
                    'price' => 42000000,
                    'stock' => 20,
                    'description' => 'Cố gắng ghi đè nhưng overwrite=false',
                ],
            ],
        ];

        $resSkip = $this->actingAs($this->admin)->postJson('/admin/product-importer/import', $payloadSkip);
        $resSkip->assertStatus(200);
        $resSkip->assertJson([
            'data' => [
                'created' => 0,
                'skipped' => 1,
            ],
        ]);

        // Giá vẫn là giá cũ (không bị mất dữ liệu cũ)
        $this->assertDatabaseHas('products', [
            'name' => 'Điện Thoại iPhone 18 Pro Max',
            'price' => 35000000,
            'stock' => 5,
        ]);

        // 3. Nhập lại khi overwrite = true -> Cập nhật
        $payloadUpdate = [
            'overwrite_existing' => true,
            'products' => [
                [
                    'filename' => 'DienThoaiIphone18Promax.jpg',
                    'name' => 'Điện Thoại iPhone 18 Pro Max',
                    'category_id' => $this->phoneCat->id,
                    'price' => 42000000,
                    'stock' => 20,
                    'description' => 'Cập nhật thành công',
                ],
            ],
        ];

        $resUpdate = $this->actingAs($this->admin)->postJson('/admin/product-importer/import', $payloadUpdate);
        $resUpdate->assertStatus(200);
        $resUpdate->assertJson([
            'data' => [
                'created' => 0,
                'updated' => 1,
            ],
        ]);

        // Giá đã cập nhật
        $this->assertDatabaseHas('products', [
            'name' => 'Điện Thoại iPhone 18 Pro Max',
            'price' => 42000000,
            'stock' => 20,
        ]);
    }

    public function test_preview_image_security_and_traversal_protection(): void
    {
        // 1. Ảnh hợp lệ
        $resValid = $this->actingAs($this->admin)->get('/admin/product-importer/preview-image/DienThoaiIphone16.jpg');
        $resValid->assertStatus(200);

        // 2. Tấn công Path Traversal bị chặn
        $resTraversal = $this->actingAs($this->admin)->get('/admin/product-importer/preview-image/..%2F..%2F.env');
        $this->assertTrue(in_array($resTraversal->status(), [404, 400]));
    }
}
