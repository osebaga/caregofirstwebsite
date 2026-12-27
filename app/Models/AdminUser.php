<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class AdminUser extends Model {
 protected $fillable=['name','email','password','is_active','role'];
 protected $hidden=['password'];
 protected $casts=['password'=>'hashed','is_active'=>'boolean'];
}
