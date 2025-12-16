<?php

declare(strict_types=1);

namespace App\Livewire\Invoices;

use App\DataObjects\MaterialItemDto;
use App\Livewire\Invoices\Components\InvoiceComponent;
use App\Models\Materials;
use App\Models\Orders;
use Illuminate\Contracts\Foundation\Application;
use Illuminate\Contracts\View\Factory;
use Illuminate\Contracts\View\View;
use Illuminate\Validation\ValidationException;
use Throwable;

class UpdateInvoice extends InvoiceComponent
{
    public function mount(): void
    {
        $this->form->setInvoice($this->invoice);

        $this->form->setClientBranchId($this->invoice->getClientBranchId());
        $this->form->setClientBranch($this->clientBranchesRepository->find($this->form->getClientBranchId()));
        $this->form->setAccountingMonth($this->invoice->getAccountingPeriodMonth());
        $this->form->setAccountingYear($this->invoice->getAccountingPeriodYear());
        $this->form->setTaxMode($this->invoice->getTaxMode());
        $this->form->setSchedulingType($this->invoice->getSchedulingType());
        $this->form->setOrdering($this->invoice->getOrdering());
        $this->form->setLocked($this->invoice->getLocked());
        if ($this->invoice->attachments()->count() > 0) {
            $this->attachments = $this->invoice->attachments()->orderBy('created_at', 'desc')->get();
        }
        $this->form->setOrdersId(
            $this->invoice->orders->map(function (Orders $order) {
                return [
                    'id' => $order->getId(),
                    'text' => $order->getOrderNumber(),
                ];
            })->toArray()
        );

        $this->form->setMaterialsId(
            $this->invoice->materials->map(function (Materials $material) {
                return [
                    'id' => $material->getId(),
                    'text' => $material->getName(),
                ];
            })->toArray()
        );

        $this->form->setMaterials(
            collect($this->invoice->materials->map(function (Materials $material) {
                return new MaterialItemDto(
                    id:                    $material->getId(),
                    name:                  $material->getName(),
                    quantity:              $material->pivot->quantity,
                    package_size:          $material->getPackageSize(),
                    package_price:         $material->getPackagePrice(),
                );
            }))
        );

        $this->form->setInvoiceItems($this->invoicesService->mapInvoiceItems($this->invoice->items));
        $this->autoFillTransportation();
        $this->autoFillMaterials();

        $this->form->invoice_items = $this->invoiceItemsRepository->applyShiftDiscounts($this->form->invoice_items);
    }

    public function render(): View|\Illuminate\Foundation\Application|Factory|Application
    {
        return view('pages/invoices.livewire.form', [
            'action' => 'update',
        ]);
    }

    /**
     * @throws ValidationException
     */
    public function save()
    {
        try {
            $this->form->setClientBranch($this->invoice->branch);

            $this->form->update();
            $this->dispatch('success', __('Invoice updated'));

            return redirect()->route('invoices.update', ['invoice' => $this->invoice->getId()]);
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
