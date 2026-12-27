<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Sale extends Model
{
    use HasFactory;

    protected $fillable = [
      'sale_no',
      'customer_id',
      'user_id',
      'sale_date',
      'total_amount',
      'tax',
      'discount',
      'grand_total',
      'notes',
      'status'];

    public function customer()
    {
        return $this->belongsTo(Customer::class);
    }

    public function items()
    {
        return $this->hasMany(SaleItem::class);
    }

    public function user() {
        return $this->belongsTo(User::class);
    }


    /**
     * The products that belong to the sale.
     */
    public function products()
    {
        return $this->belongsToMany(
            Product::class,
            'sale_items',     // Your pivot table name
            'sale_id',        // Foreign key on sale_items pointing to Sale
            'product_id'      // Foreign key on sale_items pointing to Product
        )
        ->withPivot('quantity', 'selling_price') // Allows access to columns inside your line items
        ->withTimestamps();
    }

    /**
     * The customer that owns the sale.
     */

}
