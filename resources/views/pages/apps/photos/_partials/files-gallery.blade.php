@php use App\Models\Files;use Illuminate\Database\Eloquent\Collection; @endphp
@php @endphp
@php
    /**
     * @var Files[]|Collection $files
     * @var int $relationId
     * @var string $type
     * @var string $status
     * @var string $thumbnailSelector
     */
@endphp
<div id="carousel-{{$type}}-{{ $relationId }}-{{ $status ?? '' }}" class="carousel slid mt-0 mb-5">
    <livewire:files.photo-gallery
            :photos="$files"
            :type="$type"
            :status="$status"
            :thumbnailSelector="$thumbnailSelector"
            :relationId="$relationId" />
</div>