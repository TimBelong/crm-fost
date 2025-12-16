<?php

declare(strict_types=1);

namespace App\Services;

use App\Models\Comments;
use App\Models\Tickets;
use App\Repositories\CommentsRepository;
use App\Repositories\TicketsRepository;
use Illuminate\Database\Eloquent\Model;

class CommentsService
{
    public function __construct(
        private readonly ?CommentsRepository $commentsRepository = null,
        private readonly ?TicketsRepository $ticketsRepository = null,
        private readonly ?NotificationsService $notificationsService = null,
    ) {
    }

    public function createComment($attributes): Model|Comments
    {
        $comment = $this->commentsRepository->create($attributes);

        if ($comment->relation instanceof Tickets) {
            $ticket = $this->ticketsRepository->find($comment->getRelationId());
            if ($ticket instanceof Tickets) {
                $this->notificationsService->createdCommentNotification($ticket, $comment);
            }
        }

        return $comment;
    }
}