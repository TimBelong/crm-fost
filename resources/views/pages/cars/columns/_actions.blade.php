@php use App\Models\Cars; @endphp
@php
    /**
     * @var Cars $car
     */
@endphp

<a href="{{ route('cars.checklist', ['carId' => $car->getId()]) }}" class="btn btn-light btn-active-light-primary btn-center btn-sm fs-8 py-1 px-2">
    {{ __('Checklist') }}
</a>

<btn class="btn btn-warning btn-center btn-sm fs-8 py-1 px-2"
   data-car-id="{{ $car->getId() }}"
   data-bs-toggle="modal" data-bs-target="#kt_modal_update_car"
   data-kt-action="update_row">
    <span class="fa fa-pencil"></span>
</btn>

<a href="#" id="delete-car-{{ $car->getId() }}"
   data-record-id="{{ $car->getId() }}"
   data-record-instance="{{ getClassName($car::class) }}"
   data-dt-instance="cars-table"
   class="btn btn-danger btn-center btn-sm fs-8 py-1 px-2 delete-record-btn">
    <span class="fa fa-trash"></span>
</a>