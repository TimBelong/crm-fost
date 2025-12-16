<?php

namespace App\Livewire\WageRates;

use Livewire\Attributes\On;
use Livewire\Component;

class WageRateRuleComponent extends Component
{
    public array $rule = [];
    public array $weekdayOptions = [];
    public array $selectedWeekdays = [];

    public function mount(array $rule = [])
    {
        $this->rule = $rule;
        $this->weekdayOptions = [
            ['value' => 1, 'label' => __('Monday')],
            ['value' => 2, 'label' => __('Tuesday')],
            ['value' => 4, 'label' => __('Wednesday')],
            ['value' => 8, 'label' => __('Thursday')],
            ['value' => 16, 'label' => __('Friday')],
            ['value' => 32, 'label' => __('Saturday')],
            ['value' => 64, 'label' => __('Sunday')],
        ];
        
        $this->updateSelectedWeekdays();
    }

    public function updatedRule($value, $key)
    {
        if ($key === 'days_mask') {
            $this->updateSelectedWeekdays();
        }
        
        $this->dispatch('rule-updated', $this->rule['id'], $this->rule);
    }

    public function updateSelectedWeekdays()
    {
        $this->selectedWeekdays = [];
        if ($this->rule['days_mask']) {
            foreach ($this->weekdayOptions as $option) {
                if (($this->rule['days_mask'] & $option['value']) !== 0) {
                    $this->selectedWeekdays[] = $option['value'];
                }
            }
        }
    }

    public function toggleWeekday($value)
    {
        if (in_array($value, $this->selectedWeekdays)) {
            $this->selectedWeekdays = array_filter($this->selectedWeekdays, fn($v) => $v !== $value);
        } else {
            $this->selectedWeekdays[] = $value;
        }
        
        $this->rule['days_mask'] = array_sum($this->selectedWeekdays);
        $this->dispatch('rule-updated', $this->rule['id'], $this->rule);
    }

    public function removeRule()
    {
        $this->dispatch('rule-removed', $this->rule['id']);
    }

    public function render()
    {
        return view('livewire.wage-rates.wage-rate-rule-component');
    }
}
