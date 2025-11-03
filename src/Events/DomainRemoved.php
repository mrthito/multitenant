<?php

namespace MrThito\MultiTenant\Events;

use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;
use MrThito\MultiTenant\Models\Domain;

/**
 * Domain Removed Event
 *
 * This event is fired when a domain is removed from a tenant.
 * Use this to clean up DNS records, revoke SSL certificates,
 * send notifications, or update external systems.
 *
 * Example listener:
 * ```php
 * class CleanupDomainResources
 * {
 *     public function handle(DomainRemoved $event): void
 *     {
 *         // Revoke SSL certificate
 *         SSLService::revoke($event->domain->domain);
 *         
 *         // Clean up DNS records
 *         DNSService::remove($event->domain->domain);
 *         
 *         // Notify tenant owner
 *         if ($event->domain->tenant->owner) {
 *             $event->domain->tenant->owner->notify(new DomainRemovedNotification($event->domain));
 *         }
 *     }
 * }
 * ```
 */
class DomainRemoved
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    /**
     * Create a new event instance.
     *
     * @param \MrThito\MultiTenant\Models\Domain $domain The removed domain
     */
    public function __construct(
        public Domain $domain
    ) {}
}
