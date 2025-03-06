<?php

namespace MicroweberPackages\Billing\Models\Stripe;

use Laravel\Cashier\Billable;
use Laravel\Cashier\Cashier;
use MicroweberPackages\Billing\Models\SubscriptionPlan;
use MicroweberPackages\Customer\Models\Customer;
use Illuminate\Notifications\Notifiable;
use Illuminate\Notifications\Notification;
class SubscriptionCustomer extends Customer
{
    use Billable;
    use Notifiable;

    public $table = 'customers';

    public function routeNotificationForMail(Notification $notification): array|string
    {
        return $this->email();

    }
    public function subscriptions()
    {
        return $this->hasMany(Cashier::$subscriptionModel, $this->getForeignKey())->orderBy('created_at', 'desc');
    }

    public function email()
    {
         $email = isset($this->email) ? $this->email : null;
        if (!$email) {
            $email = $this->user->email;
        }

        return $email;
    }

    public function subscriptionPlans()
    {
        return $this->hasManyThrough(
            SubscriptionPlan::class,
            Cashier::$subscriptionModel,
            'subscription_customer_id',
            'id',
            'id',
            'subscription_plan_id',
        );


    }

    /**
     * Get a subscription instance by name.
     *
     * @param string $plan_sku
     * @return \Laravel\Cashier\Subscription|null
     */
    public function subscribed($plan_sku = 'default')
    {
        $plan = SubscriptionPlan::where('sku', $plan_sku)->first();
        if ($plan == null) {
            return null;
        }

        $sub = $this->subscriptions()
            ->where('subscription_customer_id', $this->id)
            ->where('stripe_price', $plan->remote_provider_price_id)
            ->where('stripe_status', 'active')
            ->first();
        if ($sub) {
            return $sub;
        }

        return null;
    }

}
