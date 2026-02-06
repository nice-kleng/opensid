<?php

namespace App\Core\Subscription\Models;

use Illuminate\Database\Eloquent\Model;

class PlanFeature extends Model
{
    protected $table = 'plan_features';

    protected $fillable = [
        'plan_id',
        'feature_code',
        'value',
    ];

    public function plan()
    {
        return $this->belongsTo(Plan::class);
    }
}
