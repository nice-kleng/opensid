<?php

namespace App\Core\Subscription\Models;

use Illuminate\Database\Eloquent\Model;

class Plan extends Model
{
    protected $table = 'plans';

    protected $fillable = [
        'name',
        'price',
        'duration_days',
        'is_active',
    ];

    public function features()
    {
        return $this->hasMany(PlanFeature::class);
    }
}
