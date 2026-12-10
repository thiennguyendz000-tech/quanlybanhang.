<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Tài khoản Quản trị viên (Admin Role)
        $admin = User::firstOrCreate(
            ['email' => 'admin@example.com'],
            [
                'name' => 'Quản trị viên Hệ thống',
                'password' => Hash::make('password'),
                'role' => 'admin',
                'email_verified_at' => now(),
            ]
        );

        // 1.1 Tài khoản Nhân viên mẫu (Staff Role)
        $staff = User::firstOrCreate(
            ['email' => 'staff@example.com'],
            [
                'name' => 'Nhân viên Bán hàng',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'email_verified_at' => now(),
            ]
        );

        // 2. Tài khoản Khách hàng mẫu
        $user1 = User::firstOrCreate(
            ['email' => 'user@example.com'],
            [
                'name' => 'Người dùng Thành viên',
                'password' => Hash::make('password'),
                'role' => 'user',
                'email_verified_at' => now(),
            ]
        );

        $user2 = User::firstOrCreate(
            ['email' => 'nguyenvanan@gmail.com'],
            [
                'name' => 'Nguyễn Văn An',
                'password' => Hash::make('password'),
                'role' => 'user',
                'email_verified_at' => now(),
            ]
        );

        $user3 = User::firstOrCreate(
            ['email' => 'tranthib@gmail.com'],
            [
                'name' => 'Trần Thị Bích',
                'password' => Hash::make('password'),
                'role' => 'user',
                'email_verified_at' => now(),
            ]
        );

        $user4 = User::firstOrCreate(
            ['email' => 'lehoangc@gmail.com'],
            [
                'name' => 'Lê Hoàng Cường',
                'password' => Hash::make('password'),
                'role' => 'user',
                'email_verified_at' => now(),
            ]
        );

        // 3. Danh mục sản phẩm
        $categoriesData = [
            ['name' => 'Điện thoại & Tablet', 'description' => 'Điện thoại di động, máy tính bảng thông minh các thương hiệu cao cấp.'],
            ['name' => 'Laptop & Máy tính', 'description' => 'Máy tính xách tay văn phòng, đồ họa, máy tính bàn hiệu năng cao.'],
            ['name' => 'Phụ kiện công nghệ', 'description' => 'Cáp sạc, pin dự phòng, ốp lưng, giá đỡ cao cấp.'],
            ['name' => 'Thiết bị âm thanh', 'description' => 'Tai nghe chống ồn, loa bluetooth, thiết bị thu âm chuyên nghiệp.'],
            ['name' => 'Đồng hồ thông minh', 'description' => 'Smartwatch theo dõi sức khỏe và hỗ trợ thể thao thời thượng.'],
        ];

        $categories = [];
        foreach ($categoriesData as $catData) {
            $categories[] = Category::firstOrCreate(
                ['name' => $catData['name']],
                [
                    'slug' => Str::slug($catData['name']),
                    'description' => $catData['description'],
                ]
            );
        }

        // 4. Sản phẩm mẫu
        $productsData = [
            [
                'name' => 'iPhone 15 Pro Max 256GB Titan Tự Nhiên',
                'category_id' => $categories[0]->id,
                'price' => 29490000,
                'stock' => 18,
                'image' => 'https://images.unsplash.com/photo-1695048133142-1a20484d2569?w=500&auto=format&fit=crop&q=80',
                'description' => 'Thiết kế khung titan hàng không vũ trụ siêu nhẹ và bền bỉ, màn hình Super Retina XDR 6.7 inch với ProMotion 120Hz mượt mà, chip Apple A17 Pro cực mạnh.',
            ],
            [
                'name' => 'Samsung Galaxy S24 Ultra 5G 12GB/256GB',
                'category_id' => $categories[0]->id,
                'price' => 26990000,
                'stock' => 12,
                'image' => 'https://images.unsplash.com/photo-1610945265064-0e34e5519bbf?w=500&auto=format&fit=crop&q=80',
                'description' => 'Trang bị sức mạnh Galaxy AI đột phá, khung viền titan sang trọng, camera zoom quang học 100x đỉnh cao và bút S-Pen tích hợp.',
            ],
            [
                'name' => 'MacBook Air 15 inch M3 (16GB / 512GB)',
                'category_id' => $categories[1]->id,
                'price' => 37990000,
                'stock' => 8,
                'image' => 'https://images.unsplash.com/photo-1517336714731-489689fd1ca8?w=500&auto=format&fit=crop&q=80',
                'description' => 'Thiết kế nhôm nguyên khối siêu mỏng nhẹ, chip xử lý Apple M3 thế hệ mới cân mọi tác vụ đồ họa và thời lượng pin ấn tượng lên đến 18 giờ.',
            ],
            [
                'name' => 'Tai nghe không dây Sony WH-1000XM5',
                'category_id' => $categories[3]->id,
                'price' => 7490000,
                'stock' => 25,
                'image' => 'https://images.unsplash.com/photo-1505740420928-5e560c06d30e?w=500&auto=format&fit=crop&q=80',
                'description' => 'Công nghệ chống ồn hàng đầu thế giới với vi xử lý kép V1 và QN1, chất âm Hi-Res Audio tinh tế và thời lượng pin 30 giờ.',
            ],
            [
                'name' => 'Apple Watch Series 9 GPS 45mm Viền Nhôm',
                'category_id' => $categories[4]->id,
                'price' => 9890000,
                'stock' => 14,
                'image' => 'https://images.unsplash.com/photo-1546868871-7041f2a55e12?w=500&auto=format&fit=crop&q=80',
                'description' => 'Trang bị chip S9 SiP mạnh mẽ hơn bao giờ hết, thao tác chạm hai lần Double Tap kỳ diệu, theo dõi oxy trong máu và điện tâm đồ ECG.',
            ],
            [
                'name' => 'Bàn phím cơ Bluetooth Keychron K8 Pro',
                'category_id' => $categories[2]->id,
                'price' => 2350000,
                'stock' => 30,
                'image' => 'https://images.unsplash.com/photo-1587829741301-dc798b83add3?w=500&auto=format&fit=crop&q=80',
                'description' => 'Hỗ trợ QMK/VIA tùy biến linh hoạt, kết nối 3 thiết bị cùng lúc, đèn nền RGB và switch Gateron Pro êm ái.',
            ],
            [
                'name' => 'Chuột công thái học Logitech MX Master 3S',
                'category_id' => $categories[2]->id,
                'price' => 2190000,
                'stock' => 15,
                'image' => 'https://images.unsplash.com/photo-1615663245857-ac93bb7c39e7?w=500&auto=format&fit=crop&q=80',
                'description' => 'Độ phân giải 8.000 DPI hoạt động trên cả mặt kính, nút bấm yên tĩnh Quiet Clicks và cuộn siêu tốc MagSpeed.',
            ],
            [
                'name' => 'iPad Air 11 inch M2 (128GB WiFi)',
                'category_id' => $categories[0]->id,
                'price' => 16990000,
                'stock' => 20,
                'image' => 'https://images.unsplash.com/photo-1544244015-0df4b3ffc6b0?w=500&auto=format&fit=crop&q=80',
                'description' => 'Thiết kế siêu mỏng nhẹ, trang bị chip Apple M2 đỉnh cao sức mạnh, hỗ trợ Apple Pencil Pro và Magic Keyboard.',
            ],
            [
                'name' => 'Loa Bluetooth Marshall Emberton II',
                'category_id' => $categories[3]->id,
                'price' => 3990000,
                'stock' => 18,
                'image' => 'https://images.unsplash.com/photo-1545454675-3531b543be5d?w=500&auto=format&fit=crop&q=80',
                'description' => 'Thiết kế vintage cổ điển đặc trưng Marshall, âm thanh 360 độ True Stereophonic, kháng nước IP67 và pin hơn 30 giờ.',
            ],
            [
                'name' => 'Màn hình đồ họa Dell UltraSharp U2724D 2K',
                'category_id' => $categories[1]->id,
                'price' => 10490000,
                'stock' => 10,
                'image' => 'https://images.unsplash.com/photo-1527443224154-c4a3942d3acf?w=500&auto=format&fit=crop&q=80',
                'description' => 'Tấm nền IPS Black độ tương phản 2000:1, tần số quét 120Hz mượt mà, độ chuẩn màu 100% sRGB và 98% DCI-P3 chuyên nghiệp.',
            ],
        ];

        foreach ($productsData as $prod) {
            Product::firstOrCreate(
                ['name' => $prod['name']],
                $prod
            );
        }

        // 5. Đơn hàng mẫu
        $ordersData = [
            [
                'order_code' => 'DH-20260901',
                'user_id' => $user2->id,
                'customer_name' => 'Nguyễn Văn An',
                'customer_phone' => '0912345678',
                'customer_email' => 'nguyenvanan@gmail.com',
                'shipping_address' => 'Số 123 Đường Nguyễn Huệ, Phường Bến Nghé, Quận 1, TP. Hồ Chí Minh',
                'total_amount' => 29490000,
                'shipping_fee' => 0,
                'payment_method' => 'Chuyển khoản',
                'status' => 'completed',
                'note' => 'Giao hàng giờ hành chính',
                'created_at' => now()->subDays(3),
            ],
            [
                'order_code' => 'DH-20260902',
                'user_id' => $user3->id,
                'customer_name' => 'Trần Thị Bích',
                'customer_phone' => '0987654321',
                'customer_email' => 'tranthib@gmail.com',
                'shipping_address' => 'Tầng 5, Tòa nhà Vincom, 191 Bà Triệu, Hai Bà Trưng, Hà Nội',
                'total_amount' => 37990000,
                'shipping_fee' => 0,
                'payment_method' => 'Chuyển khoản',
                'status' => 'processing',
                'note' => 'Gọi điện trước khi giao hàng 15 phút',
                'created_at' => now()->subDays(1),
            ],
            [
                'order_code' => 'DH-20260903',
                'user_id' => $user4->id,
                'customer_name' => 'Lê Hoàng Cường',
                'customer_phone' => '0903112233',
                'customer_email' => 'lehoangc@gmail.com',
                'shipping_address' => '45 Lê Duẩn, Phường Thạch Thang, Quận Hải Châu, TP. Đà Nẵng',
                'total_amount' => 9840000,
                'shipping_fee' => 0,
                'payment_method' => 'COD',
                'status' => 'pending',
                'note' => 'Kiểm tra hàng trước khi thanh toán',
                'created_at' => now()->subHours(5),
            ],
            [
                'order_code' => 'DH-20260904',
                'user_id' => $user1->id,
                'customer_name' => 'Người dùng Thành viên',
                'customer_phone' => '0933445566',
                'customer_email' => 'user@example.com',
                'shipping_address' => '78 Phan Chu Trinh, Phường 2, TP. Vũng Tàu',
                'total_amount' => 2190000,
                'shipping_fee' => 0,
                'payment_method' => 'COD',
                'status' => 'completed',
                'note' => 'Hàng mẫu văn phòng',
                'created_at' => now()->subDays(5),
            ],
            [
                'order_code' => 'DH-20260905',
                'user_id' => null,
                'customer_name' => 'Phạm Minh Đức (Khách vãng lai)',
                'customer_phone' => '0977889900',
                'customer_email' => 'ducpham@gmail.com',
                'shipping_address' => '24 Hoàng Hoa Thám, Ba Đình, Hà Nội',
                'total_amount' => 2350000,
                'shipping_fee' => 0,
                'payment_method' => 'COD',
                'status' => 'cancelled',
                'note' => 'Khách đổi ý muốn mua bản khác',
                'created_at' => now()->subDays(2),
            ],
            [
                'order_code' => 'DH-20260906',
                'user_id' => $user2->id,
                'customer_name' => 'Nguyễn Văn An',
                'customer_phone' => '0912345678',
                'customer_email' => 'nguyenvanan@gmail.com',
                'shipping_address' => 'Số 123 Đường Nguyễn Huệ, Phường Bến Nghé, Quận 1, TP. Hồ Chí Minh',
                'total_amount' => 37970000,
                'shipping_fee' => 0,
                'payment_method' => 'Chuyển khoản',
                'status' => 'completed',
                'note' => 'Đơn hàng mua thêm quà tặng',
                'created_at' => now()->subDays(2),
            ],
            [
                'order_code' => 'DH-20260907',
                'user_id' => $user3->id,
                'customer_name' => 'Trần Thị Bích',
                'customer_phone' => '0987654321',
                'customer_email' => 'tranthib@gmail.com',
                'shipping_address' => 'Tầng 5, Tòa nhà Vincom, 191 Bà Triệu, Hai Bà Trưng, Hà Nội',
                'total_amount' => 29670000,
                'shipping_fee' => 0,
                'payment_method' => 'Chuyển khoản',
                'status' => 'completed',
                'note' => 'Mua thiết bị công ty',
                'created_at' => now()->subDays(4),
            ],
            [
                'order_code' => 'DH-20260908',
                'user_id' => $user4->id,
                'customer_name' => 'Lê Hoàng Cường',
                'customer_phone' => '0903112233',
                'customer_email' => 'lehoangc@gmail.com',
                'shipping_address' => '45 Lê Duẩn, Phường Thạch Thang, Quận Hải Châu, TP. Đà Nẵng',
                'total_amount' => 58360000,
                'shipping_fee' => 0,
                'payment_method' => 'Chuyển khoản',
                'status' => 'completed',
                'note' => 'Combo điện thoại và chuột cao cấp',
                'created_at' => now()->subDays(6),
            ],
            [
                'order_code' => 'DH-20260909',
                'user_id' => $user1->id,
                'customer_name' => 'Người dùng Thành viên',
                'customer_phone' => '0933445566',
                'customer_email' => 'user@example.com',
                'shipping_address' => '78 Phan Chu Trinh, Phường 2, TP. Vũng Tàu',
                'total_amount' => 15190000,
                'shipping_fee' => 0,
                'payment_method' => 'COD',
                'status' => 'completed',
                'note' => 'Giao hàng buổi chiều',
                'created_at' => now()->subHours(18),
            ],
            [
                'order_code' => 'DH-20260910',
                'user_id' => null,
                'customer_name' => 'Võ Thị Thanh Thảo',
                'customer_phone' => '0911223344',
                'customer_email' => 'thanhthao@gmail.com',
                'shipping_address' => '12 Nguyễn Thị Minh Khai, Quận 3, TP. Hồ Chí Minh',
                'total_amount' => 14980000,
                'shipping_fee' => 0,
                'payment_method' => 'COD',
                'status' => 'processing',
                'note' => 'Giao tận tay',
                'created_at' => now()->subHours(8),
            ],
        ];

        foreach ($ordersData as $ord) {
            Order::firstOrCreate(
                ['order_code' => $ord['order_code']],
                $ord
            );
        }

        // 6. Chi tiết sản phẩm trong đơn hàng
        $orderItemsMapping = [
            'DH-20260901' => [
                ['name' => 'iPhone 15 Pro Max 256GB Titan Tự Nhiên', 'quantity' => 1, 'price' => 29490000],
            ],
            'DH-20260902' => [
                ['name' => 'MacBook Air 15 inch M3 (16GB / 512GB)', 'quantity' => 1, 'price' => 37990000],
            ],
            'DH-20260903' => [
                ['name' => 'Tai nghe không dây Sony WH-1000XM5', 'quantity' => 1, 'price' => 7490000],
                ['name' => 'Bàn phím cơ Bluetooth Keychron K8 Pro', 'quantity' => 1, 'price' => 2350000],
            ],
            'DH-20260904' => [
                ['name' => 'Chuột công thái học Logitech MX Master 3S', 'quantity' => 1, 'price' => 2190000],
            ],
            'DH-20260905' => [
                ['name' => 'Bàn phím cơ Bluetooth Keychron K8 Pro', 'quantity' => 1, 'price' => 2350000],
            ],
            'DH-20260906' => [
                ['name' => 'iPad Air 11 inch M2 (128GB WiFi)', 'quantity' => 2, 'price' => 16990000],
                ['name' => 'Loa Bluetooth Marshall Emberton II', 'quantity' => 1, 'price' => 3990000],
            ],
            'DH-20260907' => [
                ['name' => 'Apple Watch Series 9 GPS 45mm Viền Nhôm', 'quantity' => 3, 'price' => 9890000],
            ],
            'DH-20260908' => [
                ['name' => 'Samsung Galaxy S24 Ultra 5G 12GB/256GB', 'quantity' => 2, 'price' => 26990000],
                ['name' => 'Chuột công thái học Logitech MX Master 3S', 'quantity' => 2, 'price' => 2190000],
            ],
            'DH-20260909' => [
                ['name' => 'Màn hình đồ họa Dell UltraSharp U2724D 2K', 'quantity' => 1, 'price' => 10490000],
                ['name' => 'Bàn phím cơ Bluetooth Keychron K8 Pro', 'quantity' => 2, 'price' => 2350000],
            ],
            'DH-20260910' => [
                ['name' => 'Tai nghe không dây Sony WH-1000XM5', 'quantity' => 2, 'price' => 7490000],
            ],
        ];

        foreach ($orderItemsMapping as $code => $items) {
            $order = Order::where('order_code', $code)->first();
            if ($order && $order->items()->count() === 0) {
                foreach ($items as $itemData) {
                    $prod = Product::where('name', $itemData['name'])->first();
                    OrderItem::create([
                        'order_id' => $order->id,
                        'product_id' => $prod?->id,
                        'product_name' => $itemData['name'],
                        'price' => $itemData['price'],
                        'quantity' => $itemData['quantity'],
                        'total_price' => $itemData['price'] * $itemData['quantity'],
                    ]);
                }
            }
        }
    }
}
