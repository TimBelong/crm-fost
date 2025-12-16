@php use App\Models\Files;use Illuminate\Database\Eloquent\Collection; use Illuminate\Support\Facades\Auth; @endphp
@php
    /**
     * @var Files[]|Collection $files
     * @var int $relationId
     * @var string $type
     * @var string $status
     * @var string|null $blockId
     * @var string|null $thumbnailSelector
     */
@endphp

@if(!empty($files->count() > 0))
    <div class="file-gallery-block">
        <!-- Files Grid -->
        <div class="row">
            @foreach($files as $index => $file)
                <div id="{{$type}}-image-{{$index}}-{{$file->getId()}}-{{ $status ?? '' }}"
                     class="w-100px h-100px mb-1 me-2 overlay file-card position-relative">

                    @if(!$file->comments()->get()->isEmpty())
                        <i class="bi bi-circle-fill text-success position-absolute comment-marker"></i>
                    @endif

                    <div style="background-image: url({{ $file->getFullThumbnailUrl() }});"
                         class="w-100 h-100 photo-container"></div>
                    <!--begin::Action-->
                    <div class="overlay-layer card-rounded bg-dark bg-opacity-75 shadow">
                        <i class="bi bi-eye-fill text-white fs-2x cursor-pointer {{ $thumbnailSelector ?? 'photos-thumbnail' }} cursor-pointer"
                           alt="{{(isset($status) && !empty($status)) ? ucfirst($status) : ''}} Photo"
                           data-type="{{$status ?? ''}}"
                           data-relation-id="{{ $relationId }}"
                           data-source-index="{{ $index }}"></i>
                        &nbsp;
                        <i class="bi bi-chat-square-text-fill @if($file->comments()->get()->isEmpty()) text-white @else text-success @endif  fs-2 cursor-pointer"
                           data-order-id="{{ $file->getRelationId() }}"
                           data-record-id="{{ $file->getId() }}"
                           data-module="comments"
                           data-record-instance="{{ getClassName($file::class) }}"></i>
                        &nbsp;
                        @if(Auth::user()->hasAnyRole(['administrator', 'superadmin']))
                            <i data-record-id="{{ $file->getId() }}"
                               data-record-instance="{{ getClassName(Files::class) }}"
                               data-dom-instance="#{{$type}}-image-{{$index}}-{{$file->getId()}}-{{ $status ?? '' }}"
                               class="bi bi-trash3-fill text-danger fs-2x cursor-pointer delete-record-btn"></i>
                        @endif
                    </div>
                    <!--end::Action-->
                </div>
            @endforeach
        </div>
    </div>
@else
    <div class="text-center py-5">
        <div class="mb-4">
            <i class="fas fa-folder-open text-muted fs-1"></i>
        </div>
        <h5 class="text-muted">{{ __('No Files') }}</h5>
    </div>
@endif