<?php
namespace App\Livewire\WageRates;

use App\Livewire\Forms\WageRatesForm;
use App\Models\WageRates;
use Illuminate\Validation\ValidationException;
use Livewire\Attributes\On;
use Livewire\Component;
use Throwable;

class UpdateWageRatesModal extends Component
{
    public WageRatesForm $form;

    public function render()
    {
        return view('pages/wage-rates.livewire.form', [
            'action' => 'update',
        ]);
    }

    #[On('modal.update.wage-rates')]
    public function mountStatus(int $wageRateId)
    {
        $wageRate = WageRates::with('rules')->findOrFail($wageRateId);
        $this->form->setWageRate($wageRate);
    }

    #[On('rule-updated')]
    public function onRuleUpdated($ruleId, $ruleData)
    {
        $this->form->updateRule($ruleId, $ruleData);
    }

    #[On('rule-removed')]
    public function onRuleRemoved($ruleId)
    {
        $this->form->removeRule($ruleId);
    }

    public function addRule()
    {
        $this->form->addRule();
        $this->dispatch('rule-added');
    }

    public function save()
    {
        try {
            $this->form->update();
            $this->dispatch('success', __('Wage rate updated'));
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