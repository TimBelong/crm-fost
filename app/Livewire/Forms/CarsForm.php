<?php

namespace App\Livewire\Forms;

use App\Models\Cars;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Livewire\Attributes\Validate;
use Livewire\Form;
use Throwable;

class CarsForm extends Form
{
    public ?Cars $car = null;
    #[Validate('required|string')]
    public ?string $brand = null;
    #[Validate('required|string')]
    public ?string $number = null;
    #[Validate('string|nullable')]
    public ?string $status = null;

    public function setCar(Cars $car)
    {
        $this->car = $car;

        $this->brand = $car->brand;
        $this->number = $car->number;
    }

    public function getCarBrand(): ?string
    {
        return $this->brand;
    }

    public function setCarBrand(?string $brand): CarsForm
    {
        $this->brand = $brand;

        return $this;
    }

    public function getNumber(): ?string
    {
        return $this->number;
    }

    public function setNumber(?string $number): CarsForm
    {
        $this->number = $number;

        return $this;
    }

    public function getStatus(): ?string
    {
        return $this->status;
    }

    public function setStatus(?string $status): CarsForm
    {
        $this->status = $status;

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
            Cars::create(
                [
                    'brand' => $this->brand,
                    'number' => $this->number,
                ]
            );
        });

        $this->reset();

        return true;
    }

    public function update(): void
    {
        $this->validate();
        $this->car->update($this->all());
        $this->reset();
    }
}
