<?php

namespace MicroweberPackages\Billing\Http\Livewire\Admin;

use Livewire\Component;
use MicroweberPackages\Billing\Models\Stripe\Subscription;

class Settings extends Component
{
    public function render()
    {
        return view('billing::admin.livewire.settings');
    }
}