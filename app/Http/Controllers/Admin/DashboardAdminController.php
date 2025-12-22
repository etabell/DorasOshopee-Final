<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Product;
use App\Models\Employee;
use App\Models\Category;
use App\Models\StockIn;
use App\Models\Order;
use App\Models\OrderDetail;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class DashboardAdminController extends Controller
{
    public function index()
    {
        // Check if user is authenticated and is admin
        if (!Auth::check()) {
            return redirect()->route('login');
        }

        // Check if user is admin
        if (Auth::user()->Role !== 'Admin') {
            abort(403, 'Unauthorized access. Admin role required.');
        }

        // Get authenticated user
        $user = Auth::user();
        $today = Carbon::today();
        
        // Get employee details if available
        $employeeName = $user->Username ?? 'Administrator';
        $employeeId = $user->EmployeeID ?? null;
        
        if ($employeeId) {
            $employee = Employee::where('EmployeeID', $employeeId)->first();
            if ($employee) {
                // Format employee name like in your EmployeeController
                $firstName = $employee->EmployeeFName ?? '';
                $middleName = $employee->EmployeeMName ? $employee->EmployeeMName . ' ' : '';
                $lastName = $employee->EmployeeLName ?? '';
                $employeeName = trim("{$firstName} {$middleName}{$lastName}");
            }
        }

        // ===== GET COMPREHENSIVE DASHBOARD DATA =====
        
        // 1. Basic Product Statistics
        $totalProducts = Product::count();
        $lowStock = Product::where('StockQty', '<', 20)->count();
        $outOfStock = Product::where('StockQty', '<=', 0)->count();
        
        // 2. Inventory Status
        $healthyStock = Product::where('StockQty', '>', 20)->count();
        $warningStock = Product::whereBetween('StockQty', [11, 20])->count();
        $criticalStock = Product::whereBetween('StockQty', [1, 10])->count();
        
        // 3. Expiry Management
        $nearExpiry = StockIn::whereNotNull('ExpirationDate')
            ->whereDate('ExpirationDate', '<=', Carbon::now()->addDays(30))
            ->whereDate('ExpirationDate', '>', Carbon::now())
            ->distinct('ProductID')
            ->count('ProductID');
        
        // 4. Today's Sales Performance
        $todayOrderIds = Order::whereDate('OrderDateTime', $today)
            ->where('OrderStatus', 'Completed')
            ->pluck('OrderID')
            ->toArray();
        
        $stockOutToday = 0;
        $todayRevenue = 0;
        
        if (!empty($todayOrderIds)) {
            $stockOutToday = OrderDetail::whereIn('OrderID', $todayOrderIds)
                ->sum('OrderQty') ?? 0;
            
            // Calculate today's revenue from completed orders
            $todayRevenue = Order::whereIn('OrderID', $todayOrderIds)
                ->sum('GrandTotal') ?? 0;
        }
        
        // 5. Monthly Performance
        $monthStart = Carbon::now()->startOfMonth();
        $monthEnd = Carbon::now()->endOfMonth();
        
        $monthlyOrderIds = Order::whereBetween('OrderDateTime', [$monthStart, $monthEnd])
            ->where('OrderStatus', 'Completed')
            ->pluck('OrderID')
            ->toArray();
        
        $monthlyUnitsSold = 0;
        $monthlyRevenue = 0;
        
        if (!empty($monthlyOrderIds)) {
            $monthlyUnitsSold = OrderDetail::whereIn('OrderID', $monthlyOrderIds)
                ->sum('OrderQty') ?? 0;
            
            $monthlyRevenue = Order::whereIn('OrderID', $monthlyOrderIds)
                ->sum('GrandTotal') ?? 0;
        }
        
        // 6. Top Performing Products (Last 30 Days)
        $thirtyDaysAgo = Carbon::now()->subDays(30);
        $topProductOrderIds = Order::where('OrderDateTime', '>=', $thirtyDaysAgo)
            ->where('OrderStatus', 'Completed')
            ->pluck('OrderID')
            ->toArray();
        
        $topProducts = collect([]);
        
        if (!empty($topProductOrderIds)) {
            $topProducts = OrderDetail::select(
                    'products.ProductID',
                    'products.ProductName',
                    'products.SKUNumber',
                    'products.StockQty',
                    'categories.CategoryName',
                    DB::raw('SUM(order_details.OrderQty) as total_sold')
                )
                ->join('products', 'order_details.ProductID', '=', 'products.ProductID')
                ->leftJoin('categories', 'products.CategoryID', '=', 'categories.CategoryID')
                ->whereIn('order_details.OrderID', $topProductOrderIds)
                ->groupBy(
                    'products.ProductID',
                    'products.ProductName',
                    'products.SKUNumber',
                    'products.StockQty',
                    'categories.CategoryName'
                )
                ->orderBy('total_sold', 'DESC')
                ->limit(5)
                ->get();
        }
        
        // 7. Category Performance
        $categories = Category::all();
        $categoryPerformance = [];
        
        foreach ($categories as $category) {
            $productIds = Product::where('CategoryID', $category->CategoryID)
                ->pluck('ProductID')
                ->toArray();
            
            if (!empty($productIds) && !empty($monthlyOrderIds)) {
                $categorySold = OrderDetail::whereIn('ProductID', $productIds)
                    ->whereIn('OrderID', $monthlyOrderIds)
                    ->sum('OrderQty') ?? 0;
                
                if ($categorySold > 0) {
                    $categoryPerformance[] = [
                        'name' => $category->CategoryName,
                        'sold' => $categorySold
                    ];
                }
            }
        }

        // Prepare comprehensive stats array
        $stats = [
            'totalProducts' => $totalProducts,
            'lowStock' => $lowStock,
            'outOfStock' => $outOfStock,
            'healthyStock' => $healthyStock,
            'warningStock' => $warningStock,
            'criticalStock' => $criticalStock,
            'nearExpiry' => $nearExpiry,
            'stockOutToday' => $stockOutToday,
            'todayRevenue' => $todayRevenue,
            'monthlyUnitsSold' => $monthlyUnitsSold,
            'monthlyRevenue' => $monthlyRevenue,
        ];

        return view('admin.dashboard', [
            'user' => $user,
            'employeeName' => $employeeName,
            'employeeId' => $employeeId,
            'today' => $today,
            'stats' => $stats,
            'topProducts' => $topProducts,
            'categories' => $categories,
            'categoryPerformance' => $categoryPerformance,
        ]);
    }

    // API endpoint for real-time dashboard data
    public function getDashboardData(Request $request)
    {
        // Check if user is authenticated and is admin
        if (!Auth::check() || Auth::user()->Role !== 'Admin') {
            return response()->json(['error' => 'Unauthorized'], 401);
        }

        $date = $request->get('date', date('Y-m-d'));
        $carbonDate = Carbon::parse($date);
        
        // ===== 1. SALES TREND (Last 7 days) =====
        $salesTrendLabels = [];
        $salesTrendData = [];
        $revenueTrendData = [];
        
        for ($i = 6; $i >= 0; $i--) {
            $day = $carbonDate->copy()->subDays($i);
            $dayDate = $day->format('Y-m-d');
            $dayLabel = $day->format('D');
            $salesTrendLabels[] = $dayLabel;

            // Get sales for this day
            $dayOrderIds = Order::whereDate('OrderDateTime', $dayDate)
                ->where('OrderStatus', 'Completed')
                ->pluck('OrderID')
                ->toArray();
            
            $dailyQuantity = 0;
            $dailyRevenue = 0;
            
            if (!empty($dayOrderIds)) {
                $dailyQuantity = OrderDetail::whereIn('OrderID', $dayOrderIds)
                    ->sum('OrderQty') ?? 0;
                
                $dailyRevenue = Order::whereIn('OrderID', $dayOrderIds)
                    ->sum('GrandTotal') ?? 0;
            }

            $salesTrendData[] = (int) $dailyQuantity;
            $revenueTrendData[] = (float) $dailyRevenue;
        }

        // ===== 2. TOP PERFORMING PRODUCTS (Last 30 days) =====
        $thirtyDaysAgo = $carbonDate->copy()->subDays(30)->format('Y-m-d');
        
        $recentOrderIds = Order::where('OrderDateTime', '>=', $thirtyDaysAgo)
            ->where('OrderStatus', 'Completed')
            ->pluck('OrderID')
            ->toArray();
        
        $topProducts = [];
        
        if (!empty($recentOrderIds)) {
            $topProducts = OrderDetail::select(
                    'products.ProductID',
                    'products.ProductName',
                    'products.SKUNumber',
                    'products.StockQty',
                    'categories.CategoryName',
                    DB::raw('SUM(order_details.OrderQty) as total_sold')
                )
                ->join('products', 'order_details.ProductID', '=', 'products.ProductID')
                ->leftJoin('categories', 'products.CategoryID', '=', 'categories.CategoryID')
                ->whereIn('order_details.OrderID', $recentOrderIds)
                ->groupBy(
                    'products.ProductID',
                    'products.ProductName',
                    'products.SKUNumber',
                    'products.StockQty',
                    'categories.CategoryName'
                )
                ->orderBy('total_sold', 'DESC')
                ->limit(10)
                ->get()
                ->map(function($item) {
                    return [
                        'id' => $item->ProductID,
                        'name' => $item->ProductName,
                        'sku' => $item->SKUNumber ?? 'N/A',
                        'category' => $item->CategoryName ?? 'N/A',
                        'sold' => (int) $item->total_sold,
                        'revenue' => 0,
                        'stock' => $item->StockQty
                    ];
                });
        }
        
        // If no sales data, show products with highest stock
        if (empty($topProducts)) {
            $topProducts = Product::select('products.*', 'categories.CategoryName')
                ->leftJoin('categories', 'products.CategoryID', '=', 'categories.CategoryID')
                ->orderBy('StockQty', 'DESC')
                ->limit(10)
                ->get()
                ->map(function($product) {
                    return [
                        'id' => $product->ProductID,
                        'name' => $product->ProductName,
                        'sku' => $product->SKUNumber ?? 'N/A',
                        'category' => $product->CategoryName ?? 'N/A',
                        'sold' => 0,
                        'revenue' => 0,
                        'stock' => $product->StockQty
                    ];
                });
        }

        // ===== 3. CATEGORY PERFORMANCE (This month) =====
        $categoryPerformanceLabels = [];
        $categoryPerformanceData = [];
        
        $monthStart = $carbonDate->copy()->startOfMonth()->format('Y-m-d');
        $monthEnd = $carbonDate->copy()->endOfMonth()->format('Y-m-d');
        
        $monthOrderIds = Order::whereBetween('OrderDateTime', [$monthStart, $monthEnd])
            ->where('OrderStatus', 'Completed')
            ->pluck('OrderID')
            ->toArray();
        
        if (!empty($monthOrderIds)) {
            $categorySales = OrderDetail::select(
                    'categories.CategoryID',
                    'categories.CategoryName',
                    DB::raw('SUM(order_details.OrderQty) as total_sold')
                )
                ->join('products', 'order_details.ProductID', '=', 'products.ProductID')
                ->join('categories', 'products.CategoryID', '=', 'categories.CategoryID')
                ->whereIn('order_details.OrderID', $monthOrderIds)
                ->groupBy('categories.CategoryID', 'categories.CategoryName')
                ->orderBy('total_sold', 'DESC')
                ->get();
            
            foreach ($categorySales as $category) {
                if ($category->total_sold > 0) {
                    $categoryPerformanceLabels[] = $category->CategoryName;
                    $categoryPerformanceData[] = (int) $category->total_sold;
                }
            }
        }
        
        // If no category sales data
        if (empty($categoryPerformanceLabels)) {
            $categoryPerformanceLabels = ['No Sales This Month'];
            $categoryPerformanceData = [0];
        }

        // ===== 4. INVENTORY STATUS =====
        $healthyStock = Product::where('StockQty', '>', 20)->count();
        $warningStock = Product::whereBetween('StockQty', [11, 20])->count();
        $criticalStock = Product::whereBetween('StockQty', [1, 10])->count();
        $outOfStock = Product::where('StockQty', '<=', 0)->count();
        
        $inventoryStatusData = [
            (int) $healthyStock,
            (int) $warningStock,
            (int) $criticalStock,
            (int) $outOfStock
        ];

        // ===== 5. TODAY'S PERFORMANCE =====
        $todayOrderIds = Order::whereDate('OrderDateTime', $date)
            ->where('OrderStatus', 'Completed')
            ->pluck('OrderID')
            ->toArray();
        
        $stockOutToday = 0;
        $todayRevenue = 0;
        
        if (!empty($todayOrderIds)) {
            $stockOutToday = OrderDetail::whereIn('OrderID', $todayOrderIds)
                ->sum('OrderQty') ?? 0;
            
            $todayRevenue = Order::whereIn('OrderID', $todayOrderIds)
                ->sum('GrandTotal') ?? 0;
        }

        // ===== 6. MONTHLY PERFORMANCE =====
        $monthlyUnitsSold = 0;
        $monthlyRevenue = 0;
        
        if (!empty($monthOrderIds)) {
            $monthlyUnitsSold = OrderDetail::whereIn('OrderID', $monthOrderIds)
                ->sum('OrderQty') ?? 0;
            
            $monthlyRevenue = Order::whereIn('OrderID', $monthOrderIds)
                ->sum('GrandTotal') ?? 0;
        }

        // ===== COMPREHENSIVE STATS =====
        $stats = [
            'totalProducts' => Product::count(),
            'lowStock' => Product::where('StockQty', '<', 20)->count(),
            'outOfStock' => Product::where('StockQty', '<=', 0)->count(),
            'healthyStock' => $healthyStock,
            'warningStock' => $warningStock,
            'criticalStock' => $criticalStock,
            'nearExpiry' => StockIn::whereNotNull('ExpirationDate')
                ->whereDate('ExpirationDate', '<=', Carbon::now()->addDays(30))
                ->whereDate('ExpirationDate', '>', Carbon::now())
                ->distinct('ProductID')
                ->count('ProductID'),
            'stockOutToday' => $stockOutToday,
            'todayRevenue' => $todayRevenue,
            'monthlyUnitsSold' => $monthlyUnitsSold,
            'monthlyRevenue' => $monthlyRevenue,
        ];

        return response()->json([
            'stats' => $stats,
            'charts' => [
                'salesTrend' => [
                    'labels' => $salesTrendLabels,
                    'units' => $salesTrendData,
                    'revenue' => $revenueTrendData
                ],
                'categoryPerformance' => [
                    'labels' => $categoryPerformanceLabels,
                    'data' => $categoryPerformanceData
                ],
                'inventoryStatus' => [
                    'labels' => ['Healthy (>20)', 'Low (11-20)', 'Critical (1-10)', 'Out of Stock'],
                    'data' => $inventoryStatusData
                ]
            ],
            'topProducts' => $topProducts,
            'date' => $date,
            'timestamp' => now()->toDateTimeString()
        ]);
    }

    // Debug endpoint for troubleshooting
    public function debugData(Request $request)
    {
        if (!Auth::check() || Auth::user()->Role !== 'Admin') {
            return response()->json(['error' => 'Unauthorized'], 401);
        }

        $thirtyDaysAgo = Carbon::now()->subDays(30);
        
        // Check database connections
        $databaseChecks = [
            'total_products' => Product::count(),
            'total_orders' => Order::count(),
            'completed_orders' => Order::where('OrderStatus', 'Completed')->count(),
            'total_order_details' => OrderDetail::count(),
            'order_details_with_qty' => OrderDetail::where('OrderQty', '>', 0)->count(),
        ];

        // Check recent sales data
        $recentOrderIds = Order::where('OrderDateTime', '>=', $thirtyDaysAgo)
            ->where('OrderStatus', 'Completed')
            ->pluck('OrderID')
            ->toArray();
        
        $recentSalesData = [
            'recent_order_count' => count($recentOrderIds),
            'total_units_sold' => OrderDetail::whereIn('OrderID', $recentOrderIds)->sum('OrderQty') ?? 0,
            'sample_order_details' => OrderDetail::whereIn('OrderID', $recentOrderIds)
                ->with(['order', 'product'])
                ->limit(5)
                ->get()
                ->map(function($detail) {
                    return [
                        'order_id' => $detail->OrderID,
                        'product_id' => $detail->ProductID,
                        'product_name' => $detail->product->ProductName ?? 'Unknown',
                        'quantity' => $detail->OrderQty,
                        'order_status' => $detail->order->OrderStatus ?? 'Unknown'
                    ];
                })
        ];

        // Check sample data structure
        $sampleOrder = Order::with('orderDetails.product')->where('OrderStatus', 'Completed')->first();
        $sampleProduct = Product::with('category')->first();

        return response()->json([
            'database_status' => $databaseChecks,
            'recent_sales' => $recentSalesData,
            'sample_data' => [
                'order' => $sampleOrder ? [
                    'id' => $sampleOrder->OrderID,
                    'date' => $sampleOrder->OrderDateTime,
                    'status' => $sampleOrder->OrderStatus,
                    'total' => $sampleOrder->GrandTotal,
                    'details_count' => $sampleOrder->orderDetails->count(),
                    'details' => $sampleOrder->orderDetails->take(2)->map(function($detail) {
                        return [
                            'product_id' => $detail->ProductID,
                            'product_name' => $detail->product->ProductName ?? 'Unknown',
                            'quantity' => $detail->OrderQty
                        ];
                    })
                ] : null,
                'product' => $sampleProduct ? [
                    'id' => $sampleProduct->ProductID,
                    'name' => $sampleProduct->ProductName,
                    'stock' => $sampleProduct->StockQty,
                    'category' => $sampleProduct->category->CategoryName ?? 'None'
                ] : null
            ],
            'timestamp' => now()->toDateTimeString()
        ]);
    }
}