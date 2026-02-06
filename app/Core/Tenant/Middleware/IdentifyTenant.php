<?php

namespace App\Core\Tenant\Middleware;

use App\Core\Tenant\Services\TenantService;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class IdentifyTenant
{
    protected TenantService $tenantService;

    public function __construct(TenantService $tenantService)
    {
        $this->tenantService = $tenantService;
    }

    /**
     * Handle an incoming request.
     */
    public function handle(Request $request, Closure $next): Response
    {
        // Skip for central domain routes (e.g., landing page, super admin login)
        // We can check if the route has a 'central' middleware or name pattern
        // For now, let's assume this middleware is ONLY applied to tenant routes.

        $tenant = $this->tenantService->resolveTenant($request);

        if (! $tenant) {
            abort(404, 'Desa tidak ditemukan atau tidak aktif.');
        }

        // Bind Current Tenant to Container
        app()->instance('tenant', $tenant);

        // Set default parameter for route generation
        // Allows route('tenant.login') to work without passing ['tenant' => 'kode_desa'] manually
        \Illuminate\Support\Facades\URL::defaults(['tenant' => $tenant->kode_desa]);

        return $next($request);
    }
}
