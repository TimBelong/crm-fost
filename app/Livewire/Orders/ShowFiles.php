<?php

declare(strict_types=1);

namespace App\Livewire\Orders;

use App\Livewire\Forms\OrderForm;
use App\Models\Files;
use App\Models\Orders;
use App\Repositories\ClientBranchesRepository;
use App\Repositories\VisitsScheduleRepository;
use Illuminate\Support\Collection;
use Livewire\Component;

class ShowFiles extends Component
{
    public OrderForm $form;
    public ?Files $file = null;
    public ?array $orders = null;
    /**
     * @var Collection|null
     */
    public Collection|null $attachments = null;
    public ?Orders $order = null;


    public function mount()
    {
        if ($this->order->file instanceof Files === false) {
            $this->file = new Files();
        } else {
            $this->file = $this->order->file;
        }

        $this->attachments = $this->order->attachments;
    }

    public function render()
    {
        return view('pages/orders.livewire.show-files', [
            'action' => 'update',
        ]);
    }
}
