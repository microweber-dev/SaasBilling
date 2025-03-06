<?php

namespace Modules\SaasBilling\Http\Livewire\Admin;

use Livewire\Component;
use Modules\SaasBilling\Models\Stripe\Subscription;

class Settings extends Component
{
    public function render()
    {
        return view('billing::admin.livewire.settings');
    }
}
