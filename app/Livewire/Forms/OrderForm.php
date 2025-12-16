<?php

declare(strict_types=1);

namespace App\Livewire\Forms;

use App\Models\ClientBranches;
use App\Models\Clients;
use App\Models\Companies;
use App\Models\Files;
use App\Models\Orders;
use App\Models\VisitsSchedule;
use App\Repositories\FilesRepository;
use App\Services\OrdersService;
use Illuminate\Support\Arr;
use Illuminate\Support\Collection;
use Illuminate\Validation\ValidationException;
use Livewire\Attributes\Validate;
use Livewire\Form;
use Throwable;

class OrderForm extends Form
{
    protected ?Orders $order = null;
    protected ?Files $file = null;
    protected ?Files $cancel_file = null;
    /**
     * @var array|Collection|Files[]|null
     */
    protected array|Collection|null $attachments = null;
    /**
     * @var VisitsSchedule[]|Collection|null
     */
    protected array|Collection|null $visits = null;
    public ?int $logId = null;
    public ?string $errorMessage = null;
    public ?Companies $company = null;
    public ?Clients $client = null;
    public ?ClientBranches $clientBranch = null;
    public ?int $company_id = null;
    public ?int $order_id = null;
    #[Validate('required|integer')]
    public ?int $client_branch_id = null;
    #[Validate('required|string')]
    public ?string $order_number = null;
    #[Validate('required|integer')]
    public ?int $client_id = null;
    #[Validate('required|string')]
    public ?string $type = null;
    #[Validate('required|date')]
    public ?string $until_date = null;
    #[Validate('string|nullable')]
    public ?string $status = null;
    #[Validate('string|nullable')]
    public ?string $work_status = null;
    #[Validate('string|nullable')]
    public ?string $hmg = null;
    #[Validate('string|nullable')]
    public ?string $run = null;
    #[Validate('string|nullable')]
    public ?string $realization = null;
    #[Validate('string|nullable')]
    public ?string $dph = null;
    #[Validate('string|nullable')]
    public ?string $note = null;
    #[Validate('string|nullable')]
    public ?string $working_hours = null;
    #[Validate('boolean|nullable')]
    public ?bool $delayed_fault = null;
    #[Validate('string|nullable')]
    public ?string $row_order = null;
    #[Validate('string|nullable')]
    public ?string $invoice_number = null;
    #[Validate('string|nullable')]
    public ?string $invoice_date = null;
    #[Validate('integer|nullable')]
    public ?string $workers_quantity = null;
    #[Validate('integer|nullable')]
    public ?string $workers_hours = null;
    #[Validate('integer|nullable')]
    public ?string $price_per_hour = null;
    #[Validate('string|nullable')]
    public ?string $warehouse = null;
    public ?string $material = null;
    #[Validate('string|nullable')]
    public ?string $delivery = null;
    #[Validate('nullable|string')]
    public ?string $client_notification_mail = null;
    #[Validate('required_if:type,cumulative|nullable|array')]
    public ?array $visits_id = null;
    #[Validate('nullable|array')]
    public ?array $materials_id = null;
    #[Validate('date|nullable')]
    public ?string $work_start_time = null;
    #[Validate('date|nullable')]
    public ?string $work_end_time = null;
    #[Validate('int|nullable')]
    public ?int $scan_attempts = null;

    public function setOrder(Orders $order): void
    {
        $this->order = $order;
    }

    public function getOrder(): ?Orders
    {
        return $this->order;
    }

    public function getFile(): ?Files
    {
        return $this->file;
    }

    public function setFile(?Files $file): OrderForm
    {
        $this->file = $file;

        return $this;
    }

    public function getCancelFile(): ?Files
    {
        return $this->cancel_file;
    }

    public function setCancelFile(?Files $cancel_file): OrderForm
    {
        $this->cancel_file = $cancel_file;

        return $this;
    }

    /**
     * @return array|Collection|null
     */
    public function getVisits(): array|Collection|null
    {
        return $this->visits;
    }

    /**
     * @param array|Collection|null $visits
     *
     * @return OrderForm
     */
    public function setVisits(array|Collection|null $visits): OrderForm
    {
        $this->visits = $visits;

        return $this;
    }

    /**
     * @return array|null
     */
    public function getVisitsId(): ?array
    {
        return $this->visits_id;
    }

    /**
     * @param array|null $visits_id
     *
     * @return OrderForm
     */
    public function setVisitsId(?array $visits_id): OrderForm
    {
        $this->visits_id = $visits_id;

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
     * @return OrderForm
     */
    public function setMaterialsId(?array $materials_id): OrderForm
    {
        $this->materials_id = $materials_id;

        return $this;
    }

    /**
     * @return array|Collection|null
     */
    public function getAttachments(): array|Collection|null
    {
        return $this->attachments;
    }

    public function setAttachments(array|Collection $attachments): OrderForm
    {
        $this->attachments = $attachments;

        return $this;
    }

    public function getCompanyId(): ?int
    {
        return $this->company_id;
    }

    public function setCompanyId(?int $company_id = null): void
    {
        $this->company_id = $company_id;
    }

    public function setCompany(?Companies $company = null): void
    {
        $this->company = $company;
    }

    public function getOrderId(): ?int
    {
        return $this->order_id;
    }

    public function setOrderId(?int $order_id = null): void
    {
        $this->order_id = $order_id;
    }

    public function getClientId(): ?int
    {
        return $this->client_id;
    }

    public function setClientId(?int $client_id): OrderForm
    {
        $this->client_id = $client_id;

        return $this;
    }

    public function getClient(): ?Clients
    {
        return $this->client;
    }

    public function getClientName(): ?string
    {
        return $this->client?->getName();
    }

    public function setClient(?Clients $client = null): void
    {
        $this->client = $client;
    }

    public function getClientBranchId(): ?int
    {
        return $this->client_branch_id;
    }

    public function getBranchName(): ?string
    {
        return $this->clientBranch?->getLabel();
    }

    public function setClientBranchId(?int $client_branch_id = null): void
    {
        $this->client_branch_id = $client_branch_id;
    }

    public function getStatus(): ?string
    {
        return $this->status;
    }

    public function setStatus(?string $status = null): OrderForm
    {
        $this->status = $status;

        return $this;
    }

    public function getWorkStatus(): ?string
    {
        return $this->work_status;
    }

    public function setWorkStatus(?string $work_status = null): OrderForm
    {
        $this->work_status = $work_status;

        return $this;
    }

    public function setClientBranch(?ClientBranches $clientBranch = null): void
    {
        $this->clientBranch = $clientBranch;
    }

    public function getOrderNumber(): ?string
    {
        return $this->order_number;
    }

    public function setOrderNumber(?string $order_number = null): void
    {
        $this->order_number = $order_number;
    }

    public function getType(): ?string
    {
        return $this->type;
    }

    public function setType(?string $type = null): void
    {
        $this->type = $type;
    }

    public function getUntilDate(): ?string
    {
        return $this->until_date;
    }

    public function setUntilDate(?string $until_date = null): void
    {
        $this->until_date = $until_date;
    }

    public function getHmg(): ?string
    {
        return $this->hmg;
    }

    public function setHmg(?string $hmg = null): void
    {
        $this->hmg = $hmg;
    }

    /**
     * @return string|null
     */
    public function getRun(): ?string
    {
        return $this->run;
    }

    /**
     * @param string|null $run
     *
     * @return OrderForm
     */
    public function setRun(?string $run): OrderForm
    {
        $this->run = $run;

        return $this;
    }

    public function getRealization(): ?string
    {
        return $this->realization;
    }

    public function setRealization(?string $realization = null): void
    {
        $this->realization = $realization;
    }

    public function getDph(): ?string
    {
        return $this->dph;
    }

    public function setDph(?string $dph = null): void
    {
        $this->dph = $dph;
    }

    public function getNote(): ?string
    {
        return $this->note;
    }

    public function setNote(?string $note = null): void
    {
        $this->note = $note;
    }

    public function getDelayedFault(): ?bool
    {
        return $this->delayed_fault;
    }

    public function setDelayedFault(?bool $delayed_fault = null): void
    {
        $this->delayed_fault = $delayed_fault;
    }

    public function getRowOrder(): ?string
    {
        return $this->row_order;
    }

    public function setRowOrder(?string $row_order = null): void
    {
        $this->row_order = $row_order;
    }

    public function getInvoiceNumber(): ?string
    {
        return $this->invoice_number;
    }

    public function setInvoiceNumber(?string $invoice_number = null): void
    {
        $this->invoice_number = $invoice_number;
    }

    public function getInvoiceDate(): ?string
    {
        return $this->invoice_date;
    }

    public function setInvoiceDate(?string $invoice_date = null): void
    {
        $this->invoice_date = $invoice_date;
    }

    public function getWorkersQuantity(): ?string
    {
        return $this->workers_quantity;
    }

    public function setWorkersQuantity(?string $workers_quantity = null): void
    {
        $this->workers_quantity = $workers_quantity;
    }

    public function getWorkersHours(): ?string
    {
        return $this->workers_hours;
    }

    public function setWorkersHours(?string $workers_hours = null): void
    {
        $this->workers_hours = $workers_hours;
    }

    public function getWorkStartTime(): ?string
    {
        return $this->work_start_time;
    }

    public function setWorkStartTime(?string $work_start_time): OrderForm
    {
        $this->work_start_time = $work_start_time;

        return $this;
    }

    public function getWorkEndTime(): ?string
    {
        return $this->work_end_time;
    }

    public function setWorkEndTime(?string $work_end_time): OrderForm
    {
        $this->work_end_time = $work_end_time;

        return $this;
    }

    public function getPricePerHour(): ?string
    {
        return $this->price_per_hour;
    }

    public function setPricePerHour(?string $price_per_hour = null): void
    {
        $this->price_per_hour = $price_per_hour;
    }

    public function getWarehouse(): ?string
    {
        return $this->warehouse;
    }

    public function setWarehouse(?string $warehouse = null): void
    {
        $this->warehouse = $warehouse;
    }

    public function getMaterial(): ?string
    {
        return $this->material;
    }

    public function setMaterial(?string $material = null): void
    {
        $this->material = $material;
    }

    public function getDelivery(): ?string
    {
        return $this->delivery;
    }

    public function setDelivery(?string $delivery = null): void
    {
        $this->delivery = $delivery;
    }

    public function getErrorMessage(): ?string
    {
        return $this->errorMessage;
    }

    public function setErrorMessage(?string $errorMessage): OrderForm
    {
        $this->errorMessage = $errorMessage;

        return $this;
    }

    /**
     * @return string|null
     */
    public function getClientNotificationMail(): ?string
    {
        return $this->client_notification_mail;
    }

    /**
     * @param string|null $client_notification_mail
     *
     * @return OrderForm
     */
    public function setClientNotificationMail(?string $client_notification_mail): OrderForm
    {
        $this->client_notification_mail = $client_notification_mail;

        return $this;
    }

    /**
     * @return string|null
     */
    public function getWorkingHours(): ?string
    {
        return $this->working_hours;
    }

    /**
     * @param string|null $working_hours
     *
     * @return OrderForm
     */
    public function setWorkingHours(?string $working_hours): OrderForm
    {
        $this->working_hours = $working_hours;

        return $this;
    }

    /**
     * @throws ValidationException
     */
    public function store(): bool
    {
        $this->validate();

        try {
            /** @var OrdersService $ordersService */
            $ordersService = app(OrdersService::class);

            $orderParams = $this->all();

            $order = $ordersService->createOrder(
                $orderParams,
                $this->getAttachments(),
                $this->getVisitsId(),
                $this->getFile(),
                $this->getCancelFile()
            );

            if (!empty($this->getMaterialsId())) {
                $order->materials()->sync(Arr::pluck($this->getMaterialsId(), 'id'));
            }

        } catch (Throwable $e) {
            $this->reset();

            return false;
        }

        $this->reset();

        return true;
    }

    /**
     * @throws ValidationException
     */
    public function update(): void
    {
        $this->validate();

        /** @var OrdersService $ordersService */
        $ordersService = app(OrdersService::class);

        $orderParams = $this->all();

        $ordersService->updateOrder(
            $this->getOrder(),
            $orderParams,
            $this->getVisitsId(),
            $this->getFile(),
            $this->getCancelFile(),
            $this->getMaterialsId()
        );

        $this->reset();
    }
}
