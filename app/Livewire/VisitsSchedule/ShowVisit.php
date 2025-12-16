<?php

declare(strict_types=1);

namespace App\Livewire\VisitsSchedule;

use App\Models\Companies;
use App\Models\VisitsSchedule;
use Illuminate\Contracts\Foundation\Application;
use Illuminate\Contracts\View\Factory;
use Illuminate\Contracts\View\View;
use Livewire\Component;

class ShowVisit extends Component
{
    public Companies $company;
    public ?VisitsSchedule $visit = null;
    public ?string $visitOrders = null;
    public ?VisitsSchedule $originalVisit = null;
    public ?array $orders = null;

    public function render(): Factory|\Illuminate\Foundation\Application|View|Application
    {
        return view('pages/visits-schedule.livewire.show-visit');
    }
}
