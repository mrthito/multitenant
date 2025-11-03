<?php

namespace MrThito\MultiTenant\Services;

use Illuminate\Http\Request;

class DomainService
{
    /**
     * Determine the domain type based on the current request.
     */
    public function getDomainType(Request $request): string
    {
        $host = $request->getHost();

        // Check if it's a central domain
        if ($this->isCentralDomain($host)) {
            return 'central';
        }

        // Check if it's a static domain
        if ($this->isStaticDomain($host)) {
            return 'static';
        }

        // Otherwise, it's a tenant domain
        return 'tenant';
    }

    /**
     * Check if the given host is a central domain.
     */
    public function isCentralDomain(string $host): bool
    {
        $centralDomains = config('multitenant.central_domains', []);

        foreach ($centralDomains as $domain) {
            if ($host === $domain || $this->matchesPattern($host, $domain)) {
                return true;
            }
        }

        return false;
    }

    /**
     * Check if the given host is a static domain.
     */
    public function isStaticDomain(string $host): bool
    {
        $staticDomains = config('multitenant.static_domains', []);

        foreach ($staticDomains as $domain) {
            if ($host === $domain || $this->matchesPattern($host, $domain)) {
                return true;
            }
        }

        return false;
    }

    /**
     * Check if the given host is a tenant domain.
     */
    public function isTenantDomain(string $host): bool
    {
        return !$this->isCentralDomain($host) && !$this->isStaticDomain($host);
    }

    /**
     * Match host against pattern (supports wildcards).
     */
    protected function matchesPattern(string $host, string $pattern): bool
    {
        $pattern = str_replace(['.', '*'], ['\.', '.*'], $pattern);
        return (bool) preg_match("/^{$pattern}$/", $host);
    }

    /**
     * Get the tenant identifier from the host.
     */
    public function getTenantIdentifier(string $host): ?string
    {
        $identificationMethod = config('multitenant.identification', 'domain');

        return match ($identificationMethod) {
            'subdomain' => $this->extractSubdomain($host),
            'domain' => $host,
            default => $host,
        };
    }

    /**
     * Extract subdomain from host.
     */
    protected function extractSubdomain(string $host): ?string
    {
        $parts = explode('.', $host);

        if (count($parts) >= 2) {
            return $parts[0];
        }

        return null;
    }
}
