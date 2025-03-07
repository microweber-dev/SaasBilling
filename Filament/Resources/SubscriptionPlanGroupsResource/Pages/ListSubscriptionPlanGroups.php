<?php

namespace Modules\SaasBilling\Filament\Resources\SubscriptionPlanGroupsResource\Pages;

use Modules\SaasBilling\Filament\Resources\SubscriptionPlanGroupsResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListSubscriptionPlanGroups extends ListRecords
{
    protected static string $resource = SubscriptionPlanGroupsResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
