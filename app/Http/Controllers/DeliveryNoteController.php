<?php

namespace App\Http\Controllers;

use App\Models\SaleItem;
use Illuminate\Http\Request;

class DeliveryNoteController extends Controller
{
    /**
     * Generate and display a delivery note for a specific sale.
     */
    public function show($id)
    {
        // Fetch the sale with its related customer, products, and warehouse locations
        $sale = SaleItem::with(['sale.customer', 'products' => function($query) {
            // Include warehouse pivot details if items are fulfilled from specific warehouses
            $query->withPivot('quantity', 'selling_price');
        }])->findOrFail($id);

        // Generate a temporary Delivery Note number if you aren't storing it in a separate table
        $deliveryNo = str_replace('POS-', 'DN-', $sale->sale_no);

        return view('delivery_notes.show', compact('sale', 'deliveryNo'));
    }
}
