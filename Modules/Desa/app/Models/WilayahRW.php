<?php

namespace Modules\Desa\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Core\Tenant\Traits\BelongsToTenant;

class WilayahRW extends Model
{
    use HasFactory, BelongsToTenant;

    protected $table = 'wilayah_rw';

    protected $fillable = [
        'dusun_id',
        'no_rw',
        'ketua_rw',
    ];

    public function dusun()
    {
        return $this->belongsTo(WilayahDusun::class, 'dusun_id');
    }

    public function rts()
    {
        return $this->hasMany(WilayahRT::class, 'rw_id');
    }
}
