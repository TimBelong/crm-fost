<?php

declare(strict_types=1);

namespace App\Livewire\Forms;

use App\Models\TicketPriorities;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Livewire\Attributes\Validate;
use Livewire\Form;
use Throwable;

class TicketPrioritiesForm extends Form
{
    public ?TicketPriorities $ticketPriority = null;
    #[Validate('required|string')]
    public ?string $name = null;
    #[Validate('required|integer')]
    public ?int $level = null;

    public function mountPriority(TicketPriorities $ticketPriority): void
    {
        $this->setTicketPriority($ticketPriority);
        $this->setName($ticketPriority->getName());
        $this->setLevel($ticketPriority->getLevel());
    }

    /**
     * @return \App\Models\TicketPriorities|null
     */
    public function getTicketPriority(): ?TicketPriorities
    {
        return $this->ticketPriority;
    }

    /**
     * @param \App\Models\TicketPriorities|null $ticketPriority
     *
     * @return TicketPrioritiesForm
     */
    public function setTicketPriority(?TicketPriorities $ticketPriority): TicketPrioritiesForm
    {
        $this->ticketPriority = $ticketPriority;

        return $this;
    }

    public function getName(): ?string
    {
        return $this->name;
    }

    public function setName(?string $name): TicketPrioritiesForm
    {
        $this->name = $name;

        return $this;
    }

    /**
     * @return int|null
     */
    public function getLevel(): ?int
    {
        return $this->level;
    }

    /**
     * @param int|null $level
     *
     * @return TicketPrioritiesForm
     */
    public function setLevel(?int $level): TicketPrioritiesForm
    {
        $this->level = $level;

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
            TicketPriorities::create(
                [
                    'name' => $this->name,
                    'level' => $this->level,
                ]
            );
        });

        $this->reset();

        return true;
    }

    /**
     * @return void
     * @throws ValidationException
     */
    public function update(): void
    {
        $this->validate();
        $this->ticketPriority->update($this->all());
        $this->reset();
    }
}
