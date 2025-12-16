@php use App\Livewire\Forms\EmployeeVacationsForm @endphp

@php
    /**
     * @var EmployeeVacationsForm $form
     */
@endphp

<div>
    <div class="card shadow-sm mb-10" wire:ignore.self>
        <div class="card-body">
            <form id="search-form" action="#" wire:submit="save">
                @csrf
                <div class="row">
                    <div class="fv-row mb-3 col-lg-2">
                        <!--begin::Label-->
                        <label class="fw-semibold fs-7 mb-1 text-nowrap">
                            {{ __('Vacation from') }}
                        </label>
                        <!--end::Label-->
                        <!--begin::Input-->
                        <input class="form-control form-control-sm form-control-solid"
                               placeholder="{{ __('Pick a date') }}"
                               data-plugin="flatpickr"
                               data-control="datepicker"
                               id="employee_vacation_from"
                               data-event-name="employee.change.vacation_from"
                               wire:model="form.from"
                               name="from"/>
                        <!--end::Input-->
                        @error('form.from')
                        <span class="text-danger">{{ __($message) }}</span>
                        @enderror
                    </div>

                    <div class="fv-row mb-3 col-lg-2">
                        <!--begin::Label-->
                        <label class="fw-semibold fs-7 mb-1 text-nowrap">
                            {{ __('Vacation to') }}
                        </label>
                        <!--end::Label-->
                        <!--begin::Input-->
                        <input class="form-control form-control-sm form-control-solid"
                               placeholder="{{ __('Pick a date') }}"
                               data-plugin="flatpickr"
                               data-control="datepicker"
                               id="employee_vacation_to"
                               data-event-name="employee.change.vacation_to"
                               wire:model="form.to"
                               name="to"/>
                        <!--end::Input-->
                        @error('form.to')
                        <span class="text-danger">{{ __($message) }}</span>
                        @enderror
                    </div>
                </div>
                <div class="row mt-3">
                    <div class="mx-auto">
                        <button type="submit" class="btn btn-sm btn-primary">
                            <span class="indicator-label" wire:loading.remove>
                                {{__('Add Vacation')}}
                            </span>
                            <span class="indicator-progress" wire:loading>
                                {{__('Please wait...')}}
                                <span class="spinner-border spinner-border-sm align-middle ms-2"></span>
                            </span>
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <div class="card shadow-sm">
        <div class="card-header">
            <h3 class="card-title">{{ __('Employee Vacations') }}</h3>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-row-bordered table-row-gray-100 align-middle gs-0 gy-3 employee-vacation-table"
                       id="employee-vacation-table">
                    <thead>
                    <tr class="fw-bold text-muted">
                        <th class="min-w-120px">{{ __('Vacation from') }}</th>
                        <th class="min-w-120px">{{ __('Vacation to') }}</th>
                        <th class="min-w-100px">{{ __('Amount of days') }}</th>
                        <th class="min-w-100px text-end">{{ __('Actions') }}</th>
                    </tr>
                    </thead>
                    <tbody>
                    @if ($employee)
                        @forelse($employee->vacations as $vacation)
                            <tr>
                                <td>
                                <span class="text-dark fw-bold text-hover-primary d-block mb-1 fs-6">
                                    {{ $vacation->getFrom()->format('d.m.Y') }}
                                </span>
                                </td>
                                <td>
                                <span class="text-dark fw-bold text-hover-primary d-block mb-1 fs-6">
                                    {{ $vacation->getTo()->format('d.m.Y') }}
                                </span>
                                </td>
                                <td>
                                <span class="badge badge-light-success">
                                    {{ $vacation->from->diffInDays($vacation->getTo()) + 1 }} {{ __('Days') }}
                                </span>
                                </td>
                                <td class="text-end">
                                    <button type="button"
                                            data-vacation-id="{{ $vacation->getId() }}"
                                            data-bs-toggle="modal"
                                            data-bs-target="#kt_modal_update_vacation"
                                            class="btn btn-sm btn-warning fs-8 py-2 px-3 me-1">
                                        <span class="fa fa-pencil"></span>
                                    </button>
                                    <button type="button"
                                            data-record-id="{{ $vacation->getId() }}"
                                            data-record-instance="{{ getClassName($vacation::class) }}"
                                            data-dom-instance="#vacation-{{$vacation->getId()}}"
                                            data-deleted-event-name="vacation-deleted"
                                            class="btn btn-sm btn-danger fs-8 py-2 px-3 delete-record-btn">
                                        <span class="fa fa-trash"></span>
                                    </button>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="text-center text-muted">
                                    {{ __('No vacations found') }}
                                </td>
                            </tr>
                        @endforelse
                    @endif
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>