@php use Diglactic\Breadcrumbs\Breadcrumbs; @endphp
<x-default-layout>

    @section('title')
        {{ __('Employee Wage Rates') }}
    @endsection

    @section('breadcrumbs')
        {{ Breadcrumbs::render('employee-rates.index') }}
    @endsection

    <div class="card">
        <!--begin::Card body-->
        <div class="card-body">
            @livewire('employee-wage-rates.employee-wage-rates-matrix')
        </div>
        <!--end::Card body-->
    </div>
</x-default-layout>

