<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Purchase extends Model
{
    protected $fillable = [
        'purchase_no',
        'supplier_id',
        'user_id',
        'total_amount',
        'discount',
        'tax',
        'grand_total',
        'purchase_date',
        'status',
        'notes',
    ];

    public function supplier() {
        return $this->belongsTo(Supplier::class);
    }

    public function items() {
        return $this->hasMany(PurchaseItem::class);
    }

    public function user() {
        return $this->belongsTo(User::class);
    }
}
