<?php

namespace App\Livewire;

use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;

class Notifications extends Component
{
    public function render()
    {
        if (Auth::user() instanceof User) {
            $icon = asset('assets/media/logos/' . Auth::user()->activeCompany->getCode() . '/small-logo.png');
        } else {
            $icon = asset('assets/media/logos/ff/small-logo.png');
        }

        return view('livewire.notifications', [
            'icon' => $icon,
        ]);
    }
}
