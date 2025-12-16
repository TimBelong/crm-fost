@php use App\Livewire\Cars\SearchCars; @endphp

@php
    /**
     * @var SearchCars $this
     */
@endphp
<div class="card shadow-sm mb-10" wire:ignore.self>
    <div class="card-body">
        <form id="search-form" action="#" wire:submit="search">
            @csrf
            <div class="row">
                <div class="col-6 col-lg-2 mb-5">
                    <div class="form-group">
                        <!--begin::Label-->
                        <label for="carNumber" class="fw-semibold fs-6 mb-2">
                            {{ __('Plate Number') }}
                        </label>
                        <!--end::Label-->
                        <!--begin::Input-->
                        <input type="text"
                               class="form-control form-control-sm form-control-solid"
                               id="carNumber"
                               name="car_number"
                               wire:model="car_number"
                               placeholder="{{ __('Plate Number') }}"
                               value="{{$this->getCarNumber()}}">
                        <!--end::Input-->
                    </div>
                </div>

                <div class="col-6 col-lg-2 mb-5">
                    <div class="form-group">
                        <!--begin::Label-->
                        <label for="carBrand" class="fw-semibold fs-6 mb-2">
                            {{ __('Brand') }}
                        </label>
                        <!--end::Label-->
                        <!--begin::Input-->
                        <input type="text"
                               class="form-control form-control-sm form-control-solid"
                               id="carBrand"
                               name="car_brand"
                               wire:model="car_brand"
                               placeholder="{{ __('Brand') }}"
                               value="{{$this->getCarBrand()}}">
                        <!--end::Input-->
                    </div>
                </div>
            </div>
            <div class="row mt-3">
                <div class="mx-auto">
                    <button type="submit" class="btn btn-sm btn-primary">
                            <span class="indicator-label" wire:loading.remove>
                                {{__('Search')}}
                            </span>
                        <span class="indicator-progress" wire:loading>
                                {{__('Please wait...')}}
                                <span class="spinner-border spinner-border-sm align-middle ms-2"></span>
                            </span>
                    </button>
                    &nbsp;&nbsp;
                    <button class="btn btn-sm btn-secondary m-btn m-btn--icon" wire:click="resetForm">
                        <span>
                            <span>
                                {{ __('Reset') }}
                            </span>
                        </span>
                    </button>
                </div>
            </div>
        </form>
    </div>
</div>

@push('scripts')
    <script>
        document.addEventListener('livewire:init', function () {
            Livewire.on('cars.search', () => {
                window.LaravelDataTables['cars-table'].ajax.reload();
            });

            Livewire.on('cars.reset', () => {
                resetFormValues('#search-form');
                window.LaravelDataTables['cars-table'].ajax.reload();
            });
        });
    </script>
@endpush