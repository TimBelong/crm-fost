
@php use App\Livewire\Forms\SupplierServicesForm; use App\Models\Comments ;use Illuminate\Support\Collection@endphp
@php
    /**
     * @var \App\Models\Comments[]|Collection $comments
     * @var Comments $comment
     * @var SupplierServicesForm $form
     */
@endphp
<div class="h-100" wire:ignore.self>
    <!--begin::Modal dialog-->
    <div class="mx-auto h-100">
        <div class="d-flex flex-column justify-content-between h-100">
            <div class="d-lfex flex-column">
                <!--begin::Info-->

                <div class="collapse show">
                    @if(is_null($comments) || $comments->isEmpty())
                        <div class="mb-10 mx-2">
                                <span class="text-gray-800 fs-7 fw-normal pt-1">
                                    {{ __('No comments yet.') }}
                                </span>
                        </div>
                    @else
                        @foreach($comments ?? [] as $comment)
                            <!--begin::Comment-->
                            <div id='commentsData' class="d-flex pb-4 position-relative ps-4 mb-10">
                                <div class="position-absolute h-100 w-4px bg-secondary rounded top-0 start-0"></div>
                                <!--begin::Wrapper-->
                                <div class="d-flex flex-column flex-row-fluid">
                                    <!--begin::Info-->
                                    <div class="d-flex align-items-center justify-content-between flex-wrap mb-0">
                                        <!--begin::Name-->
                                        <span class="text-gray-800 text-hover-primary fw-bold me-6">
                                                {{ $comment->user?->getEmail() ?? __('Anonymus') }}
                                            </span>
                                        <!--end::Name-->
                                        <!--begin::Date-->
                                        <span class="text-gray-400 fw-semibold fs-7">
                                                {{ $comment->created_at?->tz('Europe/Prague')->diffForHumans() }}
                                            </span>
                                        <!--end::Date-->
                                    </div>
                                    <!--end::Info-->
                                    <!--begin::Text-->
                                    <span class="text-gray-800 fs-7 fw-normal pt-1">
                                        {{ $comment->getContent() }}
                                    </span>
                                    <!--end::Text-->
                                </div>
                                <!--end::Wrapper-->
                            </div>
                            <!--end::Comment-->
                        @endforeach
                    @endif
                </div>
                <!--end::Info-->
                <!--begin::Form-->
                <fieldset>
                    <div class="d-flex align-items-center">
                        <!--begin::Input group-->
                        <div class="input-group">
                            <textarea type="text" class="form-control form-control-sm form-control-solid border ps-5"
                                      rows="1"
                                      name="comment" data-kt-autosize="true" wire:model="comment"
                                      placeholder="{{ __('Write your comment...') }}"></textarea>
                            <div class="input-group-append" style="margin-left: 10px">
                                <!--begin::Actions-->
                                <a class="btn btn-sm btn-primary" wire:click="addComment">
                                    <span class="indicator-label" wire:loading.remove>
                                            <span class="svg-icon svg-icon-muted">
                                                <svg width="24" height="24" viewBox="0 0 24 24" fill="none"
                                                     xmlns="http://www.w3.org/2000/svg">
                                            <path d="M15.43 8.56949L10.744 15.1395C10.6422 15.282 10.5804 15.4492 10.5651 15.6236C10.5498 15.7981 10.5815 15.9734 10.657 16.1315L13.194 21.4425C13.2737 21.6097 13.3991 21.751 13.5557 21.8499C13.7123 21.9488 13.8938 22.0014 14.079 22.0015H14.117C14.3087 21.9941 14.4941 21.9307 14.6502 21.8191C14.8062 21.7075 14.9261 21.5526 14.995 21.3735L21.933 3.33649C22.0011 3.15918 22.0164 2.96594 21.977 2.78013C21.9376 2.59432 21.8452 2.4239 21.711 2.28949L15.43 8.56949Z"
                                                  fill="currentColor"/>
                                            <path opacity="0.3"
                                                  d="M20.664 2.06648L2.62602 9.00148C2.44768 9.07085 2.29348 9.19082 2.1824 9.34663C2.07131 9.50244 2.00818 9.68731 2.00074 9.87853C1.99331 10.0697 2.04189 10.259 2.14054 10.4229C2.23919 10.5869 2.38359 10.7185 2.55601 10.8015L7.86601 13.3365C8.02383 13.4126 8.19925 13.4448 8.37382 13.4297C8.54839 13.4145 8.71565 13.3526 8.85801 13.2505L15.43 8.56548L21.711 2.28448C21.5762 2.15096 21.4055 2.05932 21.2198 2.02064C21.034 1.98196 20.8409 1.99788 20.664 2.06648Z"
                                                  fill="currentColor"/>
                                            </svg>
                                            </span>
                                        <!--end::Svg Icon-->
                                    </span>
                                    <span class="indicator-progress" wire:loading>
                                        <span class="spinner-border spinner-border-sm align-middle"></span>
                                    </span>
                                </a>
                                <!--end::Actions-->
                            </div>
                        </div>
                        <!--end::Input group-->
                    </div>
                </fieldset>
                <!--end::Comment form-->
            </div>
        </div>
    </div>
</div>