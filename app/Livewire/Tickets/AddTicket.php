<?php

declare(strict_types=1);

namespace App\Livewire\Tickets;

use App\Livewire\Tickets\Components\TicketComponent;
use App\Models\Employees;
use Illuminate\Contracts\Foundation\Application;
use Illuminate\Contracts\View\Factory;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Validation\ValidationException;
use Throwable;

class AddTicket extends TicketComponent
{
    public function render(): View|\Illuminate\Foundation\Application|Factory|Application
    {
        return view('pages/tickets.livewire.form', [
            'action' => 'add',
        ]);
    }

    public function mount(): void
    {
        $employee = $this->employeesRepository->findByAuthUser();

        if ($employee instanceof Employees) {
            $this->form->setSupervisorId($employee->getId());
            $this->form->setSupervisor($employee);
        }
    }

    /**
     * @throws ValidationException
     */
    public function save(): ?RedirectResponse
    {
        try {
            if ($this->attachments !== null) {
                $this->form->setAttachments($this->attachments);
            }

            if ($this->comments !== null) {
                $this->form->setComments($this->comments);
            }

            $this->form->store();
            $this->dispatch('success', __('Ticket created'));

            return $this->redirect(route('tickets.index'));
        } catch (ValidationException $e) {
            throw $e;
        } catch (Throwable $e) {
            $this->dispatch('error', __($e->getMessage()));
        }

        return null;
    }
}
