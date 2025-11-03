<?php

namespace MrThito\MultiTenant\Events;

use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;
use MrThito\MultiTenant\Models\Tenant;

/**
 * Tenant Created Event
 *
 * This event is fired when a new tenant is created in the system.
 * Use this to perform actions like sending welcome emails, setting up
 * initial data, creating default settings, or notifying administrators.
 *
 * Example listener:
 * ```php
 * class SetupTenantDefaults
 * {
 *     public function handle(TenantCreated $event): void
 *     {
 *         // Setup default settings
 *         $event->tenant->setSetting('theme', 'default');
 *         
 *         // Send welcome notification
 *         if ($event->tenant->owner) {
 *             $event->tenant->owner->notify(new TenantCreatedNotification($event->tenant));
 *         }
 *     }
 * }
 * ```
 */
class TenantCreated
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    /**
     * Create a new event instance.
     *
     * @param \MrThito\MultiTenant\Models\Tenant $tenant The newly created tenant
     */
    public function __construct(
        public Tenant $tenant
    ) {}
}
