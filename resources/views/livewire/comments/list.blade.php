<!--begin::Comments-->
<div class="collapse show" id="kt_social_feeds_comments_1">
    @if($comments?->isEmpty())
        <div class="text-center mb-10">
                                <span class="text-gray-800 fs-7 fw-normal pt-1">
                                    {{ __('No comments yet.') }}
                                </span>
        </div>
    @else
        @foreach($comments ?? [] as $comment)
            <div class="d-flex pb-4">
                <div class="d-flex flex-column flex-row-fluid">
                    <div class="d-flex align-items-center flex-wrap mb-0">
                                            <span class="text-gray-800 text-hover-primary fw-bold me-6">
                                                {{ $comment->user?->getEmail() ?? __('Anonymus') }}
                                            </span>
                        <span class="text-gray-400 fw-semibold fs-7 me-5">
                                                {{ $comment->created_at?->tz('Europe/Prague')->diffForHumans() }}
                                            </span>
                        @if ($comment->getUserId() === auth()->id())
                            <div class="ms-auto">
                                <button type="button" wire:click="editComment({{ $comment->id }})"
                                        class="btn btn-sm px-2 py-1 text-center btn-light-warning">
                                    <span class="bi bi-pencil-fill fs-8"></span>
                                </button>
                                <button type="button" wire:click="{{$container}}ConfirmDelete({{ $comment->id }})"
                                        class="btn btn-sm px-2 py-1 text-center btn-light-danger">
                                    <span class="fa fa-trash"></span>
                                </button>
                            </div>
                        @endif
                    </div>
                    @if($editing_comment_id === $comment->id)
                        <div class="form">
                            <textarea class="form-control" wire:model="editing_comment_content"></textarea>
                            <button type="button"
                                    wire:click="updateComment"
                                    class="btn btn-sm px-2 py-1 text-center btn-primary mt-2">
                                {{ __('Save') }}
                            </button>
                            <button type="button" wire:click="$set('editing_comment_id', null)"
                                    class="btn btn-sm px-2 py-1 text-center btn-secondary mt-2">
                                {{ __('Cancel') }}
                            </button>
                        </div>
                    @else
                        <span class="text-gray-800 fs-7 fw-normal pt-1">
                            {{ $comment->content }}
                        </span>
                    @endif
                </div>
            </div>
        @endforeach
    @endif
</div>
<!--end::Comments-->