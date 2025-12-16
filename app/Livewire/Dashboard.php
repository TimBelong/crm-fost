<?php

namespace App\Livewire;

use Carbon\Carbon;
use Livewire\Component;

class Dashboard extends Component
{
    public Carbon $date;

    public function mount(?string $date = null)
    {
        $this->date = $date ? Carbon::parse($date) : Carbon::now();
    }

    public function render()
    {
        return view('livewire.dashboard');
    }
}
