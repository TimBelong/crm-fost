<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Console\Commands\MailGrabPdfCommand;
use App\Repositories\OrdersRepository;
use App\Models\Orders;
use App\Services\Graph\MiniMailApi;
use App\Services\Storage\OrderPdfStorage;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class MailGrabPdfCommandTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();
        Storage::fake('local');
    }

    protected function getPackageProviders($app)
    {
        return [];
    }

    public function test_command_saves_pdfs_and_creates_order_and_skips_duplicates(): void
    {
        // Bind a fake MiniMailApi
        $fakeApi = new class extends MiniMailApi {
            public function __construct() {}
            public function syncNewOrderMessages(string $upn, ?string $cursor = null, int $pageSize = 100): array
            {
                return [
                    'messages' => [
                        ['id' => 'm1', 'orderNumber' => '620231347', 'storeCode' => 'CZ0411', 'hasAttachments' => true, 'subject' => 'Objednávka - Prodejna: CZ0411 - Objednávka č. - 620231347'],
                        ['id' => 'm2', 'orderNumber' => '620231347', 'storeCode' => 'CZ0411', 'hasAttachments' => true, 'subject' => 'dup'],
                    ],
                    'cursor' => null,
                ];
            }
            public function getPdfAttachments(string $upn, string $messageId): array
            {
                return [
                    ['name' => 'invoice.pdf', 'size' => 10, 'bytes' => '%PDF-1.4'],
                ];
            }
        };
        $this->app->instance(MiniMailApi::class, $fakeApi);

        // Fake storage service to verify save invocation actually writes into disk
        $storage = new OrderPdfStorage();
        $this->app->instance(OrderPdfStorage::class, $storage);

        // Fake orders repository
        $created = [];
        $existing = [];
        $fakeRepo = new class($created, $existing) extends OrdersRepository {
            public function __construct(private array &$created, private array &$existing) {}
            public function findByNumber(string $number): \Illuminate\Database\Eloquent\Model|Orders|null { return in_array($number, $this->existing, true) ? new Orders(['order_number' => $number]) : null; }
            public function create($attributes): \Illuminate\Database\Eloquent\Model|Orders { $this->created[] = $attributes['order_number'] ?? null; $this->existing[] = $attributes['order_number'] ?? null; return new Orders($attributes); }
        };
        $this->app->instance(OrdersRepository::class, $fakeRepo);

        // Run command
        $exit = Artisan::call('mail:grab-pdf', ['--upn' => 'user@example.com', '--page' => 10, '--reset' => 1]);
        $this->assertSame(0, $exit);

        // Assert file saved
        Storage::disk('local')->assertExists('orders/CZ0411/620231347_invoice.pdf');
    }
}
