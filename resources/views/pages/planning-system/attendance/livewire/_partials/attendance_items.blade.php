@php
    use App\Livewire\Forms\VisitAttendanceForm;
@endphp
@php
    /**
     * @var VisitAttendanceForm $form
     */
@endphp

<div class="card-header px-3 py-1 min-h-50px bg-light-info">
    <div class="card-title">
        <h2>
            {{__('Employees')}}
        </h2>
    </div>

    <button type="button" class="btn btn-primary btn-sm mb-2 px-3 py-2" wire:click="addAttendanceItem">
        <i class="fa fa-sm fa-plus" aria-hidden="true"></i>
        {{ __('Add') }}
    </button>
</div>
<div class="card-body px-0 py-2">
    <div class="col-lg-12">
        <div class="card-body overflow-auto px-2 py-1 col-12">
            @if($form->attendanceItems !== null && count($form->attendanceItems) > 0)
                <table class="table align-middle table-row-dashed fs-6 gy-2 dataTable no-footer text-gray-600 fw-semibold">
                    <thead class="text-start text-muted fw-bold fs-7 text-uppercase gs-0 text-nowrap">
                    <tr>
                        <th class="fw-bold w-225px">{{ __('Employee') }}</th>
                        <th class="fw-bold w-425px">{{ __('Hours')}}</th>
                        <th class="fw-bold w-225px">{{ __('Total') }}</th>
                        <th class="fw-bold w-175px">{{ __('Date of payment') }}</th>
                        <th class="fw-bold w-100px">{{ __('Absence') }}</th>
                        <th class="fw-bold">{{ __('Note') }}</th>
                    </tr>
                    </thead>
                    <tbody>
                    @foreach ($form->attendanceItems as $index => $item)
                        <tr wire:key="attendance-item-{{ $index }}">
                            <td class="w-225px">
                                <div class="symbol-group symbol-hover ms-0 me-2 mb-2 w-225px">
                                    <select id='attendance_employee_{{$index}}'
                                            class="form-select form-select-sm form-select-solid visit_group_supervisor_select"
                                            data-control="select2"
                                            data-route="{{ route('employees.list') }}"
                                            data-placeholder="{{__('Select an option')}}"
                                            data-index="{{ $index }}"
                                            data-event-name="attendance.change.employee_id"
                                            wire:model="form.attendanceItems.{{ $index }}.employee_id"
                                            name="attendanceItems.{{ $index }}.employee_id"
                                            data-hide-search="true">
                                        <option value="{{$item->getEmployeeId()}}"
                                                selected="selected">
                                            {{ $item->employee?->getFullName() }}
                                        </option>
                                    </select>
                                    <!--end::Input-->
                                    @error("form.attendanceItems.{$index}.employee_id")
                                    <span class="text-danger">{{ $message }}</span>
                                    @enderror
                                </div>
                            </td>
                            <td class="w-225px text-nowrap">
                                <!--begin::Input-->
                                <div class="d-flex align-items-center w-100">
                                    <div class="input-group input-group-sm">
                                            <span class="input-group-text bg-white ps-1 pe-0 py-0 mh-25">
                                                <i class="ki-duotone ki-time fs-6 text-primary p-0">
                                                    <span class="path1"></span>
                                                    <span class="path2"></span>
                                                </i>
                                            </span>
                                        <input
                                            class="text-center form-control form-control-sm border-start-0 py-0 mh-25"
                                            placeholder="{{ __('Pick a date') }}"
                                            id='attendance_from_datetime_{{$index}}'
                                            data-plugin="flatpickr"
                                            data-control="datetime-picker"
                                            data-saved-date="{{ $item->getFrom()?->format('Y-m-d H:i') }}"
                                            name="form.attendanceItems[{{$index}}][from]"
                                            wire:model="form.attendanceItems.{{ $index }}.from"
                                            wire:change="onAttendanceTimeChange('start', $event.target.value, {{ $index }})"
                                        >
                                    </div>
                                    <div class="w-20px p-2">
                                        <span class="fw-bold text-muted">-</span>
                                    </div>
                                    <div class="input-group input-group-sm">
                                            <span class="input-group-text bg-white ps-1 pe-0 py-0 mh-25">
                                                <i class="ki-duotone ki-time fs-6 text-primary p-0">
                                                    <span class="path1"></span>
                                                    <span class="path2"></span>
                                                </i>
                                            </span>
                                        <input
                                            class="text-center form-control form-control-sm border-start-0 py-0 mh-25"
                                            placeholder="{{ __('Pick a date') }}"
                                            id='attendance_to_datetime_{{$index}}'
                                            data-plugin="flatpickr"
                                            data-control="datetime-picker"
                                            data-saved-date="{{ $item->getTo()?->format('Y-m-d H:i') }}"
                                            name="form.attendanceItems[{{$index}}][to]"
                                            wire:model="form.attendanceItems.{{ $index }}.to"
                                            wire:change="onAttendanceTimeChange('end', $event.target.value, {{ $index }})"
                                        >
                                    </div>
                                    <input type="text"
                                           name="form.attendanceItems[{{$index}}][hours]"
                                           wire:model="form.attendanceItems.{{ $index }}.hours"
                                           class="form-control form-control-sm form-control-solid mb-3 ms-2 mb-lg-0 w-100px"
                                           placeholder="{{ __('Total') }}"
                                           value="{{ $item->getHours() ?? '' }}"/>
                                </div>
                                <!--end::Input-->
                            </td>
                            <td class="w-225px">
                                <input type="text"
                                       name="form.attendanceItems[{{$index}}][total]"
                                       wire:model="form.attendanceItems.{{ $index }}.total"
                                       class="form-control form-control-sm form-control-solid mb-3 mb-lg-0 w-225px"
                                       placeholder="{{ __('Total') }}"
                                       value="{{ $item->getTotal() ?? '' }}"/>
                                @error("form.attendanceItems.{$index}.total")
                                <span class="text-danger">{{ $message }}</span>
                                @enderror
                            </td>
                            <td>
                                <input class="form-control form-control-sm form-control-solid"
                                       placeholder="{{ __('Pick a date') }}"
                                       id='attendance_datepicker_{{$index}}'
                                       data-plugin="flatpickr"
                                       data-control="datepicker"
                                       data-saved-date="{{ $item->getPaid() }}"
                                       wire:change="changeAttendancePaid($event.target.value, {{ $index }})"
                                       name="form.attendanceItems[{{$index}}][paid]"
                                       wire:model="form.attendanceItems.{{ $index }}.paid"/>
                                @error("form.attendanceItems.{$index}.paid")
                                <span class="text-danger">{{ $message }}</span>
                                @enderror
                            </td>
                            <td>
                                <div class="form-check form-check-custom form-check-sm">
                                    <input type="checkbox"
                                           class="form-check-input"
                                           wire:model="form.attendanceItems.{{ $index }}.absence"
                                           name="form.attendanceItems[{{ $index }}][absence]"
                                           wire:key="attendance-absence-{{ $index }}">
                                </div>
                                @error("form.attendanceItems.{$index}.absence")
                                <span class="text-danger">{{ $message }}</span>
                                @enderror
                            </td>
                            <td>
                                <input type="text"
                                       name="form.attendanceItems[{{$index}}][note]"
                                       wire:model="form.attendanceItems.{{ $index }}.note"
                                       class="form-control form-control-sm form-control-solid mb-3 mb-lg-0"
                                       placeholder="{{ __('Note') }}"
                                       value="{{ $item->getNote() ?? '' }}"/>
                                @error("form.attendanceItems.{$index}.note")
                                <span class="text-danger">{{ $message }}</span>
                                @enderror
                            </td>
                            <td style="text-align: right;">
                                @if($item->getEmployeeId() !== $form->getShift()->getSupervisorId())
                                    <button type="button" class="btn btn-sm btn-danger fs-8 py-2 px-3"
                                            wire:click="removeAttendanceItem({{ $index }})">
                                        <span class="fa fa-trash"></span>
                                    </button>
                                @endif
                            </td>
                        </tr>
                    @endforeach
                    </tbody>
                </table>
            @else
                <div class="text-center">{{ __('No attendance added yet') }}</div>
            @endif
        </div>
    </div>
</div>