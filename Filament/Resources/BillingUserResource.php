<?php

namespace Modules\SaasBilling\Filament\Resources;

use App\Models\User;
use Modules\SaasBilling\Filament\Resources\BillingUserResource\Pages;
use Modules\SaasBilling\Filament\Resources\BillingUserResource\RelationManagers;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use Modules\SaasBilling\Models\BillingUser;

class BillingUserResource extends Resource
{
    protected static ?string $model = BillingUser::class;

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
                Tables\Columns\TextColumn::make('id')
                    ->label('User ID')
                    ->sortable()
                    ->searchable(),

                Tables\Columns\TextColumn::make('email')
                    ->label('Email')
                    ->sortable()
                    ->searchable(),

                Tables\Columns\TextColumn::make('subscription')
                    ->label('Subscription')
                    ->formatStateUsing(function ($record) {
                        $activeSubscription = getUserActiveSubscriptionPlanBySKU($record->id, 'hosting');
                        if ($activeSubscription) {
                            return $activeSubscription['name'];
                        }
                        return 'No active subscription';
                    })
                    ->color(function ($record) {
                        $activeSubscription = getUserActiveSubscriptionPlanBySKU($record->id, 'hosting');
                        return $activeSubscription ? 'success' : 'danger';
                    })
                    ->sortable()
                    ->searchable(),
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
            'index' => Pages\ListUsers::route('/'),
            'create' => Pages\CreateUser::route('/create'),
            'edit' => Pages\EditUser::route('/{record}/edit'),
        ];
    }
}
