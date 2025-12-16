<?php

namespace App\Livewire\Tickets;

use App\Livewire\Forms\TicketDepartmentsForm;
use Illuminate\Validation\ValidationException;
use Livewire\Component;
use Throwable;

class AddTicketDepartmentModal extends Component
{
    public TicketDepartmentsForm $form;

    public function render()
    {
        return view('pages/departments/livewire/form', [
            'action' => 'add',
        ]);
    }


    public function save(): void
    {
        try {
            $this->form->store();
            $this->dispatch('success', __('Visit created'));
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
