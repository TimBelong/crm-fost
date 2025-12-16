@php
    use App\Models\Files;
    use Illuminate\Support\Facades\Auth;
    /**
     * @var Files $file
     * @var string $id
     */
@endphp
<div id="{{ $id }}" class="w-100px h-100px mb-1 me-2 overlay">
    @if(!$file->comments()->get()->isEmpty())
        <i class="bi bi-circle-fill text-success position-absolute comment-marker"></i>
    @endif
    <div style="background-image: url({{ $file->getFullUrl() }});"
         class="w-100 h-100 photo-container"></div>
    <!--begin::Action-->
    <div class="overlay-layer card-rounded bg-dark bg-opacity-75 shadow">
        <a class="bi bi-eye-fill text-white fs-2x cursor-pointer cursor-pointer"
           target="_blank"
           alt="{{ $file->getName() }} Photo"
           href="{{ $file->getFullUrl() }}"></a>
        &nbsp;
        @if($file->getRelationId())
            <i class="bi bi-chat-square-text-fill @if($file->comments()->get()->isEmpty()) text-white @else text-success @endif  fs-2 cursor-pointer"
               data-order-id="{{ $file->getRelationId() }}"
               data-record-id="{{ $file->getId() }}"
               data-module="comments"
               data-record-instance="{{ getClassName($file::class) }}"></i>
        @endif
        &nbsp;
        @if(Auth::user()->hasAnyRole(['administrator', 'superadmin']) || $file->getUserId() === Auth::id())
            <a wire:click="deleteAttachment({{ $file->getId() }})"
                    wire:confirm="{{ __('Are you sure you want to delete this attachment?') }}"
                    class="bi bi-trash3-fill text-danger fs-2 cursor-pointer"></a>
        @endif
    </div>
    <!--end::Action-->
</div>