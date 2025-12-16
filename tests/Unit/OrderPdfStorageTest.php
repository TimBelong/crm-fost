<?php

declare(strict_types=1);

namespace Tests\Unit;

use App\Services\Storage\OrderPdfStorage;
use Illuminate\Filesystem\FilesystemAdapter;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class OrderPdfStorageTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();
        Storage::fake('local');
    }

    public function test_saves_pdfs_with_sanitized_names(): void
    {
        /** @var FilesystemAdapter $disk */
        $disk = Storage::disk('local');
        $svc = new OrderPdfStorage();

        $pdfs = [
            ['name' => 'invo!ce#1.pdf', 'size' => 10, 'bytes' => '%PDF-1.4'],
            ['name' => 'Report 2.PDF', 'size' => 10, 'bytes' => '%PDF-1.4'],
        ];
        $svc->save('620231347', 'CZ0411', $pdfs);

        $disk->assertExists('orders/CZ0411/620231347_invo_ce_1.pdf');
        $disk->assertExists('orders/CZ0411/620231347_Report 2.PDF');
    }
}
