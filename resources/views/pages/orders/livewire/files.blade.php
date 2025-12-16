@php
    use App\Enums\FileTypes;use App\Enums\PhotoStatuses;use App\Models\Files;use App\Models\Orders;
@endphp
@php
    /**
     * @var Orders $order
     */
@endphp
<div class="files-form-wrapper pb-3">
    <ul id="filesTabsNav{{ $order->getId() }}" class="nav nav-tabs nav-line-tabs mb-2 fs-6">
        <li class="nav-item">
            <button class="nav-link active" data-bs-toggle="tab" data-bs-target="#kt_tab_pane_1_{{ $order->getId() }}">
                {{ __('Main file') }}
            </button>
        </li>
        <li class="nav-item">
            <button class="nav-link" data-bs-toggle="tab" data-bs-target="#kt_tab_pane_2_{{ $order->getId() }}">
                {{ __('Attachments') }}
            </button>
        </li>
        <li class="nav-item">
            <button class="nav-link" data-bs-toggle="tab" data-bs-target="#kt_tab_pane_3_{{ $order->getId() }}">
                {{ __('Report') }}
            </button>
        </li>

        @if($order->file)
            <button class="btn btn-icon btn-sm me-2"
                    data-module="comments"
                    data-record-id="{{ $order->file?->getId() }}"
                    data-record-instance="{{ getClassName(Files::class) }}">
                <i class="bi bi-chat-square-text-fill"></i>
            </button>
        @endif
    </ul>
    <div class="tab-content" id="myTabContent{{ $order->getId() }}">
        <div class="tab-pane fade show active" id="kt_tab_pane_1_{{ $order->getId() }}" role="tabpanel">
            @if($order->file)
                <livewire:files.single-file-manager :file="$order->file" :fileType="FileTypes::ORDER"
                                                    :key="'order-main-file-' . session()->getId()"/>
            @else
                <div class="d-flex justify-content-center mt-10">
                    <img src="{{ asset('assets/media/product/6.png') }}" alt="No File" class="img-fluid">
                </div>
            @endif
        </div>
        <div class="tab-pane fade" id="kt_tab_pane_2_{{ $order->getId() }}" role="tabpanel">
            <livewire:files.files-manager :attachments="$attachments" :key="'order-attachments-' . session()->getId()"/>
        </div>
        <div class="tab-pane fade" id="kt_tab_pane_3_{{ $order->getId() }}" role="tabpanel">
            <livewire:files.upload-form :relationId="$order->getId()"
                                        :fileType="FileTypes::ORDER_REPORT"
                                        :relationType="getClassName(Orders::class)"
                                        :relationFiles="'reports'"
                                        :orderStatus="PhotoStatuses::ORDER_REPORT"
                                        :thumbnailSelector="'reports-thumbnail'"
                                        :container="'#carousel-' . FileTypes::ORDER_REPORT . '-' . $order->getId() . '-' . PhotoStatuses::ORDER_REPORT">
            </livewire:files.upload-form>
            @if($order->hasReports())
                @include('pages/apps/photos/_partials/files-gallery', [
                  'files' => $order->reports,
                  'relationId' => $order->getId(),
                  'type' => FileTypes::ORDER_REPORT,
                  'status' => PhotoStatuses::ORDER_REPORT,
                  'thumbnailSelector' => 'reports-thumbnail'])
            @endif
        </div>
    </div>
</div>