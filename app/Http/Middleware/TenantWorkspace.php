<?php
namespace App\Http\Middleware;
use App\Services\Tenancy\TenantContext;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class TenantWorkspace
{
    public function handle(Request $request, Closure $next, string $type): Response
    {
        abort_unless($request->user(),401);
        $context = TenantContext::resolve($request->user(),$type);
        app()->instance(TenantContext::class,$context);
        $request->attributes->set('tenantContext',$context);
        return $next($request);
    }
}
