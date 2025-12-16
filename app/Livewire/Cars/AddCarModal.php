<?php

namespace App\Livewire\Cars;

use App\Livewire\Forms\CarsForm;
use Illuminate\Validation\ValidationException;
use Livewire\Component;
use Throwable;

class AddCarModal extends Component
{
    public CarsForm $form;

    public function render()
    {
        return view('pages/cars.livewire.form', [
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
