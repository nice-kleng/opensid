<?php

namespace App\Core\Tenant\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use App\Core\Subscription\Models\Plan;
use App\Core\Auth\Models\TenantUser;

class Tenant extends Model
{
    use HasFactory;

    protected $table = 'tenants';

    protected $fillable = [
        'kode_desa',
        'nama_desa',
        'domain',
        'plan_id',
        'expired_at',
        'status',
        'settings',
    ];

    protected $casts = [
        'settings' => 'array',
        'expired_at' => 'date',
    ];

    public function plan()
    {
        return $this->belongsTo(Plan::class);
    }

    public function users()
    {
        return $this->hasMany(TenantUser::class);
    }

    public function isActive()
    {
        return $this->status === 'active' && ($this->expired_at === null || $this->expired_at->isFuture());
    }

    /**
     * Check feature access (Convenience Wrapper)
     */
    public function canAccess(string $featureCode)
    {
        return app(\App\Core\Subscription\Services\FeatureService::class)->canAccess($featureCode, $this);
    }
}
