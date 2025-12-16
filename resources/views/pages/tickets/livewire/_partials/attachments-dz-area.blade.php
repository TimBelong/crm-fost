@php use App\Enums\FileTypes; @endphp
        <!--begin::Input group-->
<div class="form-group row">
    <div class="card-header d-flex align-items-center justify-content-start px-3">
        <!--begin::Label-->
        <h4 class="card-title me-5">{{ __('Attachments files') }}:</h4>
        <!--end::Label-->
    </div>
    <!--end::Col-->
</div>
<!--end::Input group-->
<!--begin::Dropzone-->
<div class="row mb-5">
    <div col-lg-12>
        <div id="dropzonejs_multiple_file_upload" class="dropzone"
             data-plugin="dropzone"
             data-upload-route="{{ route('files.store') }}"
             data-file-type="{{ FileTypes::TICKET }}"
             data-complete-event="tickets.file.attachments.uploaded"
             data-block-ui-selector="#ticket-attachments-block-ui-target">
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

@if ($attachments)
    <livewire:files.files-manager :attachments="$attachments" :key="'ticket-attachments-' . session()->getId()"/>
@endif