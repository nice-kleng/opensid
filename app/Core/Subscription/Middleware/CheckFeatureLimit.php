<?php

namespace App\Core\Subscription\Middleware;

use App\Core\Subscription\Services\FeatureService;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckFeatureLimit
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
     * @param  string  $limitCode  e.g. 'limit.users'
     * @param  string  $modelClass  e.g. 'App\Models\User' (Fully Qualified Class Name)
     */
    public function handle(Request $request, Closure $next, string $limitCode, string $modelClass): Response
    {
        // 1. Resolve Current Usage
        // Kita butuh tenant_id dari current tenant untuk count
        $tenantId = app('tenant')->id;

        // Asumsi Model punya 'tenant_id' column
        // Hati-hati: Model class harus valid string
        if (! class_exists($modelClass)) {
            // Bisa jadi dia alias atau string biasa, but let's assume valid model for now
            // Atau kita pass current usage via logic lain?
            // Middleware agak sulit hitung dinamis tanpa query.
            abort(500, "Middleware CheckFeatureLimit: Model {$modelClass} not found.");
        }

        $currentUsage = $modelClass::where('tenant_id', $tenantId)->count();

        // 2. Check Quota via Service
        if (! $this->featureService->checkQuota($limitCode, $currentUsage)) {
            $limit = $this->featureService->getLimit($limitCode);

            if ($request->expectsJson()) {
                abort(403, "Anda telah mencapai batas maksimal ({$limit}) untuk fitur ini.");
            }

            return back()->with('error', "Kuota habis! Maksimal {$limit} data. Silakan upgrade paket.");
        }

        return $next($request);
    }
}
