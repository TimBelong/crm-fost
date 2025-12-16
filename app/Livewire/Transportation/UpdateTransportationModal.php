<?php
namespace App\Livewire\Transportation;

use App\Livewire\Forms\TransportationForm;
use App\Models\Transportation;
use Illuminate\Validation\ValidationException;
use Livewire\Attributes\On;
use Livewire\Component;
use Throwable;

class UpdateTransportationModal extends Component
{
    public TransportationForm $form;


    public function render()
    {
        return view('pages/transportation.livewire.form', [
            'action' => 'update',
        ]);
    }

    #[On('modal.update.transportation')]
    public function mountStatus(int $transportationId): void
    {
        $this->form->setTrasportation(Transportation::findOrFail($transportationId));
    }

    public function save()
    {
        try {
            $this->form->update();
            $this->dispatch('success', __('Transportation updated'));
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