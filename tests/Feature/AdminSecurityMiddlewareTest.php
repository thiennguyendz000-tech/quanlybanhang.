<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminSecurityMiddlewareTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;

    private User $customer;

    private array $adminRoutes = [
        '/admin/products',
        '/admin/categories',
        '/admin/orders',
        '/admin/customers',
        '/admin/statistics',
    ];

    protected function setUp(): void
    {
        parent::setUp();

        $this->admin = User::factory()->create([
            'role' => 'admin',
        ]);

        $this->customer = User::factory()->create([
            'role' => 'customer',
        ]);
    }

    public function test_guests_are_redirected_to_login(): void
    {
        foreach ($this->adminRoutes as $url) {
            $response = $this->get($url);
            $response->assertRedirect('/login');
        }
    }

    public function test_customers_are_redirected_to_customer_home_with_error(): void
    {
        foreach ($this->adminRoutes as $url) {
            $response = $this->actingAs($this->customer)->get($url);
            $response->assertRedirect('/products');
            $response->assertSessionHas('error');
        }
    }

    public function test_users_with_user_role_are_redirected_to_customer_home(): void
    {
        $regularUser = User::factory()->create(['role' => 'user']);

        foreach ($this->adminRoutes as $url) {
            $response = $this->actingAs($regularUser)->get($url);
            $response->assertRedirect('/products');
            $response->assertSessionHas('error');
        }
    }

    public function test_admin_can_access_all_admin_routes(): void
    {
        foreach ($this->adminRoutes as $url) {
            $response = $this->actingAs($this->admin)->get($url);
            $response->assertStatus(200);
        }
    }
}
