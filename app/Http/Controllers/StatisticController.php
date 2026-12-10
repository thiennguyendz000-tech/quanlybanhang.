<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class StatisticController extends Controller
{
    /**
     * Bảng điều khiển thống kê tổng quan có hỗ trợ lọc theo thời gian (Date Range Filter) & API Queries
     */
    public function index(Request $request): View|JsonResponse
    {
        $range = $request->input('range', 'all');
        $fromDate = $request->input('from_date');
        $toDate = $request->input('to_date');

        $startDate = null;
        $endDate = null;
        $rangeLabel = 'Tất cả thời gian';

        switch ($range) {
            case 'today':
                $startDate = now()->startOfDay();
                $endDate = now()->endOfDay();
                $rangeLabel = 'Hôm nay ('.$startDate->format('d/m/Y').')';
                break;

            case '7_days':
                $startDate = now()->subDays(6)->startOfDay();
                $endDate = now()->endOfDay();
                $rangeLabel = '7 ngày qua ('.$startDate->format('d/m/Y').' - '.$endDate->format('d/m/Y').')';
                break;

            case 'this_month':
                $startDate = now()->startOfMonth();
                $endDate = now()->endOfMonth();
                $rangeLabel = 'Tháng này ('.$startDate->format('m/Y').')';
                break;

            case 'this_year':
                $startDate = now()->startOfYear();
                $endDate = now()->endOfYear();
                $rangeLabel = 'Năm nay ('.$startDate->format('Y').')';
                break;

            case 'custom':
                if ($fromDate && $toDate) {
                    try {
                        $parsedStart = Carbon::parse($fromDate)->startOfDay();
                        $parsedEnd = Carbon::parse($toDate)->endOfDay();
                        if ($parsedStart->gt($parsedEnd)) {
                            $startDate = $parsedEnd->copy()->startOfDay();
                            $endDate = $parsedStart->copy()->endOfDay();
                        } else {
                            $startDate = $parsedStart;
                            $endDate = $parsedEnd;
                        }
                        $rangeLabel = 'Từ '.$startDate->format('d/m/Y').' đến '.$endDate->format('d/m/Y');
                    } catch (\Throwable) {
                        $range = 'all';
                        $rangeLabel = 'Tất cả thời gian';
                    }
                } elseif ($fromDate) {
                    try {
                        $startDate = Carbon::parse($fromDate)->startOfDay();
                        $endDate = now()->endOfDay();
                        $rangeLabel = 'Từ '.$startDate->format('d/m/Y').' đến nay';
                    } catch (\Throwable) {
                        $range = 'all';
                        $rangeLabel = 'Tất cả thời gian';
                    }
                } elseif ($toDate) {
                    try {
                        $startDate = Carbon::parse('2020-01-01')->startOfDay();
                        $endDate = Carbon::parse($toDate)->endOfDay();
                        $rangeLabel = 'Đến '.$endDate->format('d/m/Y');
                    } catch (\Throwable) {
                        $range = 'all';
                        $rangeLabel = 'Tất cả thời gian';
                    }
                } else {
                    $range = 'all';
                    $rangeLabel = 'Tất cả thời gian';
                }
                break;

            case 'all':
            default:
                $range = 'all';
                $startDate = null;
                $endDate = null;
                $rangeLabel = 'Tất cả thời gian';
                break;
        }

        // 1. Thống kê tổng quan theo mốc thời gian:
        // - Tổng doanh thu: SELECT SUM(total_amount) FROM orders WHERE status = 'hoan_tat' (hoặc 'completed')
        // (Chỉ tính tiền từ các đơn hàng đã giao/hoàn tất thành công, không tính đơn đã hủy hoặc đang chờ xử lý)
        $totalRevenue = (float) Order::whereIn('status', ['completed', 'hoan_tat'])
            ->when($startDate && $endDate, fn ($q) => $q->whereBetween('created_at', [$startDate, $endDate]))
            ->sum('total_amount');

        // - Tổng đơn hàng: SELECT COUNT(*) FROM orders
        $totalOrders = Order::when($startDate && $endDate, fn ($q) => $q->whereBetween('created_at', [$startDate, $endDate]))
            ->count();

        // - Sản phẩm tồn kho: SELECT SUM(stock) FROM products
        $totalInventoryStock = (int) Product::sum('stock');
        $totalProducts = Product::count();

        $totalCustomers = User::whereIn('role', ['user', 'customer'])
            ->when($startDate && $endDate, fn ($q) => $q->whereBetween('created_at', [$startDate, $endDate]))
            ->count();

        // 2. Trạng thái đơn hàng theo mốc thời gian (và đếm riêng từng status)
        $statusCounts = Order::query()
            ->when($startDate && $endDate, fn ($q) => $q->whereBetween('created_at', [$startDate, $endDate]))
            ->select('status', DB::raw('count(*) as count'))
            ->groupBy('status')
            ->pluck('count', 'status')
            ->toArray();

        $ordersCompleted = ($statusCounts['completed'] ?? 0) + ($statusCounts['hoan_tat'] ?? 0);
        $ordersProcessing = ($statusCounts['processing'] ?? 0) + ($statusCounts['dang_giao'] ?? 0);
        $ordersPending = ($statusCounts['pending'] ?? 0) + ($statusCounts['cho_xu_ly'] ?? 0);
        $ordersCancelled = ($statusCounts['cancelled'] ?? 0) + ($statusCounts['da_huy'] ?? 0);

        // 3. Tồn kho sản phẩm
        $outOfStockCount = Product::where('stock', '<=', 0)->count();
        $lowStockCount = Product::where('stock', '>', 0)->where('stock', '<=', 5)->count();

        // 4. Đơn hàng gần đây theo mốc thời gian
        $recentOrders = Order::query()
            ->when($startDate && $endDate, fn ($q) => $q->whereBetween('created_at', [$startDate, $endDate]))
            ->latest()
            ->take(5)
            ->get();

        // 5. Thống kê số lượng sản phẩm theo danh mục
        $categoryStats = Category::withCount('products')->get();

        // 6. Top khách hàng chi tiêu nhiều nhất trong kỳ (Bảng Khách hàng mua nhiều nhất)
        $topCustomers = DB::table('orders')
            ->where('orders.status', 'completed')
            ->when($startDate && $endDate, fn ($q) => $q->whereBetween('created_at', [$startDate, $endDate]))
            ->select(
                'orders.customer_name as name',
                'orders.customer_email as email',
                'orders.user_id',
                DB::raw('COUNT(*) as orders_count'),
                DB::raw('SUM(orders.total_amount) as total_spent')
            )
            ->groupBy('orders.customer_name', 'orders.customer_email', 'orders.user_id')
            ->orderByDesc('total_spent')
            ->take(5)
            ->get();

        // 7. Biểu đồ doanh thu theo mốc thời gian đã chọn
        $chartStats = [];
        $maxChartRevenue = 1;
        $chartTitle = 'Biểu đồ Doanh thu';
        $chartSubtitle = 'Biến động doanh thu theo mốc thời gian';

        switch ($range) {
            case 'today':
                $chartTitle = 'Biểu đồ Doanh thu Hôm nay';
                $chartSubtitle = 'Biến động doanh thu theo các khung giờ trong ngày hôm nay';
                for ($h = 0; $h < 24; $h += 4) {
                    $slotStart = now()->copy()->startOfDay()->addHours($h);
                    $slotEnd = $slotStart->copy()->addHours(4)->subSecond();
                    $slotLabel = sprintf('%02dh-%02dh', $h, $h + 4);
                    $revenue = (float) Order::where('status', 'completed')
                        ->whereBetween('created_at', [$slotStart, $slotEnd])
                        ->sum('total_amount');
                    $ordersCount = Order::whereBetween('created_at', [$slotStart, $slotEnd])->count();
                    if ($revenue > $maxChartRevenue) {
                        $maxChartRevenue = $revenue;
                    }
                    $chartStats[] = [
                        'label' => $slotLabel,
                        'full_label' => sprintf('%02d:00 - %02d:59', $h, $h + 3),
                        'revenue' => $revenue,
                        'orders_count' => $ordersCount,
                    ];
                }
                break;

            case '7_days':
                $chartTitle = 'Biểu đồ Doanh thu 7 ngày qua';
                $chartSubtitle = 'Biến động doanh thu từng ngày trong 7 ngày gần nhất';
                for ($i = 6; $i >= 0; $i--) {
                    $day = now()->subDays($i);
                    $dayStart = $day->copy()->startOfDay();
                    $dayEnd = $day->copy()->endOfDay();
                    $revenue = (float) Order::where('status', 'completed')
                        ->whereBetween('created_at', [$dayStart, $dayEnd])
                        ->sum('total_amount');
                    $ordersCount = Order::whereBetween('created_at', [$dayStart, $dayEnd])->count();
                    if ($revenue > $maxChartRevenue) {
                        $maxChartRevenue = $revenue;
                    }
                    $chartStats[] = [
                        'label' => $day->format('d/m'),
                        'full_label' => 'Ngày '.$day->format('d/m/Y'),
                        'revenue' => $revenue,
                        'orders_count' => $ordersCount,
                    ];
                }
                break;

            case 'this_month':
                $chartTitle = 'Biểu đồ Doanh thu Tháng '.now()->format('m/Y');
                $chartSubtitle = 'Biến động doanh thu theo các ngày trong tháng '.now()->format('m/Y');
                $daysInMonth = now()->daysInMonth;
                for ($d = 1; $d <= $daysInMonth; $d++) {
                    $dayDate = Carbon::create(now()->year, now()->month, $d, 0, 0, 0);
                    $dStart = $dayDate->copy()->startOfDay();
                    $dEnd = $dayDate->copy()->endOfDay();
                    $revenue = (float) Order::where('status', 'completed')
                        ->whereBetween('created_at', [$dStart, $dEnd])
                        ->sum('total_amount');
                    $ordersCount = Order::whereBetween('created_at', [$dStart, $dEnd])->count();
                    if ($revenue > $maxChartRevenue) {
                        $maxChartRevenue = $revenue;
                    }
                    $chartStats[] = [
                        'label' => sprintf('%02d/%02d', $d, now()->month),
                        'full_label' => 'Ngày '.$dayDate->format('d/m/Y'),
                        'revenue' => $revenue,
                        'orders_count' => $ordersCount,
                    ];
                }
                break;

            case 'this_year':
                $chartTitle = 'Biểu đồ Doanh thu Năm '.now()->format('Y');
                $chartSubtitle = 'Biến động doanh thu 12 tháng trong năm '.now()->format('Y');
                for ($m = 1; $m <= 12; $m++) {
                    $mStart = Carbon::create(now()->year, $m, 1, 0, 0, 0)->startOfMonth();
                    $mEnd = $mStart->copy()->endOfMonth();
                    $revenue = (float) Order::where('status', 'completed')
                        ->whereBetween('created_at', [$mStart, $mEnd])
                        ->sum('total_amount');
                    $ordersCount = Order::whereBetween('created_at', [$mStart, $mEnd])->count();
                    if ($revenue > $maxChartRevenue) {
                        $maxChartRevenue = $revenue;
                    }
                    $chartStats[] = [
                        'label' => 'T'.sprintf('%02d', $m),
                        'full_label' => 'Tháng '.sprintf('%02d', $m).'/'.now()->year,
                        'revenue' => $revenue,
                        'orders_count' => $ordersCount,
                    ];
                }
                break;

            case 'custom':
                $diffDays = $startDate->diffInDays($endDate);
                if ($diffDays <= 14) {
                    $curr = $startDate->copy();
                    while ($curr->lte($endDate)) {
                        $dStart = $curr->copy()->startOfDay();
                        $dEnd = $curr->copy()->endOfDay();
                        $revenue = (float) Order::where('status', 'completed')
                            ->whereBetween('created_at', [$dStart, $dEnd])
                            ->sum('total_amount');
                        $ordersCount = Order::whereBetween('created_at', [$dStart, $dEnd])->count();
                        if ($revenue > $maxChartRevenue) {
                            $maxChartRevenue = $revenue;
                        }
                        $chartStats[] = [
                            'label' => $curr->format('d/m'),
                            'full_label' => 'Ngày '.$curr->format('d/m/Y'),
                            'revenue' => $revenue,
                            'orders_count' => $ordersCount,
                        ];
                        $curr->addDay();
                    }
                } else {
                    $stepDays = max(1, (int) ceil($diffDays / 6));
                    $curr = $startDate->copy();
                    for ($i = 0; $i < 6 && $curr->lte($endDate); $i++) {
                        $pStart = $curr->copy()->startOfDay();
                        $pEnd = $curr->copy()->addDays($stepDays - 1)->endOfDay();
                        if ($pEnd->gt($endDate)) {
                            $pEnd = $endDate->copy()->endOfDay();
                        }
                        $revenue = (float) Order::where('status', 'completed')
                            ->whereBetween('created_at', [$pStart, $pEnd])
                            ->sum('total_amount');
                        $ordersCount = Order::whereBetween('created_at', [$pStart, $pEnd])->count();
                        if ($revenue > $maxChartRevenue) {
                            $maxChartRevenue = $revenue;
                        }
                        $chartStats[] = [
                            'label' => $pStart->format('d/m').' - '.$pEnd->format('d/m'),
                            'full_label' => 'Từ '.$pStart->format('d/m/Y').' đến '.$pEnd->format('d/m/Y'),
                            'revenue' => $revenue,
                            'orders_count' => $ordersCount,
                        ];
                        $curr = $pEnd->copy()->addSecond()->startOfDay();
                    }
                }
                $chartTitle = 'Biểu đồ Doanh thu theo khoảng thời gian';
                $chartSubtitle = 'Biến động doanh thu từ '.$startDate->format('d/m/Y').' đến '.$endDate->format('d/m/Y');
                break;

            case 'all':
            default:
                $chartTitle = 'Biểu đồ Doanh thu theo tháng';
                $chartSubtitle = 'Biểu đồ thể hiện biến động doanh thu 6 tháng gần nhất';
                for ($i = 5; $i >= 0; $i--) {
                    $date = now()->subMonths($i);
                    $year = $date->year;
                    $month = $date->month;
                    $monthLabel = 'Thg '.$date->format('m/y');
                    $revenue = (float) Order::where('status', 'completed')
                        ->whereYear('created_at', $year)
                        ->whereMonth('created_at', $month)
                        ->sum('total_amount');
                    $ordersCount = Order::whereYear('created_at', $year)
                        ->whereMonth('created_at', $month)
                        ->count();
                    if ($revenue > $maxChartRevenue) {
                        $maxChartRevenue = $revenue;
                    }
                    $chartStats[] = [
                        'label' => $monthLabel,
                        'full_label' => 'Tháng '.$date->format('m/Y'),
                        'revenue' => $revenue,
                        'orders_count' => $ordersCount,
                    ];
                }
                break;
        }

        $monthlyStats = $chartStats;
        $maxMonthlyRevenue = $maxChartRevenue;

        // 8. Thống kê doanh số theo danh mục bán chạy trong kỳ (Sales by Category)
        $categorySales = Category::all()->map(function ($cat) use ($startDate, $endDate) {
            $baseQuery = DB::table('order_items')
                ->join('products', 'order_items.product_id', '=', 'products.id')
                ->join('orders', 'order_items.order_id', '=', 'orders.id')
                ->where('products.category_id', $cat->id)
                ->where('orders.status', 'completed')
                ->when($startDate && $endDate, function ($q) use ($startDate, $endDate) {
                    $q->whereBetween('orders.created_at', [$startDate, $endDate]);
                });

            $revenue = (float) (clone $baseQuery)->sum('order_items.total_price');
            $itemsSold = (int) (clone $baseQuery)->sum('order_items.quantity');

            return [
                'id' => $cat->id,
                'name' => $cat->name,
                'revenue' => $revenue,
                'items_sold' => $itemsSold,
            ];
        })->sortByDesc('revenue')->values();

        $totalCategoryRevenue = $categorySales->sum('revenue');

        // 9. Cơ cấu Đơn hàng theo Trạng thái (Pie / Donut Chart)
        $orderStatusStats = [
            [
                'status' => 'completed',
                'label' => 'Hoàn tất',
                'count' => (int) $ordersCompleted,
                'percentage' => $totalOrders > 0 ? round(($ordersCompleted / $totalOrders) * 100, 1) : 0,
                'color' => '#10b981',
                'hoverColor' => '#059669',
            ],
            [
                'status' => 'processing',
                'label' => 'Đang giao',
                'count' => (int) $ordersProcessing,
                'percentage' => $totalOrders > 0 ? round(($ordersProcessing / $totalOrders) * 100, 1) : 0,
                'color' => '#3b82f6',
                'hoverColor' => '#2563eb',
            ],
            [
                'status' => 'pending',
                'label' => 'Chờ xử lý',
                'count' => (int) $ordersPending,
                'percentage' => $totalOrders > 0 ? round(($ordersPending / $totalOrders) * 100, 1) : 0,
                'color' => '#f59e0b',
                'hoverColor' => '#d97706',
            ],
            [
                'status' => 'cancelled',
                'label' => 'Đã hủy',
                'count' => (int) $ordersCancelled,
                'percentage' => $totalOrders > 0 ? round(($ordersCancelled / $totalOrders) * 100, 1) : 0,
                'color' => '#ef4444',
                'hoverColor' => '#dc2626',
            ],
        ];

        // 10. Top Sản phẩm Bán chạy theo số lượng bán ra (Top Selling Products for Horizontal Bar Chart)
        $topProductsQuery = DB::table('order_items')
            ->join('orders', 'order_items.order_id', '=', 'orders.id')
            ->where('orders.status', '!=', 'cancelled')
            ->when($startDate && $endDate, function ($q) use ($startDate, $endDate) {
                $q->whereBetween('orders.created_at', [$startDate, $endDate]);
            })
            ->select(
                'order_items.product_name',
                DB::raw('SUM(order_items.quantity) as total_quantity'),
                DB::raw('SUM(order_items.total_price) as total_revenue')
            )
            ->groupBy('order_items.product_name')
            ->orderByDesc('total_quantity')
            ->orderByDesc('total_revenue');

        $topProducts10 = (clone $topProductsQuery)->take(10)->get()->map(function ($item) {
            return [
                'name' => $item->product_name,
                'quantity' => (int) $item->total_quantity,
                'revenue' => (float) $item->total_revenue,
            ];
        });

        $topProducts5 = $topProducts10->take(5)->values();

        // 11. Bảng dữ liệu chi tiết "Top 5 Sản phẩm Bán chạy nhất" (Kèm Ảnh, Tên, Danh mục, Đã bán, Doanh thu)
        $topProductsTable = DB::table('order_items')
            ->join('orders', 'order_items.order_id', '=', 'orders.id')
            ->leftJoin('products', 'order_items.product_id', '=', 'products.id')
            ->leftJoin('categories', 'products.category_id', '=', 'categories.id')
            ->where('orders.status', '!=', 'cancelled')
            ->when($startDate && $endDate, function ($q) use ($startDate, $endDate) {
                $q->whereBetween('orders.created_at', [$startDate, $endDate]);
            })
            ->select(
                'order_items.product_name',
                'products.id as product_id',
                'products.image',
                'categories.name as category_name',
                DB::raw('SUM(order_items.quantity) as total_quantity'),
                DB::raw('SUM(order_items.total_price) as total_revenue')
            )
            ->groupBy('order_items.product_name', 'products.id', 'products.image', 'categories.name')
            ->orderByDesc('total_quantity')
            ->orderByDesc('total_revenue')
            ->take(5)
            ->get()
            ->map(function ($item) {
                $imageUrl = 'https://images.unsplash.com/photo-1526170375885-4d8ecf77b99f?w=400&auto=format&fit=crop&q=80';
                if (! empty($item->image)) {
                    if (filter_var($item->image, FILTER_VALIDATE_URL) || str_starts_with($item->image, 'http://') || str_starts_with($item->image, 'https://')) {
                        $imageUrl = $item->image;
                    } else {
                        $imageUrl = asset('storage/'.$item->image);
                    }
                }

                return [
                    'product_id' => $item->product_id,
                    'name' => $item->product_name,
                    'image_url' => $imageUrl,
                    'category_name' => $item->category_name ?? 'Chưa phân loại',
                    'quantity' => (int) $item->total_quantity,
                    'revenue' => (float) $item->total_revenue,
                ];
            });

        // Hỗ trợ API Queries: Trả về JSON khi gọi qua API (/api/statistics) hoặc client có Header Accept: application/json
        if ($request->wantsJson() || $request->is('api/*')) {
            return response()->json([
                'success' => true,
                'message' => 'Lấy dữ liệu thống kê thành công',
                'data' => [
                    'range' => $range,
                    'range_label' => $rangeLabel,
                    'total_revenue' => $totalRevenue,
                    'total_orders' => $totalOrders,
                    'total_inventory_stock' => $totalInventoryStock,
                    'total_products' => $totalProducts,
                    'total_customers' => $totalCustomers,
                    'status_counts' => [
                        'completed' => $ordersCompleted,
                        'processing' => $ordersProcessing,
                        'pending' => $ordersPending,
                        'cancelled' => $ordersCancelled,
                    ],
                    'order_status_stats' => $orderStatusStats,
                    'top_5_products' => $topProductsTable,
                    'top_customers' => $topCustomers,
                    'chart_stats' => $chartStats,
                ],
            ]);
        }

        return view('statistics.index', compact(
            'range',
            'fromDate',
            'toDate',
            'rangeLabel',
            'chartTitle',
            'chartSubtitle',
            'chartStats',
            'maxChartRevenue',
            'totalRevenue',
            'totalOrders',
            'totalInventoryStock',
            'totalProducts',
            'totalCustomers',
            'ordersPending',
            'ordersProcessing',
            'ordersCompleted',
            'ordersCancelled',
            'outOfStockCount',
            'lowStockCount',
            'recentOrders',
            'categoryStats',
            'topCustomers',
            'monthlyStats',
            'maxMonthlyRevenue',
            'categorySales',
            'totalCategoryRevenue',
            'orderStatusStats',
            'topProducts10',
            'topProducts5',
            'topProductsTable'
        ));
    }
}
