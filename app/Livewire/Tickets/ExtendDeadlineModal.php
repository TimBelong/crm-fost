<?php

namespace App\Livewire\Tickets;

use App\Enums\ContactTypes;
use App\Enums\NotificationTypes;
use App\Livewire\Tickets\Components\TicketComponent;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;
use Livewire\Attributes\On;
use Throwable;

class ExtendDeadlineModal extends TicketComponent
{
    public function render()
    {
        return view('pages/tickets/livewire/extend-due-date');
    }

    #[On('modal.extend.ticket')]
    public function mountTicket(int $ticketId): void
    {
        $this->ticket = $this->ticketsRepository->find($ticketId);
    }

    public function save(): void
    {
        try {
            $this->form->sendDeadlineExtensionRequest($this->ticket);
            $this->dispatch('success', __('Request for ticket deadline extension has been submitted.'));
        } catch (ValidationException $e) {
            throw $e;
        } catch (Throwable $e) {
            $this->dispatch('error', __($e->getMessage()));
        }
    }

    public function hydrate(): void
    {
        $this->resetErrorBag();
        $this->resetValidation();
    }
}
