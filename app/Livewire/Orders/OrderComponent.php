<?php

namespace App\Livewire\Orders;

use App\Enums\OrderTypes;
use App\Livewire\Forms\OrderForm;
use App\Models\Files;
use App\Models\Orders;
use App\Repositories\ClientBranchesRepository;
use App\Repositories\ClientsRepository;
use App\Repositories\OrdersRepository;
use App\Repositories\VisitsScheduleRepository;
use Carbon\Carbon;
use Illuminate\Support\Collection;
use Livewire\Attributes\On;
use Livewire\Component;

class OrderComponent extends Component
{
    public OrderForm $form;
    public ?Files $file = null;
    public ?Files $cancelFile = null;
    public string $errorMessage;

    /**
     * @var Collection|null $attachments
     */
    public Collection|null $attachments = null;
    public Collection|null $reports = null;
    public array|Collection|null $logs = [];
    public string $orderType = OrderTypes::REGULAR;
    public ?Orders $order = null;
    protected ?ClientsRepository $clientsRepository = null;
    protected ?ClientBranchesRepository $clientBranchesRepository = null;
    protected ?VisitsScheduleRepository $visitsScheduleRepository = null;
    protected ?OrdersRepository $ordersRepository = null;
    protected array $updatesQueryString = ['noteSuggestions'];
    public array $noteSuggestions = [];

    public function __construct()
    {
        $this->clientsRepository = app(ClientsRepository::class);
        $this->clientBranchesRepository = app(ClientBranchesRepository::class);
        $this->visitsScheduleRepository = app(VisitsScheduleRepository::class);
        $this->ordersRepository = app(OrdersRepository::class);
    }

    #[On('order.change.type')]
    public function changeOrderType(string $type)
    {
        $this->form->setType($type);
    }

    #[On('order.change.status')]
    public function changeStatus(?string $status = null)
    {
        $this->form->setStatus($status);
        $this->skipRender();
    }

    #[On('order.change.work_status')]
    public function changeWorkStatus(?string $workStatus = null)
    {
        $this->form->setWorkStatus($workStatus);
        $this->skipRender();
    }

    #[On('order.change.client_id')]
    public function changeClientId(?int $clientId = null)
    {
        $this->form->setClientId($clientId);
        $this->form->setClient($this->clientsRepository->find($clientId));
    }

    #[On('order.change.client_branch_id')]
    public function changeClientBranchId(int $clientBranchId)
    {
        $this->form->setClientBranchId($clientBranchId);
        $this->form->setClientBranch($this->clientBranchesRepository->find($clientBranchId));
    }

    #[On('order.change.until_date')]
    public function changeUntilDate(?string $date = null)
    {
        if ($date !== null) {
            $this->form->setUntilDate(Carbon::parse($date)->format('Y-m-d'));
        }
    }

    #[On('order.change.realization')]
    public function changeRealization(?string $date = null)
    {
        if ($date !== null) {
            $this->form->setRealization(Carbon::parse($date)->format('Y-m-d'));
        }
        $this->skipRender();
    }

    #[On('order.change.hmg')]
    public function changeHmg(?string $hmg = null)
    {
        $this->form->setHmg($hmg);
        $this->skipRender();
    }

    #[On('order.change.run_type')]
    public function changeRun(?string $run = null)
    {
        $this->form->setRun($run);
        $this->skipRender();
    }

    #[On('order.change.dph')]
    public function changeDph(?string $dph = null)
    {
        $this->form->setDph($dph);
        $this->skipRender();
    }

    #[On('order.change.visits')]
    public function changeVisit(?int $visitDateId = null, ?string $visitDate = null)
    {
        $formVisits = $this->form->getVisitsId() ?? [];
        $this->form->setVisitsId(selectItems($visitDateId, $visitDate, $formVisits));
        $this->changeUntilDate($this->maxVisitDateValue($this->form->getVisitsId()));
    }

    #[On('order.unselect.visits')]
    public function unselectVisit(?int $visitId = null)
    {
        $formVisits = $this->form->getVisitsId() ?? [];
        $this->form->setVisitsId(unselectItems($visitId, $formVisits));
        $this->changeUntilDate($this->maxVisitDateValue($this->form->getVisitsId()));
    }

    #[On('order.change.work_start_time')]
    public function changeWorkStartTime(?string $datetime = null)
    {
        if (!empty($datetime)) {
            $this->form->setWorkStartTime(Carbon::parse($datetime)->format('Y-m-d H:i:s'));
        } else {
            $this->form->setWorkStartTime(null);
        }
        $this->skipRender();
    }

    #[On('order.change.work_end_time')]
    public function changeWorkEndTime(?string $datetime = null)
    {
        if (!empty($datetime)) {
            $this->form->setWorkEndTime(Carbon::parse($datetime)->format('Y-m-d H:i:s'));
        } else {
            $this->form->setWorkEndTime(null);
        }
        $this->skipRender();
    }

    #[On('note-selected')]
    public function noteSelected($noteValue)
    {
        $this->form->setNote($noteValue);
        $this->skipRender();
    }

    protected function maxVisitDateValue(array $visitDates): ?string
    {
        $collection = collect($visitDates);

        if ($collection->isEmpty()) {
            return null;
        }

        $maxDate = $collection->filter(function ($item) {
            return Carbon::parse($item['text'])->isValid(); // Ensure the date is valid
        })->max(function ($item) {
            return Carbon::parse($item['text']); // Get the date value to compare
        });

        return $maxDate->format('d.m.Y');
    }

    public function addAttachment(Files $file): void
    {
        if ($this->attachments === null) {
            $this->attachments = collect();
        }

        $this->attachments->prepend($file);
        $this->dispatch('file.attachments.uploaded', $file->getUuid());
    }

    public function addReports(Files $file): void
    {
        if ($this->reports === null) {
            $this->reports = collect();
        }

        $this->reports->prepend($file);
        $this->dispatch('file.attachments.uploaded', $file->getUuid());
    }

    #[On('order.select.materials')]
    public function changeMaterial(?int $materialId = null, ?string $materialName = null): void
    {
        $formMaterials = $this->form->getMaterialsId() ?? [];
        $this->form->setMaterialsId(selectItems($materialId, $materialName, $formMaterials));
        $this->skipRender();
    }

    #[On('order.unselect.materials')]
    public function unselectMaterial(?int $materialsId = null): void
    {
        $formMaterials = $this->form->getMaterialsId() ?? [];
        $aaa = unselectItems($materialsId, $formMaterials);
        $this->form->setMaterialsId($aaa);
        $this->skipRender();
    }
}