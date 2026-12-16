<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class ContactUs extends Model
{
    protected $table = 'contact_us';
    protected $fillable = ['title','description','email','phone','whatsapp','address','map_url','is_active'];
    protected $casts = ['is_active' => 'boolean'];
}
