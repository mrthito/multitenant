<?php

namespace MrThito\MultiTenant\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\MorphTo;
use Illuminate\Database\Eloquent\SoftDeletes;

/**
 * Tenant Model
 *
 * This is the base model for multi-tenant applications. It represents a single
 * tenant in your system. This model is intentionally kept minimal to allow you
 * to extend it in your application and add any custom fields you need.
 *
 * Example of extending in your application:
 * ```php
 * namespace App\Models;
 *
 * use MrThito\MultiTenant\Models\Tenant as BaseTenant;
 *
 * class Tenant extends BaseTenant
 * {
 *     protected $fillable = [
 *         'name',
 *         'company_size',
 *         'industry',
 *         'subscription_plan',
 *         // Add any custom fields here
 *     ];
 * }
 * ```
 *
 * @property string $id UUID primary key
 * @property string $name The tenant's name or company name
 * @property string $status Current status (active, inactive, suspended, pending)
 * @property array|null $settings JSON field for storing tenant-specific configuration
 * @property string|null $owner_type Polymorphic owner type
 * @property int|null $owner_id Polymorphic owner ID
 * @property \Illuminate\Support\Carbon|null $verified_at Timestamp when tenant was verified
 * @property \Illuminate\Support\Carbon $created_at
 * @property \Illuminate\Support\Carbon $updated_at
 * @property \Illuminate\Support\Carbon|null $deleted_at Soft delete timestamp
 *
 * @property-read \Illuminate\Database\Eloquent\Collection|\MrThito\MultiTenant\Models\Domain[] $domains
 * @property-read \Illuminate\Database\Eloquent\Model|null $owner
 */
class Tenant extends Model
{
    use HasUuids;
    use SoftDeletes;

    /**
     * Tenant status constants.
     *
     * These represent the various states a tenant can be in.
     */
    public const STATUS_ACTIVE = 'active';
    public const STATUS_INACTIVE = 'inactive';
    public const STATUS_SUSPENDED = 'suspended';
    public const STATUS_PENDING = 'pending';

    /**
     * The attributes that are mass assignable.
     *
     * @var array<string>
     */
    protected $fillable = [
        'name',
        'status',
        'settings',
        'owner_type',
        'owner_id',
    ];

    /**
     * The attributes that should be cast.
     *
     * Cast settings to array for easy JSON handling.
     * verified_at is cast to datetime for proper Carbon instance handling.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'settings' => 'array',
        'verified_at' => 'datetime',
    ];

    /**
     * The attributes that should have default values.
     *
     * @var array<string, mixed>
     */
    protected $attributes = [
        'status' => self::STATUS_PENDING,
    ];

    /**
     * Get all domains associated with this tenant.
     *
     * A tenant can have multiple domains (e.g., example.com, app.example.com).
     * One domain can be marked as primary using the is_primary flag on the Domain model.
     *
     * @return \Illuminate\Database\Eloquent\Relations\HasMany
     */
    public function domains(): HasMany
    {
        return $this->hasMany(Domain::class);
    }

    /**
     * Get the owner of this tenant (polymorphic relationship).
     *
     * The owner can be any model (User, Organization, etc.) depending on your
     * application's needs. This is a nullable relationship, allowing tenants
     * without specific owners.
     *
     * @return \Illuminate\Database\Eloquent\Relations\MorphTo
     */
    public function owner(): MorphTo
    {
        return $this->morphTo();
    }

    /**
     * Get the primary domain for this tenant.
     *
     * The primary domain is the main domain where this tenant's application
     * is accessed. Falls back to the first domain if no primary is set.
     *
     * @return \MrThito\MultiTenant\Models\Domain|null
     */
    public function primaryDomain(): ?Domain
    {
        return $this->domains()
            ->where('is_primary', true)
            ->first() ?? $this->domains()->first();
    }

    /**
     * Check if the tenant is currently active.
     *
     * Active tenants can fully access the application. This is the normal
     * operational state for a tenant.
     *
     * @return bool
     */
    public function isActive(): bool
    {
        return $this->status === self::STATUS_ACTIVE;
    }

    /**
     * Check if the tenant is suspended.
     *
     * Suspended tenants are temporarily blocked from accessing the application.
     * This is typically used for payment issues or policy violations.
     *
     * @return bool
     */
    public function isSuspended(): bool
    {
        return $this->status === self::STATUS_SUSPENDED;
    }

    /**
     * Check if the tenant is pending.
     *
     * Pending tenants are newly created and awaiting verification or setup.
     *
     * @return bool
     */
    public function isPending(): bool
    {
        return $this->status === self::STATUS_PENDING;
    }

    /**
     * Check if the tenant is verified.
     *
     * Verified tenants have completed the verification process (email, phone, etc.).
     *
     * @return bool
     */
    public function isVerified(): bool
    {
        return !is_null($this->verified_at);
    }

    /**
     * Activate the tenant.
     *
     * @return bool
     */
    public function activate(): bool
    {
        return $this->update(['status' => self::STATUS_ACTIVE]);
    }

    /**
     * Deactivate the tenant.
     *
     * @return bool
     */
    public function deactivate(): bool
    {
        return $this->update(['status' => self::STATUS_INACTIVE]);
    }

    /**
     * Suspend the tenant.
     *
     * @return bool
     */
    public function suspend(): bool
    {
        return $this->update(['status' => self::STATUS_SUSPENDED]);
    }

    /**
     * Mark the tenant as verified.
     *
     * This is typically called after email verification or account approval.
     *
     * @return bool
     */
    public function markAsVerified(): bool
    {
        return $this->update(['verified_at' => now()]);
    }

    /**
     * Get a setting value from the settings JSON field.
     *
     * @param string $key The setting key
     * @param mixed $default Default value if key doesn't exist
     * @return mixed
     */
    public function getSetting(string $key, mixed $default = null): mixed
    {
        return data_get($this->settings, $key, $default);
    }

    /**
     * Set a setting value in the settings JSON field.
     *
     * @param string $key The setting key
     * @param mixed $value The value to set
     * @return bool
     */
    public function setSetting(string $key, mixed $value): bool
    {
        $settings = $this->settings ?? [];
        data_set($settings, $key, $value);

        return $this->update(['settings' => $settings]);
    }
}
