<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ProductDetailTest extends TestCase
{
    use RefreshDatabase;

    public function test_product_detail_page_displays_all_required_elements(): void
    {
        $category = Category::create([
            'name' => 'Laptop & Máy tính',
        ]);

        $product = Product::create([
            'name' => 'MacBook Pro M3 Max 16 inch',
            'category_id' => $category->id,
            'price' => 65000000,
            'stock' => 8,
            'image' => 'https://images.unsplash.com/photo-1517336714731-489689fd1ca8',
            'description' => 'Siêu phẩm máy trạm di động mạnh mẽ nhất từ Apple.',
        ]);

        $response = $this->get("/products/{$product->id}");

        $response->assertStatus(200);
        // Tên sản phẩm, Giá bán, Trạng thái kho
        $response->assertSee('MacBook Pro M3 Max 16 inch');
        $response->assertSee('65.000.000');
        $response->assertSee('Còn hàng');
        $response->assertSee('8 sản phẩm có sẵn');

        // Hình ảnh phóng to & Lightbox
        $response->assertSee('openImageLightbox');
        $response->assertSee('imageLightboxModal');
        $response->assertSee('Phóng to hình ảnh');

        // Bài viết mô tả chi tiết sản phẩm
        $response->assertSee('Bài viết mô tả chi tiết sản phẩm');
        $response->assertSee('Siêu phẩm máy trạm di động mạnh mẽ nhất từ Apple.');

        // Ô chọn số lượng mua (1, 2, 3...)
        $response->assertSee('quantityInput');
        $response->assertSee('Chọn số lượng mua');

        // Nút "Thêm vào giỏ hàng" và nút "Mua ngay"
        $response->assertSee('Thêm vào giỏ hàng');
        $response->assertSee('Mua ngay');
        $response->assertSee('handleAddToCartSubmit');
        $response->assertSee('handleBuyNowSubmit');
    }

    public function test_product_detail_shows_out_of_stock_state_correctly(): void
    {
        $product = Product::create([
            'name' => 'Bàn phím cơ giới hạn',
            'price' => 3500000,
            'stock' => 0,
            'description' => 'Phiên bản giới hạn đã hết hàng',
        ]);

        $response = $this->get("/products/{$product->id}");

        $response->assertStatus(200);
        $response->assertSee('Hết hàng');
        $response->assertSee('Sản phẩm hết hàng');
        $response->assertSee('Sản phẩm hiện đang tạm hết hàng!');
        $response->assertDontSee('id="btnBuyNow"', false);
    }

    public function test_can_add_product_to_cart_from_detail_page(): void
    {
        $product = Product::create([
            'name' => 'Tai nghe Sony WH-1000XM5',
            'price' => 7990000,
            'stock' => 15,
        ]);

        $response = $this->post("/cart/add/{$product->id}", [
            'quantity' => 2,
        ]);

        $response->assertSessionHas('success');
        $cart = session('cart');
        $this->assertNotNull($cart);
        $this->assertArrayHasKey($product->id, $cart);
        $this->assertEquals(2, $cart[$product->id]['quantity']);
        $this->assertEquals(7990000, $cart[$product->id]['price']);
    }

    public function test_can_add_to_cart_via_json_request(): void
    {
        $product = Product::create([
            'name' => 'Chuột Logitech MX Master 3S',
            'price' => 2200000,
            'stock' => 10,
        ]);

        $response = $this->postJson("/cart/add/{$product->id}", [
            'quantity' => 3,
        ]);

        $response->assertStatus(200)
            ->assertJson([
                'success' => true,
                'total_quantity' => 3,
            ]);

        $this->assertEquals(3, session('cart')[$product->id]['quantity']);
    }

    public function test_buy_now_adds_to_cart_and_redirects_straight_to_checkout(): void
    {
        $product = Product::create([
            'name' => 'iPad Air M2 128GB',
            'price' => 16500000,
            'stock' => 5,
        ]);

        $response = $this->post("/cart/add/{$product->id}", [
            'quantity' => 1,
            'buy_now' => '1',
        ]);

        // Phải chuyển thẳng hướng tới trang Checkout / Giỏ hàng
        $response->assertRedirect(route('cart.index'));
        $this->assertEquals(1, session('cart')[$product->id]['quantity']);
    }

    public function test_cannot_add_more_than_available_stock(): void
    {
        $product = Product::create([
            'name' => 'Màn hình Dell Ultrasharp',
            'price' => 12000000,
            'stock' => 2,
        ]);

        $response = $this->postJson("/cart/add/{$product->id}", [
            'quantity' => 5,
        ]);

        $response->assertStatus(422)
            ->assertJson([
                'success' => false,
            ]);
    }

    public function test_product_detail_displays_three_gallery_images_and_product_specific_variants(): void
    {
        $catLaptop = Category::create(['name' => 'Laptop & Máy tính']);
        $laptop = Product::create([
            'name' => 'Laptop ASUS Gaming V16',
            'category_id' => $catLaptop->id,
            'price' => 22990000,
            'stock' => 7,
            'image' => 'https://images.unsplash.com/photo-1517336714731-489689fd1ca8',
            'gallery' => [
                'https://images.unsplash.com/photo-1517336714731-489689fd1ca8',
                'https://images.unsplash.com/photo-1496181133206-80ce9b88a853',
                'https://images.unsplash.com/photo-1525547719571-a2d4ac8945e2',
            ],
        ]);

        $resLaptop = $this->get("/products/{$laptop->id}");
        $resLaptop->assertStatus(200);
        $resLaptop->assertSee('selectProductImage', false);
        $resLaptop->assertSee('https://images.unsplash.com/photo-1496181133206-80ce9b88a853', false);
        $resLaptop->assertSee('https://images.unsplash.com/photo-1525547719571-a2d4ac8945e2', false);
        $resLaptop->assertSee('Chọn cấu hình RAM / SSD');
        $resLaptop->assertSee('Đen Gaming');
        $resLaptop->assertSee('ASUS');
        $resLaptop->assertDontSee('Titan Sa Mạc');

        $keyboard = Product::create([
            'name' => 'Bàn phím cơ Bluetooth Keychron K8 Pro',
            'price' => 2390000,
            'stock' => 12,
        ]);
        $resKeyboard = $this->get("/products/{$keyboard->id}");
        $resKeyboard->assertStatus(200);
        $resKeyboard->assertSee('Chọn loại Switch');
        $resKeyboard->assertSee('Keychron');
        $resKeyboard->assertDontSee('Titan Sa Mạc');
        $this->assertCount(3, $keyboard->gallery_urls);

        $casper = Product::create([
            'name' => 'Máy lạnh Casper 1.5HP 2026',
            'price' => 7500000,
            'stock' => 4,
        ]);
        $this->assertEquals('Casper', $casper->display_profile['brand']);
    }
}
