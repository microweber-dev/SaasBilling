<?php

namespace Modules\SaasBilling\Models;

use Illuminate\Database\Eloquent\Model;

class SubscriptionPlanFeature extends Model
{
    public $timestamps = false;

    protected $table = 'subscription_plans_features';

    protected $fillable = [
      'key',
      'value',
    ];
}
