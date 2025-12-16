<?php

declare(strict_types=1);

namespace App\Livewire\Forms;

use App\DataObjects\MaterialItemDto;
use App\Models\ClientBranches;
use App\Models\Files;
use App\Models\Invoices;
use App\Models\Orders;
use App\Models\Transportation;
use App\Services\InvoicesService;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\ValidationException;
use Livewire\Form;
use Throwable;

class InvoicesForm extends Form
{
    public ?Invoices $invoice = null;
    public ?Transportation $transportation;
    /**
     * @var Orders[]|Collection|null
     */
    protected array|Collection|null $orders = null;
    /**
     * @var array|Collection|Files[]|null
     */
    public array|Collection|null $attachments = null;
    /**
     * @var array|Collection|MaterialItemDto[]|null
     */
    public array|Collection|null $materials = null;
    public ?string $errorMessage = null;
    public ?ClientBranches $clientBranch = null;
    public ?int $client_branch_id = null;
    public ?array $orders_id = null;
    public ?array $materials_id = null;
    public ?int $materials_quantity = null;
    public ?float $materials_price = null;
    public ?int $accounting_month = null;
    public ?int $accounting_year = null;
    public ?string $tax_mode = null;
    public ?string $scheduling_type = null;
    public ?int $ordering = null;
    public bool $locked = false;
    /**
     * @var \App\Models\InvoiceItems[]|\Illuminate\Support\Collection|null
     */
    public array|Collection|null $invoice_items = null;

    /**
     * @return Invoices|null
     */
    public function getInvoice(): ?Invoices
    {
        return $this->invoice;
    }

    /**
     * @param Invoices|null $invoice
     *
     * @return InvoicesForm
     */
    public function setInvoice(?Invoices $invoice): InvoicesForm
    {
        $this->invoice = $invoice;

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
     * @return InvoicesForm
     */
    public function setOrdersId(?array $orders_id): InvoicesForm
    {
        $this->orders_id = $orders_id;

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
     * @return InvoicesForm
     */
    public function setOrders(array|Collection|null $orders): InvoicesForm
    {
        $this->orders = $orders;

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
     * @param array|null $orders_id
     *
     * @return InvoicesForm
     */
    public function setMaterialsId(?array $materials_id): InvoicesForm
    {
        $this->materials_id = $materials_id;

        return $this;
    }

    /**
     * @return array|Collection|null
     */
    public function getMaterials(): array|Collection|null
    {
        return $this->materials;
    }

    /**
     * @param array|Collection|null $materials
     *
     * @return InvoicesForm
     */
    public function setMaterials(array|Collection|null $materials): InvoicesForm
    {
        $this->materials = $materials;

        return $this;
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

    public function setClientBranch(?ClientBranches $clientBranch = null): void
    {
        $this->clientBranch = $clientBranch;
    }

    public function getLocked(): ?bool
    {
        return (bool)$this->locked;
    }

    public function setLocked(?bool $locked = null): void
    {
        $this->locked = $locked;
    }

    /**
     * @return array|Collection|null
     */
    public function getAttachments(): array|Collection|null
    {
        return $this->attachments;
    }

    /**
     * @param array|Collection|null $attachments
     *
     * @return InvoicesForm
     */
    public function setAttachments(array|Collection|null $attachments): InvoicesForm
    {
        $this->attachments = $attachments;

        return $this;
    }

    /**
     * @return \App\DataObjects\InvoiceItemDto[]|Collection|null
     */
    public function getInvoiceItems(): array|Collection|null
    {
        return $this->invoice_items;
    }

    /**
     * @param \App\DataObjects\InvoiceItemDto[]|Collection|null $invoice_items
     *
     * @return InvoicesForm
     */
    public function setInvoiceItems(array|Collection|null $invoice_items): InvoicesForm
    {
        $this->invoice_items = $invoice_items;

        return $this;
    }

    public function getMaterialsQuantity(): ?int
    {
        return $this->materials_quantity;
    }

    public function setMaterialsQuantity(?int $materials_quantity = null): void
    {
        $this->materials_quantity = $materials_quantity;
    }

    public function getMaterialsPrice(): ?float
    {
        return $this->materials_price;
    }

    public function setMaterialsPrice(?float $materials_price = null): void
    {
        $this->materials_price = $materials_price;
    }

    public function getAccountingMonth(): ?int
    {
        return $this->accounting_month;
    }

    public function setAccountingMonth(?int $accounting_month = null): void
    {
        $this->accounting_month = $accounting_month;
    }

    public function getAccountingYear(): ?int
    {
        return $this->accounting_year;
    }

    public function setAccountingYear(?int $accounting_year = null): void
    {
        $this->accounting_year = $accounting_year;
    }

    public function getTaxMode(): ?string
    {
        return $this->tax_mode;
    }

    public function setTaxMode(?string $tax_mode = null): void
    {
        $this->tax_mode = $tax_mode;
    }

    public function getSchedulingType(): ?string
    {
        return $this->scheduling_type;
    }

    public function setSchedulingType(?string $scheduling_type = null): void
    {
        $this->scheduling_type = $scheduling_type;
    }

    public function getOrdering(): ?int
    {
        return $this->ordering;
    }

    public function setOrdering(?int $ordering = null): void
    {
        $this->ordering = $ordering;
    }

    /**
     * @throws ValidationException|Throwable
     */
    public function store(): bool
    {
        $rules = [
            'client_branch_id' => 'required|int',
            'orders_id' => 'required|array',
            'locked' => 'required|boolean',
            'accounting_month' => 'required|int',
            'accounting_year' => 'required|int',
            'tax_mode' => 'required|string',
            'scheduling_type' => 'required|required',
            'ordering' => 'required|int',
        ];


        Validator::make(
            $this->invoice_items->toArray(),
            [
                '*.visit_date_id' => 'required|integer',
                '*.workers_qty' => 'required|integer',
                '*.transportation_id' => 'required|integer',
                '*.warehouse' => 'required|numeric',
                '*.discount_availability' => 'nullable|integer',
                '*.discount' => 'nullable|numeric',
                '*.wage_rates' => 'required|array',
                '*.wage_rates.*.id' => 'nullable|required_with:*.wage_rates|integer',
                '*.wage_rates.*.amount' => 'nullable|required_with:*.wage_rates|numeric|min:0',
                '*.wage_rates.*.hours' => 'nullable|required_with:*.wage_rates|numeric|min:0',
            ],
            validationMessages()
        )->validate();

        if (!empty($this->materials)) {
            Validator::make(
                $this->materials->toArray(),
                [
                    '*.quantity' => 'required|integer|min:1',
                ],
                validationMessages()
            )->validate();
        }

        $this->validate($rules);

        DB::beginTransaction();

        try {
            $invoiceService = app(InvoicesService::class);

            $invoiceParams = [
                'client_branch_id' => $this->getClientBranchId(),
                'accounting_period_month' => $this->getAccountingMonth(),
                'accounting_period_year' => $this->getAccountingYear(),
                'tax_mode' => $this->getTaxMode(),
                'scheduling_type' => $this->getSchedulingType(),
                'ordering' => $this->getOrdering(),
                'locked' => $this->getLocked(),
            ];

            $invoiceService->createInvoice(
                $invoiceParams,
                $this->getOrdersId(),
                $this->getMaterials(),
                $this->getAttachments(),
                $this->getInvoiceItems()
            );
        } catch (Throwable $e) {
            DB::rollBack();
            throw $e;
        }

        DB::commit();
        $this->reset();

        return true;
    }

    public function update(): void
    {
        $rules = [
            'client_branch_id' => 'required|int',
            'orders_id' => 'required|array',
            'locked' => 'required|boolean',
        ];

        Validator::make(
            $this->invoice_items->toArray(),
            [
                '*.visit_date_id' => 'nullable|integer',
                '*.transportation_id' => 'nullable|integer',
                '*.warehouse' => 'nullable|numeric',
                '*.discount_availability' => 'nullable|integer',
                '*.discount' => 'nullable|numeric',
                '*.wage_rates' => 'nullable|array',
                '*.wage_rates.*.id' => 'nullable|required_with:*.wage_rates|integer',
                '*.wage_rates.*.amount' => 'nullable|required_with:*.wage_rates|numeric|min:0',
                '*.wage_rates.*.hours' => 'nullable|required_with:*.wage_rates|numeric|min:0',
            ],
            validationMessages()
        )->validate();

        if (!empty($this->materials)) {
            Validator::make(
                $this->materials->toArray(),
                [
                    '*.quantity' => 'required|integer|min:1',
                ],
                validationMessages()
            )->validate();
        }

        $this->validate($rules);

        /** @var InvoicesService $invoicesService */
        $invoicesService = app(InvoicesService::class);

        $params = [
            'client_branch_id' => $this->getClientBranchId(),
            'locked' => $this->getLocked(),
            'accounting_period_month' => $this->getAccountingMonth(),
            'accounting_period_year' => $this->getAccountingYear(),
            'tax_mode' => $this->getTaxMode(),
            'scheduling_type' => $this->getSchedulingType(),
            'ordering' => $this->getOrdering(),
        ];

        $invoicesService->updateInvoice(
            $this->invoice->getId(),
            $params,
            $this->getOrdersId(),
            $this->getMaterials(),
            $this->getAttachments(),
            $this->getInvoiceItems()
        );

        $this->reset();
    }
}
