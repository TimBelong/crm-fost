@php
    use App\Enums\FileTypes;use App\Enums\PhotoStatuses;use App\Livewire\Forms\VisitForm;use App\Models\Clients;use App\Models\Orders;use App\Models\VisitsSchedule;use Illuminate\Support\Facades\Auth;use Yiisoft\Json\Json;
@endphp
@php
    /**
     * @var Clients $client
     * @var VisitForm $form
     * @var VisitsSchedule $visit
     * @var VisitsSchedule $originalVisit
     * @var array $visitOrders
     */
@endphp

<div wire:ignore.self>
    <div id="visit-details-block" class="row">
        @include('pages/visits-schedule._partials._visit-details', ['visit' => $visit, 'originalVisit' => $originalVisit])
    </div>

    <div class="row mb-10">
        <div class="col-lg-12">
            <div class="card mb-10">
                <div class="card-header px-2 min-h-40px">
                    <h4 class="card-title">
                        {{ __('Out of order photos') }}
                        <livewire:files.upload-form :relationId="$originalVisit->getId()"
                                                    :fileType="FileTypes::VISIT"
                                                    :relationType="getClassName(VisitsSchedule::class)"
                                                    :relationFiles="'outOfOrderFiles'"
                                                    :orderStatus="PhotoStatuses::OUT_OF_ORDER"
                                                    :thumbnailSelector="'out-of-order-thumbnail'"
                                                    :container="'#carousel-' . FileTypes::OUT_OF_ORDER . '-' . $originalVisit->getId() . '-' . PhotoStatuses::OUT_OF_ORDER">
                        </livewire:files.upload-form>
                    </h4>
                </div>
                <div class="card-body p-2">
                    @include('pages/apps/photos/_partials/files-gallery', [
                            'files' => $originalVisit->outOfOrderFiles->merge($visit->outOfOrderFiles),
                             'relationId' => $originalVisit->getId(),
                             'type' => FileTypes::VISIT,
                             'status' => PhotoStatuses::OUT_OF_ORDER,
                             'thumbnailSelector' => 'out-of-order-thumbnail',
                             ])
                </div>
            </div>
            <div class="card">
                <div class="card-header px-2 min-h-40px">
                    <h4 class="card-title">
                        {{ __('Visit photos') }}
                        <livewire:files.upload-form :relationId="$originalVisit->getId()"
                                                    :fileType="FileTypes::VISIT"
                                                    :relationType="getClassName(VisitsSchedule::class)"
                                                    :relationFiles="'visitFiles'"
                                                    :orderStatus="PhotoStatuses::VISIT"
                                                    :thumbnailSelector="'visit-photos-thumbnail'"
                                                    :container="'#carousel-' . FileTypes::VISIT . '-' . $originalVisit->getId() . '-' . PhotoStatuses::VISIT">
                        </livewire:files.upload-form>
                    </h4>
                </div>
                <div class="card-body p-2">
                    @include('pages/apps/photos/_partials/files-gallery', [
                            'files' => $originalVisit->visitFiles->merge($visit->visitFiles),
                             'relationId' => $originalVisit->getId(),
                             'type' => FileTypes::VISIT,
                             'status' => PhotoStatuses::VISIT,
                             'thumbnailSelector' => 'visit-photos-thumbnail',
                             ])
                </div>
            </div>
        </div>
    </div>
    <h3 class="text-center">
        {{ __('Orders') }}
    </h3>

    @foreach($originalVisit->activeOrdersWithParent() as $order)
        <livewire:visits-schedule.orders :order="$order" lazy/>
        <livewire:visits-schedule.edit-order-date-modal :order="$order"/>
    @endforeach
    <livewire:visits-schedule.update-visit-details-modal :company="$visit->company"/>
    <livewire:visits-schedule.extend-visit-modal :company="$visit->company"/>
    <livewire:comments.modal/>
</div>
@push('scripts')
    @include('pages/apps/photos/_scripts/init-fslightbox')
    <script>
        document.addEventListener('livewire:init', function () {
            Livewire.on('success', function (e) {
                $('#kt_modal_update_visit').modal('hide');
                $('#kt_modal_extend_visit').modal('hide');
                $('.kt_modal_update_order_until_date').modal('hide');
                if (e[1] !== undefined) {
                    $('#visit-details-block').html(e[1].view);
                }
            });

            Livewire.on('print-pdf', ({ url }) => {
                const win = window.open(url, '_blank', 'noopener,noreferrer');
                if (win) {
                    win.opener = null;
                    try { win.focus(); } catch (_) {}
                }
            });
        });

        $(document).ready(function () {
            const modal = document.querySelector('#kt_modal_update_visit');

            modal.addEventListener('shown.bs.modal', (e) => {
                Livewire.dispatch('modal.update.visit', [e.relatedTarget.getAttribute('data-visit-id'), {{ $visit->company->getId()}}]);
            });

            const extendModal = document.querySelector('#kt_modal_extend_visit');

            extendModal.addEventListener('shown.bs.modal', (e) => {
                Livewire.dispatch('modal.extend.visit', [e.relatedTarget.getAttribute('data-visit-id'), {{ $visit->company->getId()}}]);
            });

            var orderLightboxes = {};
            var orders = {!! $visitOrders !!};

            console.log(orders);

            orders.forEach(function (order) {
                orderLightboxes[order.id] = {
                    "before": new FsLightbox(),
                    "after": new FsLightbox(),
                    "order_report": new FsLightbox()
                };

                orderLightboxes[order.id].before = initFsLightbox(orderLightboxes[order.id].before, order.visit_photos.before, $('.photos-thumbnail'));
                orderLightboxes[order.id].after = initFsLightbox(orderLightboxes[order.id].after, order.visit_photos.after, $('.photos-thumbnail'));
                orderLightboxes[order.id].order_report = initFsLightbox(orderLightboxes[order.id].order_report, order.order_report, $('.photos-thumbnail'));
            });

            $('body').on('click', '.photos-thumbnail', function (e) {
                var type = $(this).data('type');
                var relationId = $(this).data('relation-id');
                var sourceIndex = !isEmpty($(this).data('source-index')) ? $(this).data('source-index') : 0;
                orderLightboxes[relationId][type].open(sourceIndex);
            });

            document.addEventListener('files-uploaded-{{FileTypes::ORDER_VISIT}}', function (e) {
                orderLightboxes[e.detail.relationId][e.detail.orderStatus] = new FsLightbox();
                orderLightboxes[e.detail.relationId][e.detail.orderStatus] = initFsLightbox(
                    orderLightboxes[e.detail.relationId][e.detail.orderStatus],
                    e.detail.sources,
                    $('.photos-thumbnail')
                );
            });


            var visitLightbox = new FsLightbox();
            visitLightbox = initFsLightbox(visitLightbox, {!! Json::encode($originalVisit->visitFilesUrls()) !!}, $('.visit-photos-thumbnail'));

            $('body').on('click', '.visit-photos-thumbnail', function () {
                var sourceIndex = !isEmpty($(this).data('source-index')) ? $(this).data('source-index') : 0;
                visitLightbox.open(sourceIndex);
            });

            document.addEventListener('files-uploaded-{{FileTypes::VISIT}}', function (e) {
                visitLightbox = new FsLightbox();
                visitLightbox.props.sources = e.detail.sources;
                visitLightbox.props.type = 'image';
            });

            console.log({!! Json::encode($originalVisit->outOfOrderFilesUrls()) !!});
            var outOfOrderLightbox = new FsLightbox();
            outOfOrderLightbox = initFsLightbox(outOfOrderLightbox, {!! Json::encode($originalVisit->outOfOrderFilesUrls()) !!}, $('.out-of-order-thumbnail'));


            $('body').on('click', '.out-of-order-thumbnail', function () {
                var sourceIndex = !isEmpty($(this).data('source-index')) ? $(this).data('source-index') : 0;
                console.log(sourceIndex);
                outOfOrderLightbox.open(sourceIndex);
            });

            document.addEventListener('files-uploaded-{{FileTypes::OUT_OF_ORDER}}', function (e) {
                outOfOrderLightbox = new FsLightbox();
                outOfOrderLightbox.props.sources = e.detail.sources;
                outOfOrderLightbox.props.type = 'image';
            });


            $('.approve-checkbox').on('change', function () {
                var visitId = {{ $visit->getId() }};
                var approvedBy = $(this).val();
                var isApproved = $(this).is(':checked');
                var url = '{{ route('visits-schedule.approve', ['visitId' => $visit->getId()]) }}';
                $.ajax({
                    url: url,
                    type: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': "{{ csrf_token() }}"
                    },
                    data: {
                        visitId: visitId,
                        approvedBy: approvedBy,
                        isApproved: isApproved
                    },
                    success: function (response) {
                        toastr.success(response.message);
                    },
                    error: function (response) {
                        toastr.error(response.responseJSON.message);
                    }
                });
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
