<?php

namespace MrThito\MultiTenant\Services;

use MrThito\MultiTenant\Models\Tenant;
use MrThito\MultiTenant\Repositories\TenantRepository;

class TenantService
{
    public function __construct(
        protected TenantRepository $tenantRepository
    ) {}

    public function create(array $data): Tenant
    {
        // Blueprint: Create a new tenant
    }

    public function update(Tenant $tenant, array $data): Tenant
    {
        // Blueprint: Update tenant
    }

    public function delete(Tenant $tenant): bool
    {
        // Blueprint: Delete tenant
    }

    public function getCurrentTenant(): ?Tenant
    {
        // Blueprint: Get current tenant
    }

    public function setCurrentTenant(Tenant $tenant): void
    {
        // Blueprint: Set current tenant
    }
}
