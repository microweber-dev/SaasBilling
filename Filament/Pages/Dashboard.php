<?php

namespace Modules\SaasBilling\Filament\Pages;

use Filament\Pages\Page;

class Dashboard extends Page
{
    protected static ?int $navigationSort = 1;

    protected static ?string $navigationIcon = 'heroicon-o-home';

    protected static string $view = 'modules.saasbilling::filament.pages.dashboard';


}
