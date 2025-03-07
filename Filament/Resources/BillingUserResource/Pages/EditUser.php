<?php

namespace Modules\SaasBilling\Filament\Resources\BillingUserResource\Pages;

use Modules\SaasBilling\Filament\Resources\BillingUserResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;
use Modules\SaasBilling\Models\SubscriptionManual;

class EditUser extends EditRecord
{
    protected static string $resource = BillingUserResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }

    public function save(bool $shouldRedirect = true, bool $shouldSendSavedNotification = true): void
    {
        $data = $this->form->getState();

        $user = $this->record;

        if ($data['subscription_plan_id'] === 'no_plan') {
            SubscriptionManual::where('user_id', $user->id)->delete();
        } elseif ($data['subscription_plan_id'] === 'free_trial') {
            SubscriptionManual::where('user_id', $user->id)->delete();
            $user->demo_expired = null;
            $user->demo_expired_at = null;
            $user->demo_started_at = null;
            $user->save();

            // Assuming UserDemo::activate() is available in your namespace
            \UserDemo::activate($user->id);
        } else {
            $subscriptionManual = SubscriptionManual::firstOrNew(['user_id' => $user->id]);
            $subscriptionManual->subscription_plan_id = $data['subscription_plan_id'];
            $subscriptionManual->auto_activate_free_trial_after_date = $data['auto_activate_free_trial_after_date'];
            $subscriptionManual->activate_free_trial_after_date = $data['activate_free_trial_after_date'];
            $subscriptionManual->save();
        }

        $this->notify('success', 'Subscription updated successfully');

        if ($shouldRedirect) {
            $this->redirect($this->getResource()::getUrl('index'));
        }
    }
}
