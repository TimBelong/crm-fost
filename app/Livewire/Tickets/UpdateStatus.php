<?php

namespace App\Livewire\Tickets;

use App\Models\Tickets;
use App\Services\TicketsService;
use Livewire\Attributes\On;
use Livewire\Component;
use Throwable;

class UpdateStatus extends Component
{
    public ?Tickets $ticket = null;
    public ?string $status = null;

    public function render()
    {
        return view('pages/tickets.livewire.update-status', [
            'action' => 'update',
        ]);
    }

    public function mount(): void
    {
        $this->setStatus($this->ticket->getStatus());
    }

    #[On('statusUpdated')] // Listen for the change event declaratively
    public function updateStatus()
    {
        try {
            /** @var TicketsService $ticketService */
            $ticketService = app(TicketsService::class);
            $ticketService->updateStatus($this->ticket->getId(), $this->getStatus());

            $this->dispatch('success', __('Status updated'));
        } catch (Throwable $e) {
            $this->dispatch('error', __($e->getMessage()));
        }
    }

    /**
     * @return \App\Models\Tickets|null
     */
    public function getTicket(): ?Tickets
    {
        return $this->ticket;
    }

    /**
     * @param \App\Models\Tickets|null $ticket
     *
     * @return UpdateStatus
     */
    public function setTicket(?Tickets $ticket): UpdateStatus
    {
        $this->ticket = $ticket;

        return $this;
    }

    /**
     * @return string|null
     */
    public function getStatus(): ?string
    {
        return $this->status;
    }

    /**
     * @param string|null $status
     *
     * @return UpdateStatus
     */
    public function setStatus(?string $status): UpdateStatus
    {
        $this->status = $status;

        return $this;
    }
}