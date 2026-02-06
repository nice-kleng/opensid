<?php

namespace Modules\Desa\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Core\Tenant\Traits\BelongsToTenant;

class PerangkatDesa extends Model
{
    use HasFactory, BelongsToTenant;

    protected $table = 'perangkat_desa';

    protected $fillable = [
        'nama_gelar',
        'niap',
        'nip',
        'jabatan',
        'status_jabatan',
        'foto',
        'urutan',
        'status_aktif',
    ];
}
