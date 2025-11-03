<?php

namespace MrThito\MultiTenant\Commands;

use Illuminate\Console\Command;

class TenantDeleteCommand extends Command
{
    /**
     * The name and signature of the console command.
     */
    protected $signature = 'tenant:delete {id}';

    /**
     * The console command description.
     */
    protected $description = 'Delete a tenant';

    /**
     * Execute the console command.
     */
    public function handle(): int
    {
        // Blueprint: Delete tenant

        return self::SUCCESS;
    }
}
