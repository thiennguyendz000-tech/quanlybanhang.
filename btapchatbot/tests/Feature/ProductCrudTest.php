<?php

namespace Tests\Feature;

use App\Models\Product;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ProductCrudTest extends TestCase
{
    use RefreshDatabase;

    public function test_home_page_redirects_to_products_index(): void
    {
        $response = $this->get('/');

        $response->assertRedirect(route('products.index'));
    }

    public function test_products_index_displays_empty_message_when_no_products(): void
    {
        $response = $this->get(route('products.index'));

        $response->assertStatus(200);
        $response->assertSee('Chưa có dữ liệu sản phẩm nào trong hệ thống.');
    }

    public function test_products_create_page_renders_form(): void
    {
        $response = $this->get(route('products.create'));

        $response->assertStatus(200);
        $response->assertSee('Thêm mới sản phẩm');
        $response->assertSee('Lưu dữ liệu');
    }

    public function test_can_store_new_product(): void
    {
        $payload = [
            'name' => 'Laptop Dell XPS 13',
            'price' => 25000000,
            'stock' => 15,
            'description' => 'Laptop cao cấp mỏng nhẹ',
        ];

        $response = $this->post(route('products.store'), $payload);

        $response->assertRedirect(route('products.index'));
        $this->assertDatabaseHas('products', [
            'name' => 'Laptop Dell XPS 13',
            'price' => 25000000,
            'stock' => 15,
        ]);
    }

    public function test_store_product_validates_required_fields(): void
    {
        $response = $this->post(route('products.store'), [
            'name' => '',
            'price' => 'invalid-price',
        ]);

        $response->assertSessionHasErrors(['name', 'price']);
    }

    public function test_products_index_displays_products_list(): void
    {
        $product = Product::factory()->create([
            'name' => 'Bàn phím cơ AKKO',
            'price' => 1200000,
            'stock' => 20,
        ]);

        $response = $this->get(route('products.index'));

        $response->assertStatus(200);
        $response->assertSee('Bàn phím cơ AKKO');
        $response->assertSee('1.200.000 VNĐ');
        $response->assertSee('20');
    }

    public function test_products_show_displays_product_details(): void
    {
        $product = Product::factory()->create([
            'name' => 'Chuột Logitech G102',
            'price' => 450000,
            'stock' => 50,
            'description' => 'Chuột gaming giá rẻ',
        ]);

        $response = $this->get(route('products.show', $product->id));

        $response->assertStatus(200);
        $response->assertSee('Chuột Logitech G102');
        $response->assertSee('450.000 VNĐ');
        $response->assertSee('Chuột gaming giá rẻ');
    }

    public function test_products_edit_displays_form_with_current_data(): void
    {
        $product = Product::factory()->create([
            'name' => 'Tai nghe Sony WH-1000XM5',
            'price' => 6990000,
            'stock' => 10,
        ]);

        $response = $this->get(route('products.edit', $product->id));

        $response->assertStatus(200);
        $response->assertSee('Tai nghe Sony WH-1000XM5');
        $response->assertSee('6990000');
    }

    public function test_can_update_product(): void
    {
        $product = Product::factory()->create([
            'name' => 'Màn hình Dell 24 inch',
            'price' => 3500000,
            'stock' => 5,
        ]);

        $updateData = [
            'name' => 'Màn hình Dell 27 inch 4K',
            'price' => 7500000,
            'stock' => 8,
            'description' => 'Màn hình đồ họa sắc nét',
        ];

        $response = $this->put(route('products.update', $product->id), $updateData);

        $response->assertRedirect(route('products.index'));
        $this->assertDatabaseHas('products', [
            'id' => $product->id,
            'name' => 'Màn hình Dell 27 inch 4K',
            'price' => 7500000,
            'stock' => 8,
        ]);
    }

    public function test_can_destroy_product(): void
    {
        $product = Product::factory()->create();

        $response = $this->delete(route('products.destroy', $product->id));

        $response->assertRedirect(route('products.index'));
        $this->assertDatabaseMissing('products', [
            'id' => $product->id,
        ]);
    }
}
