<?php

declare(strict_types=1);

namespace App\Console\Commands;

use App\Models\Materials;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

class MaterialsPriorityImport extends Command
{
    protected $signature = 'app:materials-priority-import';
    protected $description = 'Import materials priority from CSV file based on name matching';

    /**
     * CSV file path relative to storage directory
     */
    private const CSV_FILE_PATH = 'data/Top-materiál.csv';

    /**
     * CSV file delimiter
     */
    private const CSV_DELIMITER = ',';

    /**
     * Maximum number of characters per CSV line
     */
    private const CSV_MAX_LINE_LENGTH = 1000;

    /**
     * Priority value to set for matched materials
     */
    private const PRIORITY_MATCHED = 1;

    /**
     * Priority value to set for unmatched materials
     */
    private const PRIORITY_UNMATCHED = 100;

    /**
     * Processing counters
     */
    private int $processedCount = 0;
    private int $matchedCount = 0;
    private int $unmatchedCount = 0;
    private int $skippedCount = 0;

    /**
     * Execute the console command
     */
    public function handle(): void
    {
        try {
            $this->info('Starting materials priority import...');

            $filePath = storage_path(self::CSV_FILE_PATH);

            if (!file_exists($filePath)) {
                $this->error("File not found: {$filePath}");
                return;
            }

            $this->processCSVFile($filePath);
            $this->setUnmatchedMaterialsPriority();

            $this->info("- Total processed: {$this->processedCount}");
            $this->info("- Materials matched (priority 1): {$this->matchedCount}");
            $this->info("- Materials unmatched (priority 100): {$this->unmatchedCount}");
        } catch (\Exception $e) {
            $this->error('An error occurred during import: ' . $e->getMessage());
        }
    }

    /**
     * Process CSV file and update materials priority
     */
    private function processCSVFile(string $filePath): void
    {
        $handle = fopen($filePath, 'r');

        if ($handle === false) {
            throw new \RuntimeException('Failed to open CSV file');
        }

        while (($data = fgetcsv($handle, self::CSV_MAX_LINE_LENGTH, self::CSV_DELIMITER)) !== false) {
            $this->processDataRow($data);
        }

        fclose($handle);
    }

    /**
     * Process a single data row from CSV
     */
    private function processDataRow(array $data): void
    {
        $this->processedCount++;

        // Skip empty rows
        if (empty($data) || empty($data[0])) {
            $this->skippedCount++;
            return;
        }

        // Get material name from first column
        $materialName = trim($data[0]);

        if (empty($materialName)) {
            $this->skippedCount++;
            return;
        }

        $this->processMaterial($materialName);
    }

    /**
     * Process single material and update priority based on match
     */
    private function processMaterial(string $materialName): void
    {
        try {
            DB::beginTransaction();
            $material = Materials::where('name', $materialName)->first();

            if ($material) {
                $this->matchedCount++;
                $material->setPriority(self::PRIORITY_MATCHED);
                $material->save();
            }

            DB::commit();
        } catch (\Exception $e) {
            DB::rollBack();
            $this->error("Failed to process material '{$materialName}': " . $e->getMessage());
        }
    }

    /**
     * Set priority 100 for all materials that were not found in CSV
     */
    private function setUnmatchedMaterialsPriority(): void
    {
        try {
            DB::beginTransaction();
            $unmatchedMaterials = Materials::where('priority', '!=', self::PRIORITY_MATCHED)
                ->orWhereNull('priority')
                ->get();

            foreach ($unmatchedMaterials as $material) {
                $material->setPriority(self::PRIORITY_UNMATCHED);
                $material->save();
                $this->unmatchedCount++;
            }

            DB::commit();
        } catch (\Exception $e) {
            DB::rollBack();
            $this->error("Failed to set unmatched materials priority: " . $e->getMessage());
        }
    }
}
