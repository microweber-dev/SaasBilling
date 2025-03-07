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
                Forms\Components\Section::make('Basic Information')
                    ->description('Enter the basic details of your subscription plan')
                    ->schema([
                        Forms\Components\TextInput::make('name')
                            ->required()
                            ->maxLength(255)
                            ->columnSpan(2)
                            ->helperText('A descriptive name for your subscription plan')
                            ->placeholder('e.g., Professional Plan'),
                        Forms\Components\TextInput::make('sku')
                            ->required()
                            ->unique(ignoreRecord: true)
                            ->maxLength(255)
                            ->columnSpan(2)
                            ->helperText('A unique identifier for this plan')
                            ->placeholder('e.g., PRO-PLAN-MONTHLY'),
                        Forms\Components\Select::make('group_id')
                            ->relationship('group', 'name')
                            ->required()
                            ->createOptionForm([
                                Forms\Components\TextInput::make('name')
                                    ->required()
                                    ->maxLength(255)
                                    ->helperText('Name of the plan group (e.g., Business Plans)'),
                            ])
                            ->columnSpan(2)
                            ->helperText('Group this plan belongs to'),
                        Forms\Components\Textarea::make('description')
                            ->maxLength(65535)
                            ->columnSpanFull()
                            ->helperText('Detailed description of what this plan includes')
                            ->placeholder('Describe the features and benefits of this plan...'),
                    ])->columns(2),

                Forms\Components\Section::make('Pricing')
                    ->description('Configure the pricing details for this plan')
                    ->schema([
                        Forms\Components\TextInput::make('display_price')
                            ->required()
                            ->numeric()
                            ->prefix('$')
                            ->columnSpan(1)
                            ->helperText('The regular price shown to customers')
                            ->minValue(0),
                        Forms\Components\TextInput::make('discount_price')
                            ->numeric()
                            ->prefix('$')
                            ->columnSpan(1)
                            ->helperText('Optional discounted price')
                            ->minValue(0)
                            ->visible(fn (Forms\Get $get) => $get('display_price') > 0),
                        Forms\Components\TextInput::make('save_price')
                            ->numeric()
                            ->prefix('$')
                            ->columnSpan(1)
                            ->helperText('Amount customers save (calculated automatically)')
                            ->disabled()
                            ->dehydrated(false)
                            ->visible(fn (Forms\Get $get) => $get('display_price') > 0 && $get('discount_price') > 0),
                        Forms\Components\TextInput::make('save_price_badge')
                            ->maxLength(255)
                            ->columnSpan(1)
                            ->helperText('Text to display for savings (e.g., "Save 20%")')
                            ->visible(fn (Forms\Get $get) => $get('display_price') > 0 && $get('discount_price') > 0),
                        Forms\Components\Select::make('billing_interval')
                            ->options([
                                'monthly' => 'Monthly',
                                'yearly' => 'Yearly',
                                'annually' => 'Annually',
                                'lifetime' => 'Lifetime',
                            ])
                            ->required()
                            ->columnSpan(2)
                            ->helperText('How often customers will be billed'),
                        Forms\Components\TextInput::make('alternative_annual_plan_id')
                            ->numeric()
                            ->columnSpan(2)
                            ->helperText('ID of the annual version of this plan (if applicable)')
                            ->visible(fn (Forms\Get $get) => in_array($get('billing_interval'), ['monthly', 'yearly'])),
                    ])->columns(2),

                Forms\Components\Section::make('Integration')
                    ->description('Configure external service integration details')
                    ->schema([
                        Forms\Components\Select::make('remote_provider')
                            ->options([
                                'stripe' => 'Stripe',
                                'paypal' => 'PayPal',
                                'paddle' => 'Paddle',
                            ])
                            ->maxLength(255)
                            ->columnSpan(2)
                            ->helperText('The payment provider this plan is integrated with'),
                        Forms\Components\TextInput::make('remote_provider_price_id')
                            ->maxLength(255)
                            ->columnSpan(2)
                            ->helperText('The price ID from your payment provider')
                            ->visible(fn (Forms\Get $get) => $get('remote_provider') !== null),
                    ])->columns(2),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('name')
                    ->searchable()
                    ->sortable()
                    ->description(fn (SubscriptionPlan $record): string => $record->description ?? '')
                    ->wrap(),
                Tables\Columns\TextColumn::make('sku')
                    ->searchable()
                    ->sortable()
                    ->copyable()
                    ->copyMessage('SKU copied to clipboard')
                    ->copyMessageDuration(1500),
                Tables\Columns\TextColumn::make('group.name')
                    ->searchable()
                    ->sortable()
                    ->badge()
                    ->color('primary'),
                Tables\Columns\TextColumn::make('display_price')
                    ->money('usd')
                    ->sortable()
                    ->description(fn (SubscriptionPlan $record): string =>
                        $record->discount_price ? "Regular: $" . number_format($record->display_price, 2) : ''
                    ),
                Tables\Columns\TextColumn::make('discount_price')
                    ->money('usd')
                    ->sortable()
                    ->color('success'),
                Tables\Columns\TextColumn::make('save_price')
                    ->money('usd')
                    ->sortable()
                    ->color('success'),
                Tables\Columns\TextColumn::make('save_price_badge')
                    ->badge()
                    ->color('success'),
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
                Tables\Columns\TextColumn::make('remote_provider')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'stripe' => 'indigo',
                        'paypal' => 'blue',
                        'paddle' => 'orange',
                        default => 'gray',
                    })
                    ->searchable()
                    ->sortable(),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('group')
                    ->relationship('group', 'name'),
                Tables\Filters\SelectFilter::make('billing_interval')
                    ->options([
                        'monthly' => 'Monthly',
                        'yearly' => 'Yearly',
                        'annually' => 'Annually',
                        'lifetime' => 'Lifetime',
                    ]),
                Tables\Filters\SelectFilter::make('remote_provider')
                    ->options([
                        'stripe' => 'Stripe',
                        'paypal' => 'PayPal',
                        'paddle' => 'Paddle',
                    ]),
            ])
            ->actions([
                Tables\Actions\ViewAction::make(),
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ])
            ->poll('10s');
    }

    public static function getRelations(): array
    {
        return [

        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListSubscriptionPlans::route('/'),
        ];
    }
}
