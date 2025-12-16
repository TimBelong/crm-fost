<?php

namespace App\Console\Commands;

use App\DataObjects\OrderCreateDto;
use App\Enums\OrderOptions;
use App\Enums\OrderStatuses;
use App\Enums\OrderTypes;
use App\Enums\VisitTypes;
use App\Models\Files;
use App\Models\Orders;
use App\Models\User;
use App\Models\VisitsSchedule;
use App\Repositories\OrdersRepository;
use App\Repositories\VisitsScheduleRepository;
use App\Services\FilesService;
use App\Services\Graph\GraphClientFactory;
use App\Services\Graph\MiniMailApi;
use App\Services\OrdersService;
use App\Services\Storage\OrderPdfStorage;
use Carbon\Carbon;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Auth;
use Throwable;

class MailGrabPdfCommand extends Command
{
    protected $signature = 'mail:grab-pdf {--upn=} {--page=100} {--reset=}';
    protected $description = 'Incrementally sync order emails via Microsoft Graph delta and save PDF attachments when needed.';

    public function handle(): int
    {
        /** @var User $user */
        $user = User::find(2);
        Auth::setUser($user);

        $upn = (string)($this->option('upn') ?: config('graph.default_mailbox_upn'));

        if ($upn === '') {
            $this->error('Mailbox UPN not provided. Use --upn= or set GRAPH_MAILBOX_UPN in env.');

            return 1;
        }

        $pageSize = (int)($this->option('page') ?: config('mail_sync.page', 100));
        $reset = (bool)$this->option('reset');
        $folder = (string)config('mail_sync.folder', 'inbox');
        $maxPages = (int)config('mail_sync.max_pages', 10);

        try {
            $client = GraphClientFactory::make();
        } catch (Throwable $e) {
            $this->error('Graph client init failed: ' . $e->getMessage());

            return 2;
        }

        $api = app()->bound(MiniMailApi::class) ? app(MiniMailApi::class) : new MiniMailApi($client);
        $cursorRepo = new \App\Repositories\MailSyncCursorRepository();
        $ordersRepo = app()->bound(OrdersRepository::class) ? app(OrdersRepository::class) : new OrdersRepository();
        /** @var OrdersService $ordersService */
        $ordersService = app(OrdersService::class);
        $storage = app(OrderPdfStorage::class);
        // Files processing moved into OrderPdfStorage

        $storedCursor = $reset ? null : $cursorRepo->getCursor($upn, $folder);
        $this->info(
            sprintf(
                'Mail sync start — upn=%s, folder=%s, cursor? %s, page=%d, max_pages=%d',
                $upn,
                $folder,
                $storedCursor ? 'yes' : 'no',
                $pageSize,
                $maxPages
            )
        );

        $totalProcessed = 0;
        $totalPdfFound = 0;
        $totalSaved = 0;
        $pages = 0;
        $newCursor = $storedCursor;
        $rows = [];
        $cursor = $storedCursor;

        try {
            do {
                $pages++;
                $res = $api->syncNewOrderMessages($upn, $cursor, $pageSize);
                $cursor = $res['cursor'] ?? null;
                $newCursor = $cursor ?? $newCursor;

                foreach ($res['messages'] as $msg) {
                    $totalProcessed++;
                    $orderNumber = (string)($msg['orderNumber'] ?? '');

                    if ($orderNumber === '') {
                        $this->line('Skip message without parsed order number: ' . ($msg['subject'] ?? ''));
                        continue;
                    }

                    if ($ordersRepo->findByNumber($orderNumber)) {
                        $this->line("Order {$orderNumber} already exists, skip");
                        continue;
                    }

                    if (empty($msg['hasAttachments'])) {
                        $this->line("Order {$orderNumber} has no attachments, skip");
                        continue;
                    }

                    try {
                        $pdfs = $api->getPdfAttachments($upn, (string)$msg['id']);
                    } catch (Throwable $e) {
                        $this->line(
                            'Failed to fetch attachments for message ' . ($msg['id'] ?? '') . ': ' . $e->getMessage()
                        );
                        continue;
                    }

                    $totalPdfFound += count($pdfs);
                    $file = null;
                    try {
                        /** @var OrderPdfStorage $storage */
                        $file = $storage->save($pdfs, $user);
                        $totalSaved += count($pdfs);
                    } catch (Throwable $e) {
                        $this->line('Failed to process PDFs for order ' . $orderNumber . ': ' . $e->getMessage());
                        continue;
                    }

                    $scan = null;
                    if ($file instanceof Files) {
                        /** @var FilesService $fileService */
                        $fileService = app(FilesService::class);
                        $scan = $fileService->scanOrderPdf($file);

                        if (empty($scan->getVisitDate())) {
                            $this->line($scan->toJson());
                            $this->line("Order {$orderNumber} has no visit date, skip");
                            continue;
                        }
                    }

                    $order = null;
                    $visitsId = [];
                    try {
                        // Build DTO from scan results
                        $untilDate = null;
                        if ($msg['type'] == 'objednavka') {
                            $type = OrderTypes::REGULAR;
                        } else {
                            $type = OrderTypes::CUMULATIVE;
                        }

                        $scan->setType($type);

                        if (!empty($scan?->getVisitDate())) {
                            $untilDate = Carbon::parse($scan->getVisitDate())->format('Y-m-d');
                        }

                        /** @var VisitsScheduleRepository $visitRepository */
                        $visitRepository = app(VisitsScheduleRepository::class);
                        if (!empty($scan?->getBranch()?->getId()) && $type === OrderTypes::CUMULATIVE) {
                            $visit = $visitRepository->findByDate(
                                $scan?->getBranch()?->getId(),
                                Carbon::parse($scan->getVisitDate()),
                                VisitTypes::CUMULATIVE
                            );

                            if ($visit instanceof VisitsSchedule) {
                                $visitsId[] = [
                                    'id' => $visit->getId(),
                                    'text' => $visit->getDate(),
                                ];
                            }
                        }

                        $dto = new OrderCreateDto(
                            companyId:              $user->getActiveCompanyId(),
                            orderNumber:            $scan?->getOrderNumber(),
                            clientBranchId:         $scan?->getBranch()?->getId(),
                            untilDate:              $untilDate,
                            type:                   $scan?->getType(),
                            note:                   $scan?->getNote(),
                            clientNotificationMail: $scan?->getClientNotificationMail(),
                            hmg:                    $scan?->getType() === OrderTypes::CUMULATIVE ? OrderOptions::HMG
                                                        : OrderOptions::EXT,
                            run:                    $scan?->getBranch()?->getRun(),
                            status:                 OrderStatuses::IN_PROGRESS,
                        );

                        // Use OrdersService to create order and visits according to business rules
                        /** @var Orders $order */
                        $order = $ordersService->createOrder(
                            orderParams: $dto->toArray(),
                            visitsId:    $visitsId,
                            file:        $file,
                        );

                        if ($order instanceof Orders) {
                            // File is already attached inside OrdersService, but keep relation id for compatibility
                            $file->setRelationId($order->getId());
                            $file->save();
                        }
                    } catch (Throwable $e) {
                        $this->line('Failed to create order ' . $orderNumber . ': ' . $e->getMessage());
                    }

                    $this->line("Order {$orderNumber} saved with " . count($pdfs) . " PDFs");
                }

                if (!$cursor || $pages >= $maxPages) {
                    break;
                }
            } while ($pages < $maxPages);
        } catch (Throwable $e) {
            $this->error('Sync failed: ' . $e->getMessage());
            // Only persist cursor if we obtained a new one during this run
            if ($newCursor && $newCursor !== $storedCursor) {
                $cursorRepo->saveCursor($upn, $folder, $newCursor);
                $this->line('Stored new cursor despite partial failure.');
            }

            return 2;
        }

        if ($newCursor && $newCursor !== $storedCursor) {
            $cursorRepo->saveCursor($upn, $folder, $newCursor);
        }

        if (empty($rows)) {
            $this->info('No PDF attachments found.');
        } else {
            $this->table(['Message ID', 'Attachment', 'Saved to'], $rows);
        }
        $this->line(
            sprintf(
                'Summary — pages: %d, processed: %d, pdf_found: %d, saved: %d, cursor_set: %s',
                $pages,
                $totalProcessed,
                $totalPdfFound,
                $totalSaved,
                $newCursor ? 'yes' : 'no'
            )
        );

        return 0;
    }
}
