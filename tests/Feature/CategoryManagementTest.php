<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CategoryManagementTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;

    private User $user;

    protected function setUp(): void
    {
        parent::setUp();

        $this->admin = User::factory()->create([
            'role' => 'admin',
        ]);

        $this->user = User::factory()->create([
            'role' => 'user',
        ]);
    }

    public function test_non_admin_cannot_access_categories(): void
    {
        $response = $this->actingAs($this->user)->get('/admin/categories');
        $response->assertRedirect('/products');

        $responseLegacy = $this->actingAs($this->user)->get('/categories');
        $responseLegacy->assertRedirect('/products');
    }

    public function test_unauthenticated_user_is_redirected_to_login(): void
    {
        $response = $this->get('/admin/categories');
        $response->assertRedirect('/login');
    }

    public function test_admin_can_view_category_list(): void
    {
        Category::create([
            'name' => 'Điện thoại',
            'slug' => 'dien-thoai',
            'description' => 'Các dòng điện thoại thông minh',
        ]);

        $response = $this->actingAs($this->admin)->get('/admin/categories');
        $response->assertStatus(200);
        $response->assertSee('Điện thoại');
        $response->assertSee('Các dòng điện thoại thông minh');

        $responseLegacy = $this->actingAs($this->admin)->get('/categories');
        $responseLegacy->assertStatus(200);
        $responseLegacy->assertSee('Điện thoại');
    }

    public function test_admin_can_create_category(): void
    {
        $response = $this->actingAs($this->admin)->post('/admin/categories', [
            'name' => 'Laptop',
            'description' => 'Máy tính xách tay cấu hình cao',
        ]);

        $response->assertRedirect('/admin/categories');
        $this->assertDatabaseHas('categories', [
            'name' => 'Laptop',
            'slug' => 'laptop',
            'description' => 'Máy tính xách tay cấu hình cao',
        ]);
    }

    public function test_admin_can_update_category(): void
    {
        $category = Category::create([
            'name' => 'Phụ kiện',
            'slug' => 'phu-kien',
            'description' => 'Mô tả cũ',
        ]);

        $response = $this->actingAs($this->admin)->put("/admin/categories/{$category->id}", [
            'name' => 'Phụ kiện cao cấp',
            'description' => 'Mô tả mới được cập nhật',
        ]);

        $response->assertRedirect('/admin/categories');
        $this->assertDatabaseHas('categories', [
            'id' => $category->id,
            'name' => 'Phụ kiện cao cấp',
            'slug' => 'phu-kien-cao-cap',
            'description' => 'Mô tả mới được cập nhật',
        ]);
    }

    public function test_admin_can_delete_category(): void
    {
        $category = Category::create([
            'name' => 'Đồng hồ',
            'slug' => 'dong-ho',
            'description' => 'Đồng hồ thông minh',
        ]);

        $response = $this->actingAs($this->admin)->delete("/admin/categories/{$category->id}");

        $response->assertRedirect('/admin/categories');
        $this->assertDatabaseMissing('categories', [
            'id' => $category->id,
        ]);
    }

    public function test_admin_views_categories_with_create_modal_and_fields(): void
    {
        $response = $this->actingAs($this->admin)->get('/admin/categories');

        $response->assertStatus(200);
        $response->assertSee('+ Thêm danh mục mới');
        $response->assertSee('addCategoryModal');
        $response->assertSee('modal_cat_name');
        $response->assertSee('modal_cat_slug');
        $response->assertSee('modal_cat_description');
        $response->assertSee('Lưu danh mục');
        $response->assertSee('/api/categories');
    }

    public function test_can_create_category_via_api_post_categories(): void
    {
        $response = $this->postJson('/api/categories', [
            'name' => 'Đồng hồ thông minh',
            'slug' => 'dong-ho-thong-minh',
            'description' => 'Các loại đồng hồ thông minh thế hệ mới',
        ]);

        $response->assertStatus(201);
        $response->assertJson([
            'success' => true,
            'message' => 'Thêm danh mục mới thành công!',
            'data' => [
                'name' => 'Đồng hồ thông minh',
                'slug' => 'dong-ho-thong-minh',
                'description' => 'Các loại đồng hồ thông minh thế hệ mới',
            ],
        ]);

        $this->assertDatabaseHas('categories', [
            'name' => 'Đồng hồ thông minh',
            'slug' => 'dong-ho-thong-minh',
            'description' => 'Các loại đồng hồ thông minh thế hệ mới',
        ]);
    }

    public function test_api_post_categories_auto_generates_slug_if_not_provided(): void
    {
        $response = $this->postJson('/api/categories', [
            'name' => 'Tai nghe Bluetooth',
            'description' => 'Thiết bị âm thanh không dây',
        ]);

        $response->assertStatus(201);
        $response->assertJson([
            'success' => true,
            'data' => [
                'name' => 'Tai nghe Bluetooth',
                'slug' => 'tai-nghe-bluetooth',
            ],
        ]);

        $this->assertDatabaseHas('categories', [
            'name' => 'Tai nghe Bluetooth',
            'slug' => 'tai-nghe-bluetooth',
        ]);
    }

    public function test_api_post_categories_validates_required_fields_and_uniqueness(): void
    {
        // Name is required
        $response = $this->postJson('/api/categories', []);
        $response->assertStatus(422);
        $response->assertJsonValidationErrors(['name']);

        // Unique name
        Category::create([
            'name' => 'Tivi & Màn hình',
            'slug' => 'tivi-man-hinh',
        ]);

        $responseDuplicate = $this->postJson('/api/categories', [
            'name' => 'Tivi & Màn hình',
        ]);
        $responseDuplicate->assertStatus(422);
        $responseDuplicate->assertJsonValidationErrors(['name']);
    }

    public function test_admin_views_categories_with_edit_modal_and_fields(): void
    {
        $category = Category::create([
            'name' => 'Gia dụng thông minh',
            'slug' => 'gia-dung-thong-minh',
            'description' => 'Đồ dùng gia đình',
        ]);

        $response = $this->actingAs($this->admin)->get('/admin/categories');

        $response->assertStatus(200);
        $response->assertSee('Sửa');
        $response->assertSee('editCategoryModal');
        $response->assertSee('edit_modal_cat_name');
        $response->assertSee('edit_modal_cat_slug');
        $response->assertSee('edit_modal_cat_description');
        $response->assertSee('/api/categories/:id');
    }

    public function test_can_update_category_via_api_put_categories_id(): void
    {
        $category = Category::create([
            'name' => 'Đồng hồ',
            'slug' => 'dong-ho',
            'description' => 'Đồng hồ cơ và điện tử',
        ]);

        $response = $this->putJson("/api/categories/{$category->id}", [
            'name' => 'Đồng hồ đeo tay cao cấp',
            'slug' => 'dong-ho-deo-tay-cao-cap',
            'description' => 'Mô tả mới được cập nhật qua API',
        ]);

        $response->assertStatus(200);
        $response->assertJson([
            'success' => true,
            'message' => 'Đã cập nhật danh mục thành công!',
            'data' => [
                'id' => $category->id,
                'name' => 'Đồng hồ đeo tay cao cấp',
                'slug' => 'dong-ho-deo-tay-cao-cap',
                'description' => 'Mô tả mới được cập nhật qua API',
            ],
        ]);

        $this->assertDatabaseHas('categories', [
            'id' => $category->id,
            'name' => 'Đồng hồ đeo tay cao cấp',
            'slug' => 'dong-ho-deo-tay-cao-cap',
            'description' => 'Mô tả mới được cập nhật qua API',
        ]);
    }

    public function test_api_put_categories_updates_slug_and_validates_uniqueness(): void
    {
        $cat1 = Category::create([
            'name' => 'Máy giặt',
            'slug' => 'may-giat',
        ]);

        $cat2 = Category::create([
            'name' => 'Tủ lạnh',
            'slug' => 'tu-lanh',
        ]);

        // Trùng với cat2
        $responseDuplicate = $this->putJson("/api/categories/{$cat1->id}", [
            'name' => 'Tủ lạnh',
        ]);
        $responseDuplicate->assertStatus(422);
        $responseDuplicate->assertJsonValidationErrors(['name']);

        // Cho phép giữ nguyên tên và slug của chính nó
        $responseSelf = $this->putJson("/api/categories/{$cat1->id}", [
            'name' => 'Máy giặt',
            'slug' => 'may-giat',
            'description' => 'Cập nhật mô tả',
        ]);
        $responseSelf->assertStatus(200);
        $this->assertEquals('Cập nhật mô tả', $responseSelf->json('data.description'));
    }

    public function test_admin_views_categories_with_delete_modal_and_warning_sections(): void
    {
        $response = $this->actingAs($this->admin)->get('/admin/categories');

        $response->assertStatus(200);
        $response->assertSee('deleteCategoryModal');
        $response->assertSee('delete_modal_blocked_section');
        $response->assertSee('delete_modal_confirm_section');
        $response->assertSee('Bạn có chắc muốn xóa danh mục này?');
        $response->assertSee('Không thể xóa danh mục này!');
        $response->assertSee('Danh mục này đang chứa sản phẩm');
    }

    public function test_cannot_delete_category_with_products(): void
    {
        $category = Category::create([
            'name' => 'Điện thoại & Tablet',
            'slug' => 'dien-thoai-tablet',
        ]);

        // Tạo 2 sản phẩm thuộc danh mục này
        Product::create([
            'name' => 'iPhone 15 Pro Max',
            'slug' => 'iphone-15-pro-max',
            'category_id' => $category->id,
            'price' => 30000000,
            'stock' => 10,
        ]);
        Product::create([
            'name' => 'iPad Air 5',
            'slug' => 'ipad-air-5',
            'category_id' => $category->id,
            'price' => 15000000,
            'stock' => 5,
        ]);

        // 1. Thử xóa qua API: DELETE /api/categories/:id
        $apiResponse = $this->deleteJson("/api/categories/{$category->id}");
        $apiResponse->assertStatus(422);
        $apiResponse->assertJson([
            'success' => false,
            'message' => 'Danh mục này đang chứa sản phẩm. Vui lòng chuyển các sản phẩm sang danh mục khác hoặc xóa sản phẩm trước khi xóa danh mục này để tránh làm rác/lỗi CSDL.',
            'products_count' => 2,
        ]);

        // Đảm bảo bản ghi vẫn còn trong database
        $this->assertDatabaseHas('categories', [
            'id' => $category->id,
            'name' => 'Điện thoại & Tablet',
        ]);

        // 2. Thử xóa qua Web Route: DELETE /admin/categories/:id
        $webResponse = $this->actingAs($this->admin)->delete("/admin/categories/{$category->id}");
        $webResponse->assertRedirect('/admin/categories');
        $webResponse->assertSessionHas('error');

        $this->assertDatabaseHas('categories', [
            'id' => $category->id,
        ]);
    }

    public function test_can_delete_category_with_zero_products_via_api(): void
    {
        $category = Category::create([
            'name' => 'Danh mục Trống',
            'slug' => 'danh-muc-trong',
            'description' => 'Không có sản phẩm nào',
        ]);

        $response = $this->deleteJson("/api/categories/{$category->id}");

        $response->assertStatus(200);
        $response->assertJson([
            'success' => true,
            'message' => 'Đã xóa danh mục thành công!',
        ]);

        $this->assertDatabaseMissing('categories', [
            'id' => $category->id,
        ]);
    }

    public function test_admin_can_search_categories_by_name(): void
    {
        Category::create([
            'name' => 'Điện thoại thông minh',
            'slug' => 'dien-thoai-thong-minh',
            'description' => 'Smartphone chính hãng',
        ]);
        Category::create([
            'name' => 'Laptop gaming',
            'slug' => 'laptop-gaming',
            'description' => 'Máy tính chơi game',
        ]);

        $response = $this->actingAs($this->admin)->get('/admin/categories?search=Điện thoại');

        $response->assertStatus(200);
        $response->assertSee('Điện thoại thông minh');
        $response->assertDontSee('Laptop gaming');
    }

    public function test_admin_can_search_categories_by_description(): void
    {
        Category::create([
            'name' => 'Gia dụng',
            'slug' => 'gia-dung',
            'description' => 'Thiết bị thông minh cho gia đình hiện đại',
        ]);
        Category::create([
            'name' => 'Thời trang',
            'slug' => 'thoi-trang',
            'description' => 'Quần áo nam nữ cao cấp',
        ]);

        $response = $this->actingAs($this->admin)->get('/admin/categories?search=gia đình');

        $response->assertStatus(200);
        $response->assertSee('Gia dụng');
        $response->assertDontSee('Thời trang');
    }

    public function test_api_can_search_categories_by_name_or_description(): void
    {
        Category::create([
            'name' => 'Máy tính bảng',
            'slug' => 'may-tinh-bang',
            'description' => 'iPad và Tablet Android',
        ]);
        Category::create([
            'name' => 'Đồng hồ',
            'slug' => 'dong-ho',
            'description' => 'Đồng hồ thể thao chống nước',
        ]);

        // Tìm theo tên
        $responseName = $this->getJson('/api/categories?search=bảng');
        $responseName->assertStatus(200);
        $this->assertCount(1, $responseName->json('data'));
        $this->assertEquals('Máy tính bảng', $responseName->json('data.0.name'));

        // Tìm theo mô tả
        $responseDesc = $this->getJson('/api/categories?search=chống nước');
        $responseDesc->assertStatus(200);
        $this->assertCount(1, $responseDesc->json('data'));
        $this->assertEquals('Đồng hồ', $responseDesc->json('data.0.name'));
    }

    public function test_search_displays_empty_state_when_no_category_matches(): void
    {
        Category::create([
            'name' => 'Sách vở',
            'slug' => 'sach-vo',
            'description' => 'Dụng cụ học tập',
        ]);

        $response = $this->actingAs($this->admin)->get('/admin/categories?search=KhongCoTuKhoaNay999');

        $response->assertStatus(200);
        $response->assertSee('Không tìm thấy danh mục nào phù hợp');
        $response->assertSee('Xem tất cả danh mục');
    }

    public function test_category_badge_links_to_admin_products_with_category_parameter(): void
    {
        $cat = Category::create([
            'name' => 'Điện thoại & Tablet',
            'slug' => 'dien-thoai-tablet',
            'description' => 'Smartphone và máy tính bảng',
        ]);

        Product::create([
            'name' => 'iPhone 15 Pro Max',
            'slug' => 'iphone-15-pro-max',
            'category_id' => $cat->id,
            'price' => 30000000,
            'stock' => 10,
        ]);
        Product::create([
            'name' => 'iPad Air M2',
            'slug' => 'ipad-air-m2',
            'category_id' => $cat->id,
            'price' => 17000000,
            'stock' => 8,
        ]);

        $response = $this->actingAs($this->admin)->get('/admin/categories');
        $response->assertStatus(200);
        $response->assertSee('2 sản phẩm');
        $response->assertSee('/admin/products?category='.$cat->id);
    }

    public function test_admin_products_filters_by_category_parameter(): void
    {
        $catPhones = Category::create([
            'name' => 'Điện thoại',
            'slug' => 'dien-thoai',
            'description' => 'Smartphone',
        ]);

        $catLaptops = Category::create([
            'name' => 'Laptop',
            'slug' => 'laptop',
            'description' => 'Máy tính xách tay',
        ]);

        $phone1 = Product::create([
            'name' => 'Samsung Galaxy S24 Ultra',
            'slug' => 'samsung-galaxy-s24-ultra',
            'category_id' => $catPhones->id,
            'price' => 28000000,
            'stock' => 10,
        ]);

        $laptop1 = Product::create([
            'name' => 'MacBook Pro M3 Max',
            'slug' => 'macbook-pro-m3-max',
            'category_id' => $catLaptops->id,
            'price' => 65000000,
            'stock' => 5,
        ]);

        // Truy cập /admin/products?category={id}
        $response = $this->actingAs($this->admin)->get('/admin/products?category='.$catPhones->id);
        $response->assertStatus(200);
        $response->assertSee($phone1->name);
        $response->assertDontSee($laptop1->name);

        // Truy cập qua API JSON /api/products?category={id}
        $apiResponse = $this->getJson('/api/products?category='.$catPhones->id);
        $apiResponse->assertStatus(200);
        $this->assertCount(1, $apiResponse->json('data'));
        $this->assertEquals($phone1->id, $apiResponse->json('data.0.id'));

        // Truy cập qua slug /admin/products?category=laptop
        $slugResponse = $this->actingAs($this->admin)->get('/admin/products?category='.$catLaptops->slug);
        $slugResponse->assertStatus(200);
        $slugResponse->assertSee($laptop1->name);
        $slugResponse->assertDontSee($phone1->name);
    }

    public function test_category_query_counts_products_correctly_with_product_count_and_products_count(): void
    {
        $catWithProducts = Category::create([
            'name' => 'Âm thanh',
            'slug' => 'am-thanh',
            'description' => 'Tai nghe và loa Bluetooth',
        ]);

        $catEmpty = Category::create([
            'name' => 'Phụ kiện khác',
            'slug' => 'phu-kien-khac',
            'description' => 'Chưa có sản phẩm',
        ]);

        Product::create([
            'name' => 'Loa JBL Flip 6',
            'slug' => 'loa-jbl-flip-6',
            'category_id' => $catWithProducts->id,
            'price' => 2500000,
            'stock' => 15,
        ]);
        Product::create([
            'name' => 'Tai nghe Sony WH-1000XM5',
            'slug' => 'tai-nghe-sony-wh-1000xm5',
            'category_id' => $catWithProducts->id,
            'price' => 7900000,
            'stock' => 10,
        ]);

        // API get categories
        $response = $this->getJson('/api/categories');
        $response->assertStatus(200);

        $data = collect($response->json('data.data') ?? $response->json('data'));
        $foundCat = $data->firstWhere('id', $catWithProducts->id);
        $foundEmpty = $data->firstWhere('id', $catEmpty->id);

        $this->assertNotNull($foundCat);
        $this->assertEquals(2, $foundCat['products_count']);
        $this->assertEquals(2, $foundCat['product_count']);

        $this->assertNotNull($foundEmpty);
        $this->assertEquals(0, $foundEmpty['products_count']);
        $this->assertEquals(0, $foundEmpty['product_count']);
    }
}
