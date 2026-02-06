<?php

namespace App\Core\Tenant\Services;

use App\Core\Tenant\Models\Tenant;
use Illuminate\Http\Request;

class TenantService
{
    protected ?Tenant $currentTenant = null;

    /**
     * Identify and set the current tenant based on request.
     */
    public function resolveTenant(Request $request): ?Tenant
    {
        // 1. Check Custom Domain
        $host = $request->getHost();
        $tenant = Tenant::where('domain', $host)->first();

        // 2. Check Subdomain (if not custom domain)
        if (! $tenant) {
            $subdomain = $this->getSubdomain($host);
            if ($subdomain) {
                $tenant = Tenant::where('kode_desa', $subdomain)->first();
            }
        }

        if ($tenant && $tenant->isActive()) {
            $this->setTenant($tenant);

            return $tenant;
        }

        return null;
    }

    /**
     * Set the current tenant globally.
     */
    public function setTenant(Tenant $tenant): void
    {
        $this->currentTenant = $tenant;

        // Bind to Service Container
        app()->instance('tenant', $tenant);
        app()->instance(Tenant::class, $tenant);

        // Share with all views
        view()->share('currentTenant', $tenant);
    }

    /**
     * Get the current active tenant.
     */
    public function getTenant(): ?Tenant
    {
        return $this->currentTenant;
    }

    /**
     * Extract subdomain from host.
     * e.g., desa.platform.test -> desa
     */
    protected function getSubdomain(string $host): ?string
    {
        $parts = explode('.', $host);

        // Logic: if host is "desa.localhost" (2 parts) -> desa is part 0
        // Logic: if host is "desa.platform.test" (3 parts) -> desa is part 0
        // Adjust this logic based on your APP_URL configuration

        // Simple logic for localhost/test environments:
        // Assume the last parts are the main domain.

        $envHost = parse_url(config('app.url'), PHP_URL_HOST);

        if (str_ends_with($host, $envHost)) {
            // Remove the main domain from the host
            $subdomain = str_replace('.'.$envHost, '', $host);

            // If subdomain is same as host, means no subdomain (e.g., accessing main domain)
            if ($subdomain === $host) {
                return null;
            }

            return $subdomain;
        }

        return null;
    }
}
