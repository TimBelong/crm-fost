@php ;use App\Models\User;use Illuminate\Support\Carbon; @endphp
@php
    /**
     * @var Carbon|null $date
     */
@endphp

<div wire:ignore:self></div>
@push('scripts')
    <script>
        const iconPath = '{{ $icon }}';
    </script>
    @vite(['resources/js/echo-pusher.js'])
@endpush
