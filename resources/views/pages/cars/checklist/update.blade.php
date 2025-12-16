@php  use App\Enums\FileTypes;use App\Enums\PhotoStatuses;use App\Models\CarControls;use Yiisoft\Json\Json; use Illuminate\Support\Facades\Auth; @endphp
@php
    /**
     * @var CarControls $checkList
     */
@endphp
<x-default-layout>

    @section('title')
        {{ __('Car checklist') }}
    @endsection

    <div class="col-lg-5 col-md-6 mb-4">
        <div class="card">
            <div class="card-header">
                <h3 class="card-title"></h3>
                <div class="card-toolbar">
                    @if (Auth::user()->hasAnyRole(['administrator', 'superadmin']))
                        <button class="btn btn-icon btn-sm btn-light-primary me-2"
                                data-module="comments"
                                data-record-id="{{ $checkList->getId() }}"
                                data-record-instance="{{ getClassName($checkList::class) }}">
                            <i class="bi bi-chat-square-text-fill"></i>
                        </button>
                    @endif
                </div>
            </div>

            <div class="card-body">
                <!--begin::Scroll-->
                <table class="table table-striped table-bordered">
                    <tr>
                        <th>
                            <h3 class="fw-semibold fs-6 mb-2">
                                {{ __('Brand') }}
                            </h3>
                        </th>
                        <td>
                            {{$car->getLabel()}}
                        </td>
                    </tr>
                    <tr>
                        <th>
                            <h3 class="fw-semibold fs-6 mb-2">
                                {{ __('Number') }}
                            </h3>
                        </th>
                        <td>
                            {{ $car->getnumber() }}
                        </td>
                    </tr>

                </table>
            </div>
        </div>

    </div>

    <livewire:comments.modal></livewire:comments.modal>

    <div class="card">
        <div class="card-header">
            <h4 class="card-title">
                {{ __('Car photos') }}
                &nbsp;
                <livewire:files.upload-form :relationId="$checkList->getId()"
                                            :fileType="FileTypes::CAR_CONTROL"
                                            :relationType="getClassName(CarControls::class)"
                                            :relationFiles="'controlFiles'"
                                            :orderStatus="PhotoStatuses::CAR_CONTROL"
                                            :thumbnailSelector="'car-photos-thumbnail'"
                                            :container="'#carousel-' . FileTypes::CAR_CONTROL . '-' . $checkList->getId() . '-' . PhotoStatuses::CAR_CONTROL">
                </livewire:files.upload-form>
            </h4>
        </div>
        <div class="card-body">
            @include('pages/apps/photos/_partials/files-gallery', [
                    'files' => $checkList->controlFiles,
                     'relationId' => $checkList->getId(),
                     'type' => FileTypes::CAR_CONTROL,
                     'status' => PhotoStatuses::CAR_CONTROL,
                     'thumbnailSelector' => 'car-photos-thumbnail',
                     ])
        </div>
    </div>

    @push('scripts')
        @include('pages/apps/photos/_scripts/init-fslightbox')
        <script>
            $(document).ready(function () {
                var carLightbox = new FsLightbox();
                carLightbox = initFsLightbox(carLightbox, {!! Json::encode($checkList->controlFilesUrls()) !!}, $('.car-photos-thumbnail'));
                $('body').on('click', '.car-photos-thumbnail', function () {
                    var sourceIndex = !isEmpty($(this).data('source-index')) ? $(this).data('source-index') : 0;
                    carLightbox.open(sourceIndex);
                });
                document.addEventListener('files-uploaded-{{FileTypes::CAR_CONTROL}}', function (e) {
                    carLightbox = new FsLightbox();
                    carLightbox.props.sources = e.detail.sources;
                    carLightbox.props.type = 'image';
                });
                $('body').on('click', 'i.delete-record-btn', function (e) {
                    e.preventDefault();
                    Swal.fire({
                        text: "{{ __('Are you sure you want to delete image?') }}",
                        icon: "warning",
                        showCancelButton: true,
                        confirmButtonText: "{{ __('Yes, delete it!') }}",
                        cancelButtonText: "{{ __('No, cancel!') }}",
                        customClass: {
                            confirmButton: "btn btn-primary",
                            cancelButton: "btn btn-active-light"
                        }
                    }).then(function (result) {
                        if (result.isConfirmed) {
                            let recordId = $(e.target).data('record-id');
                            let recordInstance = $(e.target).data('record-instance');
                            let domInstance = $(e.target).data('dom-instance');
                            $.ajax({
                                url: '{{ route('delete.record') }}',
                                type: 'POST',
                                headers: {
                                    'X-CSRF-TOKEN': "{{ csrf_token() }}"
                                },
                                data: {
                                    recordId: recordId,
                                    recordInstance: recordInstance
                                },
                                success: function (response) {
                                    if (response.success) {
                                        toastr.success(response.message);
                                        if (!isEmpty(domInstance)) {
                                            $(domInstance).remove();
                                            Livewire.dispatch('photo-deleted');
                                        }
                                    } else {
                                        toastr.error(response.message);
                                    }
                                },
                                error: function (response) {
                                    toastr.error(response.responseJSON.message);
                                }
                            });
                        }
                    });
                })
            })
        </script>
    @endpush
</x-default-layout>