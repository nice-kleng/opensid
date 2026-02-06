<?php

namespace App\Core\Subscription\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use App\Core\Subscription\Services\FeatureService;

class CheckModuleAccess
{
    protected FeatureService $featureService;

    public function __construct(FeatureService $featureService)
    {
        $this->featureService = $featureService;
    }

    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     * @param  string $moduleName  Format: 'module.bansos' or just 'bansos'
     */
    public function handle(Request $request, Closure $next, string $moduleName): Response
    {
        // Normalize module name to feature code format
        // e.g. 'bansos' -> 'module.bansos'
        if (! str_starts_with($moduleName, 'module.')) {
            $featureCode = 'module.' . $moduleName;
        } else {
            $featureCode = $moduleName;
        }

        if (! $this->featureService->canAccess($featureCode)) {
            // Jika request AJAX/JSON return 403 json
            if ($request->expectsJson()) {
                abort(403, "Paket Anda tidak mencakup akses ke modul: {$moduleName}");
            }

            // Jika request biasa, redirect ke dashboard dengan error
            return redirect()->route('dashboard')
                ->with('error', "Upgrade paket Anda untuk mengakses modul {$moduleName}.");
        }

        return $next($request);
    }
}
