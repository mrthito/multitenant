<?php

namespace MrThito\MultiTenant\Traits;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use MrThito\MultiTenant\Models\Tenant;

trait BelongsToTenant
{
    /**
     * Boot the trait.
     */
    protected static function bootBelongsToTenant(): void
    {
        // Blueprint: Automatically scope models to current tenant
    }

    /**
     * Get the tenant that owns the model.
     */
    public function tenant(): BelongsTo
    {
        return $this->belongsTo(Tenant::class);
    }

    /**
     * Scope a query to only include models for the current tenant.
     */
    public function scopeForTenant(Builder $query, ?int $tenantId = null): Builder
    {
        // Blueprint: Scope query to tenant
    }
}
