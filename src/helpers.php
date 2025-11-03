<?php

use MrThito\MultiTenant\Models\Tenant;

if (!function_exists('tenant')) {
    /**
     * Get the current tenant.
     */
    function tenant(): ?Tenant
    {
        // Blueprint: Return current tenant
    }
}

if (!function_exists('tenant_id')) {
    /**
     * Get the current tenant ID.
     */
    function tenant_id(): ?int
    {
        // Blueprint: Return current tenant ID
    }
}

if (!function_exists('domain_type')) {
    /**
     * Get the current domain type (central, tenant, or static).
     */
    function domain_type(): string
    {
        $domainService = app('multitenant.domain');
        $request = app('request');
        return $domainService->getDomainType($request);
    }
}

if (!function_exists('is_tenant_domain')) {
    /**
     * Check if the current domain is a tenant domain.
     */
    function is_tenant_domain(): bool
    {
        return domain_type() === 'tenant';
    }
}

if (!function_exists('is_central_domain')) {
    /**
     * Check if the current domain is a central domain.
     */
    function is_central_domain(): bool
    {
        return domain_type() === 'central';
    }
}

if (!function_exists('is_static_domain')) {
    /**
     * Check if the current domain is a static domain.
     */
    function is_static_domain(): bool
    {
        return domain_type() === 'static';
    }
}
