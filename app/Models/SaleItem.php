<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SaleItem extends Model
{
    protected $fillable =
    [
        'sale_id',
        'product_id',
        'warehouse_id',
        'quantity',
        'selling_price',
        'subtotal'
    ];

    public function product() {
        return $this->belongsTo(Product::class);
    }

    public function warehouse()
    {
        return $this->belongsTo(Warehouse::class, 'warehouse_id');
    }
}

