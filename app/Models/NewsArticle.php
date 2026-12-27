<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class NewsArticle extends Model
{
    protected $fillable = ['title','slug','excerpt','body','image','published_at','is_published'];
    protected $casts = ['published_at' => 'datetime', 'is_published' => 'boolean'];
}
