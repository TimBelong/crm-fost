@php
    use App\Livewire\Forms\VisitAttendanceForm; use App\Enums\RouteTypes;
@endphp
@php
    /**
     * @var VisitAttendanceForm $form
     */
@endphp

<div class="card-header px-3 py-1 min-h-50px bg-light-info">
    <div class="card-title">
        <h3>
            {{__('Routes')}}
        </h3>
    </div>


    <button type="button" class="btn btn-primary btn-sm mb-2 px-3 py-2" wire:click="addVisitGroupRoute">
        <i class="fa fa-sm fa-plus" aria-hidden="true"></i>
        {{ __('Add') }}
    </button>
</div>
<div class="card-body px-2">
    <div class="row flex-row">
        @if($form->shiftRoutes !== null && count($form->shiftRoutes) > 0)
            @foreach ($form->shiftRoutes as $index => $route)
                <div class="col-lg-6 col-md-6 col-xl-4 pb-5 d-flex align-items-stretch">
                    <div class="card shadow-sm w-100">
                        <button type="button"
                                class="btn btn-sm btn-danger fs-8 py-2 px-3 position-absolute top-0 end-0"
                                wire:click="removeGroupRote({{ $index }})">
                            <span class="fa fa-close"></span>
                        </button>
                        <div class="card-body">
                            <div class="row mb-2">
                                <div class="col-6">
                                    <!--begin::Label-->
                                    <label for="client_branch_select"
                                           class="required fw-semibold fs-7 mb-1 text-nowrap col-4">
                                        {{__('Type')}}
                                    </label>
                                    <!--end::Label-->
                                    <!--begin::Input-->
                                    <select id='route_type_{{$index}}'
                                            class="form-select form-select-sm form-select-solid"
                                            data-control="select2"
                                            data-placeholder="{{ __('Select an option') }}"
                                            data-index="{{ $index }}"
                                            data-event-name="attendance.change.route_type"
                                            data-event-name-unselect="attendance.change.route_type"
                                            wire:model="form.shiftRoutes.{{ $index }}.type"
                                            name="shiftRoutes.{{ $index }}.type"
                                            data-hide-search="true">
                                        @foreach(RouteTypes::listData() as $type => $label)
                                            <option></option>
                                            @if($route->getType() === $type)
                                                <option value="{{ $type }}" selected>
                                                    {{ __($label)  }}
                                                </option>
                                            @else
                                                <option value="{{ $type }}">
                                                    {{ __($label)  }}
                                                </option>
                                            @endif
                                        @endforeach
                                    </select>
                                    <!--end::Input-->
                                    @error("{$index}.type")
                                    <span class="text-danger">{{ $message }}</span>
                                    @enderror
                                </div>
                                <div class="col-6">
                                    <!--begin::Label-->
                                    <label for="client_branch_select"
                                           class="required fw-semibold fs-7 mb-1 text-nowrap col-4">
                                        {{__('Hours')}}
                                    </label>
                                    <!--end::Label-->
                                    <!--begin::Input-->
                                    <div class="d-flex align-items-center w-100">
                                        <div class="w-50px h-100">
                                            <input type="time"
                                                   class="form-control form-control-solid custom-time-input"
                                                   value="{{ $route->getHourStart() }}"
                                                   wire:change="onRouteTimeChange('start', $event.target.value, {{ $index }})">
                                        </div>
                                        <div class="w-20px p-2 h-100">
                                            <span class="fw-bold text-muted">-</span>
                                        </div>
                                        <div class="w-50px h-100">
                                            <input type="time"
                                                   class="form-control form-control-solid custom-time-input"
                                                   value="{{ $route->getHourEnd() }}"
                                                   wire:change="onRouteTimeChange('end', $event.target.value, {{ $index }})">
                                        </div>
                                    </div>
                                    <!--end::Input-->
                                </div>
                            </div>
                            <div class="row mb-2">
                                <div class="col-12">
                                    <!--begin::Label-->
                                    <label for="route_note_{{$index}}"
                                           class="fw-semibold fs-7 mb-1 text-nowrap col-4">
                                        {{__('Note')}}
                                    </label>
                                    <!--end::Label-->
                                    <!--begin::Input-->
                                    <input type="text"
                                           name="form.shiftRoutes[{{$index}}][note]"
                                           wire:model="form.shiftRoutes.{{ $index }}.note"
                                           class="form-control form-control-sm form-control-solid mb-3 mb-lg-0"
                                           placeholder="{{ __('Note') }}"
                                           value="{{ $route->getNote() ?? '' }}"/>
                                    @error("{$index}.note")
                                    <span class="text-danger">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
        @else
            <div class="text-center">{{ __('No route added yet') }}</div>
        @endif
    </div>
</div>
