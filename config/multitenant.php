<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Tenant Identification
    |--------------------------------------------------------------------------
    |
    | Configure how tenants are identified. Options: 'domain', 'subdomain', 'path'
    |
    */

    'identification' => 'domain',

    /*
    |--------------------------------------------------------------------------
    | Tenant Model
    |--------------------------------------------------------------------------
    |
    | The model to use for tenants
    |
    */

    'tenant_model' => \MrThito\MultiTenant\Models\Tenant::class,

    /*
    |--------------------------------------------------------------------------
    | Domain Model
    |--------------------------------------------------------------------------
    |
    | The model to use for domains
    |
    */

    'domain_model' => \MrThito\MultiTenant\Models\Domain::class,

    /*
    |--------------------------------------------------------------------------
    | Central Domains
    |--------------------------------------------------------------------------
    |
    | Domains that should not be treated as tenant domains.
    | These are your main application domains.
    |
    */

    'central_domains' => [
        'localhost',
        '127.0.0.1',
        // 'example.com',
        // 'www.example.com',
    ],

    /*
    |--------------------------------------------------------------------------
    | Static Domains
    |--------------------------------------------------------------------------
    |
    | Specific subdomains that should be treated as static domains
    | (not tenant domains). Example: admin.example.com, app.example.com
    |
    */

    'static_domains' => [
        // 'admin.example.com',
        // 'app.example.com',
        // 'panel.example.com',
    ],

    /*
    |--------------------------------------------------------------------------
    | Database Configuration
    |--------------------------------------------------------------------------
    |
    | Configure tenant database settings
    |
    */

    'database' => [
        'prefix' => 'tenant_',
        'suffix' => '',
        'connection' => 'mysql',
    ],

    /*
    |--------------------------------------------------------------------------
    | Cache Configuration
    |--------------------------------------------------------------------------
    |
    | Configure tenant-specific cache settings
    |
    */

    'cache' => [
        'enabled' => true,
        'tag_prefix' => 'tenant_',
    ],

    /*
    |--------------------------------------------------------------------------
    | Tenant Features
    |--------------------------------------------------------------------------
    |
    | Enable or disable tenant features
    |
    */

    'features' => [
        'separate_databases' => true,
        'shared_database' => false,
        'queue_tenancy' => true,
        'soft_deletes' => true,
        'tenant_verification' => true,
        'domain_verification' => false,
    ],

    /*
    |--------------------------------------------------------------------------
    | Notification Settings
    |--------------------------------------------------------------------------
    |
    | Configure notification behavior for tenant events
    |
    */

    'notifications' => [
        'enabled' => true,
        'send_to_owner' => true,
        'tenant_created' => true,
        'tenant_verified' => true,
        'domain_added' => true,
    ],

    /*
    |--------------------------------------------------------------------------
    | Route Files
    |--------------------------------------------------------------------------
    |
    | Configure custom route files for different domain types
    |
    */

    'routes' => [
        'central' => base_path('routes/central.php'),
        'tenant' => base_path('routes/tenant.php'),
        'static' => base_path('routes/static.php'),
    ],

];
