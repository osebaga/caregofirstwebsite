<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;

class Unit extends Model
{
    protected $fillable = ['name', 'short_name'];

    public function products()
    {
        return $this->hasMany(Product::class);
    }

    protected function shortName(): Attribute
{
    return Attribute::make(
        set: fn ($value) => strtoupper($value),
    );
}
}
