@php use App\Models\Files; @endphp
@php
    /**
        * @var Files $pdf
        * @var Files $image
        * @var Files $attachment
     */
@endphp

<div>
    @if ($zipMessage)
        <div class="alert alert-{{ $zipMessageType === 'success' ? 'success' : 'danger' }} mt-2 mb-4">
            {{ $zipMessage }}
        </div>
    @endif
    <!-- Controls -->
    <div class="card controls-card mb-4">
        <div class="card-body px-2 py-2">
            <div class="d-flex justify-content-between align-items-center">
                <div class="d-flex align-items-center gap-2">
                    <button type="button"  class="btn btn-outline btn-outline-dashed btn-outline-primary btn-sm cursor-pointer px-2 py-1" wire:click="selectAll"
                            wire:loading.attr="disabled" wire:target="downloadZip">
                        <i class="fas fa-check-square me-1"></i>
                        {{ __('Select All') }}
                    </button>
                    <button type="button" class="btn btn-outline btn-outline-dashed btn-outline-danger btn-sm cursor-pointer px-2 py-1"
                            wire:click="clearSelection"
                            wire:loading.attr="disabled" wire:target="downloadZip">
                        <i class="fas fa-times me-1"></i>
                        {{ __('Clear selection') }}
                    </button>

                    <button type="button" class="btn btn-outline btn-outline-primary btn-sm cursor-pointer px-2 py-1"
                            wire:click="downloadZip"
                            wire:loading.attr="disabled"
                            wire:target="downloadZip"
                            @if(count($selectedFiles)===0) disabled @endif>
                        <span class="indicator-label cursor-pointer" wire:loading.remove wire:target="downloadZip">
                            <i class="fas fa-download me-1"></i>
                            {{ __('Download ZIP') }}
                        </span>
                        <span class="indicator-progress" wire:loading wire:target="downloadZip">
                            {{ __('Please wait...') }}
                            <span class="spinner-border spinner-border-sm align-middle ms-2"></span>
                        </span>
                    </button>
                </div>
                <span class="selection-counter badge {{ count($selectedFiles) ? 'bg-primary text-white' : 'bg-secondary' }}">
                    <span class="count-number me-2">{{ count($selectedFiles) }}</span> {{ __('selected') }}
                </span>
            </div>
        </div>
    </div>

    <!-- Files Grid (PDF, Images, Other) -->
    @if ($attachments->isNotEmpty())
        @if ($attachments->contains(fn($a) => $a->isPdf()))
            <div class="mb-5">
                <h4 class="mb-3 text-dark fw-semibold">{{ __('PDF files') }}</h4>
                <div class="row g-4">
                    @foreach($attachments as $pdf)
                        @if ($pdf->isPdf())
                            <div class="col-12">
                                <div class="card file-card h-100">
                                    <input type="checkbox"
                                           class="form-check-input file-checkbox position-absolute"
                                           wire:model.live="selectedFiles"
                                           value="{{ $pdf->getId() }}">
                                    <div class="card-body p-0 position-relative">
                                        <div class="rounded-3 overflow-hidden shadow-sm">
                                            <embed src="{{ $pdf->getUrl() }}" type="application/pdf" height="600"
                                                   width="100%">
                                        </div>
                                        <div class="position-absolute bottom-0 start-0 end-0 bg-dark bg-opacity-75 text-white p-2">
                                            <small class="fw-medium">
                                                <i class="fas fa-file-pdf me-1"></i>{{ $pdf->getName() }}
                                            </small>
                                        </div>
                                    </div>
                                    <div class="position-absolute top-10 end-0 m-3 mt-15 d-flex gap-2">
                                        <button type="button" 
                                                class="download-icon btn btn-sm btn-primary d-flex align-items-center justify-content-center rounded-2"
                                                wire:click="downloadFile({{ $pdf->getId() }})"
                                                wire:loading.attr="disabled"
                                                wire:target="downloadFile({{ $pdf->getId() }})">
                                            <span wire:loading.remove wire:target="downloadFile({{ $pdf->getId() }})">
                                            <span class="fas fa-download"></span>
                                            </span>
                                            <span wire:loading wire:target="downloadFile({{ $pdf->getId() }})">
                                                <span class="spinner-border spinner-border-sm"></span>
                                            </span>
                                        </button>
                                        <div class="drag-icon drag-handle d-flex align-items-center justify-content-center rounded-2"
                                             draggable="true"
                                             x-data
                                             x-on:dragstart="$event.dataTransfer.setData('DownloadURL', `application/octet-stream:{{ $pdf->getFullUrl() }}`);
                                                $event.dataTransfer.setData('text/uri-list', '{{ $pdf->getFullUrl() }}');
                                                $event.dataTransfer.setData('text/plain', '{{ $pdf->getFullUrl() }}');
                                                $el.classList.add('dragging');
                                                $el.closest('.file-card').classList.add('card-dragging');"
                                             x-on:dragend="$el.classList.remove('dragging');
                                            $el.closest('.file-card').classList.remove('card-dragging');">
                                            <i class="fas fa-arrows-alt"></i>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @endif
                    @endforeach
                </div>
            </div>
        @endif
        @if ($attachments->contains(fn($a) => $a->isImage()))
            <div class="mb-5">
                <h4 class="mb-3 text-dark fw-semibold">{{ __('Images') }}</h4>
                <div class="row g-4">
                    @foreach($attachments as $image)
                        @if ($image->isImage())
                            <div class="col-lg-6 col-xl-4">
                                <div class="card file-card h-100">
                                    <input type="checkbox"
                                           class="form-check-input file-checkbox position-absolute"
                                           wire:model.live="selectedFiles"
                                           value="{{ $image->getId() }}">
                                    <div class="card-body p-0 position-relative">
                                        <a href="{{ $image->getFullUrl() }}" target="_blank">
                                            <img src="{{ $image->getFullUrl() }}" alt="{{ $image->getName() }}"
                                                 class="img-fluid w-100"
                                                 style="aspect-ratio: 16/10; object-fit: cover;"/>
                                        </a>
                                        <div class="position-absolute bottom-0 start-0 end-0 bg-dark bg-opacity-75 text-white p-2">
                                            <small class="fw-medium">
                                                <i class="fas fa-image me-1"></i>{{ Str::limit($image->getName(), 30) }}
                                            </small>
                                        </div>
                                    </div>
                                    <div class="position-absolute top-0 end-0 m-3 d-flex gap-2">
                                        <button type="button" 
                                                class="download-icon btn btn-sm btn-primary d-flex align-items-center justify-content-center rounded-2"
                                                wire:click="downloadFile({{ $image->getId() }})"
                                                wire:loading.attr="disabled"
                                                wire:target="downloadFile({{ $image->getId() }})">
                                            <span wire:loading.remove wire:target="downloadFile({{ $image->getId() }})">
                                                <span class="fas fa-download"></span>
                                            </span>
                                            <span wire:loading wire:target="downloadFile({{ $image->getId() }})">
                                                <span class="spinner-border spinner-border-sm"></span>
                                            </span>
                                        </button>
                                        <div class="drag-icon drag-handle d-flex align-items-center justify-content-center rounded-2"
                                             draggable="true"
                                             x-data
                                             x-on:dragstart="$event.dataTransfer.setData('DownloadURL', `application/octet-stream:{{ $image->getFullUrl() }}`);
                                                $event.dataTransfer.setData('text/uri-list', '{{ $image->getFullUrl() }}');
                                                $event.dataTransfer.setData('text/plain', '{{ $image->getFullUrl() }}');
                                                $el.classList.add('dragging');
                                                $el.closest('.file-card').classList.add('card-dragging');"
                                             x-on:dragend="$el.classList.remove('dragging');
                                            $el.closest('.file-card').classList.remove('card-dragging');">
                                            <i class="fas fa-arrows-alt"></i>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @endif
                    @endforeach
                </div>
            </div>
        @endif
        @if ($attachments->contains(fn($a) => $a->hasOtherType()))
            <div class="mb-5">
                <h4 class="mb-3 text-dark fw-semibold">{{ __('Other files') }}</h4>
                <div class="row g-3">
                    @foreach($attachments as $attachment)
                        @if ($attachment->hasOtherType())
                            <div class="col-lg-4 col-md-6">
                                <div class="card file-card h-100">
                                    <input type="checkbox"
                                           class="form-check-input file-checkbox position-absolute"
                                           wire:model.live="selectedFiles"
                                           value="{{ $attachment->getId() }}">
                                    <div class="card-body">
                                        <div class="d-flex align-items-center">
                                            <div class="file-icon-container p-3 me-3 d-flex align-items-center justify-content-center">
                                                <i class="fas fa-file-alt text-secondary fs-5"></i>
                                            </div>
                                            <div class="flex-grow-1 min-w-0">
                                                <h6 class="card-title mb-1 text-truncate">{{ Str::limit($attachment->getName(), 15) }}</h6>
                                                <small class="text-muted">{{ strtoupper($attachment->getExtension()) }} {{ __('file') }}</small>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="position-absolute top-0 end-0 m-3 d-flex gap-2">
                                        <button type="button" 
                                                class="download-icon btn btn-sm btn-primary d-flex align-items-center justify-content-center rounded-2"
                                                wire:click="downloadFile({{ $attachment->getId() }})"
                                                wire:loading.attr="disabled"
                                                wire:target="downloadFile({{ $attachment->getId() }})">
                                            <span wire:loading.remove wire:target="downloadFile({{ $attachment->getId() }})">
                                            <span class="fas fa-download"></span>
                                            </span>
                                            <span wire:loading wire:target="downloadFile({{ $attachment->getId() }})">
                                                <i class="ki-outline ki-cloud-download fs-4"></i>
                                            </span>
                                        </button>
                                        <div class="drag-icon drag-handle d-flex align-items-center justify-content-center rounded-2"
                                             draggable="true"
                                             x-data
                                             x-on:dragstart="$event.dataTransfer.setData('DownloadURL', `application/octet-stream:{{ $attachment->getFullUrl() }}`);
                                                $event.dataTransfer.setData('text/uri-list', '{{ $attachment->getFullUrl() }}');
                                                $event.dataTransfer.setData('text/plain', '{{ $attachment->getFullUrl() }}');
                                                $el.classList.add('dragging');
                                                $el.closest('.file-card').classList.add('card-dragging');"
                                             x-on:dragend="$el.classList.remove('dragging');
                                            $el.closest('.file-card').classList.remove('card-dragging');">
                                            <i class="fas fa-arrows-alt"></i>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @endif
                    @endforeach
                </div>
            </div>
        @endif
    @else
        <div class="text-center py-5">
            <div class="mb-4">
                <i class="fas fa-folder-open text-muted fs-1"></i>
            </div>
            <h5 class="text-muted">{{ __('No Files') }}</h5>
        </div>
    @endif
</div>