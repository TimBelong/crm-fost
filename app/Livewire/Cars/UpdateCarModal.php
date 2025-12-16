<?php
namespace App\Livewire\Cars;

use App\Livewire\Forms\CarsForm;
use App\Models\Cars;
use Illuminate\Validation\ValidationException;
use Livewire\Attributes\On;
use Livewire\Component;
use Throwable;

class UpdateCarModal extends Component
{
    public CarsForm $form;


    public function render()
    {
        return view('pages/cars.livewire.form', [
            'action' => 'update',
        ]);
    }

    #[On('modal.update.car')]
    public function mountCar(int $carId)
    {
        $this->form->setCar(Cars::findOrFail($carId));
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