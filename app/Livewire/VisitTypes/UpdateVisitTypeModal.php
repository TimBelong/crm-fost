<?php

namespace App\Livewire\VisitTypes;

use App\Livewire\Forms\VisitTypeForm;
use App\Models\VisitTypes;
use App\Repositories\VisitTypesRepository;
use Illuminate\Validation\ValidationException;
use Livewire\Attributes\On;
use Livewire\Component;
use Throwable;

class UpdateVisitTypeModal extends Component
{
    public VisitTypeForm $form;

    protected VisitTypesRepository $visitTypesRepository;

    public function __construct()
    {
        $this->visitTypesRepository = app(VisitTypesRepository::class);
    }

    public function render()
    {
        return view('pages.visit-types.livewire.form', [
            'action' => 'update',
        ]);
    }

    #[On('modal.update.visit-types')]
    public function mountVisitType(int $visitTypeId)
    {
        $this->form->setVisitType($this->visitTypesRepository->find($visitTypeId));
    }

    public function save()
    {
        try {
            $this->form->update();
            $this->dispatch('success', __('Visit type updated'));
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

