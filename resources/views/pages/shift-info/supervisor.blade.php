@extends('layout.master')

@section('title', __('Informace o směně'))

@section('content')
<div class="container my-5">
    <h1 class="h4 mb-4">{{ __('Informace o směně') }}</h1>

    <div class="card shadow-sm mb-4">
        <div class="card-body">
            <h2 class="h5 mb-4">{{ __('Přehled směny') }}</h2>
            <ul class="list-group list-group-flush">
                <li class="list-group-item d-flex align-items-start">
                    <span class="text-muted me-3" style="min-width: 180px;">{{ __('Čas výezdu') }}:</span>
                    <div>{{ $shift->getVisitTime() ?? __('Není k dispozici') }}</div>
                </li>
                <li class="list-group-item d-flex align-items-start">
                    <span class="text-muted me-3" style="min-width: 180px;">{{ __('Začatek práce') }}:</span>
                    <div>{{ $shift->getWorkStartTime() ?? __('Není k dispozici') }}</div>
                </li>
                <li class="list-group-item d-flex align-items-start">
                    <span class="text-muted me-3" style="min-width: 180px;">{{ __('Místo schůzky') }}:</span>
                    <div>{{ $shift->getMeetingPoint() ?? __('Není k dispozici') }}</div>
                </li>
            </ul>
        </div>
    </div>

    <div class="card shadow-sm">
        <div class="card-body">
            <h3 class="h6 mb-3">{{ __('Členové týmu') }}</h3>
            @if($team->isEmpty())
                <div class="text-muted fst-italic">{{ __('Žádní členové týmu nejsou přiřazeni') }}</div>
            @else
                <div class="list-group">
                    @foreach($team as $member)
                        <div class="list-group-item">
                            <div class="row g-2">
                                <div class="col-12 col-md-4">
                                    <span class="text-muted d-block small">{{ __('Jméno') }}</span>
                                    <div>{{ $member->getFullName() }}</div>
                                </div>
                                <div class="col-12 col-md-4">
                                    <span class="text-muted d-block small">{{ __('Telefon') }}</span>
                                    <div>{{ $member->getPhone() ?? '-' }}</div>
                                </div>
                                <div class="col-12 col-md-4">
                                    <span class="text-muted d-block small">{{ __('E-mail') }}</span>
                                    <div>{{ $member->getEmail() ?? '-' }}</div>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>
    </div>
</div>
@endsection