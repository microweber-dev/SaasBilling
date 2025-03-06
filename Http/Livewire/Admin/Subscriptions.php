<?php

namespace MicroweberPackages\Billing\Http\Livewire\Admin;

use Livewire\Component;
use MicroweberPackages\Billing\Models\Stripe\Subscription;

class Subscriptions extends Component
{
    public function render()
    {
        $subscriptions = Subscription::all();

        return view('billing::admin.livewire.subscriptions', compact('subscriptions'));
    }
}