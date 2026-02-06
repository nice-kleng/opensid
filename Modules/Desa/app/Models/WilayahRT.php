<?php

namespace Modules\Desa\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Core\Tenant\Traits\BelongsToTenant;

class WilayahRT extends Model
{
    use HasFactory, BelongsToTenant;

    protected $table = 'wilayah_rt';

    protected $fillable = [
        'rw_id',
        'no_rt',
        'ketua_rt',
    ];

    public function rw()
    {
        return $this->belongsTo(WilayahRW::class, 'rw_id');
    }
}
