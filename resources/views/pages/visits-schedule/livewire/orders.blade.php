@php use App\Enums\FileTypes; use App\Enums\PhotoStatuses; use App\Models\Orders; @endphp
<div class="row mb-10" wire:ignore.self>
    <div class="col-lg-12">
        <div class="card">
            <div class="card-header px-2 min-h-40px">
                <h4 class="card-title">
                    {{ __('Order number') }} : {{ $order->getOrderNumber() }}
                    @if (Auth::user()->hasAnyRole(['administrator', 'superadmin']))
                        <a href="{{ route('orders.update', $order) }}"
                           class="btn btn-icon btn-sm btn-light-primary ms-2 px-2 py-1">
                            <i class="bi bi-pencil-fill"></i>
                        </a>
                    @endif
                    <button class="btn btn-icon btn-sm btn-light-primary ms-2 px-2 py-1"
                            data-bs-toggle="modal"
                            data-bs-target="#kt_modal_update_order_until_date_{{ $order->getId() }}">
                        <span class="fa fa-calendar-alt"></span>
                    </button>
                </h4>
            </div>
            <div class="card-body p-2">
                <div class="row">
                    <div class="col-xl-6">
                        <div class="row">
                            <div class="col-12">
                                <h3 class="fw-semibold fs-12 border-bottom border-primary border-2 pb-2 d-flex align-items-center">
                                    <div class="me-1">
                                        {{ __('Photos before') }}
                                    </div>
                                    <livewire:files.upload-form :relationId="$order->getId()"
                                                                :fileType="FileTypes::ORDER_VISIT"
                                                                :relationType="getClassName(Orders::class)"
                                                                :relationFiles="'visitFilesBefore'"
                                                                :orderStatus="PhotoStatuses::BEFORE"
                                                                :thumbnailSelector="'photos-thumbnail'"
                                                                :container="'#carousel-' . FileTypes::ORDER_VISIT . '-' . $order->getId() . '-' . PhotoStatuses::BEFORE">
                                    </livewire:files.upload-form>
                                </h3>
                                <div>
                                    @include('pages/apps/photos/_partials/files-gallery', [
                                        'files' => $order->visitFilesBefore, 
                                        'relationId' => $order->getId(), 
                                        'type' => FileTypes::ORDER_VISIT, 
                                        'status' => PhotoStatuses::BEFORE, 
                                        'thumbnailSelector' => 'photos-thumbnail'])
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-12">
                                <h3 class="fw-semibold fs-12 border-bottom border-primary border-2 pb-2 d-flex align-items-center">
                                    <div class="me-1">
                                        {{ __('Photos after') }}
                                    </div>
                                    <livewire:files.upload-form :relationId="$order->getId()"
                                                                :fileType="FileTypes::ORDER_VISIT"
                                                                :relationType="getClassName(Orders::class)"
                                                                :relationFiles="'visitFilesAfter'"
                                                                :orderStatus="PhotoStatuses::AFTER"
                                                                :thumbnailSelector="'photos-thumbnail'"
                                                                :container="'#carousel-' . FileTypes::ORDER_VISIT . '-' . $order->getId() . '-' . PhotoStatuses::AFTER">
                                    </livewire:files.upload-form>
                                </h3>
                                <div wire:ignore.self>
                                    @include('pages/apps/photos/_partials/files-gallery', [
                                        'files' => $order->visitFilesAfter, 
                                        'relationId' => $order->getId(), 
                                        'type' => FileTypes::ORDER_VISIT, 
                                        'status' => PhotoStatuses::AFTER, 
                                        'thumbnailSelector' => 'photos-thumbnail'])
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-xl-6">
                        <livewire:orders.files :order="$order" :file="$order->file"
                                               :attachments="$order->attachments"></livewire:orders.files>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
