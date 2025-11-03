<?php

namespace MrThito\MultiTenant\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\File;

class TenantSetupCommand extends Command
{
    /**
     * The name and signature of the console command.
     */
    protected $signature = 'tenant:setup {--force : Overwrite existing files}';

    /**
     * The console command description.
     */
    protected $description = 'Setup multi-tenant package (publish config and migrations)';

    /**
     * Execute the console command.
     */
    public function handle(): int
    {
        $this->info('Setting up Multi-Tenant Package...');
        $this->newLine();

        // Publish configuration
        $this->info('📝 Publishing configuration file...');
        $this->call('vendor:publish', [
            '--tag' => 'multitenant-config',
            '--force' => $this->option('force') ?? false,
        ]);

        // Publish migrations
        $this->info('📝 Publishing migration files...');
        $this->publishMigrations();

        // Publish route files
        $this->info('📝 Publishing route files...');
        $this->publishRoutes();

        // Publish views
        $this->info('📝 Publishing view files...');
        $this->call('vendor:publish', [
            '--tag' => 'multitenant-views',
            '--force' => $this->option('force') ?? false,
        ]);

        $this->newLine();
        $this->components->info('Multi-Tenant Package setup completed successfully!');
        $this->newLine();

        $this->components->twoColumnDetail('Next Steps:', '');
        $this->components->bulletList([
            'Review and customize config/multitenant.php',
            'Configure central_domains and static_domains in config',
            'Review and customize the published migrations',
            'Review route files: routes/central.php, routes/tenant.php, routes/static.php',
            'Run: php artisan migrate',
            'Create your first tenant: php artisan tenant:create',
        ]);

        return self::SUCCESS;
    }

    /**
     * Publish migration stubs to the application's migrations folder.
     */
    protected function publishMigrations(): void
    {
        $stubsPath = __DIR__ . '/../../stubs/migrations';
        $migrationsPath = database_path('migrations');

        $stubs = [
            'create_tenants_table.php.stub',
            'create_domains_table.php.stub',
        ];

        foreach ($stubs as $stub) {
            $timestamp = now()->addSeconds(array_search($stub, $stubs))->format('Y_m_d_His');
            $filename = $timestamp . '_' . str_replace('.php.stub', '.php', $stub);
            $destination = $migrationsPath . '/' . $filename;

            if (File::exists($destination)) {
                $this->components->warn("Migration already exists: {$filename}");
                continue;
            }

            File::copy($stubsPath . '/' . $stub, $destination);
            $this->components->task("Published: {$filename}");
        }
    }

    /**
     * Publish route stubs to the application's routes folder.
     */
    protected function publishRoutes(): void
    {
        $stubsPath = __DIR__ . '/../../stubs/routes';
        $routesPath = base_path('routes');

        $stubs = [
            'central.php.stub' => 'central.php',
            'tenant.php.stub' => 'tenant.php',
            'static.php.stub' => 'static.php',
        ];

        foreach ($stubs as $stub => $filename) {
            $destination = $routesPath . '/' . $filename;

            if (File::exists($destination) && !$this->option('force')) {
                $this->components->warn("Route file already exists: {$filename}");
                continue;
            }

            File::copy($stubsPath . '/' . $stub, $destination);
            $this->components->task("Published: {$filename}");
        }
    }
}
