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
use Modules\SaasBilling\Models\SubscriptionPlan;

class BillingUserResource extends Resource
{
    protected static ?string $model = BillingUser::class;

    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';

    protected static ?string $navigationGroup = 'SaaS';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Select::make('subscription_plan_id')
                    ->label('Subscription Plan')
                    ->options(function() {
                        return [
                            'no_plan' => 'No Plan',
                            'free_trial' => 'Free Trial',
                            ...SubscriptionPlan::all()->pluck('name', 'id')
                        ];
                    })
                    ->required(),

                Forms\Components\Toggle::make('auto_activate_free_trial_after_date')
                    ->label('Automatically activate free trial after date')
                    ->default(false),

                Forms\Components\DatePicker::make('activate_free_trial_after_date')
                    ->label('Activate free trial after date')
                    ->format('Y-m-d')
                    ->default(null)
                    ->visible(function (callable $get) {
                        return $get('auto_activate_free_trial_after_date');
                    }),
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
                    ->formatStateUsing(fn (BillingUser $record) => $record->getSubscriptionName())
                    ->color(fn (BillingUser $record) => $record->hasActiveSubscription() ? 'success' : 'danger')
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
            'edit' => Pages\EditUser::route('/{record}/edit'),
        ];
    }
}
