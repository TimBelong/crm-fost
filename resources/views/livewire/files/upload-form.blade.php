<div wire:ignore.self>
    <!--begin::Form-->
    <form class="form ms-1 p-0" action="#" method="post">
        <!--begin::Input group-->
        <div class="form-group">
            <!--begin::Dropzone-->
            <div class="dropzone dropzone-queue" data-dropzone-type="button"
                data-relation-id="{{ $relationId }}"
                data-file-type="{{ $fileType }}"
                data-relation-type="{{ $relationType }}"
                data-relation-files="{{ $relationFiles }}"
                data-thumbnail-selector="{{ $thumbnailSelector }}"
                data-order-status="{{ $orderStatus ?? '' }}"
                 id="dzjs_{{ $relationId }}_{{ $fileType }}_{{ $orderStatus ?? 'nonstatus' }}">
                <!--begin::Controls-->
                <div class="dropzone-panel mb-0">
                    <button type="submit" class="dropzone-select btn btn-sm btn-primary text-nowrap px-2 py-1">
                        <span class="indicator-label">
                                <span class="fa fa-upload"></span>
                        </span>
                        <span class="indicator-progress d-none">
                                <span class="spinner-border spinner-border-sm align-middle"></span>
                        </span>
                    </button>
                </div>
                <!--end::Controls-->
            </div>
            <!--end::Dropzone-->
        </div>
    </form>
    <!--end::Form-->
</div>