<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class StockMovement extends Model
{
    protected $fillable = [
        'product_id','supplier_id','customer_id','warehouse_id','to_warehouse_id','user_id','type','quantity','reference_no','notes'
    ];

    public function product() {
        return $this->belongsTo(Product::class);
    }


    public function warehouse() {
        return $this->belongsTo(Warehouse::class);
    }
}
