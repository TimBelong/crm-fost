<?php

declare(strict_types=1);

namespace App\Livewire\Tickets\Recurring;

use App\Livewire\Tickets\Recurring\Components\RecurringTicketComponent;
use App\Models\Departments;
use App\Models\Employees;
use Illuminate\Contracts\Foundation\Application;
use Illuminate\Contracts\View\Factory;
use Illuminate\Contracts\View\View;
use Illuminate\Validation\ValidationException;
use Throwable;

class Edit extends RecurringTicketComponent
{
    public function mount(): void
    {
        $this->form->setTicket($this->ticket);
        $this->form->setTitle($this->ticket->getTitle());
        $this->form->setContent($this->ticket->getContent());
        $this->form->setDueDate($this->ticket->getDueDate()->format('Y-m-d H:i'));
        $this->form->setRecurringDate($this->ticket->getRecurringDate() ? $this->ticket->getRecurringDate()->format('Y-m-d H:i') : null);
        $this->form->setRemindDate($this->ticket->getRemindDate()->format('Y-m-d H:i'));
        $this->form->setPriority($this->ticket->getPriority());
        $this->form->setSupervisorId($this->ticket->getSupervisorId());
        $this->form->setCompanyId($this->ticket->getCompanyId());
        $this->form->setRecurrence($this->ticket->getRecurrence());
        $this->form->setSupervisor($this->employeesRepository->find($this->ticket->getSupervisorId()));
        $this->form->setCompany($this->companiesRepository->find($this->ticket->getCompanyId()));
        $this->form->setStatus($this->ticket->status);
        if($this->form->getRecurringDate() === null) {
            $this->form->setInfinite(true);
        }

        $this->form->setDepartmentsId(
            $this->ticket->departments->map(function (Departments $department) {
                return [
                    'id' => $department->getId(),
                    'text' => $department->getName(),
                ];
            })->toArray()
        );

        $this->form->setAssigneesId(
            $this->ticket->assignedTo->map(function (Employees $employee) {
                return [
                    'id' => $employee->getId(),
                    'text' => $employee->getFirstName() . ' ' . $employee->getLastName(),
                ];
            })->toArray()
        );

        if ($this->ticket->attachments()->count() > 0) {
            $this->attachments = $this->ticket->attachments()->orderBy('created_at', 'desc')->get();
            $this->fileCounter = $this->attachments->count();
        }

        $this->logs = $this->ticket->auditLogs()->orderBy('created_at', 'desc')->get();
    }

    public function render(): View|\Illuminate\Foundation\Application|Factory|Application
    {
        return view('pages/tickets.recurring.livewire.form', [
            'action' => 'edit',
        ]);
    }

    /**
     * @throws ValidationException
     */
    public function save()
    {
        try {
            if ($this->comments !== null) {
                $this->form->setComments($this->comments);
            }

            if($this->attachments !== null) {
                $this->form->setAttachments($this->attachments);
            }

            $ticket = $this->form->getTicket();
            $this->form->update();
            $this->dispatch('success', __('Ticket updated'));

            return redirect()->route('tickets.recurring.edit', $ticket);
        } catch (ValidationException $e) {
            throw $e;
        } catch (Throwable $e) {
            $this->dispatch('error', __($e->getMessage()));
        }

        return null;
    }
}
