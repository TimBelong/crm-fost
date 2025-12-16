<?php

declare(strict_types=1);

namespace App\Livewire\Suppliers;

use App\Livewire\Suppliers\Components\SupplierComponent;
use App\Models\Files;
use App\Models\SupplierActivities;
use App\Models\Suppliers;
use Illuminate\Validation\ValidationException;
use Livewire\Attributes\On;
use Throwable;

class UpdateSupplier extends SupplierComponent
{
    public function mount(int $companyId): void
    {
        $this->form->setCompanyId($companyId);
        $this->form->setSupplier($this->supplier);

        if ($this->supplier->contractFile instanceof Files === false) {
            $this->contractFile = new Files();
        } else {
            $this->contractFile = $this->supplier->contractFile;
        }

        if ($this->supplier->priceListFile instanceof Files === false) {
            $this->priceListFile = new Files();
        } else {
            $this->priceListFile = $this->supplier->priceListFile;
        }

        if ($this->supplier->attachments()->count() > 0) {
            $this->attachments = $this->supplier->attachments()->orderBy('created_at', 'desc')->get();
        }

        $this->form->setActivitiesId(
            $this->supplier->activities->map(function (SupplierActivities $acitivity) {
                return [
                    'id' => $acitivity->getId(),
                    'text' => $acitivity->getName(),
                ];
            })->toArray()
        );
    }

    #[On('supplier.contract-file.uploaded')]
    public function addContractFile(string $fileUuid): void
    {
        /** @var Files $file */
        $this->contractFile = Files::query()->where('uuid', '=', $fileUuid)->first();
        $this->form->setContractFile($this->contractFile);
        $this->dispatch('supplier-update-contract-file', $this->contractFile);
    }

    #[On('supplier.file.price-list.uploaded')]
    public function addPriceListFile(string $fileUuid): void
    {
        /** @var Files $file */
        $this->priceListFile = Files::query()->where('uuid', '=', $fileUuid)->first();
        $this->form->setPriceListFile($this->priceListFile);
        $this->dispatch('supplier-update-price-list-file', $this->priceListFile);
    }

    #[On('supplier.file.attachments.uploaded')]
    public function addUploadedAttachment(string $fileUuid): void
    {
        /** @var Files $file */
        $file = Files::query()->where('uuid', '=', $fileUuid)->first();
        $file->setRelationId($this->supplier->getId());
        $file->setRelationType(Suppliers::class);
        $file->save();
        $this->addAttachment($file);
    }

    public function render()
    {
        return view('pages/suppliers.livewire.form', [
            'action' => 'update',
        ]);
    }

    public function save()
    {
        try {
            $this->form->setContractFile($this->contractFile);
            $this->form->setPriceListFile($this->priceListFile);
            $this->form->update();
            $this->dispatch('success', __('Supplier updated'));
            return redirect()->route('suppliers.update', ['supplier' => $this->supplier->getId()]);
        } catch (ValidationException $e) {
            throw $e;
        } catch (Throwable $e) {
            $this->dispatch('error', __($e->getMessage()));
        }
    }
}