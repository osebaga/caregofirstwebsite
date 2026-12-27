<?php

namespace App\Http\Controllers;

use App\Models\Sale;
use App\Models\Customer;
use App\Models\Product;
use App\Models\Warehouse;
use App\Models\StockMovement;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class SaleController extends Controller
{
    public function index()
    {
        $sales = Sale::with('customer')->latest()->paginate(10);
        return view('sales.index', compact('sales'));
    }

    public function create()
    {
        $customers = Customer::all();
        $products = Product::all();
        $warehouses = Warehouse::all();

        // Kutengeneza Invoice Number ya muundo: SALE-20260001
        $latestSale = Sale::latest()->first();
        $nextId = $latestSale ? $latestSale->id + 1 : 1;
        $sale_no = 'SALE-' . date('Y') . str_pad($nextId, 4, '0', STR_PAD_LEFT);

        return view('sales.create', compact('customers', 'products', 'warehouses', 'sale_no'));
    }

    public function store(Request $request)
    {
        $request->validate([
            // 'customer_id' => 'required|exists:customers,id',
            'sale_date' => 'required|date',
            'status' => 'required|in:COMPLETED,DRAFT',
            'items' => 'required|array|min:1',
            'items.*.product_id' => 'required|exists:products,id',
            'items.*.warehouse_id' => 'required|exists:warehouses,id',
            'items.*.quantity' => 'required|integer|min:1',
            'items.*.selling_price' => 'required|numeric|min:0',
        ]);

        DB::beginTransaction();
        try {
            // 1. Piga hesabu ya jumla za kifedha
            $totalAmount = 0;
            foreach ($request->items as $item) {
                $totalAmount += $item['quantity'] * $item['selling_price'];
            }

            $taxAmount = (float) $request->tax;
            $discount = (float) $request->discount;
            $grandTotal = ($totalAmount + $taxAmount) - $discount;

            // 2. Hifadhi Taarifa Kuu za Mauzo
            $sale = Sale::create([
                'sale_no' => $request->sale_no,
                'customer_id' => $request->customer_id ?? null, // Weka null kama hakuna mteja
                'user_id' => Auth::id(), // Atakayefanya mauzo
                'sale_date' => $request->sale_date,
                'total_amount' => $totalAmount,
                'tax' => $taxAmount,
                'discount' => $discount,
                'grand_total' => $grandTotal,
                'notes' => $request->notes,
                'status' => $request->status,
            ]);


            // 3. Hifadhi Bidhaa na Kusasisha Stoki Pande Zote Mbili
            foreach ($request->items as $item) {
                $subtotal = $item['quantity'] * $item['selling_price'];

                // Hifadhi kwenye sale_items table
                $sale->items()->create([
                    'product_id' => $item['product_id'],
                    'warehouse_id' => $item['warehouse_id'],
                    'quantity' => $item['quantity'],
                    'selling_price' => $item['selling_price'],
                    'subtotal' => $subtotal,
                ]);

                // MANTIKI MPYA YA STOKI: Kama mauzo yamekamilika (COMPLETED)
                if ($request->status === 'COMPLETED') {

                    // A. Hakikisha Bidhaa ipo na stoki yake ya jumla inatosha kwenye `products` table
                    $product = Product::find($item['product_id']);

                    if (!$product || $product->stock_quantity < $item['quantity']) {
                        DB::rollBack();
                        return redirect()->back()->withInput()->with('error', "Stoki ya jumla haitoshi kwa ajili ya: {$product->name} (Inapatikana: {$product->stock_quantity})");
                    }

                    // B. Hakikisha stoki ya ghala lililochaguliwa pia inatosha (product_warehouse)
                    $pivot = DB::table('product_warehouse')
                        ->where('product_id', $item['product_id'])
                        ->where('warehouse_id', $item['warehouse_id'])
                        ->first();

                    if (!$pivot || $pivot->stock < $item['quantity']) {
                        DB::rollBack();
                        $warehouseName = Warehouse::find($item['warehouse_id'])->name;
                        return redirect()->back()->withInput()->with('error', "Stoki haitoshi kwenye ghala la [{$warehouseName}] kwa ajili ya: {$product->name}");
                    }

                    // C. PUNGUZA STOKI KWENYE TABLES ZOTE MBILI

                    // 1. Punguza kwenye JEDWALI KUU la bidhaa (products table)
                    $product->decrement('stock_quantity', $item['quantity']);

                    // 2. Punguza kwenye JEDWALI LA PIVOT (product_warehouse table)
                    DB::table('product_warehouse')
                        ->where('product_id', $item['product_id'])
                        ->where('warehouse_id', $item['warehouse_id'])
                        ->decrement('stock', $item['quantity']);

                    // D. Rekodi Mwenendo wa Stoki (Stock Movement kama OUT)
                    StockMovement::create([
                        'product_id' => $item['product_id'],
                        'warehouse_id' => $item['warehouse_id'],
                        'quantity' => $item['quantity'],
                        'type' => 'OUT',
                        'reference_no' => $sale->sale_no,
                        'user_id' => Auth::id(), // Atakayefanya mauzo
                    ]);
                }
            }

            DB::commit();
            return redirect()->route('sales.index')->with('success', 'Mauzo yamekamilika! Stoki kuu na ya ghala zimepunguzwa kwa usahihi.');
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()->withInput()->with('error', 'Kuna kitu kimeenda vibaya: ' . $e->getMessage());
        }
    }


    // Ongeza mbinu hii ndani ya SaleController class
    public function updateStatus(Request $request, $id)
    {
        $request->validate([
            'status' => 'required|in:COMPLETED,DRAFT'
        ]);

        $sale = Sale::with('items')->findOrFail($id);

        // Kuzuia mabadiliko ikiwa mauzo tayari yalikamilika (Kuzuia kukata stoki mara mbili)
        if ($sale->status === 'COMPLETED') {
            return redirect()->back()->with('error', 'Huwezi kubadilisha ankara ambayo tayari imeshakuwa COMPLETED.');
        }

        // Kama hali inatoka DRAFT kwenda COMPLETED, kata stoki
        if ($request->status === 'COMPLETED') {
            DB::beginTransaction();
            try {
                foreach ($sale->items as $item) {
                    $product = Product::find($item->product_id);

                    // 1. Hakikisha stoki kuu inatosha
                    if (!$product || $product->stock_quantity < $item->quantity) {
                        DB::rollBack();
                        return redirect()->back()->with('error', "Stoki ya jumla haitoshi kwa ajili ya: {$product->name}");
                    }

                    // 2. Hakikisha stoki ya ghala inatosha
                    $pivot = DB::table('product_warehouse')
                        ->where('product_id', $item->product_id)
                        ->where('warehouse_id', $item->warehouse_id)
                        ->first();

                    if (!$pivot || $pivot->stock < $item->quantity) {
                        DB::rollBack();
                        $warehouseName = Warehouse::find($item->warehouse_id)->name ?? 'Ghalani';
                        return redirect()->back()->with('error', "Stoki haitoshi kwenye ghala la [{$warehouseName}] kwa ajili ya: {$product->name}");
                    }

                    // 3. Punguza Stoki pande zote mbili
                    $product->decrement('stock_quantity', $item->quantity);

                    DB::table('product_warehouse')
                        ->where('product_id', $item->product_id)
                        ->where('warehouse_id', $item->warehouse_id)
                        ->decrement('stock', $item->quantity);

                    // 4. Rekodi Mwenendo wa Stoki
                    StockMovement::create([
                        'product_id' => $item->product_id,
                        'warehouse_id' => $item->warehouse_id,
                        'quantity' => $item->quantity,
                        'type' => 'OUT',
                        'reference_no' => $sale->sale_no,
                        'user_id' => Auth::id(),
                    ]);
                }

                // Sasisha hali ya mauzo kuwa COMPLETED
                $sale->update(['status' => 'COMPLETED']);

                DB::commit();
                return redirect()->route('sales.index')->with('success', "Ankara {$sale->sale_no} imekamilishwa na stoki imepunguzwa kikamilifu!");
            } catch (\Exception $e) {
                DB::rollBack();
                return redirect()->back()->with('error', 'Kuna hitilafu imetokea: ' . $e->getMessage());
            }
        }

        return redirect()->route('sales.index')->with('info', 'Hakuna mabadiliko yaliyofanyika kwenye stoki.');
    }


    public function invoiceIndex()
    {
        $sales = Sale::with('customer')->where('status', 'COMPLETED')->latest()->paginate(10);
        return view('invoices.index', compact('sales'));
    }

    public function invoiceShow($id)
    {
        // Tunapakia (Eager Load) mauzo pamoja na bidhaa na wateja waliohusika
        $sale = Sale::with(['customer', 'items.product', 'items.warehouse'])->findOrFail($id);

        return view('invoices.show', compact('sale'));
    }

    public function downloadInvoice($id)
    {
        // Pakia taarifa zote za mauzo, wateja, na maghala
        $sale = Sale::with(['customer', 'items.product', 'items.warehouse'])->findOrFail($id);

        // Ambatanisha data kwenye muonekano maalum wa PDF tutakaoutengeneza hatua inayofuata
        $pdf = Pdf::loadView('invoices.invoice_pdf', compact('sale'));

        // Sanidi ukubwa wa karatasi (A4) na mkao (Portrait)
        $pdf->setPaper('a4', 'portrait');

        // Shusha (Download) faili kwa jina maalum, mfano: invoice_INV-0001.pdf
        return $pdf->download('invoice_' . $sale->sale_no . '.pdf');
    }
}
