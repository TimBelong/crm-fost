<?php

declare(strict_types=1);

namespace App\Livewire\Comments;

use App\Models\Comments;
use App\Repositories\CommentsRepository;
use App\Repositories\FilesRepository;
use App\Services\CommentsService;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;
use Livewire\Attributes\On;

class CommentsComponent extends Component
{
    public ?int $record_id = null;
    public ?string $record_instance = null;
    public ?string $comment = null;
    public ?int $editing_comment_id = null;
    public ?string $editing_comment_content = null;
    public ?int $comment_to_delete_id = null;
    /**
     * @var Collection|null
     */
    public Collection|null $comments = null;
    protected ?CommentsRepository $commentsRepository = null;
    protected ?CommentsService $commentsService = null;
    protected ?FilesRepository $filesRepository = null;

    public function __construct()
    {
        $this->commentsRepository = app(CommentsRepository::class);
        $this->commentsService = app(CommentsService::class);
        $this->filesRepository = app(FilesRepository::class);
    }

    public function addComment(): void
    {
        if (empty($this->getComment())) {
            return;
        }

        if (!Auth::user()) {
            return;
        }

        if (!$this->getRecordId() || !$this->getRecordInstance()) {
            return;
        }

        $comment = $this->commentsService->createComment(
            [
                'relation_id' => $this->getRecordId(),
                'relation_type' => 'App\Models\\' . $this->getRecordInstance(),
                'content' => $this->getComment(),
                'user_id' => Auth::user()?->getId() ?? null,
            ]
        );

        if (!empty($this->getRecordId()) && !empty($this->getRecordInstance())) {
            $this->setComments(
                $this->commentsRepository->findByModelInstance(
                    $this->getRecordId(),
                    $this->getRecordInstance()
                )
            );
        }

        $this->comment = null;
        $this->dispatch('comments.added', $comment->getId());
    }

    public function editComment(int $commentId): void
    {
        $comment = $this->commentsRepository->find($commentId);
        if ($comment instanceof Comments) {
            $this->setEditingCommentId($comment->getId());
            $this->setEditingCommentContent($comment->getContent());
        }
    }

    public function updateComment(): void
    {
        $comment = $this->commentsRepository->find($this->getEditingCommentId());
        $oldContent = $comment->getContent();
        if ($comment instanceof Comments) {
            $comment->update(['content' => $this->getEditingCommentContent()]);
        }

        $this->setEditingCommentId(null);
        $this->setEditingCommentContent(null);
        $this->setComment(null);

        $this->setComments(
            $this->commentsRepository->findByModelInstance(
                $this->getRecordId(),
                $this->getRecordInstance()
            )
        );
    }

    public function deleteComment(int $commentId): void
    {
        $comment = $this->commentsRepository->find($commentId);
        if ($comment instanceof Comments) {
            $comment->delete();
        }

        $this->setComments(
            $this->commentsRepository->findByModelInstance(
                $this->getRecordId(),
                $this->getRecordInstance()
            )
        );
    }

    public function confirmDelete(int $commentId, string $container): void
    {
        $this->setCommentToDeleteId($commentId);
        $this->dispatch(
            'comments.' . $container . '.delete-confirmation',
            $commentId
        );
    }

    public function deleteConfirmed(): void
    {
        $this->deleteComment($this->getCommentToDeleteId());
        $this->setCommentToDeleteId(null);
    }

    /**
     * @return int|null
     */
    public function getRecordId(): ?int
    {
        return $this->record_id;
    }

    /**
     * @param int|null $record_id
     *
     * @return Component
     */
    public function setRecordId(?int $record_id): Component
    {
        $this->record_id = $record_id;

        return $this;
    }

    /**
     * @return string|null
     */
    public function getRecordInstance(): ?string
    {
        return $this->record_instance;
    }

    /**
     * @param string|null $record_instance
     *
     * @return Component
     */
    public function setRecordInstance(?string $record_instance): Component
    {
        $this->record_instance = $record_instance;

        return $this;
    }

    /**
     * @return array|\Illuminate\Support\Collection
     */
    public function getComments(): array|Collection
    {
        return $this->comments;
    }

    /**
     * @param array|\Illuminate\Support\Collection $comments
     *
     * @return Component
     */
    public function setComments(array|Collection $comments): Component
    {
        $this->comments = $comments;

        return $this;
    }

    /**
     * @return string|null
     */
    public function getComment(): ?string
    {
        return $this->comment;
    }

    /**
     * @param string|null $comment
     *
     * @return CommentsComponent
     */
    public function setComment(?string $comment): CommentsComponent
    {
        $this->comment = $comment;

        return $this;
    }

    /**
     * @return int|null
     */
    public function getEditingCommentId(): ?int
    {
        return $this->editing_comment_id;
    }

    /**
     * @param int|null $editing_comment_id
     *
     * @return CommentsComponent
     */
    public function setEditingCommentId(?int $editing_comment_id): CommentsComponent
    {
        $this->editing_comment_id = $editing_comment_id;

        return $this;
    }

    /**
     * @return string|null
     */
    public function getEditingCommentContent(): ?string
    {
        return $this->editing_comment_content;
    }

    /**
     * @param string|null $editing_comment_content
     *
     * @return CommentsComponent
     */
    public function setEditingCommentContent(?string $editing_comment_content): CommentsComponent
    {
        $this->editing_comment_content = $editing_comment_content;

        return $this;
    }

    /**
     * @return int|null
     */
    public function getCommentToDeleteId(): ?int
    {
        return $this->comment_to_delete_id;
    }

    /**
     * @param int|null $comment_to_delete_id
     *
     * @return CommentsComponent
     */
    public function setCommentToDeleteId(?int $comment_to_delete_id): CommentsComponent
    {
        $this->comment_to_delete_id = $comment_to_delete_id;

        return $this;
    }
}