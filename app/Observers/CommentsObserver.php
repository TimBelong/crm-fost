<?php

namespace App\Observers;

use App\Enums\AuditLogEvents;
use App\Models\AuditLogs;
use App\Models\Comments;
use App\Models\Tickets;
use App\Services\CommentsService;
use Throwable;
use Sentry;

class CommentsObserver
{
    public function __construct(protected CommentsService $commentsService)
    {
    }

    /**
     * Handle the "created" event for a comment.
     */
    public function created(Comments $comment): void
    {
        try {
            if ($comment->relation instanceof Tickets) {
                /** @var Tickets $ticket */
                $ticket = $comment->relation;

                AuditLogs::create(
                    [
                        'model_type' => get_class($ticket),
                        'model_id' => $ticket->id,
                        'relation' => get_class($comment),
                        'relation_id' => $comment->id,
                        'action' => AuditLogEvents::ADDED,
                        'user_id' => $comment->user_id,
                        'ip_address' => request()->ip(),
                        'message' => [
                            "A new comment with content ':content' was added to Ticket with ID :id.",
                            [
                                'content' => $comment->content,
                                'id' => $ticket->id,
                            ],
                        ],
                    ]
                );
            }
        } catch (Throwable $e) {
            Sentry::captureException($e);
        }
    }

    /**
     * Handle the "updated" event for a comment.
     */
    public function updated(Comments $comment): void
    {
        try {
            if ($comment->relation instanceof Tickets) {
                /** @var Tickets $ticket */
                $ticket = $comment->relation;

                $originalContent = $comment->getOriginal('content');
                $newContent = $comment->content;

                AuditLogs::create(
                    [
                        'model_type' => get_class($ticket),
                        'model_id' => $ticket->id,
                        'relation' => get_class($comment),
                        'relation_id' => $comment->id,
                        'action' => AuditLogEvents::UPDATED,
                        'user_id' => $comment->user_id,
                        'ip_address' => request()->ip(),
                        'message' => [
                            "The comment's content was updated from ':oldContent' to ':newContent' on Ticket with ID :id.",
                            [
                                'oldContent' => $originalContent,
                                'newContent' => $newContent,
                                'id' => $ticket->id,
                            ],
                        ],
                    ]
                );
            }
        } catch (Throwable $e) {
            Sentry::captureException($e);
        }
    }

    /**
     * Handle the "deleted" event for a comment.
     */
    public function deleted(Comments $comment): void
    {
        try {
            if ($comment->relation instanceof Tickets) {
                /** @var Tickets $ticket */
                $ticket = $comment->relation;

                AuditLogs::create(
                    [
                        'model_type' => get_class($ticket),
                        'model_id' => $ticket->id,
                        'relation' => get_class($comment),
                        'relation_id' => $comment->id,
                        'action' => AuditLogEvents::REMOVED,
                        'user_id' => auth()->id(),
                        'ip_address' => request()->ip(),
                        'message' => [
                            "The comment with content ':content' was removed from Ticket with ID :id.",
                            [
                                'content' => $comment->content,
                                'id' => $ticket->id,
                            ],
                        ],
                    ]
                );
            }
        } catch (Throwable $e) {
            Sentry::captureException($e);
        }
    }
}
