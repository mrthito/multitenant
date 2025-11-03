<?php

namespace MrThito\MultiTenant\Events;

use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;
use MrThito\MultiTenant\Models\Domain;

/**
 * Domain Verified Event
 *
 * This event is fired when a domain's ownership/DNS is successfully verified.
 * Use this to activate the domain, provision SSL certificates, update status,
 * or send confirmation notifications.
 *
 * Example listener:
 * ```php
 * class ActivateVerifiedDomain
 * {
 *     public function handle(DomainVerified $event): void
 *     {
 *         // Activate the domain
 *         $event->domain->activate();
 *         
 *         // Provision SSL certificate
 *         SSLService::provision($event->domain);
 *         
 *         // Send success notification
 *         if ($event->domain->tenant->owner) {
 *             $event->domain->tenant->owner->notify(new DomainVerifiedNotification($event->domain));
 *         }
 *     }
 * }
 * ```
 */
class DomainVerified
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    /**
     * Create a new event instance.
     *
     * @param \MrThito\MultiTenant\Models\Domain $domain The verified domain
     */
    public function __construct(
        public Domain $domain
    ) {}
}
