<?php

namespace App\Core\Tenant\Traits;

use App\Core\Tenant\Models\Tenant;
use App\Core\Tenant\Scopes\TenantScope;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\App;

trait BelongsToTenant
{
    /**
     * The "booted" method of the model.
     */
    protected static function bootBelongsToTenant(): void
    {
        // 1. Add Global Scope (Read Isolation)
        // Setiap query select otomatis ditambahkan "WHERE tenant_id = X"
        static::addGlobalScope(new TenantScope);

        // 2. Auto-fill tenant_id (Write Isolation)
        // Setiap create/save, otomatis set tenant_id dari current tenant
        static::creating(function (Model $model) {
            // Jika kolom tenant_id belum diisi manual,
            // dan aplikasi sedang dalam context tenant (bukan console/seeder tanpa context)
            if (! $model->getAttribute('tenant_id') && App::bound('tenant')) {
                $model->setAttribute('tenant_id', App::make('tenant')->id);
            }
        });
    }

    /**
     * Define relationship to Tenant.
     */
    public function tenant()
    {
        return $this->belongsTo(Tenant::class);
    }
}
