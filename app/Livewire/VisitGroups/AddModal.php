<?php

declare(strict_types=1);

namespace App\Livewire\VisitGroups;

use App\Livewire\VisitGroups\Components\VisitGroupComponent;
use App\Models\VisitsSchedule;
use Illuminate\Contracts\Foundation\Application;
use Illuminate\Contracts\View\Factory;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\Log;
use Illuminate\Validation\ValidationException;
use Livewire\Attributes\On;
use Throwable;

class AddModal extends VisitGroupComponent
{
    public function render(): View|\Illuminate\Foundation\Application|Factory|Application
    {
        $action = 'add';

        return view('pages/planning-system.groups.livewire.form', [
            'action' => $action,
        ]);
    }

    #[On('modal.add.visit_group')]
    public function setVisitGroup(?int $visitId = null): void
    {
       $this->form->visit = $this->visitsScheduleRepository->find($visitId);
        if($this->form->visit instanceof VisitsSchedule){
            $this->form->setVisitId($visitId);
        }
    }

    /**
     * @throws ValidationException
     */
    public function save()
    {
        try {
            $this->form->store();
            $this->dispatch('success', __('Visit group created'));
            return redirect(request()->header('Referer'));
        } catch (ValidationException $e) {
            throw $e;
        } catch (Throwable $e) {
            Log::error("Error saving visit group: {$e->getMessage()}", ['exception' => $e]);
            $this->dispatch('error', __($e->getMessage()));
        }
    }
}
