<?php
namespace App\Http\Middleware;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
class AdminMiddleware
{
 public function handle(Request $request,Closure $next):Response
 {
  $user=$request->user();
  if(!$user)return redirect()->route('login');
  abort_unless($user->role==='admin'||$user->hasRole('super-admin')||$user->hasRole('platform-admin'),403);
  return $next($request);
 }
}
