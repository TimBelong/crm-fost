<?php

namespace App\Livewire\Forms;

use App\Models\Transportation;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Livewire\Attributes\Validate;
use Livewire\Form;
use Throwable;

class TransportationForm extends Form
{
    public ?Transportation $transportation = null;
    #[Validate('required|string')]
    public ?string $name = null;
    #[Validate('required|numeric')]
    public ?float $amount = null;

    public function setTrasportation(Transportation $transportation)
    {
        $this->transportation = $transportation;

        $this->name = $transportation->getName();
        $this->amount = $transportation->getAmount();
    }

    public function getName(): ?string
    {
        return $this->name;
    }

    public function setName(?string $name): TransportationForm
    {
        $this->name = $name;

        return $this;
    }

    public function getAmount(): ?float
    {
        return $this->amount;
    }

    public function setAmount(?float $amount): TransportationForm
    {
        $this->amount = $amount;

        return $this;
    }

    /**
     * @return true
     * @throws ValidationException|Throwable
     */
    public function store(): true
    {
        $this->validate();

        DB::transaction(function () {
            Transportation::create(
                [
                    'name' => $this->getName(),
                    'amount' => $this->getAmount(),
                ]
            );
        });

        $this->reset();

        return true;
    }

    public function update(): void
    {
        $this->validate();
        $this->transportation->update($this->all());
        $this->reset();
    }
}
