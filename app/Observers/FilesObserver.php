<?php

namespace App\Observers;

use App\Enums\AuditLogEvents;
use App\Models\AuditLogs;
use App\Models\Files;
use App\Models\Tickets;
use Sentry;
use Throwable;

class FilesObserver
{
    /**
     * Handle the "created" event for a file.
     */
    public function created(Files $file)
    {
        try {
            if ($file->relation instanceof Tickets) {
                $ticket = $file->relation;

                AuditLogs::create(
                    [
                        'model_type' => get_class($ticket),
                        'model_id' => $ticket->getId(),
                        'relation' => get_class($file),
                        'relation_id' => $file->getId(),
                        'action' => AuditLogEvents::ADDED,
                        'user_id' => auth()->id(),
                        'ip_address' => request()->ip(),
                        'message' => [
                            "A new file with name ':name' was attached to the Ticket with ID :id.",
                            [
                                'name' => $file->getName(),
                                'id' => $ticket->getId(),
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
     * Handle the "updated" event for a file.
     */
    public function updated(Files $file)
    {
        try {
            if ($file->relation instanceof Tickets) {
                $ticket = $file->relation;

                AuditLogs::create(
                    [
                        'model_type' => get_class($ticket),
                        'model_id' => $ticket->getId(),
                        'relation' => get_class($file),
                        'relation_id' => $file->getId(),
                        'action' => AuditLogEvents::UPDATED,
                        'user_id' => auth()->id(),
                        'ip_address' => request()->ip(),
                        'message' => [
                            "The file with name ':name' was attached to the Ticket with ID :id.",
                            [
                                'name' => $file->getName(),
                                'id' => $ticket->getId(),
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
     * Handle the "deleted" event for a file.
     */
    public function deleted(Files $file)
    {
        try {
            if ($file->relation instanceof Tickets) {
                $ticket = $file->relation;

                AuditLogs::create(
                    [
                        'model_type' => get_class($ticket),
                        'model_id' => $ticket->getId(),
                        'relation' => get_class($file),
                        'relation_id' => $file->getId(),
                        'action' => AuditLogEvents::REMOVED,
                        'user_id' => auth()->id(),
                        'ip_address' => request()->ip(),
                        'message' => [
                            'The file with name :name was removed from the Ticket with ID :id.',
                            [
                                'name' => $file->getName(),
                                'id' => $ticket->getId(),
                            ]
                        ]
                    ]
                );
            }
        } catch (Throwable $e) {
            Sentry::captureException($e);
        }
    }
}