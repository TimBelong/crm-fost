<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Symfony\Component\Console\Command\Command as CommandAlias;

class ExportBranchesToCsv extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'export:branches-csv';
    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Export branch data to a CSV file';

    /**
     * Execute the console command.
     *
     * @return int
     */
    public function handle()
    {
        // Path to save the CSV file (storage/app/branches.csv)
        $filePath = storage_path('data/new_HMG_BNL_17.02.2025.csv');


        // Open the file for writing
        $fileHandle = fopen($filePath, 'w');
        if (!$fileHandle) {
            $this->error("Failed to open the file: $filePath");

            return Command::FAILURE;
        }

        // Write the header row to the CSV
        fputcsv($fileHandle, ['Branch Number', 'Branch Address', 'Old Date', 'New Date']);

        $filename = storage_path('data/HMG_BNL_17.02.2025.csv');
        $file = fopen($filename, 'r');

        while (($row = fgetcsv($file, 5000, ';')) !== false) {
            $branchNumber = trim($row[0]);
            $branchAddress = $row[3];
            $oldDate = trim($row[6]);
            $newDate = trim($row[5]);
            $oldDate1 = trim($row[8]);
            $newDate1 = trim($row[7]);
            $oldDate2 = trim($row[10]);
            $newDate2 = trim($row[9]);

            // Write each set of dates as a row in the CSV
            fputcsv($fileHandle, [$branchNumber, $branchAddress, $oldDate, $newDate]);
            fputcsv($fileHandle, [$branchNumber, $branchAddress, $oldDate1, $newDate1]);
            fputcsv($fileHandle, [$branchNumber, $branchAddress, $oldDate2, $newDate2]);
        }
        fclose($file);

        // Close the file handle
        fclose($fileHandle);

        $this->info("CSV file created successfully at $filePath");

        return CommandAlias::SUCCESS;
    }
}