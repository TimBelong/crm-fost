<?php

namespace App\Livewire\Forms;

use App\Enums\VisitStatuses;
use App\Enums\VisitTypes;
use App\Models\Cars;
use App\Models\ClientBranches;
use App\Models\Companies;
use App\Models\Employees;
use App\Models\Orders;
use App\Models\VisitsSchedule;
use App\Repositories\VisitsScheduleRepository;
use App\Services\VisitsService;
use Illuminate\Support\Arr;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Livewire\Attributes\Validate;
use Livewire\Form;
use Throwable;

class VisitForm extends Form
{
    public ?Companies $company = null;
    public ?VisitsSchedule $visit = null;
    public ?ClientBranches $branch = null;
    public ?Cars $car = null;
    public ?Employees $employee = null;
    /**
     * @var Orders[]|Collection|null
     */
    protected array|Collection|null $orders = null;
    #[Validate('nullable|int')]
    public ?int $parrent_visit_id = null;
    #[Validate('required|int')]
    public ?int $company_id = null;
    #[Validate('nullable|int')]
    public ?int $client_branch_id = null;
    #[Validate('nullable|int')]
    public ?int $employee_id = null;
    #[Validate('nullable|int')]
    public ?int $car_id = null;
    #[Validate('required|date')]
    public ?string $date = null;
    #[Validate('string|nullable')]
    public ?string $status = null;
    #[Validate('nullable|date')]
    public ?string $work_start_datetime = null;
    #[Validate('nullable|date|after:work_start_datetime')]
    public ?string $work_end_datetime = null;
    #[Validate('string|nullable')]
    public ?string $type = null;
    #[Validate('boolean')]
    public bool $is_fixed_price = false;
    #[Validate('nullable|numeric|min:0')]
    public ?float $fixed_price_amount = null;
    // Transient property - not saved to database
    public bool $create_order_automatically = false;
    #[Validate('nullable|array')]
    public ?array $orders_id = null;
    #[Validate('nullable|array')]
    public ?array $materials_id = null;

    public function setVisit(VisitsSchedule $visit)
    {
        $this->visit = $visit;

        $this->setStatus($visit->getStatus());
        $this->setDate($visit->getDate());

        $this->setClientbranchId($visit->getClientBranchId());
        $this->setBranch($visit->clientBranch);

        if ($visit->clientBranch instanceof ClientBranches) {
            $this->setCompanyId($visit->clientBranch->getCompanyId());
            $this->setCompany($visit->clientBranch->company);
        }

        $this->setCarId($visit->getCarId());
        $this->setCar($visit->car);

        $this->setEmployeeId($visit->getEmployeeId());
        $this->setEmployee($visit->employee);

        $this->setWorkStartDatetime($visit->getWorkStartDatetime()?->format('Y-m-d H:i:s'));
        $this->setWorkEndDatetime($visit->getWorkEndDatetime()?->format('Y-m-d H:i:s'));

        $this->setType($visit->getType());
        $this->setIsFixedPrice($visit->getIsFixedPrice());
        $this->setFixedPriceAmount($visit->getFixedPriceAmount());
    }

    public function getCompany(): ?Companies
    {
        return $this->company;
    }

    public function setCompany(?Companies $company): VisitForm
    {
        $this->company = $company;

        return $this;
    }

    public function getCompanyId(): ?int
    {
        return $this->company_id;
    }

    public function setCompanyId(?int $company_id): VisitForm
    {
        $this->company_id = $company_id;

        return $this;
    }

    public function getBranch(): ?ClientBranches
    {
        return $this->branch;
    }

    public function setBranch(?ClientBranches $branch): VisitForm
    {
        $this->branch = $branch;

        return $this;
    }

    public function getClientBranchId(): ?int
    {
        return $this->client_branch_id;
    }

    public function setClientbranchId(?int $client_branch_id): void
    {
        $this->client_branch_id = $client_branch_id;
    }

    public function getCarId(): ?int
    {
        return $this->car_id;
    }

    public function setCarId(?int $car_id): VisitForm
    {
        $this->car_id = $car_id;

        return $this;
    }

    public function getCar(): ?Cars
    {
        return $this->car;
    }

    public function getCarNumber(): ?string
    {
        return $this->car?->getNumber();
    }

    public function carLabel(): ?string
    {
        if ($this->car instanceof Cars) {
            return $this->car->getBrand() . ' | ' . $this->car->getNumber();
        }

        return null;
    }

    public function getEmployeeId(): ?int
    {
        return $this->employee_id;
    }

    public function setEmployeeId(?int $employee_id): VisitForm
    {
        $this->employee_id = $employee_id;

        return $this;
    }

    public function getEmployee(): ?Employees
    {
        return $this->employee;
    }

    public function getEmployeeName(): ?string
    {
        return $this->employee?->getFirstName();
    }

    public function employeeLabel(): ?string
    {
        return $this->employee?->label();
    }

    public

        function setCar(
        ?Cars $car
    ): VisitForm {
        $this->car = $car;

        return $this;
    }

    function setEmployee(?Employees $employee): VisitForm
    {
        $this->employee = $employee;

        return $this;
    }

    public function getVisit(): ?VisitsSchedule
    {
        return $this->visit;
    }

    public function getDate(): ?string
    {
        return $this->date;
    }

    public function getStatus(): ?string
    {
        return $this->status;
    }

    public function setDate(?string $date): VisitForm
    {
        $this->date = $date;

        return $this;
    }

    public function setStatus(?string $status): VisitForm
    {
        $this->status = $status;

        return $this;
    }

    public function getWorkStartDatetime(): ?string
    {
        return $this->work_start_datetime;
    }

    public function setWorkStartDatetime(?string $work_start_datetime): VisitForm
    {
        $this->work_start_datetime = $work_start_datetime;

        return $this;
    }

    public function getWorkEndDatetime(): ?string
    {
        return $this->work_end_datetime;
    }

    public function setWorkEndDatetime(?string $work_end_datetime): VisitForm
    {
        $this->work_end_datetime = $work_end_datetime;

        return $this;
    }

    public function getType(): ?string
    {
        return $this->type;
    }

    public function setType(?string $type): VisitForm
    {
        $this->type = $type;

        return $this;
    }

    public function getIsFixedPrice(): bool
    {
        return $this->is_fixed_price;
    }

    public function setIsFixedPrice(bool $is_fixed_price): VisitForm
    {
        $this->is_fixed_price = $is_fixed_price;

        return $this;
    }

    public function getFixedPriceAmount(): ?float
    {
        return $this->fixed_price_amount;
    }

    public function setFixedPriceAmount(?float $fixed_price_amount): VisitForm
    {
        $this->fixed_price_amount = $fixed_price_amount;

        return $this;
    }

    public function getCreateOrderAutomatically(): bool
    {
        return $this->create_order_automatically;
    }

    public function setCreateOrderAutomatically(bool $create_order_automatically): VisitForm
    {
        $this->create_order_automatically = $create_order_automatically;

        return $this;
    }

    /**
     * @return array|Collection|null
     */
    public function getOrders(): array|Collection|null
    {
        return $this->orders;
    }

    /**
     * @param array|Collection|null $orders
     *
     * @return VisitForm
     */
    public function setOrders(array|Collection|null $orders): VisitForm
    {
        $this->orders = $orders;

        return $this;
    }

    /**
     * @return array|null
     */
    public function getOrdersId(): ?array
    {
        return $this->orders_id;
    }

    /**
     * @param array|null $orders_id
     *
     * @return VisitForm
     */
    public function setOrdersId(?array $orders_id): VisitForm
    {
        $this->orders_id = $orders_id;

        return $this;
    }

    /**
     * @return array|null
     */
    public function getMaterialsId(): ?array
    {
        return $this->materials_id;
    }

    /**
     * @param array|null $materials_id
     *
     * @return VisitForm
     */
    public function setMaterialsId(?array $materials_id): VisitForm
    {
        $this->materials_id = $materials_id;

        return $this;
    }

    /**
     * @return true
     * @throws ValidationException|Throwable
     */
    public function store(): true
    {
        $this->setStatus(VisitStatuses::NEW);

        $visit = null;

        $this->validate();

        DB::transaction(function () use (&$visit) {
            $visit = VisitsSchedule::create($this->all());
        });

        if (!empty($this->getOrdersId())) {
            $visit->orders()->sync(Arr::pluck($this->getOrdersId(), 'id'));
        }

        if (!empty($this->getMaterialsId())) {
            $visit->materials()->sync(Arr::pluck($this->getMaterialsId(), 'id'));
        }

        /** @var VisitsService $visitService */
        $visitService = app(VisitsService::class);
        if (in_array($this->getType(), [VisitTypes::REGULAR, VisitTypes::ACCIDENT]) || $this->getCreateOrderAutomatically()) {
            $visitService->createOrderFromVisit($visit);
        }

        $this->resetValidation();
        $this->reset();

        return true;
    }

    public function update(): void
    {
        $this->validate();

        $dateChanged = $this->visit->getDate() !== $this->getDate();

        if ($dateChanged && $this->visit->shifts()->exists()) {
            $this->visit->shifts()->detach();
        }

        $params = [
            'company_id' => $this->company_id,
            'client_branch_id' => $this->client_branch_id,
            'employee_id' => $this->employee_id,
            'car_id' => $this->car_id,
            'date' => $this->date,
            'status' => $this->status,
            'work_start_datetime' => empty($this->work_start_datetime) ? null : $this->work_start_datetime,
            'work_end_datetime' => empty($this->work_end_datetime) ? null : $this->work_end_datetime,
            'type' => $this->type,
            'is_fixed_price' => $this->is_fixed_price,
            'fixed_price_amount' => $this->fixed_price_amount,
        ];

        $this->visit->update($params);

        if (!empty($this->getOrdersId())) {
            $this->visit->orders()->sync(Arr::pluck($this->getOrdersId(), 'id'));
        }

        /** @var VisitsScheduleRepository $visitRepository */
        $visitService = app(VisitsService::class);
        $visitService->syncShiftWithVisit($this->visit->getId());

        if (!empty($this->getMaterialsId())) {
            $this->visit->materials()->sync(Arr::pluck($this->getMaterialsId(), 'id'));
        }

        $this->reset();
        $this->resetValidation();
    }

    /**
     * @throws ValidationException
     */
    public function extendVisit(int $visitId): VisitsSchedule
    {
        $this->validate();

        $visitService = app(VisitsService::class);
        $visit = $visitService->extendVisit(
            visitId: $visitId,
            date: $this->getDate(),
            status: $this->getStatus(),
            carId: $this->getCarId(),
            employeeId: $this->getEmployeeId(),
            type: $this->getType(),
            ordersId: $this->getOrdersId(),
            materialsId: $this->getMaterialsId()
        );

        $this->reset();
        $this->resetValidation();

        return $visit;
    }
}
