<?php

namespace App\Livewire\VisitsSchedule;

use App\Livewire\Forms\VisitForm;
use App\Models\ClientBranches;
use App\Models\Companies;
use App\Models\Employees;
use App\Models\Materials;
use App\Models\Orders;
use App\Models\VisitsSchedule;
use App\Repositories\CarsRepository;
use App\Repositories\ClientBranchesRepository;
use App\Repositories\EmployeesRepository;
use Illuminate\Support\Arr;
use Illuminate\Validation\ValidationException;
use Livewire\Attributes\On;
use Livewire\Component;
use Throwable;

class UpdateVisitModal extends Component
{
    public VisitForm $form;
    public ?Companies $company = null;
    public ?VisitsSchedule $visit = null;
    protected ?CarsRepository $carsRepository = null;
    protected ?ClientBranchesRepository $branchRepository = null;
    protected ?EmployeesRepository $employeesRepository = null;
    public ?Employees $employee = null;
    public ?string $visitType = null;
    public ?string $activeTab = 'form1'; // Default active tab

    public function __construct()
    {
        $this->carsRepository = app(CarsRepository::class);
        $this->branchRepository = app(ClientBranchesRepository::class);
        $this->employeesRepository = app(EmployeesRepository::class);
    }

    public function mount(Companies $company): void
    {
        $this->form->setCompanyId($company->getId());
    }

    #[On('modal.update.visit')]
    public function mountVisit(int $visitId)
    {
        $this->form->setVisit(VisitsSchedule::findOrFail($visitId));
        $this->visit = $this->form->getVisit();
        $this->form->setOrdersId(
            $this->visit->activeOrdersWithParent()->map(function (Orders $order) {
                return [
                    'id' => $order->getId(),
                    'text' => $order->getOrderNumber(),
                ];
            })->toArray()
        );

        $this->form->setMaterialsId(
            $this->visit->materials->map(function (Materials $material) {
                return [
                    'id' => $material->getId(),
                    'text' => $material->getName(),
                ];
            })->toArray()
        );
    }

    public function boot()
    {
        $this->form->setEmployee($this->employeesRepository->find($this->form->getEmployeeId()));
        $this->form->setBranch($this->branchRepository->find($this->form->getClientBranchId()));
        $this->form->setCar($this->carsRepository->find($this->form->getCarId()));
    }

    public function render()
    {
        return view('pages/visits-schedule.livewire.form', [
            'action' => 'update',
        ]);
    }

    #[On('visit.change.client_branch_id')]
    public function changeClientBranchId(int $branchId)
    {
        $this->form->setClientBranchId($branchId);
        $this->form->setBranch($this->branchRepository->find($branchId));
        if ($this->form->branch instanceof ClientBranches) {
            $this->form->setCompanyId($this->form->branch->getCompanyId());
            $this->form->setCompany($this->form->branch->company);
        }
    }

    #[On('visit.change.car_id')]
    public function changeCarId(?int $carId = null)
    {
        $this->form->setCarId($carId);
        $this->form->setCar($this->carsRepository->find($carId));
    }

    #[On('visit.change.employee_id')]
    public function changeEmployeeId(?int $employeeId = null)
    {
        $this->form->setEmployeeId($employeeId);
        $this->form->setEmployee($this->employeesRepository->find($employeeId));
    }

    #[On('visit.change.visit_date')]
    public function changeVisitDate(string $date)
    {
        $date = date('Y-m-d', strtotime($date));
        $this->form->setDate($date);
    }

    #[On('visit.select.materials')]
    public function changeMaterial(?int $materialId = null, ?string $materialName = null)
    {
        $formMaterials = $this->form->getMaterialsId() ?? [];
        $this->form->setMaterialsId(selectItems($materialId, $materialName, $formMaterials));
        $this->skipRender();
    }

    #[On('visit.unselect.materials')]
    public function unselectMaterial(?int $materialsId = null)
    {
        $formMaterials = $this->form->getMaterialsId() ?? [];
        $this->form->setMaterialsId(unselectItems($materialsId, $formMaterials));
        $this->skipRender();
    }

    #[On('visit.change.status')]
    public function changeStatus(string $status)
    {
        $this->form->setStatus($status);
    }

    #[On('visit.change.visit_type')]
    public function changeVisitType(?string $type = null)
    {
        $this->form->setType($type);
    }

    #[On('visit.change.is_fixed_price')]
    public function changeIsFixedPrice(bool $isFixedPrice = false)
    {
        $this->form->setIsFixedPrice($isFixedPrice);
        if (!$isFixedPrice) {
            $this->form->setFixedPriceAmount(null);
        }
        $this->skipRender();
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

    public function save()
    {
        try {
            $this->form->update();
            $this->dispatch('success', __('Visit updated'));
        } catch (ValidationException $e) {
            throw $e;
        } catch (Throwable $e) {
            $this->dispatch('error', __($e->getMessage()));
        }
    }

    public function hydrate(): void
    {
        $this->resetErrorBag();
        $this->resetValidation();
    }
}
