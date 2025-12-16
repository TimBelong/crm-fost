<?php

namespace App\Livewire\Forms;

use App\Models\WageRateRule;
use App\Models\WageRates;
use App\Repositories\WageRatesRepository;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Livewire\Attributes\Validate;
use Livewire\Form;
use Throwable;

class WageRatesForm extends Form
{
    public ?WageRates $wageRates = null;
    #[Validate('required|string')]
    public ?string $name = null;
    #[Validate('required|numeric|min:0')]
    public ?float $amount = null;
    
    // New rule management
    #[Validate('array')]
    public array $rules = [];
    public int $nextRuleId = 1;
    
    // Validation rules for rule array elements
    public function rules()
    {
        return [
            'name' => 'required|string|max:255',
            'amount' => 'required|numeric|min:0',
            'rules' => 'array',
            'rules.*.days_mask' => 'nullable|integer|min:0|max:127',
            'rules.*.requires_weekend' => 'boolean',
            'rules.*.applies_on_holiday' => 'boolean',
            'rules.*.requires_emergency' => 'boolean',
            'rules.*.hardmatch' => 'boolean',
            'rules.*.priority' => 'integer|min:0',
        ];
    }

    public function setWageRate(WageRates $wageRates)
    {
        $this->wageRates = $wageRates;

        $this->name = $wageRates->getName();
        $this->amount = $wageRates->getAmount();
        
        // Load existing rules
        $this->rules = [];
        $this->nextRuleId = 1;
        
        foreach ($wageRates->rules as $rule) {
            $this->rules[] = [
                'id' => $this->nextRuleId++,
                'time_start' => $rule->time_start,
                'time_end' => $rule->time_end,
                'days_mask' => $rule->days_mask,
                'requires_weekend' => $rule->requires_weekend,
                'applies_on_holiday' => $rule->applies_on_holiday,
                'requires_emergency' => $rule->requires_emergency,
                'hardmatch' => $rule->hardmatch,
                'priority' => $rule->priority,
            ];
        }
    }

    public function reset(...$properties): void
    {
        $this->wageRates = null;
        $this->name = null;
        $this->amount = null;
        $this->rules = [];
        $this->nextRuleId = 1;
        
        // Call parent reset if no specific properties are provided
        if (empty($properties)) {
            parent::reset();
        }
    }

    public function addRule(): void
    {
        $this->rules[] = [
            'id' => $this->nextRuleId++,
            'time_start' => null,
            'time_end' => null,
            'days_mask' => null,
            'requires_weekend' => false,
            'applies_on_holiday' => false,
            'requires_emergency' => false,
            'hardmatch' => false,
            'priority' => 0,
        ];
    }

    public function removeRule(int $ruleId): void
    {
        $this->rules = array_filter($this->rules, fn($rule) => $rule['id'] !== $ruleId);
    }

    public function updateRule(int $ruleId, array $data): void
    {
        foreach ($this->rules as &$rule) {
            if ($rule['id'] === $ruleId) {
                $rule = array_merge($rule, $data);
                break;
            }
        }
    }

    public function getWeekdayOptions(): array
    {
        return [
            ['value' => 1, 'label' => 'Monday'],
            ['value' => 2, 'label' => 'Tuesday'],
            ['value' => 4, 'label' => 'Wednesday'],
            ['value' => 8, 'label' => 'Thursday'],
            ['value' => 16, 'label' => 'Friday'],
            ['value' => 32, 'label' => 'Saturday'],
            ['value' => 64, 'label' => 'Sunday'],
        ];
    }

    public function getWeekdayNames(int $daysMask): array
    {
        $weekdays = ['Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday', 'Sunday'];
        $result = [];

        for ($i = 0; $i < 7; $i++) {
            if (($daysMask & (1 << $i)) !== 0) {
                $result[] = $weekdays[$i];
            }
        }

        return $result;
    }

    public function getName(): ?string
    {
        return $this->name;
    }

    public function setName(?string $name): WageRatesForm
    {
        $this->name = $name;
        return $this;
    }

    public function getAmount(): ?float
    {
        return $this->amount;
    }

    public function setAmount(?float $amount): WageRatesForm
    {
        $this->amount = $amount;
        return $this;
    }

    /**
     * @return true
     * @throws ValidationException|Throwable
     */
    public function store(): true
    {
        $this->validate($this->rules());

        DB::transaction(function () {
            $wageRate = WageRates::create([
                'name' => $this->getName(),
                'amount' => $this->getAmount(),
                'day_rate_default' => 0,
                'night_rate_default' => 0,
                'overtime_rate_default' => 0,
            ]);

            // Create rules
            foreach ($this->rules as $ruleData) {
                WageRateRule::create([
                    'wage_rate_id' => $wageRate->id,
                    'time_start' => $ruleData['time_start'],
                    'time_end' => $ruleData['time_end'],
                    'days_mask' => $ruleData['days_mask'],
                    'requires_weekend' => $ruleData['requires_weekend'] ?? false,
                    'applies_on_holiday' => $ruleData['applies_on_holiday'] ?? false,
                    'requires_emergency' => $ruleData['requires_emergency'] ?? false,
                    'hardmatch' => $ruleData['hardmatch'] ?? false,
                    'priority' => $ruleData['priority'] ?? 0,
                ]);
            }
        });

        $this->reset();
        return true;
    }

    /**
     * @throws Throwable
     * @throws ValidationException
     */
    public function update(): void
    {
        $this->validate($this->rules());

        DB::transaction(function () {
            $this->wageRates->update([
                'name' => $this->getName(),
                'amount' => $this->getAmount(),
                'day_rate_default' => 0,
                'night_rate_default' => 0,
                'overtime_rate_default' => 0,
            ]);

            // Delete existing rules and create new ones
            $this->wageRates->rules()->delete();
            
            foreach ($this->rules as $ruleData) {
                WageRateRule::create([
                    'wage_rate_id' => $this->wageRates->id,
                    'time_start' => $ruleData['time_start'],
                    'time_end' => $ruleData['time_end'],
                    'days_mask' => $ruleData['days_mask'],
                    'requires_weekend' => $ruleData['requires_weekend'] ?? false,
                    'applies_on_holiday' => $ruleData['applies_on_holiday'] ?? false,
                    'requires_emergency' => $ruleData['requires_emergency'] ?? false,
                    'hardmatch' => $ruleData['hardmatch'] ?? false,
                    'priority' => $ruleData['priority'] ?? 0,
                ]);
            }
        });
    }
}