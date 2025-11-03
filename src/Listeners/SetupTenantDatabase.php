<?php

namespace MrThito\MultiTenant\Listeners;

use MrThito\MultiTenant\Events\TenantCreated;

class SetupTenantDatabase
{
    /**
     * Handle the event.
     */
    public function handle(TenantCreated $event): void
    {
        // Blueprint: Setup tenant database, run migrations, etc.
    }
}
