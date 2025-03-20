<?php

namespace Modules\SaasBilling\Providers;

use Filament\Panel;
use Filament\Support\Colors\Color;
use MicroweberPackages\MicroweberFilamentTheme\MicroweberFilamentTheme;
use MicroweberPackages\Admin\Filament\FilamentAdminPanelProvider;
use Modules\SaasBilling\Filament\Pages\Settings;
use Modules\SaasBilling\Filament\Resources\BillingUserResource;
use Modules\SaasBilling\Filament\Resources\SubscriptionPlanGroupsResource;
use Modules\SaasBilling\Filament\Resources\SubscriptionPlanResource;

class SaasBillingFilamentAdminPanelProvider extends FilamentAdminPanelProvider
{
    public string $filamentId = 'admin-saas-billing';
    public string $filamentPath = 'admin/saas-billing';

    public function panel(Panel $panel): Panel
    {
        $panel
            ->id('admin-saas-billing')
            ->path('admin/saas-billing')
            ->globalSearch(true)
            ->globalSearchKeyBindings(['command+k', 'ctrl+k'])
            ->font('Inter')
            ->brandLogoHeight('34px')
            ->brandLogo(fn () => mw()->ui->admin_logo())
            ->brandName(fn () => mw()->ui->brand_name() . ' Billing')
            ->unsavedChangesAlerts()
            ->sidebarWidth('15rem')
            ->databaseNotifications(true)
            ->colors([
                'primary' => Color::Blue,
            ])
            ->discoverResources(
                in: __DIR__ . '/../Filament/Resources',
                for: 'Modules\\SaasBilling\\Filament\\Resources'
            )
            ->discoverPages(
                in: __DIR__ . '/../Filament/Pages',
                for: 'Modules\\SaasBilling\\Filament\\Pages'
            )
            ->discoverWidgets(
                in: __DIR__ . '/../Filament/Widgets',
                for: 'Modules\\SaasBilling\\Filament\\Widgets'
            )
            ->middleware($this->getPanelMiddlewares())
            ->authGuard('web')
            ->authMiddleware([

                //  Authenticate::class,
                \MicroweberPackages\Filament\Http\Middleware\AuthenticateAdmin::class,
                //  Admin::class,

            ]);

        $panel->plugin(new MicroweberFilamentTheme());

      //  MicroweberFilamentTheme::configure();

        return $panel;
    }
}
