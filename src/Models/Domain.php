<?php

namespace MrThito\MultiTenant\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * Domain Model
 *
 * Represents a domain associated with a tenant. Each tenant can have multiple
 * domains pointing to their application. One domain should be marked as primary.
 *
 * This model can also be extended in your application if you need additional
 * functionality or fields.
 *
 * Example of extending:
 * ```php
 * namespace App\Models;
 *
 * use MrThito\MultiTenant\Models\Domain as BaseDomain;
 *
 * class Domain extends BaseDomain
 * {
 *     protected $fillable = [
 *         'domain',
 *         'ssl_enabled',
 *         'status',
 *         'is_primary',
 *         'custom_ssl_certificate',
 *         // Add any custom fields here
 *     ];
 * }
 * ```
 *
 * @property int $id
 * @property int $tenant_id
 * @property string $domain The fully qualified domain name (e.g., example.com)
 * @property bool $ssl_enabled Whether SSL/HTTPS is enabled for this domain
 * @property string $status Current status of the domain (active, inactive, pending, etc.)
 * @property bool $is_primary Whether this is the primary domain for the tenant
 * @property \Illuminate\Support\Carbon $created_at
 * @property \Illuminate\Support\Carbon $updated_at
 *
 * @property-read \MrThito\MultiTenant\Models\Tenant $tenant
 */
class Domain extends Model
{
    /**
     * Domain status constants.
     *
     * These represent the various states a domain can be in.
     */
    public const STATUS_ACTIVE = 'active';
    public const STATUS_INACTIVE = 'inactive';
    public const STATUS_PENDING = 'pending';
    public const STATUS_FAILED = 'failed';

    /**
     * The attributes that are mass assignable.
     *
     * @var array<string>
     */
    protected $fillable = [
        'tenant_id',
        'domain',
        'ssl_enabled',
        'status',
        'is_primary',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'ssl_enabled' => 'boolean',
        'is_primary' => 'boolean',
    ];

    /**
     * The attributes that should have default values.
     *
     * @var array<string, mixed>
     */
    protected $attributes = [
        'ssl_enabled' => false,
        'status' => self::STATUS_ACTIVE,
        'is_primary' => false,
    ];

    /**
     * Get the tenant that owns this domain.
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function tenant(): BelongsTo
    {
        return $this->belongsTo(Tenant::class);
    }

    /**
     * Scope a query to only include active domains.
     *
     * Active domains are accessible and functional. Use this scope when
     * resolving which domain a request belongs to.
     *
     * @param \Illuminate\Database\Eloquent\Builder $query
     * @return \Illuminate\Database\Eloquent\Builder
     */
    public function scopeActive($query)
    {
        return $query->where('status', self::STATUS_ACTIVE);
    }

    /**
     * Scope a query to only include primary domains.
     *
     * @param \Illuminate\Database\Eloquent\Builder $query
     * @return \Illuminate\Database\Eloquent\Builder
     */
    public function scopePrimary($query)
    {
        return $query->where('is_primary', true);
    }

    /**
     * Check if this is the primary domain for the tenant.
     *
     * @return bool
     */
    public function isPrimary(): bool
    {
        return $this->is_primary;
    }

    /**
     * Check if this domain is currently active.
     *
     * @return bool
     */
    public function isActive(): bool
    {
        return $this->status === self::STATUS_ACTIVE;
    }

    /**
     * Check if SSL is enabled for this domain.
     *
     * @return bool
     */
    public function hasSsl(): bool
    {
        return $this->ssl_enabled;
    }

    /**
     * Mark this domain as the primary domain for its tenant.
     *
     * This will automatically unset any other primary domain for the same tenant.
     *
     * @return bool
     */
    public function makePrimary(): bool
    {
        // Unset any existing primary domain for this tenant
        static::where('tenant_id', $this->tenant_id)
            ->where('id', '!=', $this->id)
            ->update(['is_primary' => false]);

        return $this->update(['is_primary' => true]);
    }

    /**
     * Activate this domain.
     *
     * @return bool
     */
    public function activate(): bool
    {
        return $this->update(['status' => self::STATUS_ACTIVE]);
    }

    /**
     * Deactivate this domain.
     *
     * @return bool
     */
    public function deactivate(): bool
    {
        return $this->update(['status' => self::STATUS_INACTIVE]);
    }

    /**
     * Get the validation rules for domain.
     *
     * These rules ensure domain names are valid and properly formatted.
     *
     * @return array<string, mixed>
     */
    public static function validationRules(): array
    {
        return [
            'domain' => [
                'required',
                'string',
                'max:255',
                'unique:domains,domain',
                'regex:/^(?:[-A-Za-z0-9]+\.)+[A-Za-z]{2,}$/',
            ],
            'tenant_id' => ['required', 'exists:tenants,id'],
            'ssl_enabled' => ['boolean'],
            'status' => ['string', 'in:active,inactive,pending,failed'],
            'is_primary' => ['boolean'],
        ];
    }

    /**
     * Validate if the domain name is properly formatted.
     *
     * Checks if the domain follows proper DNS naming conventions.
     *
     * @param string $domain The domain name to validate
     * @return bool
     */
    public static function isValidDomainFormat(string $domain): bool
    {
        // Check basic format: subdomain.domain.tld
        if (!preg_match('/^(?:[-A-Za-z0-9]+\.)+[A-Za-z]{2,}$/', $domain)) {
            return false;
        }

        // Check overall length (DNS limit is 253 characters)
        if (strlen($domain) > 253) {
            return false;
        }

        // Check each label length (max 63 characters)
        $labels = explode('.', $domain);
        foreach ($labels as $label) {
            if (strlen($label) > 63 || strlen($label) === 0) {
                return false;
            }
        }

        return true;
    }

    /**
     * Check if domain already exists in the system.
     *
     * @param string $domain The domain name to check
     * @param string|null $excludeId Exclude this ID from the check (for updates)
     * @return bool
     */
    public static function domainExists(string $domain, ?string $excludeId = null): bool
    {
        $query = static::where('domain', $domain);

        if ($excludeId) {
            $query->where('id', '!=', $excludeId);
        }

        return $query->exists();
    }
}
