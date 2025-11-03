<?php

namespace MrThito\MultiTenant\Contracts;

use MrThito\MultiTenant\Models\Tenant;

interface TenantResolver
{
    /**
     * Resolve the current tenant.
     */
    public function resolve(): ?Tenant;

    /**
     * Set the current tenant.
     */
    public function setTenant(?Tenant $tenant): void;

    /**
     * Get the current tenant.
     */
    public function getTenant(): ?Tenant;
}
