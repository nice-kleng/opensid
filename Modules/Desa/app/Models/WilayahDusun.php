<?php

namespace Modules\Desa\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Core\Tenant\Traits\BelongsToTenant;

class WilayahDusun extends Model
{
    use HasFactory, BelongsToTenant;

    protected $table = 'wilayah_dusun';

    protected $fillable = [
        'nama_dusun',
        'kepala_dusun',
    ];

    public function rws()
    {
        return $this->hasMany(WilayahRW::class, 'dusun_id');
    }
}
