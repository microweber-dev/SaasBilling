<?php

namespace Modules\SaasBilling\Models;

use App\Models\User;

class BillingUser extends User
{

    protected $table = 'users';
    

    public function getActiveSubscription(string $sku = 'hosting'): ?array
    {
        return getUserActiveSubscriptionPlanBySKU($this->id, $sku);
    }

    public function getSubscriptionName(): string
    {
        $activeSubscription = $this->getActiveSubscription();
        return $activeSubscription ? $activeSubscription['name'] : 'No active subscription';
    }

    public function hasActiveSubscription(): bool
    {
        return (bool) $this->getActiveSubscription();
    }
}
