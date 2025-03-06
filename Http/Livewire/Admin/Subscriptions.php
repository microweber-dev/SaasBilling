<?php

namespace Modules\SaasBilling\Http\Livewire\Admin;

use Livewire\Component;
use Modules\SaasBilling\Models\Stripe\Subscription;

class Subscriptions extends Component
{
    public function render()
    {
        $subscriptions = Subscription::all();

        return view('billing::admin.livewire.subscriptions', compact('subscriptions'));
    }
}
