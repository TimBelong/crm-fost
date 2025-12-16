<?php

namespace App\Console\Commands;

use App\Models\ClientBranches;
use App\Traits\ExcelDataTrait;
use DB;
use Illuminate\Console\Command;
use Yiisoft\Arrays\ArrayHelper;

class UpdateRun extends Command
{
    use ExcelDataTrait;

    protected $signature = 'foster:update-run';
    protected $description = 'Updates RUN for branches based on the new schedule';

    protected function parseSource(
        string $path,
        int $branchIndex,
        int $runIndex = 3,
    ): array {
        $data = [];
        $filename = storage_path($path);

        if (!file_exists($filename)) {
            $this->error("File not found: {$filename}");

            return $data;
        }

        if (($handle = fopen($filename, 'r')) !== false) {
            while (($row = fgetcsv($handle, 5000, ';')) !== false) {
                if (count($row) < 3) {
                    continue;
                }

//                if ($row[$branchIndex] != 263) {
//                    continue;
//                }

                $branch = $this->findBranchByNumber(trim($row[$branchIndex]));

                if (!$branch) {
                    $this->error("Branch not found for number: {$row[$branchIndex]}");
                    continue;
                }

                $data[$branch->getNumber()] = [
                    'branch' => [
                        'id' => $branch->getId(),
                        'number' => $branch->getNumber(),
                        'label' => $branch->getLabel(),
                        'run' => trim($row[$runIndex]),
                    ],
                ];
            }
            fclose($handle);
        }

        return $data;
    }

    protected function updateBranches(array $branches): void
    {
        DB::transaction(function () use ($branches) {
            foreach ($branches as $branchData) {
                if (!isset($branchData['branch']['id']) || !isset($branchData['branch']['run'])) {
                    $this->error('Invalid branch data structure.');
                    continue;
                }

                /** @var ClientBranches $branch */
                $branch = ClientBranches::find($branchData['branch']['id']);

                if (!$branch) {
                    $this->error('Branch not found: ' . $branchData['branch']['id']);
                    continue;
                }

                $branch->setRun($branchData['branch']['run']);

                if (!$branch->save()) {
                    $this->error('Failed to update branch: ' . $branch->getLabel());
                }
            }
            $this->info('RUN update completed.');
        });
    }

    public function printBranches(array $branches)
    {
        foreach ($branches as $branchData) {
            if (!isset($branchData['branch']) || !isset($branchData['branch']['run'])) {
                $this->error('Invalid branch data structure.');
                continue;
            }

            /** @var ClientBranches $branch */
            $branch = ClientBranches::find($branchData['branch']['id']);
            if (!$branch) {
                $this->error('Branch not found: ' . $branchData['branch']['id']);
                continue;
            }

            $this->info($branch->getLabel() . ' - ' . $branch->getRun() . ' - ' . $branchData['branch']['run']);
        }
    }

    public function handle(): void
    {
        $branchesBnl = $this->parseSource(
            path:        'data/old_bnl_2025.csv',
            branchIndex: 0,
            runIndex:    3,
        );

        $branchesMer = $this->parseSource(
            path:           'data/old_cer_mer_2025.csv',
            branchIndex:    1,
        );

        $result = ArrayHelper::merge($branchesBnl, $branchesMer);
        $this->printBranches($result);
        $this->updateBranches($result);
    }
}
