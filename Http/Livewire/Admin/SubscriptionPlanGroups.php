<?php

namespace MicroweberPackages\Billing\Http\Livewire\Admin;

use Livewire\Component;
use MicroweberPackages\Billing\Models\SubscriptionPlanGroup;

class SubscriptionPlanGroups extends Component
{
    public $listeners = ['refreshSubscriptionPlanGroups' => '$refresh'];

    public $deleteConfirm = false;

    public function render()
    {
        $subscriptionPlanGroups = SubscriptionPlanGroup::all();
        return view('billing::admin.livewire.subscription-plan-groups', compact('subscriptionPlanGroups'));
    }

    public function delete($id)
    {
        $this->deleteConfirm = $id;
    }

    public function deleteExecute($id)
    {
        $subscriptionPlanGroup = SubscriptionPlanGroup::find($id);
        $subscriptionPlanGroup->delete();

        $this->emit('refreshSubscriptionPlanGroups');
    }

}