<div class="card mb-5 border border-gray-300">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h5 class="card-title mb-0">{{ __('Wage Rate Rule') }}</h5>
        <button type="button" class="btn btn-sm btn-danger" wire:click="removeRule">
            <i class="fas fa-trash"></i> {{ __('Remove') }}
        </button>
    </div>
    <div class="card-body">
        <div class="row">
            <!-- Time Range -->
            <div class="col-md-6 mb-3">
                <label class="form-label">{{ __('Time Range') }}</label>
                <div class="row">
                    <div class="col-6">
                        <input type="time" 
                               class="form-control" 
                               wire:model="rule.time_start"
                               placeholder="{{ __('Start time') }}">
                    </div>
                    <div class="col-6">
                        <input type="time" 
                               class="form-control" 
                               wire:model="rule.time_end"
                               placeholder="{{ __('End time') }}">
                    </div>
                </div>
                <small class="text-muted">{{ __('Leave empty for all day') }}</small>
            </div>

            <!-- Priority -->
            <div class="col-md-6 mb-3">
                <label class="form-label">{{ __('Priority') }}</label>
                <input type="number" 
                       class="form-control" 
                       wire:model="rule.priority"
                       min="0"
                       placeholder="{{ __('Higher = more specific') }}">
                <small class="text-muted">{{ __('Higher priority rules take precedence') }}</small>
            </div>
        </div>

        <!-- Weekdays -->
        <div class="mb-3">
            <label class="form-label">{{ __('Specific Weekdays') }}</label>
            <div class="row">
                @foreach($weekdayOptions as $option)
                    <div class="col-md-3 col-sm-4 col-6 mb-2">
                        <div class="form-check">
                            <input class="form-check-input" 
                                   type="checkbox" 
                                   value="{{ $option['value'] }}"
                                   @if(in_array($option['value'], $selectedWeekdays)) checked @endif
                                   wire:click="toggleWeekday({{ $option['value'] }})">
                            <label class="form-check-label">
                                {{ $option['label'] }}
                            </label>
                        </div>
                    </div>
                @endforeach
            </div>
            <small class="text-muted">{{ __('Leave unchecked for all days') }}</small>
        </div>

        <!-- Conditions -->
        <div class="row">
            <div class="col-md-3 mb-3">
                <div class="form-check form-switch">
                    <input class="form-check-input" 
                           type="checkbox" 
                           wire:model="rule.requires_weekend">
                    <label class="form-check-label">
                        {{ __('Weekend Only') }}
                    </label>
                </div>
            </div>
            <div class="col-md-3 mb-3">
                <div class="form-check form-switch">
                    <input class="form-check-input" 
                           type="checkbox" 
                           wire:model="rule.applies_on_holiday">
                    <label class="form-check-label">
                        {{ __('Holiday Rate') }}
                    </label>
                </div>
            </div>
            <div class="col-md-3 mb-3">
                <div class="form-check form-switch">
                    <input class="form-check-input" 
                           type="checkbox" 
                           wire:model="rule.requires_emergency">
                    <label class="form-check-label">
                        {{ __('Emergency Only') }}
                    </label>
                </div>
            </div>
            <div class="col-md-3 mb-3">
                <div class="form-check form-switch">
                    <input class="form-check-input" 
                           type="checkbox" 
                           wire:model="rule.hardmatch">
                    <label class="form-check-label">
                        {{ __('Hard Match') }}
                    </label>
                </div>
            </div>
        </div>

        <!-- Rule Summary -->
        <div class="alert alert-info">
            <strong>{{ __('Rule Summary:') }}</strong>
            <div id="rule-summary-{{ $rule['id'] }}">
                @if($rule['time_start'] && $rule['time_end'])
                    {{ __('Time:') }} {{ $rule['time_start'] }} - {{ $rule['time_end'] }}
                @else
                    {{ __('Time:') }} {{ __('All day') }}
                @endif
                
                @if($rule['days_mask'])
                    | {{ __('Days:') }} {{ implode(', ', array_column(array_filter($weekdayOptions, fn($opt) => in_array($opt['value'], $selectedWeekdays)), 'label')) }}
                @endif
                
                @php
                    $conditions = [];
                    if ($rule['requires_weekend']) $conditions[] = __('Weekend');
                    if ($rule['applies_on_holiday']) $conditions[] = __('Holiday');
                    if ($rule['requires_emergency']) $conditions[] = __('Emergency');
                    if ($rule['hardmatch']) $conditions[] = __('Hard Match');
                @endphp
                
                @if(!empty($conditions))
                    | {{ __('Conditions:') }} {{ implode(', ', $conditions) }}
                @endif
                
                | {{ __('Priority:') }} {{ $rule['priority'] }}
            </div>
        </div>
    </div>
</div>
