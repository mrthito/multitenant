<?php

namespace MrThito\MultiTenant\Events;

use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;
use MrThito\MultiTenant\Models\Tenant;

/**
 * Tenant Updated Event
 *
 * This event is fired when an existing tenant is updated.
 * Use this to track changes, sync data to external systems,
 * or trigger workflows based on specific field updates.
 *
 * Example listener:
 * ```php
 * class SyncTenantToExternalSystem
 * {
 *     public function handle(TenantUpdated $event): void
 *     {
 *         // Check if status changed
 *         if ($event->tenant->wasChanged('status')) {
 *             // Sync to external CRM
 *             ExternalCRM::updateTenant($event->tenant);
 *         }
 *     }
 * }
 * ```
 */
class TenantUpdated
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    /**
     * Create a new event instance.
     *
     * @param \MrThito\MultiTenant\Models\Tenant $tenant The updated tenant
     */
    public function __construct(
        public Tenant $tenant
    ) {}
}
