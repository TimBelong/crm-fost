<?php

namespace App\Repositories;

use App\Models\MailSyncCursor;

class MailSyncCursorRepository
{
    public function getCursor(string $upn, string $folderId = 'inbox'): ?string
    {
        $row = MailSyncCursor::query()
            ->where('upn', $upn)
            ->where('mail_folder_id', $folderId)
            ->first();

        return $row?->cursor;
    }

    public function saveCursor(string $upn, string $folderId, ?string $cursor): void
    {
        MailSyncCursor::query()->updateOrCreate(
            ['upn' => $upn, 'mail_folder_id' => $folderId],
            ['cursor' => $cursor]
        );
    }
}
