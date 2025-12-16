<?php

declare(strict_types=1);

namespace App\Livewire\Cars;

use App\Livewire\Forms\CarControlsForm;
use App\Models\CarControls;
use App\Repositories\CarControlsRepository;
use Carbon\Carbon;
use Illuminate\Validation\ValidationException;
use Livewire\Attributes\On;
use Livewire\Component;
use Throwable;

class AddCarControlModal extends Component
{
    public CarControlsForm $form;
    private CarControlsRepository $carControlsRepository;

    public function __construct()
    {
        $this->carControlsRepository = app(CarControlsRepository::class);
    }

    public int $carId;

    public function mount()
    {
        $this->form->setCarId($this->carId);
    }

    public function render()
    {
        return view('pages/cars.checklist.livewire.form', [
            'action' => 'add',
        ]);
    }

    #[On('car_control.change.date')]
    public function changeVisitDate(string $date)
    {
        $date = date('Y-m-d', strtotime($date));
        $this->form->setDate($date);
    }

    public function save(): void
    {
        try {
            $date = Carbon::parse($this->form->getDate());
            $existingControl = $this->carControlsRepository->findByCarIdAndDate($this->form->getCarId(), $date);

            if ($existingControl instanceof CarControls) {
                $this->dispatch('error', __('A control with the same date already exists.'));
                return;
            }

            $this->form->store();
            $this->dispatch('success', __('Record created'));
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
