# Multi-Tenant Package for Laravel

A comprehensive multi-tenant package for Laravel applications.

## Installation

```bash
composer require mrthito/multitenant
```

## Setup

Run the one-time setup command to publish configuration, migrations, and routes:

```bash
php artisan tenant:setup
```

This command will:
- Publish the configuration file to `config/multitenant.php`
- Publish migration stubs to your `database/migrations` folder
- Publish route files: `routes/central.php`, `routes/tenant.php`, `routes/static.php`
- Publish view files

### Configuration

Edit `config/multitenant.php` to configure your domains:

```php
'central_domains' => [
    'example.com',        // Main domain
    'www.example.com',
],

'static_domains' => [
    'admin.example.com',  // Admin panel
    'app.example.com',    // SaaS app dashboard
],
```

Customize the published files as needed, then run migrations:

```bash
php artisan migrate
```

## Usage

### Creating a Tenant

```bash
php artisan tenant:create "Tenant Name" "tenant.domain.com"
```

### Listing Tenants

```bash
php artisan tenant:list
```

### Deleting a Tenant

```bash
php artisan tenant:delete {id}
```

## Features

- Multi-database tenant isolation
- Domain-based tenant identification
- Automatic tenant scoping
- Console commands for tenant management
- Events and listeners
- Queue job support
- Customizable migrations via stubs
- One-command setup process

## Routing System

The package automatically loads different route files based on the domain type:

### Central Domain Routes (`routes/central.php`)
Loaded for main application domains configured in `central_domains`.
- Example: `example.com`, `www.example.com`
- Use for: Landing pages, marketing pages, pricing, etc.

### Tenant Routes (`routes/tenant.php`)
Loaded for tenant-specific domains/subdomains.
- Example: `tenant1.example.com`, `tenant2.example.com`
- Use for: Tenant-specific application features
- Automatically scoped to current tenant

### Static Routes (`routes/static.php`)
Loaded for specific static subdomains configured in `static_domains`.
- Example: `admin.example.com`, `app.example.com`
- Use for: Admin panels, management dashboards

### Helper Functions

```php
// Get current domain type
domain_type(); // Returns: 'central', 'tenant', or 'static'

// Check domain type
is_tenant_domain();   // true if tenant domain
is_central_domain();  // true if central domain
is_static_domain();   // true if static domain

// Get current tenant
tenant();      // Returns current Tenant model
tenant_id();   // Returns current tenant ID
```

## Available Commands

- `php artisan tenant:setup` - Setup the package (publish config, migrations, and routes)
- `php artisan tenant:create {name} {domain}` - Create a new tenant
- `php artisan tenant:list` - List all tenants
- `php artisan tenant:delete {id}` - Delete a tenant

## License

MIT

