<?php

namespace MrThito\MultiTenant\Commands;

use Illuminate\Console\Command;

class TenantListCommand extends Command
{
    /**
     * The name and signature of the console command.
     */
    protected $signature = 'tenant:list';

    /**
     * The console command description.
     */
    protected $description = 'List all tenants';

    /**
     * Execute the console command.
     */
    public function handle(): int
    {
        // Blueprint: List all tenants

        return self::SUCCESS;
    }
}
