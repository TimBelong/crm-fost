<?php

namespace App\Livewire\VisitsSchedule;

use App\Livewire\Forms\VisitForm;
use App\Models\Companies;
use App\Models\Employees;
use App\Models\VisitsSchedule;
use App\Repositories\CarsRepository;
use App\Repositories\ClientBranchesRepository;
use App\Repositories\EmployeesRepository;
use App\Repositories\VisitsScheduleRepository;
use Illuminate\Support\Arr;
use Illuminate\Validation\ValidationException;
use Livewire\Attributes\On;
use Livewire\Component;
use Throwable;

class AddVisitModal extends Component
{
    public VisitForm $form;
    public ?Companies $company = null;
    protected ?CarsRepository $carsRepository = null;
    protected ?ClientBranchesRepository $branchRepository = null;
    protected ?EmployeesRepository $employeesRepository = null;
    protected ?VisitsScheduleRepository $visitsScheduleRepository = null;
    public ?string $visitType = null;
    public ?string $activeTab = 'form1'; // Default active tab

    public function __construct()
    {
        $this->carsRepository = app(CarsRepository::class);
        $this->branchRepository = app(ClientBranchesRepository::class);
        $this->employeesRepository = app(EmployeesRepository::class);
        $this->visitsScheduleRepository = app(VisitsScheduleRepository::class);
    }

    #[On('modal.add.visit')]
    public function mount(Companies $company)
    {
        $this->company = $company;
        $this->form->setCompanyId($company->getId());
    }

    public function render()
    {
        return view('pages/visits-schedule.livewire.form', [
            'action' => 'add',
        ]);
    }

    #[On('visit.change.client_branch_id')]
    public function changeClientBranchId(int $branchId)
    {
        $this->form->setClientBranchId($branchId);
        $this->form->setBranch($this->branchRepository->find($branchId));
        $this->skipRender();
    }

    #[On('visit.change.car_id')]
    public function changeCarId(?int $carId = null)
    {
        $this->form->setCarId($carId);
        $this->form->setCar($this->carsRepository->find($carId));
        $this->skipRender();
    }

    #[On('visit.change.employee_id')]
    public function changeEmployeeId(?int $employeeId = null)
    {
        $this->form->setEmployeeId($employeeId);
        $this->form->setEmployee($this->employeesRepository->find($employeeId));
        $this->skipRender();
    }

    #[On('visit.change.visit_date')]
    public function changeVisitDate(string $date)
    {
        $date = date('Y-m-d', strtotime($date));
        $this->form->setDate($date);
        $this->skipRender();
    }

    #[On('visit.change.visit_type')]
    public function changeVisitType(?string $type = null)
    {
        $this->form->setType($type);
        $this->skipRender();
    }

    #[On('visit.search.change.visit-type')]
    public function searchChangeVisitType(?string $visitType)
    {
        $this->setVisitType($visitType);
    }

    #[On('visit.change.orders')]
    public function changeOrder(?int $orderId = null, ?string $ordername = null)
    {
        $formOrders = $this->form->getOrdersId() ?? [];
        $this->form->setOrdersId($this->selectItems($orderId, $ordername, $formOrders));

        $this->skipRender();
    }

    #[On('visit.unselect.orders')]
    public function unselectOrder(?int $orderId = null)
    {
        $formOrders = $this->form->getOrdersId() ?? [];
        $this->form->setOrdersId($this->unselectItems($orderId, $formOrders));
        $this->skipRender();
    }

    protected function selectItems(?int $paramId, string $paramName, array $formParams = []): array
    {
        $formParams = $formParams ?? [];
        $formParams = collect($formParams);

        $formParams->add(
            [
                'id' => $paramId,
                'text' => $paramName,
            ]
        );

        return $formParams->unique('id')->toArray();
    }

    protected function unselectItems(?int $paramId, array $formParams = []): array
    {

        $formParams = collect($formParams);

        return $formParams->filter(function ($param) use ($paramId) {
            return Arr::get($param, 'id') !== $paramId;
        })->toArray();
    }

    public function setActiveTab($tab): void
    {
        $this->activeTab = $tab;
    }

    public function assignEmployee(): void
    {
        try {
            $visitsQuery = VisitsSchedule::query();

            if ($this->visitType !== null) {
                $visitsQuery->where('type', $this->visitType);
            }

            $visits = $visitsQuery
                ->whereDate('date', $this->form->getDate())
                ->get();

            /** @var VisitsSchedule $visit */
            foreach ($visits as $visit) {
                $visit->setEmployeeId($this->form->getEmployeeId());
                $visit->save();
            }

            $this->form->reset();
            $this->dispatch('success', __('Employee has been assigned'));
        } catch (ValidationException $e) {
            throw $e;
        } catch (Throwable $e) {
            $this->dispatch('error', __($e->getMessage()));
        }
    }


    /**
     * @throws ValidationException
     */
    public function save(): void
    {
        try {
            $this->form->store();
            $this->dispatch('success', __('Visit created'));
        } catch (ValidationException $e) {
            throw $e;
        } catch (Throwable $e) {
            $this->dispatch('error', __($e->getMessage()));
        }
    }

    /**
     * @return string|null
     */
    public function getVisitType(): ?string
    {
        return $this->visitType;
    }

    /**
     * @param string|null $visitType
     *
     * @return AddVisitModal
     */
    public function setVisitType(?string $visitType): AddVisitModal
    {
        $this->visitType = $visitType;

        return $this;
    }

    public function hydrate(): void
    {
        $this->resetErrorBag();
        $this->resetValidation();
    }
}
