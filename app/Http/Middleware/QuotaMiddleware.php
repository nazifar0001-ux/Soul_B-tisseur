<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use App\Models\Tenant;
use App\Models\DocumentVersion;
use Illuminate\Support\Facades\Session;

class QuotaMiddleware
{
    public function handle(Request $request, Closure $next): Response
    {
        $tenantId = Session::get('tenant_id');
        if (!$tenantId) {
            return $next($request);
        }

        $tenant = Tenant::with('subscription.plan')->find($tenantId);
        if (!$tenant || !$tenant->subscription || !$tenant->subscription->plan) {
            return $next($request);
        }

        $plan = $tenant->subscription->plan;

        if ($request->isMethod('POST') && $request->hasFile('file')) {
            $currentUsage = DocumentVersion::whereHas('document', function($q) use ($tenantId) {
                $q->where('tenant_id', $tenantId);
            })->sum('file_size');

            if ($currentUsage >= $plan->storage_limit) {
                return response()->json(['error' => 'Storage limit reached for your plan.'], 403);
            }
        }

        return $next($request);
    }
}
