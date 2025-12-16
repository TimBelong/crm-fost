@php use App\Enums\FileTypes; @endphp
<div class="col-lg-12">
    <div class="card">
        <div class="card-body">
            <div class="files-form-wrapper pb-3">
                <ul id="filesTabsNav" class="nav nav-tabs nav-line-tabs mb-5 fs-6">
                    <li class="nav-item">
                        <button class="nav-link active" data-bs-toggle="tab" data-bs-target="#kt_tab_pane_1">
                            {{ __('Main file') }}
                        </button>
                    </li>
                    <li class="nav-item">
                        <button class="nav-link" data-bs-toggle="tab" data-bs-target="#kt_tab_pane_2">
                            {{ __('Attachments') }}
                        </button>
                    </li>
                    <li class="nav-item">
                        <button class="nav-link" data-bs-toggle="tab" data-bs-target="#kt_tab_pane_3">
                            {{ __('Photos before') }}
                        </button>
                    </li>
                    <li class="nav-item">
                        <button class="nav-link" data-bs-toggle="tab" data-bs-target="#kt_tab_pane_4">
                            {{ __('Photos after') }}
                        </button>
                    </li>
                    <li class="nav-item">
                        <button class="nav-link" data-bs-toggle="tab" data-bs-target="#kt_tab_pane_5">
                            {{ __('Videos') }}
                        </button>
                    </li>
                </ul>

                <div class="tab-content" id="myTabContent">
                    <div class="tab-pane fade show active" id="kt_tab_pane_1" role="tabpanel">
                        <livewire:files.single-file-manager :file="$file" :fileType="FileTypes::ORDER" :key="'order-main-file-' . session()->getId()"/>
                    </div>
                    <div class="tab-pane fade" id="kt_tab_pane_2" role="tabpanel">
                        <livewire:files.files-manager :attachments="$attachments" :key="'order-attachments-' . session()->getId()"/>
                    </div>
                    <div class="tab-pane fade" id="kt_tab_pane_3" role="tabpanel">
                        <livewire:files.photo-gallery
                                :photos="$order->visitFilesBefore"
                                :type="FileTypes::ORDER_VISIT"
                                :status="'before'"
                                :relationId="$order->getId()"
                                :thumbnailSelector="'photos-thumbnail'"
                                :key="'order-photos-before-' . session()->getId()"/>
                    </div>
                    <div class="tab-pane fade" id="kt_tab_pane_4" role="tabpanel">
                        <livewire:files.photo-gallery
                                :photos="$order->visitFilesAfter"
                                :type="FileTypes::ORDER_VISIT"
                                :status="'after'"
                                :relationId="$order->getId()"
                                :thumbnailSelector="'photos-thumbnail'"
                                :key="'order-photos-after-' . session()->getId()"/>
                    </div>
                    <div class="tab-pane fade" id="kt_tab_pane_5" role="tabpanel">
                        <livewire:files.video-gallery
                                :order="$order"
                                :type="FileTypes::ORDER_VISIT"
                                :relationId="$order->getId()"
                                :key="'order-videos-' . session()->getId()"/>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@push('scripts')
    @include('pages.orders.livewire._scripts.lightbox')
@endpush