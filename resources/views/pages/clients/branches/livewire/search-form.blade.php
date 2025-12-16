@php use App\Livewire\Clients\SearchClientBranches; use App\Enums\RunTypes; @endphp

@php
    /**
     * @var SearchClientBranches $this
     */
@endphp
<div class="card shadow-sm mb-10" wire:ignore.self>
    <div class="card-body">
        <form id="search-form" action="#" wire:submit="search">
            @csrf
            <div class="row">
                <div class="col-6 col-lg-3 mb-5">
                    <div class="form-group">
                        <!--begin::Label-->
                        <label for="search_client_branch" class="fw-semibold fs-6 mb-2">
                            {{ __('Branch') }}
                        </label>
                        <!--end::Label-->
                        <!--begin::Input-->
                        <select id='search_client_branch'
                                class="form-select form-select-sm form-select-solid search_employee_company"
                                data-control="select2"
                                data-route="{{ route('client.branches.list') }}"
                                data-event-name="client.search.change.branch"
                                data-event-name-unselect="client.search.change.branch"
                                data-placeholder="{{__('Select an option')}}"
                                name="client_branch_id"
                                wire:model="client_branch_id"
                                data-hide-search="true">
                            @if($this->getBranchId() !== null)
                                <option value="{{$this->getBranchId()}}" selected="selected">
                                    {{ $this->getBranchLabel() }}
                                </option>
                            @else
                                <option></option>
                            @endif
                        </select>
                        <!--end::Input-->
                    </div>
                </div>

                <div class="col-6 col-lg-2 mb-5">
                    <div class="form-group">
                        <!--begin::Label-->
                        <label for="branchNumber" class="fw-semibold fs-6 mb-2">
                            {{ __('Branch number') }}
                        </label>
                        <!--end::Label-->
                        <!--begin::Input-->
                        <input type="text"
                               class="form-control form-control-sm form-control-solid"
                               id="clientbranchNumber"
                               name="client_branch_number"
                               wire:model="client_branch_number"
                               placeholder="{{ __('Type in an option') }}"
                               value="{{$this->getBranchNumber()}}">
                        <!--end::Input-->
                    </div>
                </div>

                <div class="col-6 col-lg-2 mb-5">
                    <div class="form-group">
                        <!--begin::Label-->
                        <label for="branchRun" class="fw-semibold fs-6 mb-2">
                            {{ __('RUN') }}
                        </label>
                        <!--end::Label-->
                        <!--begin::Select-->
                        <select class="form-select form-select-sm form-select-solid employee_role_select"
                                data-control="select2"
                                data-event-name="client.search.change.run_type"
                                data-event-name-unselect="client.search.change.run_type"
                                data-placeholder="{{__('Select an option')}}"
                                name="client_branch_run"
                                wire:model="client_branch_run"
                                data-hide-search="true">
                            <option></option>
                            @foreach(RunTypes::listData() as $status => $label)
                                <option value="{{ $status }}">
                                    {{ __($label)  }}
                                </option>
                            @endforeach
                        </select>
                        <!--end::Input-->
                    </div>
                </div>

                <div class="col-6 col-lg-2 mb-5">
                    <div class="form-group">
                        <!--begin::Label-->
                        <label for="branchAddress" class="fw-semibold fs-6 mb-2">
                            {{ __('Client Branch Address') }}
                        </label>
                        <!--end::Label-->
                        <!--begin::Input-->
                        <input type="text"
                               class="form-control form-control-sm form-control-solid"
                               id="clientBranchAddress"
                               name="client_branch_address"
                               wire:model="client_branch_address"
                               placeholder="{{ __('Type in an option') }}"
                               value="{{$this->getBranchAddress()}}">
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
            Livewire.on('client-branch.search', () => {
                window.LaravelDataTables['client-branches-table'].ajax.reload();
            });

            Livewire.on('clients.reset', () => {
                resetFormValues('#search-form');
                window.LaravelDataTables['client-branches-table'].ajax.reload();
            });
        });
    </script>
@endpush