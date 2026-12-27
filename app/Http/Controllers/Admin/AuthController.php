<?php
namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;
use App\Models\AdminUser;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
class AuthController extends Controller {
 public function show(){return view('admin.login');}
 public function login(Request $r){
  $d=$r->validate(['email'=>'required|email','password'=>'required|string']);
  $u=AdminUser::where('email',$d['email'])->where('is_active',true)->first();
  if(!$u || !Hash::check($d['password'],$u->password)) return back()->withErrors(['email'=>'Invalid email or password.'])->onlyInput('email');
  $r->session()->regenerate();$r->session()->put('caregofirst_admin_id',$u->id);$r->session()->put('caregofirst_admin_role',$u->role ?? 'admin');return redirect()->route('admin.dashboard');
 }
 public function logout(Request $r){$r->session()->invalidate();$r->session()->regenerateToken();return redirect()->route('admin.login');}
}
