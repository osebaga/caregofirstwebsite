<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    use HasFactory;

    protected $fillable = [
        'category_id',
        'brand_id',
        'unit_id',
        'name',
        'image',
        'sku',
        'barcode',
        'purchase_price',
        'selling_price',
        'stock_quantity',
        'reorder_level',
        'slug', 'summary', 'description', 'is_website_visible'
    ];

    protected $casts = ['is_website_visible' => 'boolean'];

    public function getIsActiveAttribute(): bool { return (bool) $this->is_website_visible; }
    public function getWebsiteCategoryLabelAttribute(): ?string { return $this->category?->name; }
    public function productCategory() { return $this->belongsTo(Category::class, 'category_id'); }
    public function getWebsiteImageUrlAttribute(): ?string {
        if (!$this->image) return null;
        if (str_starts_with($this->image, 'http://') || str_starts_with($this->image, 'https://')) return $this->image;
        if (str_contains($this->image, '/')) return asset('storage/'.$this->image);
        return asset('uploads/products/'.$this->image);
    }

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    // Scope kwa ajili ya Low Stock Alert kwenye Dashboard
    public function scopeLowStock($query)
    {
        return $query->whereRaw('stock <= reorder_level');
    }

    // Uhusiano na Maghala (Kupata stoki ya kila ghala)
    public function warehouses()
    {
        return $this->belongsToMany(Warehouse::class)->withPivot('stock')->withTimestamps();
    }

    // Kupata jumla kuu ya stoki kutoka maghala yote
    public function getTotalStockAttribute()
    {
        return $this->warehouses()->sum('product_warehouse.stock');
    }

    public function stockMovements()
    {
        return $this->hasMany(StockMovement::class);
    }

    public function sales()
    {
        return $this->belongsToMany(
            Sale::class,
            'sale_items',
            'product_id',
            'sale_id'
        )
            ->withPivot('quantity', 'selling_price')
            ->withTimestamps();
    }


    public function brands()
    {
        // return $this->belongsToMany(Brand::class);
            return $this->belongsToMany(Brand::class, 'brand_product');

    }

    public function unit()
    {
        return $this->belongsTo(Unit::class);
    }
}
