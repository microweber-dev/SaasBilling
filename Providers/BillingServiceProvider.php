<?php

namespace Modules\SaasBilling\Providers;

use billing\src\Console\Commands\AutoActivateFreeTrial;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;
use Livewire\Livewire;
use Modules\SaasBilling\Http\Livewire\Admin\Settings;
use Modules\SaasBilling\Http\Livewire\Admin\SubscriptionPlanEditModal;
use Modules\SaasBilling\Http\Livewire\Admin\SubscriptionPlanGroupEditModal;
use Modules\SaasBilling\Http\Livewire\Admin\SubscriptionPlanGroups;
use Modules\SaasBilling\Http\Livewire\Admin\SubscriptionPlans;
use Modules\SaasBilling\Http\Livewire\Admin\Subscriptions;
use Modules\SaasBilling\Http\Livewire\Admin\Users;
use Modules\SaasBilling\Http\Livewire\Admin\UserSubscriptionEditModal;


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
