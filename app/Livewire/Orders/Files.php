<?php

namespace App\Livewire\Orders;

use App\Models\Orders;
use Illuminate\Contracts\Foundation\Application;
use Illuminate\Contracts\View\Factory;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Collection;
use Livewire\Component;

class Files extends Component
{
    public ?Orders $order = null;
    public Collection|array|null $attachments = null;
    public ?\App\Models\Files $file = null;

    public function render(): Factory|\Illuminate\Foundation\Application|View|Application
    {
        return view('pages/orders.livewire.files');
    }
}