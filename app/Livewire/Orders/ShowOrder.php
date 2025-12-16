<?php

declare(strict_types=1);

namespace App\Livewire\Orders;

use App\Livewire\Forms\OrderForm;
use App\Models\Files;
use App\Models\Orders;
use App\Models\VisitsSchedule;
use App\Repositories\ClientBranchesRepository;
use App\Repositories\VisitsScheduleRepository;
use Carbon\Carbon;
use Illuminate\Support\Collection;
use Livewire\Component;

class ShowOrder extends Component
{
    public OrderForm $form;
    public ?Files $file = null;
    public ?array $orders = null;

    /**
     * @var Collection|null
     */
    public Collection|null $attachments = null;
    public ?Orders $order = null;
    protected ?ClientBranchesRepository $clientBranchesRepository = null;
    protected ?VisitsScheduleRepository $visitsScheduleRepository = null;

    public function __construct()
    {
        $this->clientBranchesRepository = app(ClientBranchesRepository::class);
        $this->visitsScheduleRepository = app(VisitsScheduleRepository::class);
    }

    public function boot()
    {
        $this->form->setClientBranch($this->clientBranchesRepository->find($this->form->getClientBranchId()));
        $this->form->setVisitsId(
            $this->order->visits->map(function (VisitsSchedule $visit) {
                return [
                    'id' => $visit->getId(),
                    'text' => Carbon::parse($visit->getDate())->format('d.m.Y'),
                ];
            })->toArray()
        );
    }

    public function mount()
    {
        if ($this->order->file instanceof Files === false) {
            $this->file = new Files();
        } else {
            $this->file = $this->order->file;
        }

        $this->attachments = $this->order->attachments;

        $this->form->fill($this->order->attributesToArray());
        $this->form->setClientBranch($this->order->branch);
        $this->form->setCompany($this->order->company);
        $this->form->setOrder($this->order);
        $this->form->setCompanyId($this->order->company->getId());
        $this->form->setClientBranch($this->clientBranchesRepository->find($this->form->getClientBranchId()));
        $this->form->setVisitsId(
            $this->order->visits->map(function (VisitsSchedule $visit) {
                return [
                    'id' => $visit->getId(),
                    'text' => Carbon::parse($visit->getDate())->format('d.m.Y'),
                ];
            })->toArray()
        );
    }

    public function render()
    {
        return view('pages/orders.livewire.show-order', [
            'action' => 'update',
        ]);
    }

}
