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
use Illuminate\Support\Str;

class SubscriptionPlanGroupsResource extends Resource
{
    protected static ?string $model = SubscriptionPlanGroup::class;

    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';

    protected static ?string $navigationGroup = 'SaaS';

    protected static ?string $navigationLabel = 'Групи планове';

    protected static ?string $modelLabel = 'Група планове';

    protected static ?string $pluralModelLabel = 'Групи планове';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Section::make('Основна информация')
                    ->schema([
                        Forms\Components\TextInput::make('name')
                            ->label('Име')
                            ->maxLength(255),
                        
                        Forms\Components\TextInput::make('sku')
                            ->label('SKU')
                            ->maxLength(255),
                        
                        Forms\Components\TextInput::make('type')
                            ->label('Тип')
                            ->maxLength(255),
                        
                        Forms\Components\TextInput::make('icon')
                            ->label('Икона')
                            ->maxLength(255),
                    ])->columns(2),

                Forms\Components\Section::make('Настройки')
                    ->schema([
                        Forms\Components\TextInput::make('position')
                            ->label('Позиция')
                            ->numeric(),
                    ])->columns(2),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('name')
                    ->label('Име')
                    ->searchable()
                    ->sortable(),
                
                Tables\Columns\TextColumn::make('sku')
                    ->label('SKU')
                    ->searchable()
                    ->sortable(),
                
                Tables\Columns\TextColumn::make('type')
                    ->label('Тип')
                    ->searchable()
                    ->sortable(),
                
                Tables\Columns\TextColumn::make('position')
                    ->label('Позиция')
                    ->numeric()
                    ->sortable(),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('type')
                    ->label('Тип')
                    ->options([
                        'monthly' => 'Месечен',
                        'yearly' => 'Годишен',
                    ]),
            ])
            ->actions([
                Tables\Actions\EditAction::make()
                    ->label('Редактирай'),
                Tables\Actions\DeleteAction::make()
                    ->label('Изтрий'),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make()
                        ->label('Изтрий избраните'),
                ]),
            ])
            ->defaultSort('position', 'asc');
    }

    public static function getRelations(): array
    {
        return [
            RelationManagers\PlansRelationManager::make(),
            RelationManagers\FeaturesRelationManager::make(),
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
