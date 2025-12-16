@extends('layout.master')

@section('title', __('Informace o směně zaměstnance'))

@section('content')
<div class="container my-5">
    <h1 class="h4 mb-4">{{ __('Informace o směně') }}</h1>

    <div class="card shadow-sm">
        <div class="card-body">
            <h2 class="h5 mb-4">{{ __('Informace o směně') }}</h2>

            <ul class="list-group list-group-flush">
                <li class="list-group-item d-flex align-items-start">
                    <span class="text-muted me-3" style="min-width: 180px;">{{ __('Supervizor') }}:</span>
                    <div>
                        @if($shift->supervisor)
                            <strong>{{ $shift->supervisor->getFullName() }}</strong>
                        @else
                            <span class="badge bg-light text-muted fst-italic">{{ __('Nepřiřazeno') }}</span>
                        @endif
                    </div>
                </li>

                <li class="list-group-item d-flex align-items-start">
                    <span class="text-muted me-3" style="min-width: 180px;">{{ __('Kontakt na supervizora') }}:</span>
                    <div>
                        @if($shift->supervisor)
                            @php($hasPhone = (bool) $shift->supervisor->getPhone())
                            @php($hasEmail = (bool) $shift->supervisor->getEmail())
                            @if($hasPhone)
                                <a href="tel:{{ $shift->supervisor->getPhone() }}">{{ $shift->supervisor->getPhone() }}</a>
                            @endif
                            @if($hasPhone && $hasEmail)
                                <span class="text-muted mx-2">·</span>
                            @endif
                            @if($hasEmail)
                                <a href="mailto:{{ $shift->supervisor->getEmail() }}">{{ $shift->supervisor->getEmail() }}</a>
                            @endif
                            @if(!$hasPhone && !$hasEmail)
                                <span class="badge bg-light text-muted fst-italic">{{ __('Není k dispozici') }}</span>
                            @endif
                        @else
                            <span class="badge bg-light text-muted fst-italic">{{ __('Není k dispozici') }}</span>
                        @endif
                    </div>
                </li>

                <li class="list-group-item d-flex align-items-start">
                    <span class="text-muted me-3" style="min-width: 180px;">{{ __('Místo schůzky') }}:</span>
                    <div>
                        @if($shift->getMeetingPoint())
                            {{ $shift->getMeetingPoint() }}
                        @else
                            <span class="badge bg-light text-muted fst-italic">{{ __('Není k dispozici') }}</span>
                        @endif
                    </div>
                </li>

                <li class="list-group-item d-flex align-items-start">
                    <span class="text-muted me-3" style="min-width: 180px;">{{ __('Čas výezdu') }}:</span>
                    <div>
                        @if($shift->getVisitTime())
                            {{ $shift->getVisitTime() }}
                        @else
                            <span class="badge bg-light text-muted fst-italic">{{ __('Není k dispozici') }}</span>
                        @endif
                    </div>
                </li>

                <li class="list-group-item d-flex align-items-start">
                    <span class="text-muted me-3" style="min-width: 180px;">{{ __('Začatek práce') }}:</span>
                    <div>
                        @if($shift->getWorkStartTime())
                            {{ $shift->getWorkStartTime() }}
                        @else
                            <span class="badge bg-light text-muted fst-italic">{{ __('Není k dispozici') }}</span>
                        @endif
                    </div>
                </li>
            </ul>
        </div>
    </div>
</div>
@endsection
