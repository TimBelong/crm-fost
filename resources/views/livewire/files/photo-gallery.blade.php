<div>
    @if ($zipMessage)
    <div class="alert alert-{{ $zipMessageType === 'success' ? 'success' : 'danger' }} mt-2 mb-4">
        {{ $zipMessage }}
    </div>
    @endif
    
    <!-- Controls -->
    <div class="card controls-card mb-4">
        <div class="card-body px-2 py-2">
            <div class="controls-wrapper">
                <div class="control-buttons">
                    <button type="button" class="btn btn-outline btn-outline-dashed btn-outline-primary btn-sm cursor-pointer px-2 py-1" wire:click="selectAll"
                        wire:loading.attr="disabled" wire:target="downloadZip">
                        <i class="fas fa-check-square me-1"></i>
                        {{ __('Select All') }}
                    </button>
                    <button type="button" class="btn btn-outline btn-outline-dashed btn-outline-danger btn-sm cursor-pointer px-2 py-1" wire:click="clearSelection"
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
                    <span class="count-number">{{ count($selectedFiles) }}</span> {{ __('selected') }}
                </span>
            </div>
        </div>
    </div>

    @if($attachments->isNotEmpty())
        <div class="file-gallery-block">
            <!-- Files Grid -->
            <div class="row g-4">
                @foreach($attachments as $index => $photo)
                    <div class="col-lg-3 col-md-4 col-sm-6 gallery-item">
                        <div id="photo-{{$index}}-{{$photo->getId()}}-{{ $status ?? '' }}"
                             class="card card-flush file-card h-100 position-relative overflow-hidden">
                            
                            <!-- Selection Checkbox -->
                            <div class="position-absolute top-0 start-0 m-3 selection-checkbox">
                                <div class="form-check form-check-custom form-check-sm">
                                    <input type="checkbox" 
                                           class="form-check-input"
                                           wire:model.live="selectedFiles" 
                                           value="{{ $photo->getId() }}"
                                           id="check-{{ $photo->getId() }}">
                                </div>
                            </div>

                            @if(!$photo->comments()->get()->isEmpty())
                                <i class="bi bi-circle-fill text-success position-absolute comment-marker"></i>
                            @endif

                            <!-- Image Container -->
                            <div class="card-body p-0 position-relative">
                                <div class="photo-image-container" 
                                     style="background-image: url({{ $photo->getFullThumbnailUrl() }});">
                                </div>
                                
                                <!-- Action Overlay -->
                                <div class="photo-overlay position-absolute top-0 start-0 w-100 h-100 d-flex align-items-center justify-content-center">
                                    <div class="d-flex gap-1">
                                        <!-- View Button -->
                                        <button type="button" 
                                                class="btn btn-icon btn-light btn-active-primary btn-sm {{ $thumbnailSelector }} thumbnail-btn"
                                                data-type="{{$status ?? ''}}"
                                                data-relation-id="{{ $relationId }}"
                                                data-source-index="{{ $index }}"
                                                data-bs-toggle="tooltip" 
                                                title="{{ __('View Photo') }}">
                                            <i class="ki-outline ki-eye fs-6"></i>
                                        </button>
                                        
                                        <!-- Download Button -->
                                        <button type="button" 
                                                class="btn btn-icon btn-light btn-active-success btn-sm thumbnail-btn"
                                                wire:click="downloadFile({{ $photo->getId() }})"
                                                wire:loading.attr="disabled"
                                                wire:target="downloadFile({{ $photo->getId() }})"
                                                data-bs-toggle="tooltip" 
                                                title="{{ __('Download') }}">
                                            <span wire:loading.remove wire:target="downloadFile({{ $photo->getId() }})">
                                                <i class="ki-outline ki-cloud-download fs-6"></i>
                                            </span>
                                            <span wire:loading wire:target="downloadFile({{ $photo->getId() }})">
                                                <span class="spinner-border spinner-border-sm"></span>
                                            </span>
                                        </button>
                                        
                                        <!-- Comments Button -->
                                        <button type="button" 
                                                class="btn btn-icon @if(!$photo->comments()->get()->isEmpty()) btn-success @else btn-light btn-active-info @endif btn-sm thumbnail-btn"
                                                data-order-id="{{ $photo->getRelationId() }}"
                                                data-record-id="{{ $photo->getId() }}"
                                                data-module="comments"
                                                data-record-instance="{{ getClassName($photo::class) }}"
                                                data-bs-toggle="tooltip" 
                                                title="{{ __('Comments') }}">
                                            <i class="ki-outline ki-message-text-2 fs-6"></i>
                                        </button>
                                        
                                        <!-- Delete Button -->
                                        @if(Auth::user()->hasAnyRole(['administrator', 'superadmin']))
                                            <button type="button" 
                                                    class="btn btn-icon btn-light btn-active-danger btn-sm delete-record-btn thumbnail-btn"
                                                    data-record-id="{{ $photo->getId() }}"
                                                    data-record-instance="{{ getClassName($photo::class) }}"
                                                    data-dom-instance="#photo-{{$index}}-{{$photo->getId()}}-{{ $status ?? '' }}"
                                                    data-bs-toggle="tooltip"
                                                    data-deleted-event-name="photo-deleted"
                                                    title="{{ __('Delete') }}">
                                                <i class="ki-outline ki-trash fs-6"></i>
                                            </button>
                                        @endif
                                    </div>
                                </div>
                            </div>

                            <!-- Drag Handle -->
                            <div class="drag-icon position-absolute bottom-0 start-0 m-2 d-flex align-items-center justify-content-center rounded-2"
                                         draggable="true"
                                         x-data
                                         x-on:dragstart="$event.dataTransfer.setData('DownloadURL', `application/octet-stream:{{ $photo->getFullUrl() }}`);
                                            $event.dataTransfer.setData('text/uri-list', '{{ $photo->getFullUrl() }}');
                                            $event.dataTransfer.setData('text/plain', '{{ $photo->getFullUrl() }}');
                                            $el.classList.add('dragging');
                                            $el.closest('.file-card').classList.add('card-dragging');"
                                         x-on:dragend="$el.classList.remove('dragging');
                                        $el.closest('.file-card').classList.remove('card-dragging');">
                                        <i class="fas fa-arrows-alt"></i>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    @else
        <div class="empty-gallery">
            <div class="empty-gallery-icon">
                <i class="fas fa-folder-open text-muted fs-1"></i>
            </div>
            <h5 class="text-muted">{{ __('No Files') }}</h5>
        </div>
    @endif
</div>

@push('scripts')
<script>
    $(document).ready(function() {
        // Initialize tooltips for photo gallery
        $('.file-gallery-block [data-bs-toggle="tooltip"]').tooltip();

        // Refresh tooltips after Livewire updates
        document.addEventListener('livewire:init', () => {
            Livewire.hook('morph.updated', () => {
                $('.file-gallery-block [data-bs-toggle="tooltip"]').tooltip();
            });
        });
    });
</script>
@endpush