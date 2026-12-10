<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class ProductApiTest extends TestCase
{
    use RefreshDatabase;

    public function test_can_create_product_via_post_api_with_json_data(): void
    {
        $category = Category::create([
            'name' => 'Thiết bị điện tử',
            'description' => 'Mô tả danh mục',
        ]);

        $payload = [
            'name' => 'MacBook Pro M3 Max',
            'category_id' => $category->id,
            'price' => 45000000,
            'stock' => 15,
            'image_url' => 'https://example.com/macbook.jpg',
            'description' => 'Siêu phẩm laptop đồ họa',
        ];

        $response = $this->postJson('/api/products', $payload);

        $response->assertStatus(201)
            ->assertJson([
                'success' => true,
                'message' => 'Thêm sản phẩm mới thành công!',
                'data' => [
                    'name' => 'MacBook Pro M3 Max',
                    'price' => 45000000,
                    'stock' => 15,
                ],
            ]);

        $this->assertDatabaseHas('products', [
            'name' => 'MacBook Pro M3 Max',
            'category_id' => $category->id,
            'price' => 45000000,
            'stock' => 15,
            'image' => 'https://example.com/macbook.jpg',
            'description' => 'Siêu phẩm laptop đồ họa',
        ]);
    }

    public function test_can_create_product_via_post_api_with_file_upload(): void
    {
        Storage::fake('public');

        $category = Category::create([
            'name' => 'Thời trang nam',
            'description' => 'Quần áo phụ kiện',
        ]);

        $file = UploadedFile::fake()->image('ao-thun.jpg', 600, 600);

        $payload = [
            'name' => 'Áo Polo Nam Classic',
            'category_id' => $category->id,
            'price' => 250000,
            'stock' => 50,
            'image' => $file,
            'description' => 'Chất liệu cotton thoáng mát',
        ];

        $response = $this->post('/api/products', $payload, [
            'Accept' => 'application/json',
        ]);

        $response->assertStatus(201)
            ->assertJson([
                'success' => true,
            ]);

        $product = Product::where('name', 'Áo Polo Nam Classic')->first();
        $this->assertNotNull($product);
        $this->assertNotNull($product->image);
        Storage::disk('public')->assertExists($product->image);
    }

    public function test_post_api_products_validates_required_fields(): void
    {
        $response = $this->postJson('/api/products', [
            'stock' => 10,
        ]);

        $response->assertStatus(422)
            ->assertJsonValidationErrors(['name', 'price']);
    }

    public function test_get_api_products_returns_product_list(): void
    {
        $category = Category::create([
            'name' => 'Gia dụng',
        ]);

        Product::create([
            'name' => 'Nồi chiên không dầu',
            'category_id' => $category->id,
            'price' => 1200000,
            'stock' => 20,
        ]);

        $response = $this->getJson('/api/products');

        $response->assertStatus(200)
            ->assertJson([
                'success' => true,
            ])
            ->assertJsonFragment([
                'name' => 'Nồi chiên không dầu',
            ]);
    }

    public function test_get_api_categories_returns_category_list(): void
    {
        Category::create([
            'name' => 'Mỹ phẩm & Làm đẹp',
        ]);

        $response = $this->getJson('/api/categories');

        $response->assertStatus(200)
            ->assertJson([
                'success' => true,
            ])
            ->assertJsonFragment([
                'name' => 'Mỹ phẩm & Làm đẹp',
            ]);
    }

    public function test_can_update_product_via_put_api_with_json_data(): void
    {
        $category = Category::create([
            'name' => 'Điện tử',
        ]);

        $product = Product::create([
            'name' => 'iPhone 15 Pro',
            'category_id' => $category->id,
            'price' => 25000000,
            'stock' => 10,
            'description' => 'Mô tả ban đầu',
        ]);

        $payload = [
            'name' => 'iPhone 15 Pro Max 256GB',
            'category_id' => $category->id,
            'price' => 29000000,
            'stock' => 25,
            'description' => 'Mô tả đã được cập nhật',
            'image_url' => 'https://example.com/iphone-updated.jpg',
        ];

        $response = $this->putJson("/api/products/{$product->id}", $payload);

        $response->assertStatus(200)
            ->assertJson([
                'success' => true,
                'message' => 'Cập nhật sản phẩm thành công!',
                'data' => [
                    'id' => $product->id,
                    'name' => 'iPhone 15 Pro Max 256GB',
                    'price' => 29000000,
                    'stock' => 25,
                ],
            ]);

        $this->assertDatabaseHas('products', [
            'id' => $product->id,
            'name' => 'iPhone 15 Pro Max 256GB',
            'price' => 29000000,
            'stock' => 25,
            'image' => 'https://example.com/iphone-updated.jpg',
        ]);
    }

    public function test_can_update_product_via_patch_api_with_json_data(): void
    {
        $product = Product::create([
            'name' => 'Tai nghe AirPods 3',
            'price' => 4500000,
            'stock' => 12,
        ]);

        $payload = [
            'name' => 'Tai nghe AirPods Pro 2',
            'price' => 5900000,
            'stock' => 8,
        ];

        $response = $this->patchJson("/api/products/{$product->id}", $payload);

        $response->assertStatus(200)
            ->assertJson([
                'success' => true,
                'data' => [
                    'id' => $product->id,
                    'name' => 'Tai nghe AirPods Pro 2',
                    'price' => 5900000,
                ],
            ]);

        $this->assertDatabaseHas('products', [
            'id' => $product->id,
            'name' => 'Tai nghe AirPods Pro 2',
            'price' => 5900000,
        ]);
    }

    public function test_can_update_product_via_put_api_with_file_upload(): void
    {
        Storage::fake('public');

        $product = Product::create([
            'name' => 'Bàn phím cơ DareU',
            'price' => 650000,
            'stock' => 30,
        ]);

        $newFile = UploadedFile::fake()->image('keyboard-new.png', 500, 500);

        $payload = [
            '_method' => 'PUT',
            'name' => 'Bàn phím cơ DareU EK87 Pro',
            'price' => 750000,
            'stock' => 20,
            'image' => $newFile,
        ];

        $response = $this->post("/api/products/{$product->id}", $payload, [
            'Accept' => 'application/json',
        ]);

        $response->assertStatus(200)
            ->assertJson([
                'success' => true,
            ]);

        $product->refresh();
        $this->assertEquals('Bàn phím cơ DareU EK87 Pro', $product->name);
        $this->assertNotNull($product->image);
        Storage::disk('public')->assertExists($product->image);
    }

    public function test_update_product_validates_required_fields(): void
    {
        $product = Product::create([
            'name' => 'Sản phẩm mẫu',
            'price' => 100000,
        ]);

        $response = $this->putJson("/api/products/{$product->id}", [
            'name' => '',
            'price' => 'not-a-number',
        ]);

        $response->assertStatus(422)
            ->assertJsonValidationErrors(['name', 'price']);
    }

    public function test_can_delete_product_via_delete_api(): void
    {
        $product = Product::create([
            'name' => 'Sản phẩm sẽ xóa',
            'price' => 200000,
            'stock' => 5,
        ]);

        $response = $this->deleteJson("/api/products/{$product->id}");

        $response->assertStatus(200)
            ->assertJson([
                'success' => true,
                'message' => 'Đã xóa sản phẩm thành công!',
            ]);

        $this->assertDatabaseMissing('products', [
            'id' => $product->id,
        ]);
    }

    public function test_delete_product_removes_stored_image(): void
    {
        Storage::fake('public');

        $imagePath = 'products/sample_delete_image.jpg';
        Storage::disk('public')->put($imagePath, 'fake_image_content');

        $product = Product::create([
            'name' => 'Sản phẩm có ảnh',
            'price' => 300000,
            'image' => $imagePath,
        ]);

        $response = $this->deleteJson("/api/products/{$product->id}");

        $response->assertStatus(200);
        $this->assertDatabaseMissing('products', [
            'id' => $product->id,
        ]);
        Storage::disk('public')->assertMissing($imagePath);
    }
}
