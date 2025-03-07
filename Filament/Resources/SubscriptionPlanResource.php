<?php

namespace Modules\SaasBilling\Filament\Resources;

use Modules\SaasBilling\Filament\Resources\SubscriptionPlanResource\Pages;
use Modules\SaasBilling\Filament\Resources\SubscriptionPlanResource\RelationManagers;
use Modules\SaasBilling\Models\SubscriptionPlan;
use Modules\SaasBilling\Models\SubscriptionPlanGroup;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class SubscriptionPlanResource extends Resource
{
    protected static ?string $model = SubscriptionPlan::class;

    protected static ?string $navigationIcon = 'heroicon-o-credit-card';

    protected static ?string $navigationGroup = 'Billing';

    protected static ?int $navigationSort = 2;

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Section::make('Plan Details')
                    ->schema([
                        Forms\Components\TextInput::make('name')
                            ->required()
                            ->maxLength(255),
                        Forms\Components\TextInput::make('sku')
                            ->required()
                            ->unique(ignoreRecord: true)
                            ->maxLength(255),
                        Forms\Components\Select::make('group_id')
                            ->relationship('group', 'name')
                            ->required()
                            ->createOptionForm([
                                Forms\Components\TextInput::make('name')
                                    ->required()
                                    ->maxLength(255),
                            ]),
                        Forms\Components\TextInput::make('remote_provider')
                            ->maxLength(255),
                        Forms\Components\TextInput::make('remote_provider_price_id')
                            ->maxLength(255),
                        Forms\Components\TextInput::make('display_price')
                            ->required()
                            ->numeric()
                            ->prefix('$'),
                        Forms\Components\TextInput::make('discount_price')
                            ->numeric()
                            ->prefix('$'),
                        Forms\Components\TextInput::make('save_price')
                            ->numeric()
                            ->prefix('$'),
                        Forms\Components\TextInput::make('save_price_badge')
                            ->maxLength(255),
                        Forms\Components\Select::make('billing_interval')
                            ->options([
                                'monthly' => 'Monthly',
                                'yearly' => 'Yearly',
                                'annually' => 'Annually',
                                'lifetime' => 'Lifetime',
                            ])
                            ->required(),
                        Forms\Components\TextInput::make('alternative_annual_plan_id')
                            ->numeric(),
                        Forms\Components\Textarea::make('description')
                            ->maxLength(65535)
                            ->columnSpanFull(),
                    ])->columns(2),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('name')
                    ->searchable()
                    ->sortable(),
                Tables\Columns\TextColumn::make('sku')
                    ->searchable()
                    ->sortable(),
                Tables\Columns\TextColumn::make('group.name')
                    ->searchable()
                    ->sortable(),
                Tables\Columns\TextColumn::make('remote_provider')
                    ->searchable()
                    ->sortable(),
                Tables\Columns\TextColumn::make('remote_provider_price_id')
                    ->searchable()
                    ->sortable(),
                Tables\Columns\TextColumn::make('display_price')
                    ->money('usd')
                    ->sortable(),
                Tables\Columns\TextColumn::make('discount_price')
                    ->money('usd')
                    ->sortable(),
                Tables\Columns\TextColumn::make('save_price')
                    ->money('usd')
                    ->sortable(),
                Tables\Columns\TextColumn::make('save_price_badge')
                    ->searchable()
                    ->sortable(),
                Tables\Columns\TextColumn::make('billing_interval')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'monthly' => 'gray',
                        'yearly' => 'success',
                        'annually' => 'success',
                        'lifetime' => 'warning',
                        default => 'gray',
                    })
                    ->sortable(),
                Tables\Columns\TextColumn::make('alternative_annual_plan_id')
                    ->sortable(),
                Tables\Columns\TextColumn::make('position')
                    ->sortable(),
                Tables\Columns\TextColumn::make('created_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('group')
                    ->relationship('group', 'name'),
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make(),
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
            'index' => Pages\ListSubscriptionPlans::route('/'),
//            'create' => Pages\CreateSubscriptionPlan::route('/create'),
//            'edit' => Pages\EditSubscriptionPlan::route('/{record}/edit'),
        ];
    }
}
