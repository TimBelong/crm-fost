<x-default-layout>

    @section('title')
        {{ __('Attendance') }}
    @endsection

    @section('breadcrumbs')
        {{ Breadcrumbs::render('attendance.manage', $shiftId) }}
    @endsection

    <livewire:shifts.attendance :shiftId="$shiftId"></livewire:shifts.attendance>
</x-default-layout>
