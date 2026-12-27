<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Purchase;
use App\Models\StockMovement;
use App\Models\Category;
use App\Models\Warehouse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $warehouses = Warehouse::all();
        $warehouseId = $request->input('warehouse_id');
        $dateRange = $request->input('date_range', 'this_year');

        // 1. ZINGATIA MUDA KWA HARAKA
        $startDate = null;
        $endDate = Carbon::now()->endOfDay();

// 1. Msingi wa Mahesabu ya Muda (Date Filter Utility)
    $queryDates = function($q) use ($dateRange, $startDate, $endDate) {
        if ($dateRange == 'today') {
            return $q->whereDate('created_at', now()->toDateString());
        } elseif ($dateRange == 'yesterday') {
            return $q->whereDate('created_at', now()->subDay()->toDateString());
        } elseif ($dateRange == 'this_week') {
            return $q->whereBetween('created_at', [now()->startOfWeek(), now()->endOfWeek()]);
        } elseif ($dateRange == 'last_7_days') {
            return $q->whereBetween('created_at', [now()->subDays(7), now()->endOfDay()]);
        } elseif ($dateRange == 'custom' && $startDate && $endDate) {
            return $q->whereBetween('created_at', [$startDate . ' 00:00:00', $endDate . ' 23:59:59']);
        }
        // default 'this_year'
        return $q->whereYear('created_at', now()->year);
    };

        // ==========================================================
        // OPTIMIZATION: KADI ZOTE ZINAPIGWA KWA QUERY MOJA KILA MOJA
        // ==========================================================

        $totalProducts = Product::count();

        // Stoki ya jumla - Kutumia SQL direct badala ya Eloquent loops
        $totalStock = DB::table('product_warehouse')
            ->when($warehouseId, function($q) use ($warehouseId) {
                return $q->where('warehouse_id', $warehouseId);
            })->sum('stock') ?? 0;

        // Kurekebisha Low Stock Count (Hii ndio ilikuwa inachelewesha mfumo!)
        // Inatafuta ID pekee kwa kutumia SQL subquery haraka sana
        $lowStockCount = DB::table('products as p')
            ->leftJoin('product_warehouse as pw', 'p.id', '=', 'pw.product_id')
            ->select('p.id', 'p.reorder_level', DB::raw('SUM(pw.stock) as total_stock'))
            ->when($warehouseId, function($q) use ($warehouseId) {
                return $q->where('pw.warehouse_id', $warehouseId);
            })
            ->groupBy('p.id', 'p.reorder_level')
            ->havingRaw('COALESCE(SUM(pw.stock), 0) <= p.reorder_level')
            ->get()
            ->count();

        // Total Purchases
        $purchasesQuery = Purchase::where('status', 'RECEIVED');
        if ($startDate) $purchasesQuery->whereBetween('purchase_date', [$startDate, $endDate]);
        if ($warehouseId) {
            $purchasesQuery->whereExists(function ($q) use ($warehouseId) {
                $q->select(DB::raw(1))->from('purchase_items')
                  ->whereRaw('purchase_items.purchase_id = purchases.id')
                  ->where('warehouse_id', $warehouseId);
            });
        }
        $totalPurchases = $purchasesQuery->sum('grand_total') ?? 0;

        // Total Sales
        $salesQuery = DB::table('sales');
        if ($startDate) $salesQuery->whereBetween('created_at', [$startDate, $endDate]);
        if ($warehouseId) {
            $salesQuery->whereExists(function ($q) use ($warehouseId) {
                $q->select(DB::raw(1))->from('sale_items')
                  ->whereRaw('sale_items.sale_id = sales.id')
                  ->where('sale_items.warehouse_id', $warehouseId);
            });
        }
        $totalSales = $salesQuery->sum('grand_total') ?? 0;

        // ==========================================================
        // DATA ZA JEDWALI (ZINAWEKEWA LIMIT YA 5 TU ILI ISIPAKIE ZOTE)
        // ==========================================================

        // Low Stock Products Table - Kutumia Eager Loading ya bidhaa 5 tu
        $lowStockProducts = Product::select('id', 'name', 'reorder_level')
            ->withSum(['warehouses as total_current_stock' => function($q) use ($warehouseId) {
                if ($warehouseId) $q->where('product_warehouse.warehouse_id', $warehouseId);
            }], 'product_warehouse.stock')
            ->get()
            ->filter(function ($product) {
                return ($product->total_current_stock ?? 0) <= $product->reorder_level;
            })->take(10);

            // LOGIC YA EXPENSES (MATUMIZI)
    $totalExpenses = DB::table('expenses')
        ->when($warehouseId, function($q) use ($warehouseId) {
            return $q->where('warehouse_id', $warehouseId);
        })
        ->where(function($q) use ($queryDates) { $queryDates($q); })
        ->sum('amount');

    $netSales = $totalSales; // Unaweza kuweka punguzo kama lipo: $totalSales - $discounts

    // MAHEDHABU MAPYA YA FAIDA: Mauzo - (Manunuzi + Matumizi)
    $calculatedProfitLoss = $netSales - ($totalPurchases + $totalExpenses);


        // Recent Activities - Limit ya 6
        $recentActivities = StockMovement::with('product:id,name') // Vuta ID na Name pekee ya bidhaa
            ->when($warehouseId, function($q) use ($warehouseId) {
                return $q->where('warehouse_id', $warehouseId);
            })
            ->when($startDate, function($q) use ($startDate, $endDate) {
                return $q->whereBetween('created_at', [$startDate, $endDate]);
            })
            ->latest()->take(6)->get();

        // ==========================================================
        // DATA ZA GRAFU (MONTHLY SALES VS PURCHASES)
        // ==========================================================
        $months = ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'];
        $monthlySales = array_fill(0, 12, 0);
        $monthlyPurchases = array_fill(0, 12, 0);
        $currentYear = $startDate ? Carbon::parse($startDate)->year : Carbon::now()->year;

        $salesData = DB::table('sales')
            ->select(DB::raw('MONTH(created_at) as month'), DB::raw('SUM(grand_total) as total'))
            ->whereYear('created_at', $currentYear);
        if ($warehouseId) {
            $salesData->whereExists(function ($q) use ($warehouseId) {
                $q->select(DB::raw(1))->from('sale_items')
                  ->whereRaw('sale_items.sale_id = sales.id')->where('warehouse_id', $warehouseId);
            });
        }
        foreach ($salesData->groupBy(DB::raw('MONTH(created_at)'))->get() as $data) {
            $monthlySales[$data->month - 1] = (float)$data->total;
        }

        $purchasesData = DB::table('purchases')
            ->select(DB::raw('MONTH(purchase_date) as month'), DB::raw('SUM(grand_total) as total'))
            ->where('status', 'RECEIVED')
            ->whereYear('purchase_date', $currentYear);
        if ($warehouseId) {
            $purchasesData->whereExists(function ($q) use ($warehouseId) {
                $q->select(DB::raw(1))->from('purchase_items')
                  ->whereRaw('purchase_items.purchase_id = purchases.id')->where('warehouse_id', $warehouseId);
            });
        }
        foreach ($purchasesData->groupBy(DB::raw('MONTH(purchase_date)'))->get() as $data) {
            $monthlyPurchases[$data->month - 1] = (float)$data->total;
        }

        // B. Top Categories (Sasa inahesabu haraka kwa sub-queries)
        $categoriesData = Category::select('id', 'name')
            ->withCount(['products' => function($q) use ($warehouseId) {
                if ($warehouseId) {
                    $q->whereHas('warehouses', function($w) use ($warehouseId) {
                        $w->where('warehouse_id', $warehouseId);
                    });
                }
            }])
            ->orderBy('products_count', 'desc')->take(5)->get();

    $warehouseChartData = DB::table('product_warehouse')
        ->join('warehouses', 'product_warehouse.warehouse_id', '=', 'warehouses.id')
        ->select('warehouses.name as label', DB::raw('SUM(product_warehouse.stock) as total_stock'))
        ->groupBy('warehouses.id', 'warehouses.name')
        ->get();

        return view('dashboard.dashboard', [
            'warehouseChartData' => $warehouseChartData,
            'warehouses' => $warehouses,
            'totalProducts' => $totalProducts,
            'totalStock' => $totalStock,
            'lowStockCount' => $lowStockCount,
            'totalPurchases' => $totalPurchases,
            'totalSales' => $totalSales,
            'netSales' => $totalSales,
            'profitLoss' => $totalSales - $totalPurchases,
            'lowStockProducts' => $lowStockProducts,
            'recentActivities' => $recentActivities,
            'months' => $months,
            'monthlySales' => $monthlySales,
            'monthlyPurchases' => $monthlyPurchases,
            'categoryNames' => $categoriesData->pluck('name')->toArray(),
            'categoryProductCounts' => $categoriesData->pluck('products_count')->toArray(),
            'totalExpenses' => $totalExpenses,
            'calculatedProfitLoss' => $calculatedProfitLoss,
        ]);
    }
}
