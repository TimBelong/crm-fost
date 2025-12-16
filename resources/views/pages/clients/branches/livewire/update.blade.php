@php use App\Livewire\Forms\SupplierServicesForm;use App\Models\Clients; @endphp
@php
    /**
     * @var Clients $client
     * @var SupplierServicesForm $form
     */
@endphp

<div class="row mb-10">
    <div class="col-12 col-xl-4 card mb-10 p-5 pt-0 pb-0">
        <div class="card-body px-0">
            @include('pages/clients/branches/livewire/form')
        </div>
    </div>

    <div class="col-12 col-xl-8 p-5 pt-0 pb-0">
        <div class="card mb-5">
            <div class="card-body d-flex justify-content-between">
                <div class="w-75">
                    <label class="fw-semibold fs-6 mb-2">
                        {{ __('Address') }}
                    </label>
                    <input type="text"
                           id="addressInput"
                           class="form-control form-control-solid"
                           placeholder="{{ __('Find Branch') }}"/>
                </div>
                <div class="d-flex flex-column justify-content-end">
                    <button type="button"
                            id="searchButton"
                            class="btn btn-primary w-200px">
                        {{ __('Find Branch') }}
                    </button>
                </div>
            </div>
        </div>
        <div id="map_{{$action}}"
             data-latitude="{{ $form->latitude }}"
             data-longitude="{{ $form->longitude }}"
             class="p-5"
             style="height: 560px; width: 100%; border-radius: 15px">
        </div>
    </div>
</div>


