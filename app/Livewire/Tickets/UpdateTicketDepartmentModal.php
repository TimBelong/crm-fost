<?php
namespace App\Livewire\Tickets;

use App\Livewire\Forms\TicketDepartmentsForm;
use App\Models\Departments;
use Illuminate\Validation\ValidationException;
use Livewire\Attributes\On;
use Livewire\Component;
use Throwable;

class UpdateTicketDepartmentModal extends Component
{
    public TicketDepartmentsForm $form;


    public function render()
    {
        return view('pages/departments.livewire.form', [
            'action' => 'update',
        ]);
    }

    #[On('modal.update.ticket-departments')]
    public function mountStatus(int $departmentId)
    {
        $this->form->setDepartment(Departments::findOrFail($departmentId));
    }

    public function save()
    {
        try {
            $this->form->update();
            $this->dispatch('success', __('Car updated'));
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