@php use App\Livewire\Forms\InvoicesForm; @endphp
@php
    /**
     * @var InvoicesForm $form
     */
@endphp
<div class="card">
    <div class="card-header px-2">
        <div class="card-title">
            <h2>
                {{__('Materials')}}
            </h2>
        </div>
    </div>
    <div class="card-body">
        <div class="row">
            <div class="col-lg-12">
                <div class="fv-row col-lg-12">
                    <!--begin::Label-->
                    <label for="invoice_materials_select"
                           class="fw-semibold fs-7 mb-3 text-nowrap col-4">
                        {{__('Materials')}}:
                    </label>
                    <!--end::Label-->
                    <!--begin::Input-->
                    <select id='invoice_materials_select'
                            class="form-select form-select-sm form-select-solid col-8 @if($form->getLocked()) disabled-item @endif"
                            data-control="select2"
                            data-placeholder="{{__('Select an option')}}"
                            data-route="{{ route('materials.list') }}"
                            data-event-name="invoice.select.materials"
                            data-event-name-unselect="invoice.unselect.materials"
                            name="form.materials_id"
                            multiple="multiple"
                            data-hide-search="true">
                        @foreach($form->getMaterialsId() ?? [] as $material)
                            <option value="{{ Arr::get($material, 'id') }}" selected>
                                {{ Arr::get($material, 'text') }}
                            </option>
                        @endforeach
                    </select>
                    <!--end::Input-->
                    @error('form.materials_id')
                    <span class="text-danger">{{ $message }}</span>
                    @enderror
                </div>
            </div>
        </div>

        <div class="row">
            <div class="col-lg-12">
                <div class="card-body overflow-auto px-2 col-12">
                    <table class="table align-middle table-row-dashed fs-6 gy-2 dataTable no-footer text-gray-600 fw-semibold">
                        <thead class="text-start text-muted fw-bold fs-7 text-uppercase gs-0 text-nowrap">
                        <tr>
                            <th class="fw-bold">{{ __('Name') }}</th>
                            <th class="fw-bold">{{__('Package size')}}</th>
                            <th class="fw-bold">{{__('Package price')}}</th>
                            <th class="fw-bold">{{__('Final price')}}</th>
                            <th class="fw-bold">{{ __('Quantity') }}</th>
                            <th class="fw-bold text-center">{{__('Summary')}}</th>
                        </tr>
                        </thead>
                        <tbody>
                        @if($form->materials !== null && count($form->materials) > 0)
                            @foreach ($form->materials as $index => $material)
                                @include('pages.invoices.livewire._partials.invoice_materials', ['index' => $index, 'material' => $material])
                            @endforeach
                        @else
                            <tr>
                                <td colspan="7"
                                    class="text-center pt-10">{{ __('No material added yet') }}
                                </td>
                            </tr>
                        @endif
                        </tbody>
                    </table>
                    <div class="d-flex align-items-center justify-content-end pt-10">
                        <h2 class="me-20">
                            {{__('Total') }}:
                        </h2>
                        <h2>{{ $this->calculateTotalMaterials() }}</h2>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>