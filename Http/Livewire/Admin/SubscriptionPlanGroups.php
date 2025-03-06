<?php

namespace Modules\SaasBilling\Http\Livewire\Admin;

use Livewire\Component;
use Modules\SaasBilling\Models\SubscriptionPlanGroup;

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
