<?php

namespace MrThito\MultiTenant\Events;

use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;
use MrThito\MultiTenant\Models\Tenant;

/**
 * Tenant Verified Event
 *
 * This event is fired when a tenant completes verification (email, phone, etc.).
 * Use this to automatically activate the tenant, grant access, send confirmation
 * emails, or trigger onboarding workflows.
 *
 * Example listener:
 * ```php
 * class ActivateVerifiedTenant
 * {
 *     public function handle(TenantVerified $event): void
 *     {
 *         // Automatically activate tenant after verification
 *         $event->tenant->activate();
 *         
 *         // Send confirmation email
 *         if ($event->tenant->owner) {
 *             $event->tenant->owner->notify(new TenantVerifiedNotification($event->tenant));
 *         }
 *         
 *         // Start onboarding process
 *         OnboardingService::start($event->tenant);
 *     }
 * }
 * ```
 */
class TenantVerified
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    /**
     * Create a new event instance.
     *
     * @param \MrThito\MultiTenant\Models\Tenant $tenant The verified tenant
     */
    public function __construct(
        public Tenant $tenant
    ) {}
}
