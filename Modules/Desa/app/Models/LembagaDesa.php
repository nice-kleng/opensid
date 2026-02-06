<?php

namespace Modules\Desa\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Core\Tenant\Traits\BelongsToTenant;

class LembagaDesa extends Model
{
    use HasFactory, BelongsToTenant;

    protected $table = 'lembaga_desa';

    protected $fillable = [
        'nama_lembaga',
        'singkatan',
        'ketua',
        'deskripsi',
        'logo',
    ];
}
