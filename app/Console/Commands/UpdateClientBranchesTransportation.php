<?php

declare(strict_types=1);

namespace App\Console\Commands;

use App\Repositories\ClientBranchesRepository;
use App\Repositories\TransportationRepository;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Log;
use Throwable;

class UpdateClientBranchesTransportation extends Command
{
    protected $signature = 'app:update-client-branches-transportation';
    protected $description = 'Updates client_branches.transportation_id from CSV file';

    private int $processed = 0;
    private int $updated = 0;
    private int $skipped = 0;

    private const CSV_FILE_PATH = 'data/ClientBranches_Transportation.csv';
    private const CSV_DELIMITER = ',';
    private const CSV_MAX_LINE_LENGTH = 2000;

    public function handle(): void
    {
        try {
            $filePath = storage_path(self::CSV_FILE_PATH);

            if (!file_exists($filePath)) {
                $this->error("File not found: {$filePath}");
                return;
            }

            $this->info('Updating client branches transportation...');
            $file = fopen($filePath, 'r');
            if ($file === false) {
                $this->error('Failed to open CSV file');
                return;
            }

            $index = 0;
            while (($row = fgetcsv($file, self::CSV_MAX_LINE_LENGTH, self::CSV_DELIMITER)) !== false) {
                if ($index > 0) {
                    if (count($row) < 4) {
                        $this->skipped++;
                        $index++;
                        continue;
                    }

                    $branchIdRaw = trim((string)($row[0] ?? ''));
                    $transportationIdRaw = trim((string)($row[3] ?? ''));

                    if ($transportationIdRaw === '') {
                        $this->skipped++;
                        $index++;
                        continue;
                    }

                    $branchId = is_numeric($branchIdRaw) ? (int)$branchIdRaw : null;
                    $transportationId = is_numeric($transportationIdRaw) ? (int)$transportationIdRaw : null;

                    if ($branchId === null || $transportationId === null) {
                        $this->skipped++;
                        $index++;
                        continue;
                    }

                    $this->processed++;

                    /** @var ClientBranchesRepository $clientBranchesRepository */
                    $clientBranchesRepository = app(ClientBranchesRepository::class);
                    $branch = $clientBranchesRepository->find($branchId);
                    if (!$branch) {
                        $this->skipped++;
                        $index++;
                        continue;
                    }

                    /** @var TransportationRepository $transportationRepository */
                    $transportationRepository = app(TransportationRepository::class);
                    $transportation = $transportationRepository->find($transportationId);
                    if (!$transportation) {
                        $this->skipped++;
                        $index++;
                        continue;
                    }

                    $branch->setTransportationId($transportationId);
                    $branch->save();

                    $this->updated++;
                }

                $index++;
            }
            fclose($file);

            $this->displayResults();
            $this->info('Completed successfully.');
        } catch (Throwable $e) {
            $this->error('An error occurred: ' . $e->getMessage());
            Log::error('UpdateClientBranchesTransportation error', [
                'message' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
            ]);
        }
    }

    private function displayResults(): void
    {
        $this->info('Results:');
        $this->info("- Processed (with transportation id present): {$this->processed}");
        $this->info("- Updated: {$this->updated}");
        $this->info("- Skipped: {$this->skipped}");
    }
}
