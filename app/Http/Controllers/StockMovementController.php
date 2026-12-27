<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\StockMovement;
use App\Models\Warehouse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class StockMovementController extends Controller
{
    public function index()
    {

        // Tunapakia bidhaa pamoja na maghala yake yote
        $products = Product::with(['category', 'warehouses'])->orderBy('name', 'asc')->get();
        $warehouses = Warehouse::all();

        // Tunapakia miamala ya hivi karibuni ikionyesha bidhaa na ghala husika
        $transactions = StockMovement::with(['product', 'warehouse'])->latest()->take(15)->get();

        // Kutengeneza Reference Number ya muundo: STOCK-20260001
        $latestStockMovement = StockMovement::latest()->first();
        $nextId = $latestStockMovement ? $latestStockMovement->id + 1 : 1;
        $reference_no = 'STOCK-' . date('Y') . str_pad($nextId, 4, '0', STR_PAD_LEFT);


        return view('stockmovements.index', compact('products', 'warehouses', 'transactions','reference_no'));
    }

    public function updateStock(Request $request)
    {
        // 1. Uhakiki wa data za fomu (Tumehakiki to_warehouse_id kulingana na muundo mpya wa migration)
        $request->validate([
            'product_id'      => 'required|exists:products,id',
            'warehouse_id'    => 'required|exists:warehouses,id', // Ghala unakotolea mzigo (Source)
            'to_warehouse_id' => 'required_if:type,TRANSFER|nullable|exists:warehouses,id|different:warehouse_id', // Ghala linalopokea (Destination)
            'type'            => 'required|in:IN,OUT,TRANSFER OUT,TRANSFER IN,SALE,ADJUSTMENT',
            'quantity'        => 'required|integer|min:1',
            'reference_no'    => 'nullable|string|max:255',
            'notes'           => 'nullable|string'
        ], [
            'to_warehouse_id.required_if' => 'Tafadhali chagua ghala au duka linalopokea mzigo pale unapofanya uhamisho!',
            'to_warehouse_id.different'   => 'Huwezi kuhamisha mzigo kwenda kwenye ghala lile lile unalotolea mzigo!'
        ]);

        $product = Product::findOrFail($request->product_id);
        $sourceWarehouse = Warehouse::findOrFail($request->warehouse_id);

        // 2. Angalia stoki ya sasa kwenye Ghala la Chanzo (Source Warehouse)
        $sourcePivot = $product->warehouses()->where('warehouse_id', $sourceWarehouse->id)->first();
        $currentSourceStock = $sourcePivot ? $sourcePivot->pivot->stock : 0;

        // 3. Uhakiki wa Usalama: Kuzuia kutoa au kuhamisha kiasi kikubwa kuliko kilichopo kwenye ghala la chanzo
        // if (in_array($request->type, ['OUT', 'TRANSFER']) && $currentSourceStock < $request->quantity) {
        //     let $kitendo = $request->type === 'TRANSFER' ? 'kuhamisha' : 'kutoa';
        //     return redirect()->back()->withErrors([
        //         'quantity' => "Huwezi {$kitendo} kiasi hiki! Ghala la ({$sourceWarehouse->name}) lina bando la vipande {$currentSourceStock} tu vya bidhaa hii kwa sasa."
        //     ]);
        // }

        // 4. DB Transaction kuanza kuchakata data kwa usalama na uhakika
        DB::transaction(function () use ($request, $product, $sourceWarehouse, $sourcePivot, $currentSourceStock) {

            if ($request->type === 'TRANSFER OUT') {

                $targetWarehouse = Warehouse::findOrFail($request->to_warehouse_id);

                // --- HATUA A: PUNGUZA STOKI KWENYE GHALA UNAKOTOLEA (SOURCE) ---
                $newSourceStock = $currentSourceStock - $request->quantity;
                $product->warehouses()->updateExistingPivot($sourceWarehouse->id, ['stock' => $newSourceStock]);

                // --- HATUA B: ONGEZA STOKI KWENYE DUKA/GHALA LINALOPOKEA (DESTINATION) ---
                $targetPivot = $product->warehouses()->where('warehouse_id', $targetWarehouse->id)->first();
                $currentTargetStock = $targetPivot ? $targetPivot->pivot->stock : 0;
                $newTargetStock = $currentTargetStock + $request->quantity;

                if ($targetPivot) {
                    $product->warehouses()->updateExistingPivot($targetWarehouse->id, ['stock' => $newTargetStock]);
                } else {
                    $product->warehouses()->attach($targetWarehouse->id, ['stock' => $newTargetStock]);
                }

                // --- HATUA C: REKODI MUAMALA MMOJA TU WA TRANSFER (Kwa kutumia to_warehouse_id mpya) ---

                StockMovement::create([
                    'product_id'      => $request->product_id,
                    'warehouse_id'    => $sourceWarehouse->id,
                    'to_warehouse_id' => $targetWarehouse->id, // Inarekodiwa hapa kwa ajili ya historia kwenye blade
                    'type'            => 'TRANSFER OUT',
                    'quantity'        => $request->quantity,
                    'reference_no'    => $request->reference_no ?? 'UHAMISHO_NDANI',
                    'notes'           => $request->notes ?? "Mzigo umehamishwa kutoka " . $sourceWarehouse->name . " kwenda " . $targetWarehouse->name,
                    'user_id'         => auth()->user()->id, // Inarekodi id ya aliyefanya muamala (kama una Auth mfumo)
                ]);

                // --- HATUA D: SASISHA JUMLA KUU YA STOKI KWENYE JEDWALI LA PRODUCTS (`stock_quantity`) ---
                // $product->refresh();
                // $totalStock = $product->warehouses()->sum('product_warehouse.stock');

                // $product->update([
                //     'stock_quantity' => $totalStock
                // ]);

                // --- HATUA D: ONGEZA KIASI KILICHOHAMISHWA KWENYE STOCK_QUANTITY YA SASA ---
                $product->increment('stock_quantity', $request->quantity);
            } else {
                // --- KAMA NI "IN" AU "OUT" YA KAWAIDA ---
                StockMovement::create([
                    'product_id'      => $request->product_id,
                    'warehouse_id'    => $sourceWarehouse->id,
                    'to_warehouse_id' => null, // Haina duka la pili
                    'type'            => $request->type,
                    'quantity'        => $request->quantity,
                    'reference_no'    => $request->reference_no,
                    'notes'           => $request->notes,
                    'user_id'         => auth()->user()->id,
                ]);

                $newStock = ($request->type === 'IN')
                    ? $currentSourceStock + $request->quantity
                    : $currentSourceStock - $request->quantity;

                if ($sourcePivot) {
                    $product->warehouses()->updateExistingPivot($sourceWarehouse->id, ['stock' => $newStock]);
                } else {
                    $product->warehouses()->attach($sourceWarehouse->id, ['stock' => $newStock]);
                }
            }
        });

        // Inakurudisha kwenye ukurasa wa stoki ukiwa na ujumbe wa mafanikio
        return redirect()->route('stock.index')->with('message', 'Mabadiliko ya stoki yamekamilika kikamilifu!');
    }
}
