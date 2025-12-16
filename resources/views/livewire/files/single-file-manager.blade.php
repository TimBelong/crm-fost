@php use App\Models\Files; @endphp
@php
/**
    * @var Files $file
 */
@endphp
<div>
    @if ($label)
        <h5 class="mb-3">{{ $label }}</h5>
    @endif
    @if ($file)
        @if ($file->isPdf())
            <div class="file-card card h-100 position-relative">
                <div class="card-body p-0 position-relative">
                    <div class="rounded-3 overflow-hidden shadow-sm">
                        <embed src="{{e($file->getFullUrl())}}" type="application/pdf" height="600px" width="100%">
                    </div>
                </div>
                <div class="drag-icon position-absolute top-10 end-0 m-3 mt-15 drag-handle d-flex align-items-center justify-content-center rounded-2"
                     draggable="true"
                     x-data
                     x-on:dragstart="
                        $event.dataTransfer.setData('DownloadURL', `application/octet-stream:{{ $file->getFullUrl() }}`);
                        $event.dataTransfer.setData('text/uri-list', '{{ $file->getFullUrl() }}');
                        $event.dataTransfer.setData('text/plain', '{{ $file->getFullUrl() }}');
                        $el.classList.add('dragging');
                        $el.closest('.file-card').classList.add('card-dragging');
                     "
                     x-on:dragend="
                        $el.classList.remove('dragging');
                        $el.closest('.file-card').classList.remove('card-dragging');
                     "
                >
                    <i class="fas fa-arrows-alt"></i>
                </div>
            </div>
        @elseif ($file->isImage())
            <div class="file-card card h-100 position-relative">
                <div class="card-body p-0 position-relative">
                    <div class="image-container rounded-3 overflow-hidden shadow-sm">
                        <img src="{{ $file->getFullUrl() }}" alt="{{ $file->getName() }}" class="w-100 h-auto d-block"/>
                    </div>
                </div>
                <div class="drag-icon position-absolute top-0 end-0 m-3 drag-handle d-flex align-items-center justify-content-center rounded-2"
                     draggable="true"
                     x-data
                     x-on:dragstart="
                        $event.dataTransfer.setData('DownloadURL', `application/octet-stream:{{ $file->getFullUrl() }}`);
                        $event.dataTransfer.setData('text/uri-list', '{{ $file->getFullUrl() }}');
                        $event.dataTransfer.setData('text/plain', '{{ $file->getFullUrl() }}');
                        $el.classList.add('dragging');
                        $el.closest('.file-card').classList.add('card-dragging');
                     "
                     x-on:dragend="
                        $el.classList.remove('dragging');
                        $el.closest('.file-card').classList.remove('card-dragging');
                     "
                >
                    <i class="fas fa-arrows-alt"></i>
                </div>
            </div>
        @endif
    @else
        <div class="d-flex justify-content-center mt-10">
            <img src="{{ asset('assets/media/product/6.png') }}" alt="No File" class="img-fluid">
        </div>
    @endif
</div> 