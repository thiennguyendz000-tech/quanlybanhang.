<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ProductFilterTest extends TestCase
{
    use RefreshDatabase;

    public function test_products_index_displays_grid_card_components(): void
    {
        $category = Category::create([
            'name' => 'Điện thoại & Tablet',
        ]);

        $product = Product::create([
            'name' => 'iPhone 16 Pro Max 256GB',
            'category_id' => $category->id,
            'price' => 34990000,
            'stock' => 10,
            'image' => 'https://images.unsplash.com/photo-1592750475338-74b7b21085ab',
            'description' => 'Điện thoại cao cấp mới nhất từ Apple',
        ]);

        $response = $this->get('/products');

        $response->assertStatus(200);
        $response->assertSee('iPhone 16 Pro Max 256GB');
        $response->assertSee('Điện thoại & Tablet');
        $response->assertSee('34.990.000');
        $response->assertSee('Thêm vào giỏ');
        $response->assertSee('Chi tiết');
        $response->assertSee('products-grid-view');
        $response->assertSee('filterByCategory');
        $response->assertSee('filterByPriceRange');
        $response->assertSee("applyQuickFilter({ categoryId: '{$category->id}' }", false);
    }

    public function test_can_filter_products_by_category(): void
    {
        $catPhones = Category::create(['name' => 'Điện thoại']);
        $catLaptops = Category::create(['name' => 'Laptop']);

        $phone = Product::create([
            'name' => 'Samsung Galaxy S24 Ultra',
            'category_id' => $catPhones->id,
            'price' => 28000000,
            'stock' => 5,
        ]);

        $laptop = Product::create([
            'name' => 'MacBook Air M3',
            'category_id' => $catLaptops->id,
            'price' => 26000000,
            'stock' => 8,
        ]);

        $response = $this->get("/products?category_id={$catPhones->id}");

        $response->assertStatus(200);
        $response->assertSee('Samsung Galaxy S24 Ultra');
        $response->assertDontSee('MacBook Air M3');
    }

    public function test_can_filter_products_by_predefined_price_range(): void
    {
        $cheap = Product::create([
            'name' => 'Tai nghe không dây giá rẻ',
            'price' => 500000,
            'stock' => 20,
        ]);

        $mid = Product::create([
            'name' => 'iPad Gen 10 64GB',
            'price' => 11500000,
            'stock' => 15,
        ]);

        $expensive = Product::create([
            'name' => 'MacBook Pro M3 Max 16 inch',
            'price' => 65000000,
            'stock' => 3,
        ]);

        // 1. Dưới 10 triệu
        $resUnder10m = $this->get('/products?price_range=under_10m');
        $resUnder10m->assertStatus(200);
        $resUnder10m->assertSee('Tai nghe không dây giá rẻ');
        $resUnder10m->assertDontSee('iPad Gen 10 64GB');
        $resUnder10m->assertDontSee('MacBook Pro M3 Max 16 inch');

        // 2. 10 - 20 triệu
        $res10to20m = $this->get('/products?price_range=10m_to_20m');
        $res10to20m->assertStatus(200);
        $res10to20m->assertSee('iPad Gen 10 64GB');
        $res10to20m->assertDontSee('Tai nghe không dây giá rẻ');
        $res10to20m->assertDontSee('MacBook Pro M3 Max 16 inch');

        // 3. Trên 20 triệu
        $resOver20m = $this->get('/products?price_range=over_20m');
        $resOver20m->assertStatus(200);
        $resOver20m->assertSee('MacBook Pro M3 Max 16 inch');
        $resOver20m->assertDontSee('Tai nghe không dây giá rẻ');
        $resOver20m->assertDontSee('iPad Gen 10 64GB');
    }

    public function test_can_sort_products_by_price_ascending(): void
    {
        $cheap = Product::create(['name' => 'Chuột Logitech', 'price' => 300000, 'stock' => 10]);
        $mid = Product::create(['name' => 'Bàn phím cơ', 'price' => 1500000, 'stock' => 10]);
        $expensive = Product::create(['name' => 'Màn hình Dell UltraSharp', 'price' => 9000000, 'stock' => 10]);

        $response = $this->get('/products?sort=price_asc');
        $response->assertStatus(200);

        $products = $response->viewData('products');
        $this->assertEquals('Chuột Logitech', $products->first()->name);
        $this->assertEquals('Màn hình Dell UltraSharp', $products->last()->name);
    }

    public function test_can_sort_products_by_price_descending(): void
    {
        $cheap = Product::create(['name' => 'Chuột Logitech', 'price' => 300000, 'stock' => 10]);
        $mid = Product::create(['name' => 'Bàn phím cơ', 'price' => 1500000, 'stock' => 10]);
        $expensive = Product::create(['name' => 'Màn hình Dell UltraSharp', 'price' => 9000000, 'stock' => 10]);

        $response = $this->get('/products?sort=price_desc');
        $response->assertStatus(200);

        $products = $response->viewData('products');
        $this->assertEquals('Màn hình Dell UltraSharp', $products->first()->name);
        $this->assertEquals('Chuột Logitech', $products->last()->name);
    }

    public function test_can_search_products_by_name(): void
    {
        $product1 = Product::create(['name' => 'iPhone 15 Pro', 'price' => 25000000, 'stock' => 5]);
        $product2 = Product::create(['name' => 'Sony WH-1000XM5', 'price' => 8000000, 'stock' => 8]);

        $response = $this->get('/products?search=iPhone');
        $response->assertStatus(200);
        $response->assertSee('iPhone 15 Pro');
        $response->assertDontSee('Sony WH-1000XM5');
    }

    public function test_api_products_supports_filter_and_sort(): void
    {
        $cat = Category::create(['name' => 'Âm thanh']);
        $product1 = Product::create(['name' => 'Loa Marshall Stanmore III', 'category_id' => $cat->id, 'price' => 9500000, 'stock' => 4]);
        $product2 = Product::create(['name' => 'Tai nghe Sony WH-1000XM5', 'category_id' => $cat->id, 'price' => 8000000, 'stock' => 6]);
        $product3 = Product::create(['name' => 'Màn hình Asus', 'price' => 4000000, 'stock' => 2]);

        $response = $this->getJson("/api/products?category_id={$cat->id}&sort=price_asc");

        $response->assertStatus(200)
            ->assertJson([
                'success' => true,
            ]);

        $data = $response->json('data');
        $this->assertCount(2, $data);
        $this->assertEquals('Tai nghe Sony WH-1000XM5', $data[0]['name']);
        $this->assertEquals('Loa Marshall Stanmore III', $data[1]['name']);
    }
}
