@php
    use App\Livewire\Forms\VisitAttendanceForm; use App\Models\Shift;use App\Models\ShiftAttendance; use App\Models\VisitsSchedule; use App\Enums\RouteTypes; use App\Enums\VisitTypes;
@endphp
@php
    /**
     * @var VisitAttendanceForm $form
     * @var ShiftAttendance $attendance
     * @var Shift $shift
     * @var VisitsSchedule $visit
     */
@endphp

<div wire:ignore.self>
    <div class="row mb-10">
        <div class="col-lg-12">
            <div class="row">
                <div class="col-lg-12 mb-5">
                    <div class="card mb-5">
                        <div class="card-header px-3 py-1 min-h-50px bg-light-info">
                            <h5 class="card-title">{{__('Visits')}}</h5>
                        </div>
                        <div class="card-body">
                            <div class="row">
                                @foreach($form->shift->visits as $visit)
                                    <div class="col-3">
                                        <div class="card bg-light-primary h-100 shadow-sm visit-card-container me-2">
                                            <div class="card-body p-3 d-flex flex-column">
                                                <div class="d-flex mb-3 me-2">
                                                    <a href="{{ route('visits-schedule.show', ['visitId' => $visit->getId()]) }}"
                                                       class="fw-bold fs-8 d-block text-dark text-start visit-client-label cursor-pointer"
                                                       target="_blank">{{ $visit->clientBranch?->getLabel() }}</a>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    </div>

                    <form id="{{$action}}_attendance_form" class="card-body" action="#" wire:submit="save">
                        <div class="card mb-10">
                            @include('pages.planning-system.attendance.livewire._partials.shift_routes')
                        </div>

                        <div class="card">
                            @include('pages.planning-system.attendance.livewire._partials.attendance_items')
                        </div>

                        <div class="text-end pt-5">
                            <a href="{{ route('dashboard') }}"
                               class="btn btn-light me-3 btn-sm"
                               wire:loading.attr="disabled">
                                {{__('Back')}}
                            </a>
                            <button type="submit" class="btn btn-primary btn-sm">
                            <span class="indicator-label" wire:loading.remove wire:target="save">
                                {{__('Submit')}}
                            </span>
                                <span class="indicator-progress" wire:loading wire:target="save">
                                {{__('Please wait...')}}
                                <span class="spinner-border spinner-border-sm align-middle ms-2"></span>
                            </span>
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>