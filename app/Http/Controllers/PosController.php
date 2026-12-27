<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\Customer;
use App\Models\Warehouse;
use App\Models\Sale;
use App\Models\SaleItem;
use App\Models\StockMovement;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class PosController extends Controller
{
    // 1. Onyesha skrini ya POS
    public function index()
    {
        $products = Product::where('stock_quantity', '>', 0)->get();
        $customers = Customer::all();
        $warehouses = Warehouse::all();

        // Kutengeneza Invoice Number ya kipekee ya POS
        $sale_no = 'POS-' . strtoupper(uniqid());
        return view('pos.index', compact('products', 'customers', 'warehouses', 'sale_no'));
    }

    // 2. Hifadhi mauzo ya haraka kutoka POS
    public function store(Request $request)
    {
        $request->validate([
            // 'customer_id' => 'required|exists:customers,id',
            'warehouse_id' => 'required|exists:warehouses,id',
            'items' => 'required|array|min:1',
            'items.*.product_id' => 'required|exists:products,id',
            'items.*.quantity' => 'required|integer|min:1',
        ]);

        DB::beginTransaction();
        try {
            $total_amount = 0;
            $items_to_save = [];

            // Pitia bidhaa zote zilizopo kwenye kikapu (Cart)
            foreach ($request->items as $itemData) {
                $product = Product::find($itemData['product_id']);
                $qty = intval($itemData['quantity']);
                $price = floatval($product->selling_price);
                $subtotal = $qty * $price;

                // 1. Hakikisha stoki kuu inatosha
                if ($product->stock_quantity < $qty) {
                    DB::rollBack();
                    return response()->json(['success' => false, 'message' => "Stoki haitoshi kwa ajili ya: {$product->name}"], 400);
                }

                // 2. Hakikisha stoki ya ghala teule inatosha
                $pivot = DB::table('product_warehouse')
                    ->where('product_id', $product->id)
                    ->where('warehouse_id', $request->warehouse_id)
                    ->first();

                if (!$pivot || $pivot->stock < $qty) {
                    DB::rollBack();
                    $wName = Warehouse::find($request->warehouse_id)->name;
                    return response()->json(['success' => false, 'message' => "Stoki haitoshi kwenye ghala la [{$wName}] kwa ajili ya: {$product->name}"], 400);
                }

                $total_amount += $subtotal;

                $items_to_save[] = [
                    'product_id' => $product->id,
                    'quantity' => $qty,
                    'selling_price' => $price,
                    'subtotal' => $subtotal,
                    'warehouse_id' => $request->warehouse_id
                ];
            }

            // Hesabu kodi (18% VAT) na Grand Total

            // Inasoma tax kutoka kwenye fomu, isipopatikana inaweka 0
            $tax_percentage = floatval($request->tax_percentage ?? 0);
            $tax = ($total_amount * $tax_percentage) / 100;
            $discount = floatval($request->discount ?? 0);
            $grand_total = ($total_amount + $tax) - $discount;

            // 3. Tengeneza rekodi ya mauzo (Sale)
            $sale = Sale::create([
                'sale_no' => 'POS-' . date('Ymd') . '-' . rand(1000, 9999),
                'user_id' => auth()->user()->id,
                'customer_id' => $request->customer_id,
                'sale_date' => date('Y-m-d'),
                'total_amount' => $total_amount,
                'tax' => $tax,
                'discount' => $discount,
                'grand_total' => $grand_total,
                'status' => 'COMPLETED', // POS mara nyingi mauzo yanakamilika hapo hapo
                'notes' => 'Mauzo ya haraka kupitia skrini ya POS.',
            ]);

            // 4. Hifadhi bidhaa, kata stoki na rekodi mwenendo
            foreach ($items_to_save as $item) {
                $item['sale_id'] = $sale->id;
                SaleItem::create($item);

                // Punguza stoki kuu
                Product::find($item['product_id'])->decrement('stock_quantity', $item['quantity']);

                // Punguza stoki ya ghala husika
                DB::table('product_warehouse')
                    ->where('product_id', $item['product_id'])
                    ->where('warehouse_id', $request->warehouse_id)
                    ->decrement('stock', $item['quantity']);

                // Rekodi Stock Movement
                StockMovement::create([
                    'product_id' => $item['product_id'],
                    'warehouse_id' => $request->warehouse_id,
                    'quantity' => $item['quantity'],
                    'type' => 'OUT',
                    'reference_no' => $sale->sale_no,
                    'user_id' => auth()->user()->id ?? 1,
                ]);
            }

            DB::commit();
            return response()->json([
                'success' => true,
                'message' => 'Mauzo yamekamilika kikamilifu!',
                'redirect_url' => route('pos.index', $sale->id) // Inapeleka kwenye ankara baada ya kukamilisha
            ]);

        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json(['success' => false, 'message' => 'Kosa lilitokea: ' . $e->getMessage()], 500);
        }
    }

    // 3. Onyesha muhtasari wa mauzo ya POS (Kwa mfano, kwenye ukurasa wa Overview)
    public function overview()
    {
        // 1. Pata mauzo yote ya POS pekee (Yanayoanza na herufi 'POS-')
        $posSalesQuery = Sale::where('sale_no', 'LIKE', 'POS-%');

        // 2. Hesabu Jumla Kuu ya mauzo yote (Lifetime POS Balance)
        $totalBalance = (clone $posSalesQuery)->where('status', 'COMPLETED')->sum('grand_total');

        // 3. Hesabu ya Mauzo ya Leo (Daily)
        $dailySales = (clone $posSalesQuery)
            ->whereDate('sale_date', Carbon::today())
            ->where('status', 'COMPLETED')
            ->sum('grand_total');

        // 4. Hesabu ya Mauzo ya Wiki Hii (Weekly)
        $weeklySales = (clone $posSalesQuery)
            ->whereBetween('sale_date', [Carbon::now()->startOfWeek(), Carbon::now()->endOfWeek()])
            ->where('status', 'COMPLETED')
            ->sum('grand_total');

        // 5. Hesabu ya Mauzo ya Mwezi Huu (Monthly)
        $monthlySales = (clone $posSalesQuery)
            ->whereMonth('sale_date', Carbon::now()->month)
            ->whereYear('sale_date', Carbon::now()->year)
            ->where('status', 'COMPLETED')
            ->sum('grand_total');

        // 6. Pata muamala wa mwisho kabisa uliokamilika (Last Transaction)
        $lastSale = (clone $posSalesQuery)
            ->where('status', 'COMPLETED')
            ->latest('id')
            ->first();

        // 7. Orodha ya miamala yote ya POS (Paginating for the table)
        $transactions = (clone $posSalesQuery)
            ->with('customer') // Inapakia uhusiano wa mteja kama upo
            ->latest()
            ->paginate(10);

        return view('pos.overviewdashboard', compact(
            'totalBalance',
            'dailySales',
            'weeklySales',
            'monthlySales',
            'lastSale',
            'transactions'
        ));
    }
}
