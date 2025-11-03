<?php

namespace MrThito\MultiTenant\Repositories;

use MrThito\MultiTenant\Models\Tenant;
use Illuminate\Database\Eloquent\Collection;

class TenantRepository
{
    public function all(): Collection
    {
        // Blueprint: Get all tenants
    }

    public function findById(int $id): ?Tenant
    {
        // Blueprint: Find tenant by ID
    }

    public function findByDomain(string $domain): ?Tenant
    {
        // Blueprint: Find tenant by domain
    }

    public function create(array $data): Tenant
    {
        // Blueprint: Create tenant
    }

    public function update(Tenant $tenant, array $data): Tenant
    {
        // Blueprint: Update tenant
    }

    public function delete(Tenant $tenant): bool
    {
        // Blueprint: Delete tenant
    }
}
