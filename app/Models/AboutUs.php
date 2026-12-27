<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class AboutUs extends Model
{
    protected $table = 'about_us';
    protected $fillable = ['title','subtitle','description','mission','vision','core_values','image','slogan','is_active'];
    protected $casts = ['is_active' => 'boolean'];
}
