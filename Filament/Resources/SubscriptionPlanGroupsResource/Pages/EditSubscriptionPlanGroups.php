<?php

namespace Modules\SaasBilling\Filament\Resources\SubscriptionPlanGroupsResource\Pages;

use Modules\SaasBilling\Filament\Resources\SubscriptionPlanGroupsResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditSubscriptionPlanGroups extends EditRecord
{
    protected static string $resource = SubscriptionPlanGroupsResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }
}
