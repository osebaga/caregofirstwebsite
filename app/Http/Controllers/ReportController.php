<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use App\Models\Purchase;
use App\Models\Sale;
use App\Models\Warehouse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ReportController extends Controller
{
  public function stockIndex(Request $request)
{
    $warehouseId = $request->warehouse_id;
    $categoryId = $request->category_id;
    $search = $request->search;

    $warehouses = Warehouse::all();
    $categories = Category::all();

    // Swala kuu - Tunatumia withSum kupata jumla ya stoki kutoka maghala yote
    $query = Product::with(['category', 'warehouses'])->withSum('warehouses as total_warehouse_stock', 'product_warehouse.stock');

    if ($search) {
        $query->where(function($q) use ($search) {
            $q->where('name', 'LIKE', '%' . $search . '%')
              ->orWhere('sku', 'LIKE', '%' . $search . '%');
        });
    }

    if ($warehouseId) {
        $query->whereHas('warehouses', function ($q) use ($warehouseId) {
            $q->where('warehouse_id', $warehouseId);
        });
    }

    if ($categoryId) {
        $query->where('category_id', $categoryId);
    }

    $products = $query->paginate(15)->withQueryString();

    // Kadi za juu za takwimu
    $totalItems = Product::count();
    $lowStockCount = Product::where('stock_quantity', '<=', 10)->count();
    $totalStockValueCost = Product::selectRaw('SUM(stock_quantity * purchase_price) as total_cost')->first()->total_cost ?? 0;
    $totalStockValueRetail = Product::selectRaw('SUM(stock_quantity * selling_price) as total_retail')->first()->total_retail ?? 0;

    // FIX: Hakikisha `products.id` iko kwenye Group By na tunajumlisha kutoka kwenye pivot table (product_warehouse)
    $categoryChartData = DB::table('products')
        ->join('categories', 'products.category_id', '=', 'categories.id')
        ->join('product_warehouse', 'products.id', '=', 'product_warehouse.product_id')
        ->select('categories.name as label', DB::raw('SUM(product_warehouse.stock) as total_stock'))
        ->groupBy('categories.id', 'categories.name')
        ->get();

    $warehouseChartData = DB::table('product_warehouse')
        ->join('warehouses', 'product_warehouse.warehouse_id', '=', 'warehouses.id')
        ->select('warehouses.name as label', DB::raw('SUM(product_warehouse.stock) as total_stock'))
        ->groupBy('warehouses.id', 'warehouses.name')
        ->get();

    return view('reports.stock', compact(
        'products', 'warehouses', 'categories', 'totalItems', 'lowStockCount',
        'totalStockValueCost', 'totalStockValueRetail', 'warehouseId', 'categoryId',
        'search', 'categoryChartData', 'warehouseChartData'
    ));
}


public function salesIndex(Request $request)
    {
        $startDate = $request->get('start_date', now()->startOfMonth()->format('Y-m-d'));
        $endDate = $request->get('end_date', now()->endOfMonth()->format('Y-m-d'));
        $search = $request->get('search');

        // Base Query
        $query = Sale::with(['customer', 'products'])
            ->whereBetween('sale_date', [$startDate, $endDate]);

        if ($search) {
            $query->where(function($q) use ($search) {
                $q->where('sale_no', 'LIKE', '%' . $search . '%')
                  ->orWhereHas('customer', function($custQ) use ($search) {
                      $custQ->where('name', 'LIKE', '%' . $search . '%');
                  });
            });
        }

        // Get paginated results for the table
        $sales = $query->latest()->paginate(15)->withQueryString();

        // Calculate Overview KPIs within the selected date range
        $kpiQuery = Sale::whereBetween('sale_date', [$startDate, $endDate]);

        $totalSales = $kpiQuery->sum('grand_total');
        $totalOrders = $kpiQuery->count();
        $totalTax = $kpiQuery->sum('tax') ?? 0;

        // Paid vs Pending status breakdown
        $totalPaid = $kpiQuery->where('status', 'COMPLETED')->sum('grand_total');
        $totalUnpaid = $kpiQuery->where('status', 'DRAFT')->sum('grand_total');

        return view('reports.sales', compact(
            'sales', 'startDate', 'endDate', 'search',
            'totalSales', 'totalOrders', 'totalTax', 'totalPaid', 'totalUnpaid'
        ));
    }

public function purchasesIndex(Request $request)
    {
        $startDate = $request->start_date ?? now()->startOfMonth()->format('Y-m-d');
        $endDate = $request->end_date ?? now()->endOfMonth()->format('Y-m-d');
        $search = $request->search;

        // Base Query joining vendor supplier details
        $query = Purchase::with(['supplier']) // Assuming relationship to Supplier model exists
            ->whereBetween('purchase_date', [$startDate, $endDate]);

        if ($search) {
            $query->where(function($q) use ($search) {
                $q->where('purchase_no', 'LIKE', '%' . $search . '%')
                  ->orWhereHas('supplier', function($supQ) use ($search) {
                      $supQ->where('name', 'LIKE', '%' . $search . '%');
                  });
            });
        }

        $purchases = $query->latest()->paginate(15)->withQueryString();

        // Calculate KPI summaries
        $kpiQuery = Purchase::whereBetween('purchase_date', [$startDate, $endDate]);

        $totalProcurementCost = $kpiQuery->sum('grand_total');
        $totalOrders = $kpiQuery->count();
        $totalPaidOut = $kpiQuery->where('status', 'COMPLETED')->sum('grand_total');
        $totalSupplierDebt = $kpiQuery->where('status', 'DRAFT')->sum('grand_total');

        return view('reports.purchases', compact(
            'purchases', 'startDate', 'endDate', 'search',
            'totalProcurementCost', 'totalOrders', 'totalPaidOut', 'totalSupplierDebt'
        ));
    }
}
