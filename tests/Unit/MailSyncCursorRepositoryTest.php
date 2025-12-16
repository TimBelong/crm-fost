<?php

namespace Tests\Unit;

use App\Models\MailSyncCursor;
use App\Repositories\MailSyncCursorRepository;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class MailSyncCursorRepositoryTest extends TestCase
{
    use RefreshDatabase;

    public function test_upsert_and_fetch_cursor(): void
    {
        $repo = new MailSyncCursorRepository();
        $upn = 'user@example.com';
        $folder = 'inbox';

        $this->assertNull($repo->getCursor($upn, $folder));

        $repo->saveCursor($upn, $folder, 'cursor-1');
        $this->assertSame('cursor-1', $repo->getCursor($upn, $folder));

        // update
        $repo->saveCursor($upn, $folder, 'cursor-2');
        $this->assertSame('cursor-2', $repo->getCursor($upn, $folder));

        // another folder retains its own cursor
        $repo->saveCursor($upn, 'archive', 'arch-1');
        $this->assertSame('arch-1', $repo->getCursor($upn, 'archive'));
        $this->assertSame('cursor-2', $repo->getCursor($upn, $folder));

        $this->assertSame(2, MailSyncCursor::query()->count());
    }
}
