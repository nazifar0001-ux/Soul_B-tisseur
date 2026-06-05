<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use App\Models\Tenant;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Auth;

class TenantMiddleware
{
    public function handle(Request $request, Closure $next): Response
    {
        // Simple resolution for demo purposes
        // In production, this should be hardened with Auth checks
        if ($request->has('tenant')) {
            $tenant = Tenant::where('slug', $request->get('tenant'))->first();
            if ($tenant) {
                Session::put('tenant_id', $tenant->id);
                Session::put('tenant_slug', $tenant->slug);
                Session::put('tenant_name', $tenant->name);
            }
        }

        // Security check: If authenticated, ensure user belongs to current tenant
        if (Auth::check() && Session::has('tenant_id')) {
            if (Auth::user()->tenant_id !== Session::get('tenant_id')) {
                Auth::logout();
                return redirect('/')->with('error', 'Accès non autorisé à ce tenant.');
            }
        }

        return $next($request);
    }
}
