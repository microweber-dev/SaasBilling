<?php

namespace Modules\SaasBilling\Filament\Resources\BillingUserResource\Pages;

use Modules\SaasBilling\Filament\Resources\BillingUserResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListUsers extends ListRecords
{
    protected static string $resource = BillingUserResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
