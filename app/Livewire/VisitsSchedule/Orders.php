<?php

declare(strict_types=1);

namespace App\Livewire\VisitsSchedule;

use Illuminate\Contracts\Foundation\Application;
use Illuminate\Contracts\View\Factory;
use Illuminate\Contracts\View\View;
use Livewire\Component;

class Orders extends Component
{
    public ?\App\Models\Orders $order = null;

    public function render(): Factory|\Illuminate\Foundation\Application|View|Application
    {
        return view('pages/visits-schedule.livewire.orders');
    }
}
