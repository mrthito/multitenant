# Models & Relationships Implementation Summary

This document provides a comprehensive overview of the Models & Relationships implementation completed for the MultiTenant package.

## Overview

The implementation follows Laravel best practices and provides a flexible, extensible foundation for multi-tenant applications with comprehensive event system and validation.

## Components Implemented

### 1. Tenant Model Enhancements

**File:** `src/Models/Tenant.php`

**Key Features:**
- **UUID Primary Key** - Uses Laravel's `HasUuids` trait for globally unique identifiers
- **Status Management** - String-based status field (not enum) with constants:
  - `STATUS_ACTIVE` - Tenant is fully operational
  - `STATUS_INACTIVE` - Tenant account is disabled
  - `STATUS_SUSPENDED` - Temporarily blocked access
  - `STATUS_PENDING` - Newly created, awaiting verification
- **Soft Deletes** - Uses Laravel's `SoftDeletes` trait for recoverable deletion
- **Polymorphic Owner** - Flexible ownership via `morphTo` relationship (nullable)
- **Verification System** - `verified_at` timestamp for email/account verification
- **Settings Management** - JSON field with `getSetting()` and `setSetting()` helper methods

**Helper Methods:**
- `isActive()` - Check if tenant is active
- `isSuspended()` - Check if tenant is suspended
- `isPending()` - Check if tenant is pending
- `isVerified()` - Check if tenant is verified
- `activate()` - Set status to active
- `deactivate()` - Set status to inactive
- `suspend()` - Set status to suspended
- `markAsVerified()` - Mark tenant as verified

**Relationships:**
- `domains()` - HasMany relationship to Domain model
- `owner()` - MorphTo polymorphic relationship
- `primaryDomain()` - Helper to get primary domain

### 2. Domain Model Enhancements

**File:** `src/Models/Domain.php`

**Key Features:**
- **Regular Auto-increment ID** - Standard Laravel ID (not UUID)
- **Validation Rules** - Static method `validationRules()` with comprehensive rules
- **Domain Format Validation** - Validates DNS naming conventions
- **Existence Checking** - Check if domain already exists
- **Status Constants** - Active, inactive, pending, failed

**Validation Methods:**
- `validationRules()` - Returns array of validation rules
- `isValidDomainFormat()` - Validates domain name format
- `domainExists()` - Checks if domain exists in system

**Existing Features Maintained:**
- `ssl_enabled` boolean field
- `status` string field
- `is_primary` boolean field
- Query scopes: `scopeActive()`, `scopePrimary()`
- Helper methods: `isPrimary()`, `isActive()`, `hasSsl()`, `makePrimary()`, `activate()`, `deactivate()`

### 3. Migration Stubs

#### Tenant Migration Stub

**File:** `stubs/migrations/create_tenants_table.php.stub`

**Schema:**
```php
$table->uuid('id')->primary();              // UUID primary key
$table->string('name');                     // Tenant name
$table->string('status')->default('pending'); // Status (active, inactive, suspended, pending)
$table->json('settings')->nullable();       // JSON settings
$table->nullableMorphs('owner');           // Polymorphic owner
$table->timestamp('verified_at')->nullable(); // Verification timestamp
$table->timestamps();                       // created_at, updated_at
$table->softDeletes();                     // deleted_at

// Indexes
$table->index('status');
$table->index(['owner_type', 'owner_id']);
$table->index('verified_at');
```

#### Domain Migration Stub

**File:** `stubs/migrations/create_domains_table.php.stub`

**Schema Maintained:**
- Regular auto-increment ID
- `tenant_id`, `domain`, `ssl_enabled`, `status`, `is_primary`
- Comprehensive indexes

### 4. Events System

All events include comprehensive PHPDoc with usage examples and are structured for individual dispatch.

#### Tenant Events

**TenantCreated** - `src/Events/TenantCreated.php`
- Fired when new tenant is created
- Use for: welcome emails, default settings, notifications

**TenantUpdated** - `src/Events/TenantUpdated.php`
- Fired when tenant is updated
- Use for: change tracking, external system sync

**TenantDeleted** - `src/Events/TenantDeleted.php`
- Fired when tenant is deleted (soft or hard)
- Use for: cleanup, archiving, notifications

**TenantVerified** - `src/Events/TenantVerified.php`
- Fired when tenant is marked as verified
- Use for: activation, confirmation emails, onboarding

#### Domain Events

**DomainAdded** - `src/Events/DomainAdded.php`
- Fired when domain is added to tenant
- Use for: DNS verification, SSL setup, notifications

**DomainRemoved** - `src/Events/DomainRemoved.php`
- Fired when domain is removed from tenant
- Use for: cleanup, certificate revocation, DNS removal

**DomainVerified** - `src/Events/DomainVerified.php`
- Fired when domain verification succeeds
- Use for: activation, SSL provisioning, notifications

### 5. Model Observers

**TenantObserver** - `src/Observers/TenantObserver.php`
- Automatically dispatches events on model lifecycle
- Handles: `created`, `updated`, `deleted`, `restored`, `forceDeleted`
- Smart detection: fires `TenantVerified` when `verified_at` changes

**DomainObserver** - `src/Observers/DomainObserver.php`
- Automatically dispatches events on model lifecycle
- Handles: `created`, `updated`, `deleted`
- Config-aware: checks `domain_verification` feature flag

### 6. Configuration Updates

**File:** `config/multitenant.php`

**New Feature Flags:**
```php
'features' => [
    'soft_deletes' => true,
    'tenant_verification' => true,
    'domain_verification' => false,
],
```

**New Notification Settings:**
```php
'notifications' => [
    'enabled' => true,
    'send_to_owner' => true,
    'tenant_created' => true,
    'tenant_verified' => true,
    'domain_added' => true,
],
```

### 7. Service Provider Updates

**File:** `src/MultiTenantServiceProvider.php`

**New Features:**
- `registerObservers()` method to register model observers
- Observers registered in `boot()` method
- Automatic event dispatching for all model actions

## Usage Examples

### Creating a Tenant with Owner

```php
use App\Models\User;
use MrThito\MultiTenant\Models\Tenant;

$user = User::find(1);

$tenant = Tenant::create([
    'name' => 'Acme Corporation',
    'owner_type' => User::class,
    'owner_id' => $user->id,
]);

// TenantCreated event is automatically dispatched
```

### Managing Tenant Status

```php
// Activate tenant
$tenant->activate();

// Suspend tenant
$tenant->suspend();

// Verify tenant
$tenant->markAsVerified();
// Both TenantUpdated and TenantVerified events are dispatched
```

### Using Settings

```php
// Set individual settings
$tenant->setSetting('theme', 'dark');
$tenant->setSetting('notifications.email', true);

// Get settings
$theme = $tenant->getSetting('theme'); // 'dark'
$emailEnabled = $tenant->getSetting('notifications.email', false);
```

### Adding Domains

```php
use MrThito\MultiTenant\Models\Domain;

$domain = Domain::create([
    'tenant_id' => $tenant->id,
    'domain' => 'acme.example.com',
    'is_primary' => true,
]);

// DomainAdded event is automatically dispatched
```

### Domain Validation

```php
// Validate domain format
if (Domain::isValidDomainFormat('example.com')) {
    // Valid domain
}

// Check if domain exists
if (Domain::domainExists('example.com')) {
    // Domain already registered
}

// Use validation rules in controller
$validated = $request->validate(Domain::validationRules());
```

### Listening to Events

Create listeners in your application:

```php
// app/Listeners/SendTenantWelcomeEmail.php
namespace App\Listeners;

use MrThito\MultiTenant\Events\TenantCreated;
use Illuminate\Contracts\Queue\ShouldQueue;

class SendTenantWelcomeEmail implements ShouldQueue
{
    public function handle(TenantCreated $event): void
    {
        if ($event->tenant->owner) {
            $event->tenant->owner->notify(
                new WelcomeNotification($event->tenant)
            );
        }
    }
}
```

Register in `EventServiceProvider`:

```php
protected $listen = [
    \MrThito\MultiTenant\Events\TenantCreated::class => [
        \App\Listeners\SendTenantWelcomeEmail::class,
        \App\Listeners\SetupTenantDefaults::class,
    ],
    \MrThito\MultiTenant\Events\TenantVerified::class => [
        \App\Listeners\ActivateVerifiedTenant::class,
    ],
];
```

### Disabling Events

For bulk operations where you don't want events:

```php
use MrThito\MultiTenant\Models\Tenant;

Tenant::withoutEvents(function () {
    // No events will be fired
    Tenant::create([...]);
    Tenant::where('status', 'pending')->delete();
});
```

## Design Decisions

1. **UUID for Tenant, ID for Domain**: Tenants use UUID for better security and distribution, while domains use regular IDs for simplicity and performance.

2. **String Status (Not Enum)**: Status is stored as string instead of enum for flexibility and easier customization by users.

3. **Nullable Owner**: Owner relationship is nullable to support tenants without specific owners or system-created tenants.

4. **Event-Based Architecture**: All actions dispatch events for maximum flexibility and extensibility.

5. **Observer Pattern**: Observers automatically dispatch events, ensuring consistent behavior without manual event calls.

6. **Configurable Features**: All major features can be toggled via configuration for flexibility.

7. **Comprehensive Validation**: Domain validation includes DNS standards and format checking.

8. **Soft Deletes**: Enabled by default for data safety and historical tracking.

## Configuration

All features are configurable. Users can:
- Enable/disable soft deletes
- Enable/disable verification systems
- Configure notification behavior
- Customize event listeners
- Extend models with additional fields
- Override validation rules

## Next Steps

To use these models in your application:

1. Run `php artisan tenant:setup` to publish migrations
2. Customize migrations as needed
3. Run `php artisan migrate`
4. Create event listeners for your business logic
5. Extend models in your application if needed

## File Changes Summary

**Modified Files:**
- `src/Models/Tenant.php`
- `src/Models/Domain.php`
- `src/Events/TenantCreated.php`
- `src/Events/TenantDeleted.php`
- `src/MultiTenantServiceProvider.php`
- `config/multitenant.php`
- `stubs/migrations/create_tenants_table.php.stub`
- `stubs/migrations/create_domains_table.php.stub`

**New Files:**
- `src/Events/TenantUpdated.php`
- `src/Events/TenantVerified.php`
- `src/Events/DomainAdded.php`
- `src/Events/DomainRemoved.php`
- `src/Events/DomainVerified.php`
- `src/Observers/TenantObserver.php`
- `src/Observers/DomainObserver.php`

## Testing Recommendations

1. Test UUID generation and uniqueness
2. Test status transitions and validations
3. Test soft delete and restore functionality
4. Test polymorphic owner relationships
5. Test verification workflow
6. Test domain validation rules
7. Test event dispatching for all actions
8. Test settings JSON field operations
9. Test observer behavior
10. Test with and without events

---

**Commit:** `feat: implement comprehensive Models & Relationships system`  
**Branch:** `feature/models-and-relationships`  
**Date:** Implementation completed

