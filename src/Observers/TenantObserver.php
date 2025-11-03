<?php

namespace MrThito\MultiTenant\Observers;

use MrThito\MultiTenant\Events\TenantCreated;
use MrThito\MultiTenant\Events\TenantDeleted;
use MrThito\MultiTenant\Events\TenantUpdated;
use MrThito\MultiTenant\Events\TenantVerified;
use MrThito\MultiTenant\Models\Tenant;

/**
 * Tenant Observer
 *
 * This observer automatically dispatches events for tenant lifecycle actions.
 * Events are fired when tenants are created, updated, deleted, or verified.
 *
 * To disable event dispatching for specific operations, use:
 * ```php
 * Tenant::withoutEvents(function () {
 *     Tenant::create([...]); // No TenantCreated event will be fired
 * });
 * ```
 */
class TenantObserver
{
    /**
     * Handle the Tenant "created" event.
     *
     * Dispatches TenantCreated event after a new tenant is saved to the database.
     *
     * @param \MrThito\MultiTenant\Models\Tenant $tenant
     * @return void
     */
    public function created(Tenant $tenant): void
    {
        event(new TenantCreated($tenant));
    }

    /**
     * Handle the Tenant "updated" event.
     *
     * Dispatches TenantUpdated event after a tenant is updated.
     * Also dispatches TenantVerified if the tenant was just verified.
     *
     * @param \MrThito\MultiTenant\Models\Tenant $tenant
     * @return void
     */
    public function updated(Tenant $tenant): void
    {
        // Dispatch general update event
        event(new TenantUpdated($tenant));

        // If verified_at was just set, dispatch verification event
        if ($tenant->wasChanged('verified_at') && $tenant->isVerified()) {
            event(new TenantVerified($tenant));
        }
    }

    /**
     * Handle the Tenant "deleted" event.
     *
     * Dispatches TenantDeleted event after a tenant is deleted (soft or hard).
     *
     * @param \MrThito\MultiTenant\Models\Tenant $tenant
     * @return void
     */
    public function deleted(Tenant $tenant): void
    {
        event(new TenantDeleted($tenant));
    }

    /**
     * Handle the Tenant "restored" event.
     *
     * Called when a soft-deleted tenant is restored.
     * Dispatches TenantUpdated event.
     *
     * @param \MrThito\MultiTenant\Models\Tenant $tenant
     * @return void
     */
    public function restored(Tenant $tenant): void
    {
        event(new TenantUpdated($tenant));
    }

    /**
     * Handle the Tenant "force deleted" event.
     *
     * Called when a soft-deleted tenant is permanently deleted.
     * Dispatches TenantDeleted event.
     *
     * @param \MrThito\MultiTenant\Models\Tenant $tenant
     * @return void
     */
    public function forceDeleted(Tenant $tenant): void
    {
        event(new TenantDeleted($tenant));
    }
}
