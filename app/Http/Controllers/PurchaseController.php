<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Warehouse;
use App\Models\Supplier;
use App\Models\Purchase;
use App\Models\PurchaseItem;
use App\Models\StockMovement;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PurchaseController extends Controller
{
    public function index()
    {
        $purchases = Purchase::with(['supplier', 'user'])->latest()->paginate(10);
        return view('purchases.index', compact('purchases'));
    }

    public function create()
    {
        // IMEBORESHWA: Tunapakia bidhaa pamoja na mahusiano yake ya brands na unit (Eager Loading)
        $products = Product::with(['brands', 'unit'])->orderBy('name', 'asc')->get();
        $warehouses = Warehouse::all();
        $suppliers = Supplier::orderBy('name', 'asc')->get();

        $nextId = Purchase::max('id') + 1;
        $purchase_no = 'PURC-' . date('Ymd') . '-' . str_pad($nextId, 4, '0', STR_PAD_LEFT);

        return view('purchases.create', compact('products', 'warehouses', 'suppliers', 'purchase_no'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'purchase_no'   => 'required|string|unique:purchases,purchase_no',
            'supplier_id'   => 'required|exists:suppliers,id',
            'purchase_date' => 'required|date',
            'discount'      => 'required|numeric|min:0',
            'tax'           => 'required|numeric|min:0',
            'status'        => 'required|in:DRAFT,RECEIVED',
            'notes'         => 'nullable|string',
            'items'         => 'required|array|min:1',
            'items.*.product_id'   => 'required|exists:products,id',
            'items.*.brand_id'     => 'required|exists:brands,id', // IMEONGEZWA: Kuhakikisha Brand imechaguliwa na ipo kwenye mfumo
            'items.*.warehouse_id' => 'required|exists:warehouses,id',
            'items.*.quantity'     => 'required|integer|min:1',
            'items.*.buying_price' => 'required|numeric|min:0',
        ]);

        DB::transaction(function () use ($request) {
            // 1. Piga hesabu za mwanzo za fedha
            $totalAmount = 0;
            foreach ($request->items as $item) {
                $totalAmount += $item['quantity'] * $item['buying_price'];
            }

            $grandTotal = ($totalAmount + $request->tax) - $request->discount;

            // 2. Hifadhi Ankara kuu
            $purchase = Purchase::create([
                'purchase_no'   => $request->purchase_no,
                'supplier_id'   => $request->supplier_id,
                'purchase_date' => $request->purchase_date,
                'total_amount'  => $totalAmount,
                'discount'      => $request->discount,
                'tax'           => $request->tax,
                'grand_total'   => $grandTotal,
                'status'        => $request->status,
                'notes'         => $request->notes,
                'user_id'       => auth()->user()->id,
            ]);

            // 3. Hifadhi mchanganuo wa kila bidhaa
            foreach ($request->items as $item) {
                $subtotal = $item['quantity'] * $item['buying_price'];

                // IMEBORESHWA: Sasa tunahifadhi pia brand_id iliyochaguliwa mahususi kwa bidhaa hii
                PurchaseItem::create([
                    'purchase_id'  => $purchase->id,
                    'product_id'   => $item['product_id'],
                    'brand_id'     => $item['brand_id'], // IMEONGEZWA
                    'warehouse_id' => $item['warehouse_id'],
                    'quantity'     => $item['quantity'],
                    'buying_price' => $item['buying_price'],
                    'subtotal'     => $subtotal,
                ]);

                // KAMA STATUS NI 'RECEIVED' WAKATI WA KUHIFADHI, SASISHA STOKI NA HISTORIA HAPO HAPO
                if ($request->status === 'RECEIVED') {
                    $this->processStockInward($purchase, $item);
                }
            }
        });

        return redirect()->route('purchases.index')->with('message', 'Ankara ya manunuzi imehifadhiwa kikamilifu!');
    }

    /**
     * Badilisha hali ya Ankara kutoka DRAFT kwenda RECEIVED (Mzigo Umewasili)
     */
    public function receive($id)
    {
        $purchase = Purchase::with('items.product')->findOrFail($id);

        if ($purchase->status !== 'DRAFT') {
            return redirect()->back()->withErrors(['error' => 'Ankara hii haiwezi kupokelewa kwa sababu sio DRAFT tena!']);
        }

        DB::transaction(function () use ($purchase) {
            // Sasisha hali ya Ankara kuwa RECEIVED
            $purchase->update(['status' => 'RECEIVED']);

            // Pitia kila bidhaa iliyopo kwenye Ankara na uiingize ghalani
            foreach ($purchase->items as $item) {
                $itemData = [
                    'product_id'   => $item->product_id,
                    'brand_id'     => $item->brand_id, // IMEONGEZWA: Ili processStockInward iweze kupokea data kamili
                    'warehouse_id' => $item->warehouse_id,
                    'quantity'     => $item->quantity,
                    'buying_price' => $item->buying_price
                ];
                $this->processStockInward($purchase, $itemData);
            }
        });

        return redirect()->route('purchases.index')->with('message', 'Mzigo umepokelewa ghalani na stoki imesasishwa kikamilifu!');
    }

    /**
     * Badilisha hali ya Ankara kuwa CANCELLED (Futa muamala)
     */
    public function cancel($id)
    {
        $purchase = Purchase::findOrFail($id);
        if ($purchase->status !== 'DRAFT') {
            return redirect()->back()->withErrors(['error' => 'Unaweza kughairi ankara zilizopo kwenye hali ya DRAFT tu.']);
        }

        $purchase->update(['status' => 'CANCELLED']);
        return redirect()->route('purchases.index')->with('message', 'Ankara imewekwa kama IMEGHAIRISHWA.');
    }

    /**
     * Mantiki msaidizi (Helper method) wa kuingiza mzigo ghalani na kurekodi StockMovement
     */
    private function processStockInward($purchase, $item)
    {
        $product = Product::findOrFail($item['product_id']);

        // A. Sasisha Pivot Table (product_warehouse)
        $pivot = $product->warehouses()->where('warehouse_id', $item['warehouse_id'])->first();
        $currentStock = $pivot ? $pivot->pivot->stock : 0;
        $newStock = $currentStock + $item['quantity'];

        if ($pivot) {
            $product->warehouses()->updateExistingPivot($item['warehouse_id'], ['stock' => $newStock]);
        } else {
            $product->warehouses()->attach($item['warehouse_id'], ['stock' => $newStock]);
        }

        // B. Rekodi Kwenye Jedwali la StockMovement (Hapa inakimbia tu ikiwa imekuwa RECEIVED)
        StockMovement::create([
            'product_id'   => $item['product_id'],
            'warehouse_id' => $item['warehouse_id'],
            'type'         => 'IN',
            'quantity'     => $item['quantity'],
            'reference_no' => $purchase->purchase_no,
            'notes'        => "Mzigo wa manunuzi umepokelewa kutoka kwa " . $purchase->supplier->name,
            'user_id'      => auth()->user()->id,
        ]);

        // C. Sasisha bei ya kununulia (Cost Price) ya sasa
        $product->update([
            'purchase_price' => $item['buying_price']
        ]);
    }
}
