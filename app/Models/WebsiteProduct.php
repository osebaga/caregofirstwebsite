<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class WebsiteProduct extends Model
{
    protected $table = 'website_products';
    protected $fillable = ['website_category_id','name','slug','website_category_label','summary','description','image','is_active'];
    protected $casts = ['is_active' => 'boolean'];

    public function productCategory()
    {
        return $this->belongsTo(ProductCategory::class, 'website_category_id');
    }
}
