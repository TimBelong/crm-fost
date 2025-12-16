@php
    use App\Enums\PhotoStatuses;
    use Illuminate\Support\Facades\Auth;
@endphp

<div>
    @if ($zipMessage)
    <div class="alert alert-{{ $zipMessageType === 'success' ? 'success' : 'danger' }} mt-2 mb-4">
        {{ $zipMessage }}
    </div>
    @endif
    
    <!-- Controls -->
    <div class="card controls-card mb-4">
        <div class="card-body py-3">
            <div class="d-flex justify-content-between align-items-center">
                <div class="d-flex align-items-center gap-2">
                    <button type="button" class="btn btn-outline-primary btn-sm cursor-pointer" wire:click="selectAll"
                        wire:loading.attr="disabled" wire:target="downloadZip">
                        <i class="fas fa-check-square me-1"></i>
                        {{ __('Select All') }}
                    </button>
                    <button type="button" class="btn btn-outline-secondary btn-sm cursor-pointer" wire:click="clearSelection"
                        wire:loading.attr="disabled" wire:target="downloadZip">
                        <i class="fas fa-times me-1"></i>
                        {{ __('Clear selection') }}
                    </button>

                    <button type="button" class="btn btn-primary btn-sm cursor-pointer"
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

    @if($attachments->isNotEmpty())
        <div class="video-gallery-block">
            <!-- Videos Grid -->
            <div class="row">
                @foreach($attachments as $index => $video)
                    <div id="video-{{$index}}-{{$video->getId()}}-{{ $video->order_status ?? '' }}"
                         class="col-md-6 col-lg-4 mb-4 video-card position-relative">
                        <div class="card">
                            <div class="card-body p-2">
                                <div class="video-container position-relative">
                                    <!-- Checkbox -->
                                    <div class="position-absolute top-0 start-0 m-2" style="z-index: 10;">
                                        <div class="form-check">
                                            <input type="checkbox" 
                                                   class="form-check-input border-2" 
                                                   wire:model.live="selectedFiles" 
                                                   value="{{ $video->getId() }}"
                                                   id="check-{{ $video->getId() }}">
                                        </div>
                                    </div>

                                    <!-- Status badge -->
                                    @if($video->order_status)
                                        <span class="badge bg-primary position-absolute top-0 end-0 m-2 text-white shadow-sm" style="z-index: 9;">
                                            {{ PhotoStatuses::getLabel($video->order_status) }}
                                        </span>
                                    @endif

                                    <!-- Video -->
                                    <video 
                                        class="w-100 rounded"
                                        controls
                                        preload="metadata"
                                        style="max-height: 200px;"
                                        poster="{{ $video->getFullThumbnailUrl() ?? asset('assets/media/product/video-placeholder.png') }}">
                                        <source src="{{ $video->getFullUrl() }}" type="video/mp4">
                                        {{ __('Your browser does not support the video tag.') }}
                                    </video>

                                    <!-- Action buttons overlay -->
                                    @if(Auth::user()->hasAnyRole(['administrator', 'superadmin']))
                                        <div class="position-absolute bottom-0 end-0 m-3 d-flex gap-2" style="z-index: 10;">
                                            <button class="video-action-btn video-comment-btn"
                                                    data-module="comments"
                                                    data-record-id="{{ $video->getId() }}"
                                                    data-record-instance="{{ getClassName($video::class) }}"
                                                    title="{{ __('Comments') }}">
                                                <i class="bi bi-chat-dots"></i>
                                            </button>
                                            
                                            <button class="video-action-btn video-delete-btn"
                                                    title="{{ __('Delete') }}">
                                                <i class="delete-record-btn bi bi-trash3"
                                                   data-record-id="{{ $video->getId() }}"
                                                   data-record-instance="{{ getClassName($video::class) }}"
                                                   data-dom-instance="#video-{{$index}}-{{$video->getId()}}-{{ $video->order_status ?? '' }}"></i>
                                            </button>
                                        </div>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    @else
        <div class="text-center py-5">
            <div class="mb-4">
                <i class="fas fa-video text-muted fs-1"></i>
            </div>
            <h5 class="text-muted">{{ __('No Videos') }}</h5>
            <p class="text-muted">{{ __('Videos will appear here once uploaded') }}</p>
        </div>
    @endif

    <!-- Comments modal -->
    <livewire:comments.modal></livewire:comments.modal>
</div>

@push('scripts')
<script>
    $(document).ready(function() {
        $('body').on('click', 'i.delete-record-btn', function (e) {
            e.preventDefault();
            Swal.fire({
                text: "{{ __('Are you sure you want to delete this video?') }}",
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
                                    Livewire.dispatch('video-deleted');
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
        });
    });
</script>
@endpush
