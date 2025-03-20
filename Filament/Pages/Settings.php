<?php

namespace Modules\SaasBilling\Filament\Pages;

use Filament\Forms\Concerns\InteractsWithForms;
use Filament\Forms\Contracts\HasForms;
use Filament\Forms\Form;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Placeholder;
use Filament\Notifications\Notification;
use Filament\Pages\Page;
use MicroweberPackages\Option\Models\Option;
use Illuminate\Support\Facades\Route;

class Settings extends Page implements HasForms
{
    use InteractsWithForms;

    protected static ?string $navigationIcon = 'heroicon-o-document-text';

    protected static string $view = 'modules.saasbilling::filament.pages.settings';

    protected static ?int $navigationSort = 6;

    public ?array $data = [];

    public function mount(): void
    {
        $this->data = $this->getFormDefaults();
    }

    public function form(Form $form): Form
    {
        return $form
            ->statePath('data') 
            ->schema([
                TextInput::make('cashier_stripe_api_key')
                    ->label('Secret key')
                    ->required()
                    ->placeholder('sk_...')
                    ->live(onBlur: true)
                    ->afterStateUpdated(function($state, $set, $get) {
                        $this->saveField('cashier_stripe_api_key', $state);
                    })
                    ->columnSpan('full'),

                TextInput::make('cashier_stripe_publishable_api_key')
                    ->label('Publishable key')
                    ->required()
                    ->placeholder('pk_...')
                    ->live(onBlur: true)
                    ->afterStateUpdated(function($state, $set, $get) {
                        $this->saveField('cashier_stripe_publishable_api_key', $state);
                    })
                    ->columnSpan('full'),

                TextInput::make('cashier_stripe_webhook_secret')
                    ->label('Webhook secret')
                    ->required()
                    ->placeholder('whsec_...')
                    ->live(onBlur: true)
                    ->afterStateUpdated(function($state, $set, $get) {
                        $this->saveField('cashier_stripe_webhook_secret', $state);
                    })
                    ->columnSpan('full'),

                Placeholder::make('webhook_url')
                    ->label('Callback URL')
                    ->content(fn () => route('billing.webhook.stripe'))
                    ->columnSpan('full'),

                TextInput::make('currency')
                    ->label('Currency')
                    ->required()
                    ->placeholder('USD')
                    ->default('USD')
                    ->live(onBlur: true)
                    ->afterStateUpdated(function($state, $set, $get) {
                        $this->saveField('currency', $state);
                    })
                    ->columnSpan('full'),

                TextInput::make('currency_locale')
                    ->label('Currency locale')
                    ->required()
                    ->placeholder('en_US')
                    ->default('en_US')
                    ->live(onBlur: true)
                    ->afterStateUpdated(function($state, $set, $get) {
                        $this->saveField('currency_locale', $state);
                    })
                    ->columnSpan('full'),

                TextInput::make('cashier_success_url')
                    ->label('Success URL redirect')
                    ->required()
                    ->url()
                    ->live(onBlur: true)
                    ->afterStateUpdated(function($state, $set, $get) {
                        $this->saveField('cashier_success_url', $state);
                    })
                    ->columnSpan('full'),

                TextInput::make('cashier_cancel_url')
                    ->label('Cancel URL redirect')
                    ->required()
                    ->url()
                    ->live(onBlur: true)
                    ->afterStateUpdated(function($state, $set, $get) {
                        $this->saveField('cashier_cancel_url', $state);
                    })
                    ->columnSpan('full'),
            ]);
    }

    public function getFormDefaults(): array
    {
        $settings = Option::query()
            ->where('option_group', 'payments')
            ->pluck('option_value', 'option_key')
            ->toArray();

        return $settings;
    }

    public function save(): void
    {
        $data = $this->form->getState();

        foreach ($data as $key => $value) {
            save_option($key, $value, 'payments');
        }

        Notification::make()
            ->success()
            ->title('Settings saved successfully.')
            ->send();
    }

    protected function saveField(string $key, $value): void
    {
        save_option($key, $value, 'payments');

        Notification::make()
            ->success()
            ->title('Settings saved successfully.')
            ->send();
    }
}
