<?php

namespace App\Livewire\Suppliers;

use App\Livewire\Suppliers\Components\SupplierComponent;
use App\Models\Files;
use Illuminate\Validation\ValidationException;
use Livewire\Attributes\On;
use Throwable;

class AddSupplier extends SupplierComponent
{
    public function mount(int $companyId): void
    {
        $this->company = $this->companiesRepository->find($companyId);
        $this->form->setCompanyId($companyId);
    }

    public function render()
    {
        return view('pages/suppliers.livewire.form', [
            'action' => 'add',
        ]);
    }

    #[On('supplier.contract-file.uploaded')]
    public function addContractFile(string $fileUuid): void
    {
        /** @var Files $file */
        $this->contractFile = Files::query()->where('uuid', '=', $fileUuid)->first();
        $this->form->setContractFile($this->contractFile);
        $this->dispatch('files.contract.uploaded', $fileUuid);
    }

    #[On('supplier.file.price-list.uploaded')]
    public function addPriceListFIle(string $fileUuid): void
    {
        /** @var Files $file */
        $this->priceListFile = Files::query()->where('uuid', '=', $fileUuid)->first();
        $this->form->setPriceListFile($this->priceListFile);
        $this->dispatch('files.price-list.uploaded', $fileUuid);
    }

    #[On('supplier.file.attachments.uploaded')]
    public function addUploadedAttachment(string $fileUuid): void
    {
        /** @var Files $file */
        $file = Files::query()->where('uuid', '=', $fileUuid)->first();
        $this->addAttachment($file);
    }

    /**
     * @throws ValidationException
     */
    public function save()
    {
        try {
            if ($this->contractFile instanceof Files) {
                $this->form->setContractFile($this->contractFile);
            }

            if ($this->priceListFile instanceof Files) {
                $this->form->setPriceListFile($this->priceListFile);
            }

            if ($this->attachments !== null) {
                $this->form->setAttachments($this->attachments);
            }

            $this->form->store();
            $this->dispatch('success', __('Supplier created'));

            return redirect()->route('suppliers.index');
        } catch (ValidationException $e) {
            throw $e;
        } catch (Throwable $e) {
            $this->dispatch('error', __($e->getMessage()));
        }
    }
}