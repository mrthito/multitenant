<p align="center">
    <img src="https://banners.beyondco.de/Laravel%20Multi-Tenant.png?theme=light&packageManager=composer+require&packageName=mrthito%2Fmultitenant&pattern=architect&style=style_1&description=A+simple+yet+powerful%2C+intelligent+multi-tenant+package+for+Laravel&md=1&showWatermark=0&fontSize=100px&images=https%3A%2F%2Flaravel.com%2Fimg%2Flogomark.min.svg" alt="MrThito">
</p>

<p align="center">
    <a href="https://packagist.org/packages/mrthito/multitenant"><img src="https://img.shields.io/packagist/dt/mrthito/multitenant" alt="Total Downloads"></a>
    <a href="https://packagist.org/packages/mrthito/multitenant"><img src="https://img.shields.io/packagist/v/mrthito/multitenant" alt="Latest Stable Version"></a>
    <a href="https://packagist.org/packages/mrthito/multitenant"><img src="https://img.shields.io/packagist/l/mrthito/multitenant" alt="License"></a>
</p>

# Laravel Multi-Tenant Package

> **WARNING:** This package is currently under active development and is not production-ready. APIs may change without notice. Use at your own risk.

A powerful, intelligent multi-tenant package for Laravel applications with automatic domain detection, separate database support, and flexible routing system.

---

## Features

<table>
<tr>
<td width="50%">

### Core Features
- **Intelligent Domain Detection** - Automatic route loading based on domain type
- **Flexible Multi-Tenancy** - Separate databases or shared database
- **Smart Routing System** - Central, Tenant, and Static domain routes
- **One-Command Setup** - Get started in seconds
- **Database Isolation** - Complete tenant data separation

</td>
<td width="50%">

### Advanced Features
- **Tenant Scoping** - Automatic model scoping
- **Queue Support** - Tenant-aware job processing
- **Cache Isolation** - Per-tenant cache management
- **Storage Management** - Isolated file storage
- **Event System** - Comprehensive lifecycle events

</td>
</tr>
</table>

---

## Table of Contents

- [Requirements](#requirements)
- [Installation](#installation)
- [Quick Start](#quick-start)
- [Configuration](#configuration)
- [Routing System](#routing-system)
- [Usage Guide](#usage-guide)
- [Available Commands](#available-commands)
- [Helper Functions](#helper-functions)
- [Advanced Usage](#advanced-usage)
- [Testing](#testing)
- [Contributing](#contributing)
- [Security](#security)
- [Credits](#credits)
- [License](#license)

---

## Requirements

- PHP 8.2 or higher
- Laravel 12.0 or higher
- MySQL 5.7+ / PostgreSQL 10+ / SQLite 3.8+

---

## Installation

You can install the package via composer:

```bash
composer require mrthito/multitenant
```

The package will automatically register its service provider.

---

## Quick Start

### 1. Run Setup Command

```bash
php artisan tenant:setup
```

This command will:
- Publish configuration file to `config/multitenant.php`
- Publish migration stubs to `database/migrations/`
- Publish route files to `routes/` directory
- Publish view templates

### 2. Configure Your Domains

Edit `config/multitenant.php`:

```php
return [
    'central_domains' => [
        'example.com',          // Your main domain
        'www.example.com',
        'localhost',            // For local development
    ],

    'static_domains' => [
        'admin.example.com',    // Admin panel
        'app.example.com',      // Management dashboard
    ],

    // Tenants will be any other domain/subdomain
];
```

### 3. Run Migrations

```bash
php artisan migrate
```

### 4. Create Your First Tenant

```bash
php artisan tenant:create "Acme Corporation" "acme.example.com"
```

**That's it!** Your multi-tenant application is ready!

---

## Configuration

### Domain Types

The package supports three types of domains:

#### 1. Central Domains
Main application domains for marketing, landing pages, and public content.

```php
'central_domains' => [
    'example.com',
    'www.example.com',
],
```

**Use Case:** Landing pages, pricing, marketing, documentation

#### 2. Static Domains
Specific subdomains for admin panels and management interfaces.

```php
'static_domains' => [
    'admin.example.com',
    'panel.example.com',
],
```

**Use Case:** Super admin dashboard, system management, analytics

#### 3. Tenant Domains
Any domain not in the above lists (automatic tenant detection).

**Examples:** 
- `acme.example.com`
- `techcorp.example.com`
- `customdomain.com` (custom domains)

**Use Case:** Tenant-specific application features, dashboards, data

### Identification Methods

```php
'identification' => 'domain',  // Options: 'domain', 'subdomain', 'path'
```

### Database Configuration

```php
'database' => [
    'prefix' => 'tenant_',           // Prefix for tenant databases
    'suffix' => '',                   // Suffix for tenant databases
    'connection' => 'mysql',          // Default connection
],
```

### Feature Flags

```php
'features' => [
    'separate_databases' => true,     // Separate DB per tenant
    'shared_database' => false,       // Shared DB with scoping
    'queue_tenancy' => true,          // Tenant-aware queues
],
```

---

## Routing System

The package uses an **intelligent routing system** that automatically loads the correct routes based on the domain type.

### How It Works

```
┌─────────────────────────────────────────────────────────┐
│  Request: example.com                                   │
│  Type: CENTRAL                                          │
│  Loads: routes/central.php                             │
│  Use: Landing pages, pricing, marketing                 │
└─────────────────────────────────────────────────────────┘

┌─────────────────────────────────────────────────────────┐
│  Request: acme.example.com                              │
│  Type: TENANT                                           │
│  Loads: routes/tenant.php                              │
│  Use: Tenant dashboard, app features                    │
│  Context: tenant() helper available                     │
└─────────────────────────────────────────────────────────┘

┌─────────────────────────────────────────────────────────┐
│  Request: admin.example.com                             │
│  Type: STATIC                                           │
│  Loads: routes/static.php                              │
│  Use: Admin panel, system management                    │
└─────────────────────────────────────────────────────────┘
```

### Route File Examples

#### routes/central.php
```php
Route::get('/', function () {
    return view('welcome');
})->name('home');

Route::get('/pricing', function () {
    return view('pricing');
})->name('pricing');
```

#### routes/tenant.php
```php
Route::middleware(['web', 'tenant'])->group(function () {
    Route::get('/dashboard', function () {
        $tenant = tenant(); // Automatically available
        return view('tenant.dashboard', compact('tenant'));
    })->name('tenant.dashboard');
});
```

#### routes/static.php
```php
Route::middleware(['web', 'auth:admin'])->prefix('admin')->group(function () {
    Route::get('/', [AdminController::class, 'index']);
    Route::resource('tenants', TenantController::class);
});
```

---

## Usage Guide

### Creating Tenants

```php
use MrThito\MultiTenant\Models\Tenant;

$tenant = Tenant::create([
    'name' => 'Acme Corporation',
    'domain' => 'acme.example.com',
    'database' => 'tenant_acme',
    'is_active' => true,
    'settings' => [
        'timezone' => 'America/New_York',
        'locale' => 'en',
    ],
]);
```

### Adding Domains

```php
use MrThito\MultiTenant\Models\Domain;

$domain = $tenant->domains()->create([
    'domain' => 'acme.com',
    'is_primary' => false,
]);
```

### Accessing Current Tenant

```php
// Get current tenant
$tenant = tenant();

// Get tenant ID
$tenantId = tenant_id();

// Check if request is from tenant domain
if (is_tenant_domain()) {
    // Tenant-specific logic
}
```

### Scoping Models to Tenants

```php
use MrThito\MultiTenant\Traits\BelongsToTenant;

class Post extends Model
{
    use BelongsToTenant;

    // Posts are now automatically scoped to current tenant
}

// All queries are automatically scoped
$posts = Post::all(); // Only returns posts for current tenant
```

---

## Available Commands

### Tenant Management

```bash
# Create a new tenant
php artisan tenant:create "Company Name" "company.example.com"

# List all tenants
php artisan tenant:list

# Show tenant details
php artisan tenant:show {id}

# Delete a tenant
php artisan tenant:delete {id}
```

### Setup & Configuration

```bash
# Initial setup (one-time)
php artisan tenant:setup

# Setup with force overwrite
php artisan tenant:setup --force
```

### Database Operations

```bash
# Run migrations for all tenants
php artisan tenant:migrate

# Run migrations for specific tenant
php artisan tenant:migrate --tenant={id}

# Rollback migrations
php artisan tenant:migrate:rollback

# Seed tenant databases
php artisan tenant:seed
```

---

## Helper Functions

### Domain Detection

```php
// Get current domain type: 'central', 'tenant', or 'static'
$type = domain_type();

// Boolean checks
is_central_domain();  // true on example.com
is_tenant_domain();   // true on acme.example.com
is_static_domain();   // true on admin.example.com
```

### Tenant Access

```php
// Get current tenant instance
$tenant = tenant();

// Get current tenant ID
$tenantId = tenant_id();

// Switch tenant context
switch_tenant($tenant);
```

### Tenant-Aware Helpers

```php
// Tenant cache
tenant_cache('key', 'value');
tenant_cache_forget('key');

// Tenant storage path
$path = tenant_storage_path('invoices/invoice.pdf');

// Tenant URL
$url = tenant_url('/dashboard');
```

---

## Advanced Usage

### Custom Domain Resolution

```php
use MrThito\MultiTenant\Contracts\TenantResolver;

class CustomTenantResolver implements TenantResolver
{
    public function resolve(): ?Tenant
    {
        // Your custom logic here
    }
}
```

### Events & Listeners

```php
use MrThito\MultiTenant\Events\TenantCreated;

Event::listen(TenantCreated::class, function ($event) {
    // Send welcome email
    // Setup default data
    // Create admin user
});
```

### Queue Integration

```php
use MrThito\MultiTenant\Traits\TenantAware;

class ProcessInvoice implements ShouldQueue
{
    use TenantAware;

    public function handle()
    {
        // Tenant context is automatically restored
        $tenant = tenant();
    }
}
```

### Middleware Usage

```php
Route::middleware(['tenant'])->group(function () {
    // These routes require tenant context
});

Route::middleware(['requires-tenant'])->group(function () {
    // 404 if no tenant found
});
```

---

## Testing

```bash
# Run package tests
composer test

# Run with coverage
composer test:coverage

# Run specific test
vendor/bin/phpunit --filter TenantTest
```

### Writing Tests

```php
use MrThito\MultiTenant\Models\Tenant;

class TenantFeatureTest extends TestCase
{
    public function test_can_create_tenant()
    {
        $tenant = Tenant::create([
            'name' => 'Test Company',
            'domain' => 'test.example.com',
            'database' => 'tenant_test',
        ]);

        $this->assertDatabaseHas('tenants', [
            'domain' => 'test.example.com',
        ]);
    }
}
```

---

## Architecture

### Package Structure

```
packages/multitenant/
├── config/
│   └── multitenant.php          # Configuration file
├── database/
│   ├── migrations/              # (Not published)
│   └── seeders/
├── routes/
│   └── (Published to app)       # Route files
├── src/
│   ├── Commands/                # Artisan commands
│   ├── Contracts/               # Interfaces
│   ├── Events/                  # Event classes
│   ├── Exceptions/              # Custom exceptions
│   ├── Facade/                  # Facade classes
│   ├── Http/                    # Controllers, Middleware
│   ├── Jobs/                    # Queue jobs
│   ├── Listeners/               # Event listeners
│   ├── Models/                  # Eloquent models
│   ├── Repositories/            # Data repositories
│   ├── Services/                # Business logic
│   ├── Traits/                  # Reusable traits
│   └── helpers.php              # Helper functions
├── stubs/                       # Published templates
│   ├── migrations/
│   └── routes/
└── tests/                       # Package tests
```

---

## Contributing

We welcome contributions! Please see our [Contributing Guide](CONTRIBUTING.md) for details.

### Development Setup

1. Clone the repository
2. Install dependencies: `composer install`
3. Run tests: `composer test`
4. Check code style: `composer lint`

### Code of Conduct

Please review our [Code of Conduct](CODE_OF_CONDUCT.md) before contributing.

---

## Security

If you discover any security-related issues, please email **prashantrijal.721@gmail.com** instead of using the issue tracker.

All security vulnerabilities will be promptly addressed.

---

## Sponsorship

If this package helps you, consider supporting its development:

- Star this repository
- Report bugs and suggest features
- Improve documentation
- [Buy me a coffee](https://www.buymeacoffee.com/mrthito)
- [Sponsor on GitHub](https://github.com/sponsors/mrthito)

Your support is greatly appreciated!

---

## Changelog

Please see [CHANGELOG.md](CHANGELOG.md) for recent changes.

---

## Credits

- **[Prashant Rijal](https://github.com/mrthito)** - Creator & Maintainer
- **[All Contributors](../../contributors)** - Thank you!

### Inspiration

This package was inspired by:
- [spatie/laravel-multitenancy](https://github.com/spatie/laravel-multitenancy)
- [tenancy/tenancy](https://github.com/tenancy/tenancy)
- Laravel's elegant API design principles

---

## License

The Laravel Multi-Tenant Package is open-sourced software licensed under the [MIT license](LICENSE.md).

---

## Show Your Support

If you find this package useful, please give it a star on [GitHub](https://github.com/mrthito/multitenant)!

---

<p align="center">
    <strong>Built for the Laravel Community</strong>
</p>

<p align="center">
    <a href="https://laravel.com">
        <img src="https://img.shields.io/badge/Laravel-12.x-FF2D20?style=for-the-badge&logo=laravel" alt="Laravel 12.x">
    </a>
    <a href="https://www.php.net">
        <img src="https://img.shields.io/badge/PHP-8.2+-777BB4?style=for-the-badge&logo=php" alt="PHP 8.2+">
    </a>
    <a href="LICENSE.md">
        <img src="https://img.shields.io/badge/License-MIT-green?style=for-the-badge" alt="MIT License">
    </a>
</p>
