<?php

namespace MicroweberPackages\Billing\Models;

use Illuminate\Database\Eloquent\Model;

class SubscriptionPlanGroup extends Model
{
    protected $table = 'subscription_plans_groups';

    public $timestamps = false;

    protected $fillable = [
        'sku',
        'name',
    ];

    public function features()
    {
        return $this->hasMany(SubscriptionPlanGroupFeature::class);
    }

    public function plans()
    {
        return $this->hasMany(SubscriptionPlan::class, 'group_id');
    }
}
