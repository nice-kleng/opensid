<?php

namespace App\Core\Subscription\Services;

use App\Core\Tenant\Models\Tenant;
use App\Core\Subscription\Models\PlanFeature;

class FeatureService
{
    /**
     * Check if the current tenant has access to a specific module.
     * e.g., 'module.bansos'
     */
    public function canAccess(string $featureCode, ?Tenant $tenant = null): bool
    {
        $tenant = $tenant ?? app('tenant');

        if (! $tenant || ! $tenant->plan) {
            return false;
        }

        // 1. Check specific feature override for this plan
        $feature = $tenant->plan->features()
            ->where('feature_code', $featureCode)
            ->first();

        // If feature defined, return its boolean value (true/false)
        if ($feature) {
            return filter_var($feature->value, FILTER_VALIDATE_BOOLEAN);
        }

        // Default to false if not strictly defined?
        // Or true if we assume open by default?
        // Better safe: False.
        return false;
    }

    /**
     * Get the limit value for a specific feature.
     * Returns -1 for unlimited.
     * e.g., 'limit.users'
     */
    public function getLimit(string $featureCode, ?Tenant $tenant = null): int
    {
        $tenant = $tenant ?? app('tenant');

        if (! $tenant || ! $tenant->plan) {
            return 0; // No plan = 0 limit
        }

        $feature = $tenant->plan->features()
            ->where('feature_code', $featureCode)
            ->first();

        if ($feature) {
            return (int) $feature->value; // '5' or '-1'
        }

        return 0; // Default limit 0 if not defined
    }

    /**
     * Check if the tenant has sufficient quota for a feature.
     *
     * @param string $featureCode e.g., 'limit.users'
     * @param int $currentUsage Current count of items (e.g., User::count())
     * @return bool
     */
    public function checkQuota(string $featureCode, int $currentUsage, ?Tenant $tenant = null): bool
    {
        $limit = $this->getLimit($featureCode, $tenant);

        // Unlimited
        if ($limit === -1) {
            return true;
        }

        return $currentUsage < $limit;
    }
}
