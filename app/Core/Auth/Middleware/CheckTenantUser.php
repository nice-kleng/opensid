<?php

namespace App\Core\Auth\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Illuminate\Support\Facades\Auth;

class CheckTenantUser
{
    /**
     * Handle an incoming request.
     * Verify that the authenticated user belongs to the current resolved tenant.
     */
    public function handle(Request $request, Closure $next): Response
    {
        $user = Auth::guard('tenant')->user();
        $tenant = app('tenant'); // Resolved by IdentifyTenant middleware

        if ($user && $user->tenant_id !== $tenant->id) {
            // User login dari desa lain (Session bocor? Atau percobaan akses ilegal)
            Auth::guard('tenant')->logout();

            abort(403, 'Anda tidak memiliki akses ke desa ini.');
        }

        return $next($request);
    }
}
