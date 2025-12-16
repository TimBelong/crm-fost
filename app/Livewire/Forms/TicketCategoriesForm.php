<?php

namespace App\Livewire\Forms;

use App\Models\TicketCategories;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Livewire\Attributes\Validate;
use Livewire\Form;
use Throwable;

class TicketCategoriesForm extends Form
{
    public ?TicketCategories $ticketCategories = null;
    #[Validate('required|string')]
    public ?string $name = null;

    public function setCategory(TicketCategories $ticketCategories)
    {
        $this->ticketCategories = $ticketCategories;

        $this->name = $ticketCategories->name;
    }

    public function getName(): ?string
    {
        return $this->name;
    }

    public function setName(?string $name): TicketCategoriesForm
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
            TicketCategories::create(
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
        $this->ticketCategories->update($this->all());
        $this->reset();
    }
}
