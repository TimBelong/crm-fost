@php use App\Livewire\Materials\SearchMaterials; @endphp

@php
    /**
     * @var SearchMaterials $this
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
                        <label for="materialName" class="fw-semibold fs-6 mb-2">
                            {{ __('Name') }}
                        </label>
                        <!--end::Label-->
                        <!--begin::Input-->
                        <input type="text"
                               class="form-control form-control-sm form-control-solid"
                               id="materialName"
                               name="name"
                               wire:model="name"
                               placeholder="{{ __('Name') }}"
                               value="{{$this->getMaterialName()}}">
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
            Livewire.on('materials.search', () => {
                window.LaravelDataTables['materials-table'].ajax.reload();
            });

            Livewire.on('materials.reset', () => {
                resetFormValues('#search-form');
                window.LaravelDataTables['materials-table'].ajax.reload();
            });
        });
    </script>
@endpush