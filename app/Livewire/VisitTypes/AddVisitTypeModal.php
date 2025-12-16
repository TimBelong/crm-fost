<?php

namespace App\Livewire\VisitTypes;

use App\Livewire\Forms\VisitTypeForm;
use Illuminate\Validation\ValidationException;
use Livewire\Component;
use Throwable;

class AddVisitTypeModal extends Component
{
    public VisitTypeForm $form;

    public function render()
    {
        return view('pages.visit-types.livewire.form', [
            'action' => 'add',
        ]);
    }

    public function save(): void
    {
        try {
            $this->form->store();
            $this->dispatch('success', __('Visit type created'));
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

