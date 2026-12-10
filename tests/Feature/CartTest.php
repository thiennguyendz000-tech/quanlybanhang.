<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CartTest extends TestCase
{
    use RefreshDatabase;

    private function createProduct(array $attributes = []): Product
    {
        $category = Category::firstOrCreate(['name' => 'Điện thoại']);

        return Product::create(array_merge([
            'category_id' => $category->id,
            'name' => 'Samsung Galaxy S24 Ultra 5G',
            'price' => 26990000,
            'stock' => 20,
            'description' => 'Test product description',
        ], $attributes));
    }

    public function test_cart_page_displays_editable_quantity_input_with_plus_minus_buttons(): void
    {
        $product = $this->createProduct(['stock' => 15]);

        $this->withSession([
            'cart' => [
                $product->id => [
                    'id' => $product->id,
                    'name' => $product->name,
                    'price' => (float) $product->price,
                    'image' => null,
                    'quantity' => 5,
                    'stock' => $product->stock,
                ],
            ],
        ]);

        $response = $this->get(route('cart.index'));

        $response->assertStatus(200);
        $response->assertSee('name="quantity"', false);
        $response->assertSee('value="5"', false);
        $response->assertSee('handleCartQuantityInput', false);
        $response->assertSee('changeCartQuantity', false);
        $response->assertSee('title="Giảm 1"', false);
        $response->assertSee('title="Tăng 1"', false);
    }

    public function test_user_can_directly_update_large_quantity(): void
    {
        $product = $this->createProduct(['stock' => 500]);

        $this->withSession([
            'cart' => [
                $product->id => [
                    'id' => $product->id,
                    'name' => $product->name,
                    'price' => (float) $product->price,
                    'image' => null,
                    'quantity' => 2,
                    'stock' => 500,
                ],
            ],
        ]);

        // Trực tiếp nhập số lượng lớn (150 sản phẩm)
        $response = $this->patch(route('cart.update', $product->id), [
            'quantity' => 150,
        ]);

        $response->assertRedirect(route('cart.index'));
        $response->assertSessionHas('success', 'Đã cập nhật số lượng thành công!');

        $cart = session('cart');
        $this->assertEquals(150, $cart[$product->id]['quantity']);
    }

    public function test_setting_quantity_to_zero_removes_item(): void
    {
        $product = $this->createProduct(['stock' => 10]);

        $this->withSession([
            'cart' => [
                $product->id => [
                    'id' => $product->id,
                    'name' => $product->name,
                    'price' => (float) $product->price,
                    'image' => null,
                    'quantity' => 3,
                    'stock' => 10,
                ],
            ],
        ]);

        $response = $this->patch(route('cart.update', $product->id), [
            'quantity' => 0,
        ]);

        $response->assertRedirect(route('cart.index'));
        $response->assertSessionHas('success');

        $cart = session('cart');
        $this->assertArrayNotHasKey($product->id, $cart);
    }

    public function test_increase_and_decrease_actions_still_work(): void
    {
        $product = $this->createProduct(['stock' => 10]);

        $this->withSession([
            'cart' => [
                $product->id => [
                    'id' => $product->id,
                    'name' => $product->name,
                    'price' => (float) $product->price,
                    'image' => null,
                    'quantity' => 4,
                    'stock' => 10,
                ],
            ],
        ]);

        $this->patch(route('cart.update', $product->id), ['action' => 'increase']);
        $this->assertEquals(5, session('cart')[$product->id]['quantity']);

        $this->patch(route('cart.update', $product->id), ['action' => 'decrease']);
        $this->assertEquals(4, session('cart')[$product->id]['quantity']);
    }

    public function test_update_quantity_via_json_request(): void
    {
        $product = $this->createProduct(['stock' => 500]);

        $this->withSession([
            'cart' => [
                $product->id => [
                    'id' => $product->id,
                    'name' => $product->name,
                    'price' => (float) $product->price,
                    'image' => null,
                    'quantity' => 2,
                    'stock' => 500,
                ],
            ],
        ]);

        $response = $this->patchJson(route('cart.update', $product->id), [
            'quantity' => 200,
        ]);

        $response->assertOk()
            ->assertJson([
                'success' => true,
                'total_quantity' => 200,
            ]);

        $this->assertEquals(200, session('cart')[$product->id]['quantity']);
    }
}
