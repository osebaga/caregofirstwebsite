<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class Product extends Model { protected $fillable=['category_id','name','slug','category','summary','description','image','is_active']; protected $casts=['is_active'=>'boolean']; public function productCategory(){return $this->belongsTo(ProductCategory::class,'category_id');} }
