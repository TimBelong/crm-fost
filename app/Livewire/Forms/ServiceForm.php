<?php

namespace App\Livewire\Forms;

use App\Models\Services;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Livewire\Attributes\Validate;
use Livewire\Form;
use Throwable;

class ServiceForm extends Form
{
    public ?Services $service = null;
    public int|null $company_id = null;
    #[Validate('required|string')]
    public ?string $name = null;

    public function setService(Services $service)
    {
        $this->service = $service;
        $this->name = $service->name;
    }

    public function getCompanyId(): ?int
    {
        return $this->company_id;
    }

    public function setCompanyId(?int $company_id): void
    {
        $this->company_id = $company_id;
    }

    /**
     * @return true
     * @throws ValidationException|Throwable
     */
    public function store(): true
    {
        $this->validate();

        DB::transaction(function () {
            Services::create($this->all());
        });

        $this->reset();

        return true;
    }

    public function update(): void
    {
        $this->validate();
        $this->service->update($this->all());
        $this->reset();
    }
}
