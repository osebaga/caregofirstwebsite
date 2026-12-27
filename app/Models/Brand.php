<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Brand extends Model
{
    protected $fillable = ['name', 'slug'];

    // Inatengeneza 'slug' yenyewe pindi jina linapohifadhiwa
    protected static function boot()
    {
        parent::boot();
        static::creating(function ($brand) {
            $brand->slug = Str::slug($brand->name);
        });
    }

    public function products()
    {
        // return $this->hasMany(Product::class);
            return $this->belongsToMany(Product::class, 'brand_product');

    }
}
