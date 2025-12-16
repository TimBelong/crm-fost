@php use App\Livewire\Forms\SupplierServicesForm;use App\Models\Clients; @endphp
@php
    /**
     * @var \App\Models\Comments[]|\Illuminate\Support\Collection $comments
     * @var \App\Models\Comments $comment
     * @var SupplierServicesForm $form
     */
@endphp
<div class="px-5 h-100" wire:ignore.self>
    <!--begin::Modal dialog-->
    <div class="mx-auto h-100">
        <div class="d-flex flex-column justify-content-between h-100">
            <div class="d-lfex flex-column">
                <div class="px-2">
                    @include('livewire.comments.list', ['container' => 'section'])
                </div>
                <!--begin::Comment form-->
                @include('livewire.comments.form', ['container' => 'section'])
                <!--end::Comment form-->
            </div>
        </div>
    </div>
</div>
@push('scripts')
    @include('livewire.comments._scripts.delete-confirmation', ['container' => 'section'])
@endpush