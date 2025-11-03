<?php

namespace MrThito\MultiTenant\Observers;

use MrThito\MultiTenant\Events\DomainAdded;
use MrThito\MultiTenant\Events\DomainRemoved;
use MrThito\MultiTenant\Events\DomainVerified;
use MrThito\MultiTenant\Models\Domain;

/**
 * Domain Observer
 *
 * This observer automatically dispatches events for domain lifecycle actions.
 * Events are fired when domains are added, removed, or verified.
 *
 * To disable event dispatching for specific operations, use:
 * ```php
 * Domain::withoutEvents(function () {
 *     Domain::create([...]); // No DomainAdded event will be fired
 * });
 * ```
 */
class DomainObserver
{
    /**
     * Handle the Domain "created" event.
     *
     * Dispatches DomainAdded event after a new domain is saved to the database.
     *
     * @param \MrThito\MultiTenant\Models\Domain $domain
     * @return void
     */
    public function created(Domain $domain): void
    {
        event(new DomainAdded($domain));
    }

    /**
     * Handle the Domain "updated" event.
     *
     * Checks if domain was verified and dispatches DomainVerified event if applicable.
     *
     * @param \MrThito\MultiTenant\Models\Domain $domain
     * @return void
     */
    public function updated(Domain $domain): void
    {
        // If domain verification feature is enabled and status changed to active
        if (config('multitenant.features.domain_verification', false)) {
            if ($domain->wasChanged('status') && $domain->isActive()) {
                event(new DomainVerified($domain));
            }
        }
    }

    /**
     * Handle the Domain "deleted" event.
     *
     * Dispatches DomainRemoved event after a domain is deleted.
     *
     * @param \MrThito\MultiTenant\Models\Domain $domain
     * @return void
     */
    public function deleted(Domain $domain): void
    {
        event(new DomainRemoved($domain));
    }
}
