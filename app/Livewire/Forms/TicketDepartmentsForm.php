<?php

namespace App\Livewire\Forms;

use App\Models\Departments;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Livewire\Attributes\Validate;
use Livewire\Form;
use Throwable;

class TicketDepartmentsForm extends Form
{
    public ?Departments $ticketDepartments = null;
    #[Validate('required|string')]
    public ?string $name = null;

    public function setDepartment(Departments $ticketDepartments)
    {
        $this->ticketDepartments = $ticketDepartments;

        $this->name = $ticketDepartments->name;
    }

    public function getName(): ?string
    {
        return $this->name;
    }

    public function setName(?string $name): TicketDepartmentsForm
    {
        $this->name = $name;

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
            Departments::create(
                [
                    'name' => $this->name,
                ]
            );
        });

        $this->reset();

        return true;
    }

    public function update(): void
    {
        $this->validate();
        $this->ticketDepartments->update($this->all());
        $this->reset();
    }
}
