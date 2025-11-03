<?php

namespace MrThito\MultiTenant\Events;

use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;
use MrThito\MultiTenant\Models\Tenant;

/**
 * Tenant Deleted Event
 *
 * This event is fired when a tenant is deleted (soft or hard delete).
 * Use this to clean up related data, send notifications, archive information,
 * or perform cleanup tasks like removing databases or storage.
 *
 * Example listener:
 * ```php
 * class CleanupTenantData
 * {
 *     public function handle(TenantDeleted $event): void
 *     {
 *         // Delete tenant database
 *         DatabaseManager::dropDatabase($event->tenant->id);
 *         
 *         // Clean up storage
 *         Storage::disk('tenant')->deleteDirectory($event->tenant->id);
 *         
 *         // Notify owner
 *         if ($event->tenant->owner) {
 *             $event->tenant->owner->notify(new TenantDeletedNotification($event->tenant));
 *         }
 *     }
 * }
 * ```
 */
class TenantDeleted
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    /**
     * Create a new event instance.
     *
     * @param \MrThito\MultiTenant\Models\Tenant $tenant The deleted tenant
     */
    public function __construct(
        public Tenant $tenant
    ) {}
}
