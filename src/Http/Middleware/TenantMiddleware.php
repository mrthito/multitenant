<?php

namespace MrThito\MultiTenant\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class TenantMiddleware
{
    /**
     * Handle an incoming request.
     */
    public function handle(Request $request, Closure $next): Response
    {
        // Blueprint: Identify and set current tenant based on domain

        return $next($request);
    }
}
