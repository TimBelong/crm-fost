@php use App\Livewire\Forms\SupplierServicesForm;use App\Models\Comments;use Illuminate\Support\Collection; @endphp
@php
    /**
     * @var Comments[]|Collection $comments
     * @var Comments $comment
     * @var SupplierServicesForm $form
     */
@endphp
<div class="modal fade" id="kt_modal_comments" tabindex="-1" aria-hidden="true" wire:ignore.self>
    <!--begin::Modal dialog-->
    <div class="modal-dialog modal-dialog-centered mw-650px">
        <!--begin::Modal content-->
        <div class="modal-content">
            <!--begin::Modal header-->
            <div class="modal-header" id="kt_modal_comments_header">
                <!--begin::Modal title-->
                <h2 class="fw-bold">
                    {{ __('Notes') }}
                </h2>
                <!--end::Modal title-->
                <!--begin::Close-->
                <div class="btn btn-icon btn-sm btn-active-icon-primary" data-bs-dismiss="modal" aria-label="Close">
                    {!! getIcon('cross','fs-1') !!}
                </div>
                <!--end::Close-->
            </div>
            <!--end::Modal header-->
            <!--begin::Modal body-->
            <div class="modal-body">
                <!--begin::Info-->
                <div class="mb-6">
                    @include('livewire.comments.list', ['container' => 'modal'])
                </div>
                <!--end::Info-->
                <!--begin::Comment form-->
                @include('livewire.comments.form', ['container' => 'modal'])
                <!--end::Comment form-->
            </div>
            <!--end::Modal body-->
        </div>
        <!--end::Modal content-->
    </div>
    <!--end::Modal dialog-->
</div>
@push('scripts')
    @include('livewire.comments._scripts.delete-confirmation', ['container' => 'modal'])
    <script>
        $(document).ready(function () {
            var commentsModal = new bootstrap.Modal(document.getElementById('kt_modal_comments'), {
                keyboard: false
            })

            var commentsModalEl = document.getElementById('kt_modal_comments');

            $('body').on('click', 'i[data-module=comments], button[data-module=comments]', function () {
                commentsModalEl.setAttribute('data-record-id', $(this).data('record-id'));
                commentsModalEl.setAttribute('data-record-instance', $(this).data('record-instance'));
                commentsModal.show()
            })

            commentsModalEl.addEventListener('shown.bs.modal', (e) => {
                Livewire.dispatch('modal.comments.open', [
                    e.target.getAttribute('data-record-id'),
                    e.target.getAttribute('data-record-instance')
                ]);
            });

            commentsModalEl.addEventListener('hide.bs.modal', (e) => {
                Livewire.dispatch('modal.comments.close');
            });
        })
    </script>
@endpush