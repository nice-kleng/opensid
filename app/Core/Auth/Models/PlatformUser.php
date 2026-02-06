<?php

namespace App\Core\Auth\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Spatie\Permission\Traits\HasRoles;

class PlatformUser extends Authenticatable
{
    use HasFactory, HasRoles;

    protected $table = 'platform_users';

    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    // Platform user guard is explicitly 'web' (or 'platform' if we separate guards later)
    // For now we use default web guard but scoped by provider
}
