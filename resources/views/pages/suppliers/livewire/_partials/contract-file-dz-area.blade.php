@php use App\Enums\FileTypes;use App\Models\Files; @endphp
@php
    /**
     * @var Files $contractFile
     */
@endphp
        <!--begin::Form-->
<form class="form" action="#" method="post">
    <!--begin::Dropzone-->
    <div class="row mb-5">
        <div class="col-lg-12">
            <div id="dropzonejs_file_upload"
                 class="dropzone"
                 data-plugin="dropzone"
                 data-upload-route="{{ route('files.store') }}"
                 data-file-type="{{ FileTypes::SUPPLIER_CONTRACT }}"
                 data-complete-event="supplier.contract-file.uploaded"
                 data-after-complete-event="files.contract.uploaded"
                 data-block-ui-selector="#supplier-file-block-ui-target">
                <!--begin::Message-->
                <div class="dz-message needsclick">
                    <i class="ki-duotone ki-file-up fs-3x text-primary">
                        <span class="path1"></span>
                        <span class="path2"></span>
                    </i>
                    <!--begin::Info-->
                    <div class="ms-4">
                        <h3 class="fs-5 fw-bold text-gray-900 mb-1">
                            {{ __('Drop files here or click to upload.') }}
                        </h3>
                        <span class="fs-7 fw-semibold text-gray-500">
                    {{ __('Max file size:') }} 30MB
                </span>
                    </div>
                    <!--end::Info-->
                </div>
            </div>
        </div>
    </div>
    <!--end::Dropzone-->
</form>
<!--end::Form-->
@if($contractFile)
    <livewire:files.single-file-manager 
        :file="$contractFile" 
        :fileType="FileTypes::SUPPLIER_CONTRACT"
        :key="'supplier-contract-file-' . (session()->getId())"
    />
@endif