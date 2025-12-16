<?php

namespace App\Livewire\Forms;

use App\Models\CarControls;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Livewire\Attributes\Validate;
use Livewire\Form;
use Throwable;

class CarControlsForm extends Form
{
    public ?CarControls $control = null;
    #[Validate('int')]
    public ?int $car_id = null ;
    #[Validate('required|date')]
    public ?string $date = null;


    public function setCarControl(CarControls $control)
    {
        $this->control = $control;
        $this->setCarId($control->getCarId());
        $this->setDate($control->getDate());
    }

    public function getCarId()
    {
        return $this->car_id;
    }

    public function setCarId($car_id): CarControlsForm
    {
        $this->car_id = $car_id;

        return $this;
    }

    public function getDate(): ?string
    {
        return $this->date;
    }

    public function setDate(?string $date): CarControlsForm
    {
        $this->date = $date;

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
            CarControls::create(
                [
                    'car_id' => $this->car_id,
                    'user_id' => Auth::user()->getId(),
                    'date' => $this->date,
                ]
            );
        });

        $this->reset();

        return true;
    }

    public function update(): void
    {
        $this->validate();
        $this->control->update($this->all());
        $this->reset();
    }
}
