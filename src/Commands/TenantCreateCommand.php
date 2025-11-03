<?php

namespace MrThito\MultiTenant\Commands;

use Illuminate\Console\Command;

class TenantCreateCommand extends Command
{
    /**
     * The name and signature of the console command.
     */
    protected $signature = 'tenant:create {name} {domain}';

    /**
     * The console command description.
     */
    protected $description = 'Create a new tenant';

    /**
     * Execute the console command.
     */
    public function handle(): int
    {
        // Blueprint: Create tenant command

        return self::SUCCESS;
    }
}
