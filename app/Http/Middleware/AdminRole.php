<?php
namespace App\Http\Middleware;
use Closure; use Illuminate\Http\Request;
class AdminRole { public function handle(Request $request, Closure $next){if($request->session()->get('caregofirst_admin_role')!=='admin'){abort(403,'You do not have permission to manage administrator accounts.');}return $next($request);} }
