<?php

namespace App\Core\Tenant\Scopes;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Scope;
use Illuminate\Support\Facades\App;

class TenantScope implements Scope
{
    /**
     * Apply the scope to a given Eloquent query builder.
     */
    public function apply(Builder $builder, Model $model): void
    {
        // Hanya apply jika ada Tenant yang sedang aktif di context
        if (App::bound('tenant')) {
            $tenantId = App::make('tenant')->id;

            // Filter query wajib by tenant_id
            $builder->where('tenant_id', $tenantId);
        }
    }
}
