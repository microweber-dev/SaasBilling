<?php

namespace MicroweberPackages\Billing\Providers;

use billing\src\Console\Commands\AutoActivateFreeTrial;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;
use Livewire\Livewire;
use MicroweberPackages\Billing\Http\Livewire\Admin\Settings;
use MicroweberPackages\Billing\Http\Livewire\Admin\SubscriptionPlanEditModal;
use MicroweberPackages\Billing\Http\Livewire\Admin\SubscriptionPlanGroupEditModal;
use MicroweberPackages\Billing\Http\Livewire\Admin\SubscriptionPlanGroups;
use MicroweberPackages\Billing\Http\Livewire\Admin\SubscriptionPlans;
use MicroweberPackages\Billing\Http\Livewire\Admin\Subscriptions;
use MicroweberPackages\Billing\Http\Livewire\Admin\Users;
use MicroweberPackages\Billing\Http\Livewire\Admin\UserSubscriptionEditModal;


class BillingServiceProvider extends ServiceProvider
{

    public function boot() {
        Livewire::component('billing::settings', Settings::class);
        Livewire::component('billing::users', Users::class);
        Livewire::component('billing::user-subscription-edit-modal', UserSubscriptionEditModal::class);
        Livewire::component('billing::subscriptions', Subscriptions::class);
        Livewire::component('billing::subscription-plans', SubscriptionPlans::class);
        Livewire::component('billing::subscription-plan-groups', SubscriptionPlanGroups::class);
        Livewire::component('billing::subscription-plan-edit-modal', SubscriptionPlanEditModal::class);
        Livewire::component('billing::subscription-plan-group-edit-modal', SubscriptionPlanGroupEditModal::class);
        View::addNamespace('billing', __DIR__.'/../../resources/views');
    }

    public function register()
    {
        include_once(__DIR__ . '/../helpers/billing_functions.php');

        $dirname = realpath(__DIR__ . '/../../database/migrations');

        $this->loadMigrationsFrom($dirname);

        $this->loadRoutesFrom(__DIR__ . '/../../routes/admin.php');
        $this->loadRoutesFrom(__DIR__ . '/../../routes/webhooks.php');
        $this->loadRoutesFrom(__DIR__ . '/../../routes/web.php');

        $this->commands([
            AutoActivateFreeTrial::class,
        ]);

    }


}
