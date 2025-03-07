<?php

namespace Modules\SaasBilling\Filament\Resources\BillingUserResource\Pages;

use Modules\SaasBilling\Filament\Resources\BillingUserResource;
use Filament\Actions;
use Filament\Resources\Pages\CreateRecord;

class CreateUser extends CreateRecord
{
    protected static string $resource = BillingUserResource::class;
}
