<?php

namespace MrThito\MultiTenant\Events;

use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;
use MrThito\MultiTenant\Models\Domain;

/**
 * Domain Added Event
 *
 * This event is fired when a new domain is added to a tenant.
 * Use this to trigger DNS verification, SSL setup, send notifications,
 * or perform domain-related configuration tasks.
 *
 * Example listener:
 * ```php
 * class SetupDomainConfiguration
 * {
 *     public function handle(DomainAdded $event): void
 *     {
 *         // Verify DNS records
 *         DomainVerificationService::verify($event->domain);
 *         
 *         // Setup SSL certificate
 *         if (config('multitenant.features.auto_ssl')) {
 *             SSLService::provision($event->domain);
 *         }
 *         
 *         // Notify tenant owner
 *         if ($event->domain->tenant->owner) {
 *             $event->domain->tenant->owner->notify(new DomainAddedNotification($event->domain));
 *         }
 *     }
 * }
 * ```
 */
class DomainAdded
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    /**
     * Create a new event instance.
     *
     * @param \MrThito\MultiTenant\Models\Domain $domain The newly added domain
     */
    public function __construct(
        public Domain $domain
    ) {}
}
