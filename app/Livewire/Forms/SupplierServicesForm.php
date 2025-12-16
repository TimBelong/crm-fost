<?php

namespace App\Livewire\Forms;

use App\Models\Services;
use App\Models\Suppliers;
use App\Models\SupplierServices;
use DB;
use Illuminate\Validation\ValidationException;
use Livewire\Attributes\Validate;
use Livewire\Form;
use Throwable;

class SupplierServicesForm extends Form
{
    public ?Suppliers $supplier = null;
    public ?Services $service = null;
    public ?string $service_name = null;
    #[Validate('required|integer|unique:supplier_services,supplier_id,service_id')]
    public ?int $supplier_id = null;
    #[Validate('required|integer|unique:supplier_services,supplier_id,service_id')]
    public ?int $service_id = null;

    public function setSupplier(Suppliers $supplier)
    {
        $this->supplier = $supplier;
    }

    public function setService(Services $service)
    {
        $this->service = $service;
    }

    public function getServiceName(): ?string
    {
        return $this->service_name;
    }

    public function setServiceName(?string $service_name): void
    {
        $this->service_name = $service_name;
    }

    public function getService(): ?Services
    {
        return $this->service;
    }

    public function getSupplierId(): ?int
    {
        return $this->supplier_id;
    }

    public function setSupplierId(?int $supplier_id): void
    {
        $this->supplier_id = $supplier_id;
    }

    public function getServiceId(): ?int
    {
        return $this->service_id;
    }

    public function setServiceId(?int $service_id): void
    {
        $this->service_id = $service_id;
    }

    /**
     * @return true
     * @throws ValidationException|Throwable
     */
    public function store(): true
    {
        $validatedData = $this->validate();

        DB::transaction(function () use ($validatedData) {
            SupplierServices::create($validatedData);
        });

        $this->reset();

        return true;
    }

    public function update(): void
    {
        $this->validate();
        $this->supplier->update($this->all());
        $this->reset();
    }
}
