<?php

namespace App\Livewire\Materials;

use App\Livewire\Forms\MaterialsForm;
use Illuminate\Validation\ValidationException;
use Livewire\Component;
use Throwable;

class AddMaterialsModal extends Component
{
    public MaterialsForm $form;

    public function render()
    {
        return view('pages/materials/livewire/form', [
            'action' => 'add',
        ]);
    }


    public function save(): void
    {
        try {
            $this->form->store();
            $this->dispatch('success', __('Material created'));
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