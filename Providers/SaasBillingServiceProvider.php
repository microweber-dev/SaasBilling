<?php

namespace Modules\SaasBilling\Providers;

use Illuminate\Support\Facades\Blade;
use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Route;
use MicroweberPackages\LaravelModules\Providers\BaseModuleServiceProvider;
use MicroweberPackages\Filament\Facades\FilamentRegistry;
use MicroweberPackages\Microweber\Facades\Microweber;
use Modules\SaasBilling\Filament\Pages\Settings;
use Modules\SaasBilling\Filament\Resources\SubscriptionPlanGroupsResource;
use Modules\SaasBilling\Filament\Resources\SubscriptionPlanResource;
use Modules\SaasBilling\Filament\Resources\BillingUserResource;


class SaasBillingServiceProvider extends BaseModuleServiceProvider
{
    protected string $moduleName = 'SaasBilling';

    protected string $moduleNameLower = 'saasbilling';

    /**
     * Boot the application events.
     */
    public function boot(): void
    {


    }

    /**
     * Register the service provider.
     */
    public function register(): void
    {
        $this->registerTranslations();
        $this->registerConfig();
        $this->registerViews();
        $this->loadMigrationsFrom(module_path($this->moduleName, 'database/migrations'));
       // $this->loadRoutesFrom(module_path($this->moduleName, 'routes/web.php'));

        // Register filament page for Microweber module settings
         FilamentRegistry::registerPage(Settings::class);
         FilamentRegistry::registerResource(SubscriptionPlanResource::class);
         FilamentRegistry::registerResource(SubscriptionPlanGroupsResource::class);
         FilamentRegistry::registerResource(BillingUserResource::class);

    }

}
