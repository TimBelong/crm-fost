<?php

declare(strict_types=1);

namespace App\Livewire\Invoices\Components;

use App\DataObjects\InvoiceItemDto;
use App\DataObjects\MaterialItemDto;
use App\DataObjects\WageRateDto;
use App\Factory\RepositoryFactory;
use App\Livewire\Forms\InvoicesForm;
use App\Models\Files;
use App\Models\Invoices;
use App\Models\Materials;
use App\Models\VisitsSchedule;
use App\Repositories\ClientBranchesRepository;
use App\Repositories\InvoiceItemsRepository;
use App\Repositories\MaterialsRepository;
use App\Repositories\OrdersRepository;
use App\Repositories\VisitsScheduleRepository;
use App\Repositories\WageRatesRepository;
use App\Services\InvoicesService;
use Carbon\Carbon;
use Illuminate\Contracts\Foundation\Application;
use Illuminate\Contracts\View\Factory;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Collection;
use Livewire\Attributes\On;
use Livewire\Component;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\Storage;
use App\Enums\VisitTypes;

class InvoiceComponent extends Component
{
    protected ?ClientBranchesRepository $clientBranchesRepository = null;
    protected ?InvoiceItemsRepository $invoiceItemsRepository = null;
    protected ?InvoicesService $invoicesService = null;
    protected ?MaterialsRepository $materialsRepository = null;
    protected ?OrdersRepository $ordersRepository = null;
    protected ?WageRatesRepository $wageRatesRepository = null;
    protected ?VisitsScheduleRepository $visitsScheduleRepository = null;
    /**
     * @var Collection|null $attachments
     */
    public Collection|null $attachments = null;
    public ?Invoices $invoice = null;
    public InvoicesForm $form;
    public bool $editItemMode = false;
    public ?int $currentItemIndex = null;
    public array $wageRatesList = [];

    public function render(): View|\Illuminate\Foundation\Application|Factory|Application
    {
        return view('pages/invoices.livewire.form', [
            'action' => 'add',
        ]);
    }

    public function mount(): void
    {
        $this->form->invoice_items = collect([new InvoiceItemDto()]);
        $this->form->materials = collect();
        $this->loadWageRatesList();
    }

    public function __construct()
    {
        $this->clientBranchesRepository = app(ClientBranchesRepository::class);
        $this->invoiceItemsRepository = app(InvoiceItemsRepository::class);
        $this->invoicesService = app(InvoicesService::class);
        $this->materialsRepository = app(MaterialsRepository::class);
        $this->ordersRepository = app(OrdersRepository::class);
        $this->wageRatesRepository = app(WageRatesRepository::class);
        $this->visitsScheduleRepository = app(VisitsScheduleRepository::class);
    }

    protected function loadWageRatesList(): void
    {
        $wageRates = $this->wageRatesRepository->all();

        $this->wageRatesList = $wageRates->map(function ($wageRate) {
            return [
                'id' => $wageRate->getId(),
                'name' => $wageRate->getName(),
                'amount' => $wageRate->getAmount(),
            ];
        })->toArray();
    }

    #[On('invoice.change.client_branch_id')]
    public function changeClientBranchId(?int $client_branch_id = null)
    {
        $this->form->setClientBranchId($client_branch_id);
        $this->form->setClientBranch($this->clientBranchesRepository->find($client_branch_id));
        $this->skipRender();
    }

    #[On('invoice.file.attachments.uploaded')]
    public function addUploadedAttachment(string $fileUuid): void
    {
        /** @var Files $file */
        $file = Files::query()->where('uuid', '=', $fileUuid)->first();
        if ($this->invoice instanceof Invoices) {
            $file->setRelationId($this->invoice->getId());
            $file->setRelationType(Invoices::class);
            $file->save();
        }
        $this->addAttachment($file);
    }

    #[On('invoice.select.orders')]
    public function changeOrders(?int $orderId = null, ?string $orderNumber = null): void
    {
        $formOrders = $this->form->getOrdersId() ?? [];
        $this->form->setOrdersId(selectItems($orderId, $orderNumber, $formOrders));
        $this->autoFillMaterials();
    }

    #[On('invoice.change.accounting_month')]
    public function changeAccountingMonth(?int $month = null): void
    {
        $this->form->setAccountingMonth($month);
        $this->skipRender();
    }

    #[On('invoice.change.accounting_year')]
    public function changeAccountingYear(?int $year = null): void
    {
        $this->form->setAccountingYear($year);
        $this->skipRender();
    }

    #[On('invoice.change.tax_mode')]
    public function changeTaxMode(?string $taxMode = null)
    {
        $this->form->setTaxMode($taxMode);
        $this->skipRender();
    }

    #[On('invoice.change.scheduling_type')]
    public function changeSchedulingType(?string $schedulingType = null)
    {
        $this->form->setSchedulingType($schedulingType);
        $this->skipRender();
    }

    #[On('invoice.unselect.orders')]
    public function unselectOrders(?int $orderId = null)
    {
        $formOrders = $this->form->getOrdersId() ?? [];
        $this->form->setOrdersId(unselectItems($orderId, $formOrders));
        $this->autoFillMaterials();
    }

    #[On('invoice.select.materials')]
    public function changeMaterials(?int $materialId = null, ?string $materialName = null)
    {
        $formMaterials = $this->form->getMaterialsId() ?? [];
        $this->form->setMaterialsId(selectItems($materialId, $materialName, $formMaterials));
        $repository = app(MaterialsRepository::class);
        /** @var Materials $material */
        $material = $repository->find($materialId);

        if ($this->form->materials === null) {
            $this->form->materials = collect();
        }

        $this->form->materials->put(
            $materialId,
            new MaterialItemDto(
                id: $material->getId(),
                name: $material->getName(),
                quantity: null,
                package_size: $material->getPackageSize(),
                package_price: $material->getPackagePrice(),
            )
        );
    }

    #[On('invoices.file.attachments.deleted')]
    public function deleteAttachment(int $fileId): void
    {
        $this->attachments = $this->attachments->filter(function (Files $file) use ($fileId) {
            return $file->getId() !== $fileId;
        });

        $factory = app(RepositoryFactory::class);
        $repository = $factory->build(Files::class);

        $repository->delete($fileId);
    }

    #[On('invoice.unselect.materials')]
    public function unselectMaterials(?int $materialId = null)
    {
        $formMaterials = $this->form->getMaterialsId() ?? [];
        $this->form->setMaterialsId(unselectItems($materialId, $formMaterials));
        $this->form->materials = $this->form->materials->filter(function ($item) use ($materialId) {
            return $item->getId() !== $materialId;
        });
    }

    #[On('invoice.change.date')]
    public function changeDate(
        ?int $visitId = null,
        ?string $dateName = null,
        ?string $value = null,
        ?int $index = null,
    ): void {
        if ($index !== null) {
            /** @var InvoiceItemDto $invoiceItem */
            $invoiceItem = $this->form->invoice_items->get($index, new InvoiceItemDto());
            $visit = $this->visitsScheduleRepository->findById($visitId);

            if ($this->form->getClientBranchId() !== null && $visitId !== null) {
                if ($visit instanceof VisitsSchedule) {
                    $invoiceItem->setVisitDateId($visit->getId());
                    $invoiceItem->setDate(Carbon::parse($visit->getDate(), config('app.timezone_display')));
                    $invoiceItem->setWorkersQty($this->visitsScheduleRepository->getWorkersQty($visit));

                    $transportation = $visit->clientBranch->transportation;
                    $invoiceItem->setTransportationId($transportation->getId());
                    $invoiceItem->setTransportationRate($transportation->getAmount());
                }
            } else {
                $invoiceItem->setVisitDateId(null);
                $invoiceItem->setDate(null);
            }

            if ($index === 0 && $visit->getType() === VisitTypes::CUMULATIVE) {
                $invoiceItem->setDiscountAvailability(1);
            }

            if ($this->visitsScheduleRepository->hasVisitDiscount($visitId)) {
                $invoiceItem->setDiscountAvailability(1);
            }
            $this->form->invoice_items->put($index, $invoiceItem);
        }

        $this->calculateTotal();
    }

    #[On('invoice.change.wage_rate')]
    public function changeWageRatesId(
        ?int $wageRateId = null,
        ?string $wageRateAmount = null,
        ?string $value = null,
        ?int $index = null,
    ): void {
        if ($index !== null) {
            $invoiceItemIndex = $this->currentItemIndex;
            if ($wageRateId !== null && $wageRateAmount !== null && $invoiceItemIndex !== null) {
                $wageRates = $this->form->invoice_items[$invoiceItemIndex]->getWageRates();
                $updatedWageRates = $this->invoiceItemsRepository->updateWageRate(
                    $wageRates,
                    $index,
                    $wageRateId,
                    $wageRateAmount
                );
                $this->form->invoice_items[$invoiceItemIndex]->setWageRates($updatedWageRates->toArray());
            }
            $this->loadWageRatesList();
            $this->calculateTotal();
        }
    }

    #[On('invoice.change.transportation_id')]
    public function changeTransportationId(
        ?int $transportationId = null,
        ?float $transportationRate = null,
        ?string $value = null,
        ?int $index = null
    ): void {
        if ($index !== null) {
            /** @var InvoiceItemDto $invoiceItem */
            $invoiceItem = $this->form->invoice_items->get($index, new InvoiceItemDto());
            $invoiceItem->setTransportationId($transportationId);
            $invoiceItem->setTransportationRate($transportationRate);
            $this->form->invoice_items->put($index, $invoiceItem);
        }
        $this->calculateTotal();
    }

    public function addAttachment(Files $file): void
    {
        if ($this->attachments === null) {
            $this->attachments = collect();
        }

        $this->attachments->prepend($file);
        $this->dispatch('file.attachments.uploaded', $file->getUuid());
    }

    public function calculateTotal(): float
    {
        $invoiceItemsTotalPrice = $this->form->invoice_items->sum(fn(InvoiceItemDto $item) => $item->getTotalPrice());

        $materialsTotalPrice = 0;

        if ($this->form->materials->isNotEmpty()) {
            $materialsTotalPrice = $this->form->materials->sum(
                fn(MaterialItemDto $material) => $material->getTotalPrice()
            );
        }

        return $invoiceItemsTotalPrice + $materialsTotalPrice;
    }

    public function calculateTotalMaterials(): float
    {
        $materialsTotalPrice = 0;

        if ($this->form->materials->isNotEmpty()) {
            $materialsTotalPrice = $this->form->materials->sum(
                fn(MaterialItemDto $material) => $material->getTotalPrice()
            );
        }

        return $materialsTotalPrice;
    }

    public function calculatelMaterialItem(?int $index = null): float
    {
        if ($index === null) {
            return 0;
        }

        return $this->form->materials->get($index)->getTotalPrice();
    }

    public function lockInvoice(): void
    {
        $this->form->setLocked(!$this->form->getLocked());

        $message = $this->form->getLocked()
            ? __('Invoice has been locked.')
            : __('Invoice has been unlocked.');

        $this->dispatch('success', $message);
    }

    public function openInvoiceItemDrawer(): void
    {
        $this->editItemMode = false;

        $newItem = new InvoiceItemDto();

        $this->form->invoice_items->push($newItem);
        $this->currentItemIndex = $this->form->invoice_items->count() - 1;

        $this->dispatch('invoice-item-drawer-open');
    }

    public function editInvoiceItem(int $index): void
    {
        $this->editItemMode = true;
        $this->currentItemIndex = $index;

        $this->dispatch('invoice-item-drawer-open');
    }

    public function saveInvoiceItem(): void
    {
        if ($this->currentItemIndex !== null) {
            $currentItem = $this->form->invoice_items[$this->currentItemIndex];

            if ($this->invoice instanceof Invoices) {
                $invoiceItem = $this->invoicesService->saveInvoiceItem($this->invoice, $currentItem);
                $currentItem->setId($invoiceItem->getId());
                $this->form->invoice_items[$this->currentItemIndex] = $currentItem;
            }
        }

        $this->calculateTotal();

        $this->dispatch('invoice-item-drawer-close');

        $this->editItemMode = false;
        $this->currentItemIndex = null;
    }

    public function closeInvoiceItemDrawer(): void
    {
        if (!$this->editItemMode && $this->currentItemIndex !== null) {
            $this->form->invoice_items->forget($this->currentItemIndex);
        }

        $this->editItemMode = false;
        $this->currentItemIndex = null;

        $this->dispatch('invoice-item-drawer-close');
    }

    public function removeInvoiceItem(int $index): void
    {
        $this->form->invoice_items = $this->form->invoice_items
            ->filter(fn($item, $key) => $key !== $index)
            ->values();

        if ($this->form->invoice_items->isEmpty()) {
            $this->form->invoice_items->push(new InvoiceItemDto());
        }

        $this->currentItemIndex = null;
    }

    public function addWageRate(int $invoiceItemIndex): void
    {
        $wageRates = $this->form->invoice_items[$invoiceItemIndex]->getWageRates();
        $wageRates->push(new WageRateDto(id: null, amount: null, hours: null));
        $this->form->invoice_items[$invoiceItemIndex]->setWageRates($wageRates->toArray());
        $this->calculateTotal();
    }

    public function removeWageRate(int $invoiceItemIndex, int $wageRateIndex): void
    {
        $wageRates = $this->form->invoice_items[$invoiceItemIndex]->getWageRates();
        $wageRates->forget($wageRateIndex);
        $this->form->invoice_items[$invoiceItemIndex]->setWageRates($wageRates->toArray());
        $this->calculateTotal();
    }

    public function autoFillMaterials(): void
    {
        $materialsFromOrders = collect();

        foreach ($this->form->getOrdersId() ?? [] as $orderData) {
            if (!$order = $this->ordersRepository->find($orderData['id'] ?? null)) {
                continue;
            }

            foreach ($order->materials as $material) {
                $materialsFromOrders->put($material->getId(), new MaterialItemDto(
                    id: $material->getId(),
                    name: $material->getName(),
                    quantity: (int) ($material->pivot->qty ?? null),
                    package_size: $material->getPackageSize(),
                    package_price: $material->getPackagePrice(),
                ));
            }
        }

        // Merge with existing manually selected materials instead of replacing
        $existingMaterials = $this->form->materials ?? collect();
        
        // Keep manually added materials and add/update with materials from orders
        foreach ($materialsFromOrders as $materialId => $materialDto) {
            if (!$existingMaterials->has($materialId)) {
                $existingMaterials->put($materialId, $materialDto);
            }
        }
        
        $this->form->materials = $existingMaterials;
        $this->form->setMaterialsId($existingMaterials->map(fn($material) => [
            'id' => $material->getId(),
            'text' => $material->getName(),
        ])->values()->toArray());

        // Dispatch event to update Select2
        $this->dispatch('update-materials-select', $this->form->getMaterialsId());
        $this->calculateTotalMaterials();
    }

    public function autoFillTransportation(): void
    {
        foreach ($this->form->invoice_items as $invoiceItem) {
            if ($invoiceItem->getVisitDateId()) {
                $visit = $this->visitsScheduleRepository->findById($invoiceItem->getVisitDateId());
                if ($visit instanceof VisitsSchedule) {
                    $invoiceItem->setTransportationId($visit->clientBranch?->transportation?->getId());
                    $invoiceItem->setTransportationRate($visit->clientBranch?->transportation?->getAmount());
                }
            }
        }
    }

    public function exportPdf()
    {
        try {
            // Ensure temp directory exists
            $tempDir = storage_path('app/temp');
            if (!is_dir($tempDir)) {
                mkdir($tempDir, 0755, true);
            }

            // Use the current form data that's already loaded in the UI
            // This ensures we export exactly what the user sees
            
            // Generate PDF with proper configuration
            $pdf = Pdf::loadView('pages.invoices.livewire._partials.invoice-pdf', [
                'invoice' => $this->invoice,
                'form' => $this->form,
                'component' => $this,
            ])
            ->setPaper('a4', 'portrait')
            ->setOption('margin-top', 10)
            ->setOption('margin-bottom', 10)
            ->setOption('margin-left', 10)
            ->setOption('margin-right', 10);

            $filename = 'invoice-' . $this->invoice->getId() . '.pdf';
            $filePath = "temp/{$filename}";
            
            // Save PDF to temporary storage
            Storage::disk('local')->put($filePath, $pdf->output());
            
            // Redirect to download route
            return $this->redirect(route('invoice.download.pdf', ['invoice' => $this->invoice->getId()]));
        } catch (\Throwable $e) {
            $this->dispatch('error', __('Error generating PDF: ') . $e->getMessage());
            return null;
        }
    }



    public function hydrate(): void
    {
        $this->resetErrorBag();
        $this->resetValidation();
    }
}
