<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class UserCategoryAndOrderTest extends TestCase
{
    use RefreshDatabase;

    private User $user;

    private User $otherUser;

    protected function setUp(): void
    {
        parent::setUp();

        $this->user = User::factory()->create([
            'role' => 'user',
            'email' => 'myuser@example.com',
        ]);

        $this->otherUser = User::factory()->create([
            'role' => 'user',
            'email' => 'otheruser@example.com',
        ]);
    }

    public function test_user_and_guest_can_access_categories_page(): void
    {
        $category = Category::create([
            'name' => 'Điện thoại thông minh',
            'slug' => 'dien-thoai-thong-minh',
            'description' => 'Các dòng điện thoại Apple cao cấp',
        ]);

        Product::create([
            'name' => 'iPhone 15 Pro',
            'category_id' => $category->id,
            'price' => 28000000,
            'stock' => 10,
        ]);

        // Guest access
        $guestRes = $this->get(route('user.categories'));
        $guestRes->assertStatus(200);
        $guestRes->assertSee('Điện thoại thông minh');

        // Authenticated user access
        $userRes = $this->actingAs($this->user)->get(route('user.categories'));
        $userRes->assertStatus(200);
        $userRes->assertSee('Điện thoại thông minh');
        $userRes->assertSee('1 sản phẩm');
    }

    public function test_guest_is_redirected_to_login_when_accessing_my_orders(): void
    {
        $response = $this->get(route('user.orders'));
        $response->assertRedirect(route('login'));
    }

    public function test_user_can_view_their_orders_only(): void
    {
        $myOrder = Order::create([
            'order_code' => 'DHMYUSER01',
            'user_id' => $this->user->id,
            'customer_name' => 'My User',
            'customer_phone' => '0912345678',
            'customer_email' => $this->user->email,
            'shipping_address' => '123 My Street',
            'total_amount' => 15000000,
            'payment_method' => 'cod',
            'status' => 'pending',
        ]);

        $otherOrder = Order::create([
            'order_code' => 'DHOTHER01',
            'user_id' => $this->otherUser->id,
            'customer_name' => 'Other User',
            'customer_phone' => '0987654321',
            'customer_email' => $this->otherUser->email,
            'shipping_address' => '456 Other Street',
            'total_amount' => 20000000,
            'payment_method' => 'banking',
            'status' => 'completed',
        ]);

        $response = $this->actingAs($this->user)->get(route('user.orders'));
        $response->assertStatus(200);
        $response->assertSee('DHMYUSER01');
        $response->assertDontSee('DHOTHER01');
    }

    public function test_user_can_view_own_order_detail_and_cannot_view_others(): void
    {
        $myOrder = Order::create([
            'order_code' => 'DHMYUSER02',
            'user_id' => $this->user->id,
            'customer_name' => 'My User',
            'customer_phone' => '0912345678',
            'customer_email' => $this->user->email,
            'shipping_address' => '123 My Street',
            'total_amount' => 15000000,
            'payment_method' => 'cod',
            'status' => 'pending',
        ]);

        $otherOrder = Order::create([
            'order_code' => 'DHOTHER02',
            'user_id' => $this->otherUser->id,
            'customer_name' => 'Other User',
            'customer_phone' => '0987654321',
            'customer_email' => $this->otherUser->email,
            'shipping_address' => '456 Other Street',
            'total_amount' => 20000000,
            'payment_method' => 'banking',
            'status' => 'completed',
        ]);

        // Own order access
        $ownRes = $this->actingAs($this->user)->get(route('user.orders.show', $myOrder->id));
        $ownRes->assertStatus(200);
        $ownRes->assertSee('DHMYUSER02');

        // Other's order access is forbidden (403)
        $otherRes = $this->actingAs($this->user)->get(route('user.orders.show', $otherOrder->id));
        $otherRes->assertStatus(403);
    }

    public function test_navigation_displays_category_and_orders_for_user(): void
    {
        $response = $this->actingAs($this->user)->get(route('products.index'));
        $response->assertStatus(200);
        $response->assertSee(route('user.categories'));
        $response->assertSee(route('user.orders'));
    }
}
