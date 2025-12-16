@php use App\Livewire\VisitsSchedule\SearchVisits; use App\Enums\VisitTypes; use Illuminate\Support\Facades\Auth; @endphp

@php
    /**
     * @var SearchVisits $this
     */
@endphp


<div class="card shadow-sm mb-10" wire:ignore.self>
    <div class="card-body">
        <div class="mb-3">
            <form id="search-form" action="#" wire:submit="search">
                <div class="row justify-content-between">
                    <div class="col-3 mb-5">
                        <div class="form-group">
                            <!--begin::Label-->
                            <label for="search_client_branch_select" class="required fw-semibold fs-6 mb-2">
                                {{ __('Branch') }}
                            </label>
                            <!--end::Label-->
                            <!--begin::Input-->
                            <select id='search_client_branch_select'
                                    class="form-control form-select form-select-solid"
                                    data-control="select2"
                                    data-placeholder="{{__('Select a branch')}}"
                                    data-route="{{ route('client.branches.list') }}"
                                    data-event-name="visit.search.change.client-branch"
                                    name="client_branch_id"
                                    wire:model="client_branch_id"
                                    data-hide-search="true">
                                @if($this->getClientBranchId() !== null)
                                    <option value="{{$this->getClientBranchId()}}" selected="selected">
                                        {{ $this->getBranchName() }}
                                    </option>
                                @else
                                    <option></option>
                                @endif
                            </select>
                            <!--end::Input-->
                        </div>
                    </div>

                    <div class="col-3 mb-5">
                        <div class="form-group">
                            <!--begin::Label-->
                            <label for="visit_type_select" class="fw-semibold fs-6 mb-2">
                                {{__('Visit type')}}
                            </label>
                            <!--end::Label-->
                            <!--begin::Input-->
                            <select id='visit_type_select'
                                    class="form-select form-select-solid"
                                    data-control="select2"
                                    data-placeholder="{{ __('Select an option') }}"
                                    data-event-name="visit.search.change.visit-type"
                                    wire:model="visit_type"
                                    name="visit_type"
                                    data-hide-search="true">
                                <option></option>
                                @foreach(VisitTypes::selectListData() as $type => $label)
                                    @if($this->getVisitType() === $type)
                                        <option value="{{ $type }}" selected>
                                            {{ __($label)  }}
                                        </option>
                                    @else
                                        <option value="{{ $type }}">
                                            {{ __($label)  }}
                                        </option>
                                    @endif
                                @endforeach
                            </select>
                            <!--end::Input-->
                            @error('visit_type')
                            <span class="text-danger">{{ $message }}</span> @enderror
                        </div>
                    </div>

                    @if(Auth::user()->hasAnyRole(['administrator', 'superadmin']))
                        <!--begin::Input group-->
                        <div class="col-3 mb-5" wire:ignore>
                            <div class="form-group">
                                <!--begin::Label-->
                                <label for="client_select" class="required fw-semibold fs-6 mb-2">
                                    {{__('Client')}}
                                </label>
                                <!--end::Label-->
                                <!--begin::Input-->
                                <select id='client_select'
                                        class="form-select form-select-solid"
                                        data-control="select2"
                                        data-placeholder="{{__('Select an option')}}"
                                        data-route="{{ route('clients.list') }}"
                                        data-event-name="visit.search.change.client-id"
                                        wire:model="client_id"
                                        name="client_id"
                                        data-hide-search="true">
                                    @if($this->getClientId())
                                        <option value="{{ $this->getClientId() }}" selected="selected">
                                            {{ $this->getClientName() }}
                                        </option>
                                    @endif
                                </select>
                                <!--end::Input-->
                                @error('type')
                                <span class="text-danger">{{ $message }}</span> @enderror
                            </div>
                        </div>
                        <!--end::Input group-->
                    @endif

                </div>
                <div class="row mt-3">
                    <div class="mx-auto">
                        <button type="submit" class="btn btn-primary">
                            <span class="indicator-label" wire:loading.remove>
                                {{__('Search')}}
                            </span>
                            <span class="indicator-progress" wire:loading>
                                {{__('Please wait...')}}
                                <span class="spinner-border spinner-border-sm align-middle ms-2"></span>
                            </span>
                        </button>
                        &nbsp;&nbsp;
                        <button class="btn btn-secondary m-btn m-btn--icon" wire:click="resetForm">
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
</div>