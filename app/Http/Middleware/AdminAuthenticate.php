<?php
namespace App\Http\Middleware;
use Closure; use Illuminate\Http\Request; use App\Models\AdminUser;
class AdminAuthenticate { public function handle(Request $request, Closure $next){$id=$request->session()->get('caregofirst_admin_id');$user=$id?AdminUser::find($id):null;if(!$user || !$user->is_active){$request->session()->forget(['caregofirst_admin_id','caregofirst_admin_role']);return redirect()->route('admin.login');}$request->session()->put('caregofirst_admin_role',$user->role ?? 'admin');$request->attributes->set('caregofirst_admin_user',$user);return $next($request);} }
