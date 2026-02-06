<?php

namespace App\Core\Auth\Models;

use App\Core\Tenant\Models\Tenant;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Spatie\Permission\Traits\HasRoles;
use App\Core\Tenant\Traits\BelongsToTenant;

class TenantUser extends Authenticatable
{
    use HasFactory, HasRoles, BelongsToTenant;

    protected $table = 'tenant_users';

    protected $fillable = [
        'tenant_id',
        'name',
        'email',
        'password',
        'phone',
        'is_active',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    public function tenant()
    {
        return $this->belongsTo(Tenant::class);
    }
}
