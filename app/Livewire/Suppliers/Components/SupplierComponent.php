<?php

declare(strict_types=1);

namespace App\Livewire\Suppliers\Components;

use App\Livewire\Forms\SupplierForm;
use App\Models\Companies;
use App\Models\Files;
use App\Models\Suppliers;
use App\Repositories\CompaniesRepository;
use App\Repositories\SupplierActivitiesRepository;
use Carbon\Carbon;
use Illuminate\Support\Collection;
use Livewire\Attributes\On;
use Livewire\Component;

class SupplierComponent extends Component
{
    public SupplierForm $form;
    public ?Suppliers $supplier = null;
    public ?Companies $company = null;
    public ?Files $contractFile = null;
    public ?Files $priceListFile = null;
    public Collection|null $attachments = null;
    protected CompaniesRepository $companiesRepository;
    protected SupplierActivitiesRepository $supplierActivitiesRepository;

    public function __construct()
    {
        $this->companiesRepository = app(CompaniesRepository::class);
        $this->supplierActivitiesRepository = app(SupplierActivitiesRepository::class);
    }

    #[On('supplier.change.contract_until_date')]
    public function changeContractUntilDate(?string $date = null): void
    {
        if ($date !== null) {
            $this->form->setContractUntilDate(Carbon::parse($date)->format('Y-m-d'));
        }
        $this->skipRender();
    }

    #[On('supplier.change.activities')]
    public function changeActivity(?int $activityId = null, ?string $activityName = null): void
    {
        $formActivities = $this->form->getActivitiesId() ?? [];
        $this->form->setActivitiesId(selectItems($activityId, $activityName, $formActivities));
        $this->skipRender();
    }

    #[On('supplier.unselect.activities')]
    public function unselectActivity(?int $activityId = null): void
    {
        $formActivities = $this->form->getActivitiesId() ?? [];
        $this->form->setActivitiesId(unselectItems($activityId, $formActivities));
        $this->skipRender();
    }

    #[On('supplier.create.activity')]
    public function createActivity(?string $activityName = null): void
    {
        if ($activityName !== null) {
            $activity = $this->supplierActivitiesRepository->findOrCreate($activityName);
            $formActivities = $this->form->getActivitiesId() ?? [];
            $this->form->setActivitiesId(selectItems($activity->getId(), $activity->getName(), $formActivities));
        }
    }

    public function addAttachment(Files $file): void
    {
        if ($this->attachments === null) {
            $this->attachments = collect();
        }

        $this->attachments->prepend($file);
        $this->dispatch('file.attachments.uploaded', $file->getUuid());
    }

    public function hydrate(): void
    {
        $this->resetErrorBag();
        $this->resetValidation();
    }
}