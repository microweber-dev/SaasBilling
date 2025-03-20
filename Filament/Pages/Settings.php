<?php

namespace Modules\SaasBilling\Filament\Pages;

use Filament\Forms\Concerns\InteractsWithForms;
use Filament\Forms\Contracts\HasForms;
use Filament\Forms\Form;
use Filament\Notifications\Notification;
use Filament\Pages\Page;
use MicroweberPackages\Option\Models\Option;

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
            ->live(onBlur: true)
            ->schema([
            ]);
    }


    public function getFormDefaults(): array
    {
        $settings = Option::query()
            ->where('option_group', 'billing')
            ->pluck('option_value', 'option_key')
            ->toArray();

        return $settings;
    }

    public function save(): void
    {
        $data = $this->form->getState();

        foreach ($data as $key => $value) {
            save_option($key, $value, 'panel');
        }

        Notification::make()
            ->success()
            ->title('Settings saved successfully.')
            ->send();
    }


    protected function saveField(string $key, $value): void
    {
        save_option($key, $value, 'panel');

        Notification::make()
            ->success()
            ->title('Settings saved successfully.')
            ->send();
    }


}
