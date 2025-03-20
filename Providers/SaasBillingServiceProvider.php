<?php

namespace Modules\SaasBilling\Providers;

use Filament\Facades\Filament;
use Filament\Navigation\NavigationGroup;
use Filament\Navigation\NavigationItem;
use Illuminate\Support\Facades\Blade;
use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Route;
use MicroweberPackages\LaravelModules\Providers\BaseModuleServiceProvider;
use MicroweberPackages\Filament\Facades\FilamentRegistry;
use MicroweberPackages\Microweber\Facades\Microweber;
use Modules\Newsletter\Providers\NewsletterFilamentAdminPanelProvider;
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
        Filament::serving(function () {
//            Filament::registerNavigationGroups([
//                NavigationGroup::make()
//                    ->label('SaaS')
//            ]);
            Filament::registerNavigationItems([
                NavigationItem::make('Billing')
                    ->url('/admin/saas-billing', shouldOpenInNewTab: true)
                ->icon('heroicon-o-currency-dollar')
//                    ->group('SaaS')
//                    ->sort(3),
            ]);
        });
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
        $this->loadRoutesFrom(module_path($this->moduleName, 'routes/web.php'));
        $this->loadRoutesFrom(module_path($this->moduleName, 'routes/admin.php'));
        $this->loadRoutesFrom(module_path($this->moduleName, 'routes/api.php'));
        $this->loadRoutesFrom(module_path($this->moduleName, 'routes/webhooks.php'));

        $this->app->register(SaasBillingFilamentAdminPanelProvider::class);

        // Register filament page for Microweber module settings
//         FilamentRegistry::registerPage(Settings::class);
//         FilamentRegistry::registerResource(SubscriptionPlanResource::class);
//         FilamentRegistry::registerResource(SubscriptionPlanGroupsResource::class);
//         FilamentRegistry::registerResource(BillingUserResource::class);

    }

}
