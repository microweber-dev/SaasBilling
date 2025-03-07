<?php

namespace Modules\SaasBilling\Filament\Resources;

use Modules\SaasBilling\Filament\Resources\SubscriptionPlanGroupsResource\Pages;
use Modules\SaasBilling\Filament\Resources\SubscriptionPlanGroupsResource\RelationManagers;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use Modules\SaasBilling\Models\SubscriptionPlanGroup;

class SubscriptionPlanGroupsResource extends Resource
{
    protected static ?string $model = SubscriptionPlanGroup::class;

    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';

    protected static ?string $navigationGroup = 'SaaS';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                //
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                //
            ])
            ->filters([
                //
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ]);
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListSubscriptionPlanGroups::route('/'),
            'create' => Pages\CreateSubscriptionPlanGroups::route('/create'),
            'edit' => Pages\EditSubscriptionPlanGroups::route('/{record}/edit'),
        ];
    }
}
