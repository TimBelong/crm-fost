<?php

namespace App\Livewire\Transportation;

use App\Livewire\Forms\TransportationForm;
use Illuminate\Validation\ValidationException;
use Livewire\Component;
use Throwable;

class AddTransportationModal extends Component
{
    public TransportationForm $form;

    public function render()
    {
        return view('pages/transportation/livewire/form', [
            'action' => 'add',
        ]);
    }


    public function save(): void
    {
        try {
            $this->form->store();
            $this->dispatch('success', __('Transportation created'));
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