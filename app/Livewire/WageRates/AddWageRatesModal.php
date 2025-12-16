<?php

namespace App\Livewire\WageRates;

use App\Livewire\Forms\WageRatesForm;
use Illuminate\Validation\ValidationException;
use Livewire\Attributes\On;
use Livewire\Component;
use Throwable;

class AddWageRatesModal extends Component
{
    public WageRatesForm $form;

    public function render()
    {
        return view('pages/wage-rates/livewire/form', [
            'action' => 'add',
        ]);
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

    #[On('modal.add.wage_rates')]
    public function mountAdd()
    {
        $this->form->reset();
    }

    public function save(): void
    {
        try {
            $this->form->store();
            $this->dispatch('success', __('Wage rate created'));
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
