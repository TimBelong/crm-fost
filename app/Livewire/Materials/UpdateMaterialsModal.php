<?php
namespace App\Livewire\Materials;

use App\Livewire\Forms\MaterialsForm;
use App\Models\Materials;
use Illuminate\Validation\ValidationException;
use Livewire\Attributes\On;
use Livewire\Component;
use Throwable;

class UpdateMaterialsModal extends Component
{
    public MaterialsForm $form;


    public function render()
    {
        return view('pages/materials.livewire.form', [
            'action' => 'update',
        ]);
    }

    #[On('modal.update.materials')]
    public function mountStatus(int $materialId)
    {
        $this->form->setMaterial(Materials::findOrFail($materialId));
    }

    public function save()
    {
        try {
            $this->form->update();
            $this->dispatch('success', __('Material updated'));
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