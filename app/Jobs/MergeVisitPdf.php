<?php

declare(strict_types=1);

namespace App\Jobs;

use App\Repositories\FilesRepository;
use App\Repositories\VisitsScheduleRepository;
use App\Services\FilesService;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Cache;
use Throwable;

class MergeVisitPdf implements ShouldQueue
{
    use Dispatchable;
    use InteractsWithQueue;
    use Queueable;
    use SerializesModels;

    public int $timeout = 300;
    public int $tries = 1;
    private const STATUS_QUEUED = 'queued';
    private const STATUS_PROCESSING = 'processing';
    private const STATUS_COMPLETED = 'completed';
    private const STATUS_FAILED = 'failed';

    public function __construct(
        private readonly int $visitId,
        private readonly string $cacheKey
    ) {
        $this->onQueue('default');
        $this->onConnection('redis');
    }

    /**
     * @throws Throwable
     */
    public function handle(FilesService $filesService, FilesRepository $filesRepository): void
    {
        try {
            $visitRepository = app(VisitsScheduleRepository::class);
            $visit = $visitRepository->find($this->visitId);

            $this->updateStatus(self::STATUS_PROCESSING);

            $pdfFiles = $filesRepository->getPdfFilesFromVisitOrders($visit);
            $outputPath = $filesService->mergePdfFiles($pdfFiles);

            Cache::put($this->cacheKey, [
                'status' => self::STATUS_COMPLETED,
                'url' => route('viewMergedPdf', ['filename' => basename($outputPath)]),
            ],         now()->addMinutes(10));
        } catch (Throwable $e) {
            $this->updateStatus(self::STATUS_FAILED, $e->getMessage());
            throw $e;
        }
    }

    public function failed(Throwable $exception): void
    {
        $this->updateStatus(self::STATUS_FAILED, $exception->getMessage());
    }

    private function updateStatus(string $status, ?string $error = null): void
    {
        $data = ['status' => $status];

        if ($error) {
            $data['error'] = $error;
        }

        Cache::put($this->cacheKey, $data, now()->addMinutes(10));
    }
}