<?php

namespace App\Console\Commands;

use App\Enums\OrderTypes;
use App\Enums\VisitTypes;
use App\Models\ClientBranches;
use App\Models\Orders;
use App\Models\VisitsSchedule;
use App\Traits\ExcelDataTrait;
use Carbon\Carbon;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Throwable;
use Yiisoft\Arrays\ArrayHelper;

class RestoreVisits extends Command
{
    use ExcelDataTrait;
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'app:restore-visits';
    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Command description';

    protected function parseSource(
        string $path,
        int $branchIndex,
        int $dateFirstIndex,
        int $dateLastIndex,
        Carbon $dateFrom,
        Carbon $dateTo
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

                $dates = [];

                for ($i = $dateFirstIndex; $i <= $dateLastIndex; $i++) {
                    if (!empty($row[$i])) {
                        try {
                            $parsedDate = Carbon::parse(trim($row[$i]));
                            if ($parsedDate->lt($dateFrom) || $parsedDate->gt($dateTo)) {
                                continue; // Skip dates outside the specified range
                            }

                            $dates[] = $parsedDate;
                        } catch (Throwable $e) {
                            $this->warn("Invalid date format: {$row[$i]}");
                        }
                    }
                }

                if (count($dates)) {
                    $data[$branch->getNumber()] = [
                        'branch' => [
                            'id' => $branch->getId(),
                            'number' => $branch->getNumber(),
                            'label' => $branch->getLabel(),
                        ],
                        'new_dates' => collect($dates)->map(function (Carbon $date) {
                            return $date->format('d.m.Y');
                        })->toArray(),
                    ];
                }
            }
            fclose($handle);
        }

        return $data;
    }

    protected function restoreVisits(array $branches): void
    {
        DB::transaction(function () use ($branches) {
            foreach ($branches as $branchData) {
                if (!isset($branchData['branch']['id']) || !isset($branchData['new_dates'])) {
                    $this->error('Invalid branch data structure.');
                    continue;
                }

                /** @var ClientBranches $branch */
                $branch = ClientBranches::find($branchData['branch']['id']);
                $newDates = $branchData['new_dates'];

                foreach ($newDates as $newDate) {
                    $newDate = Carbon::parse($newDate);
                    $visit = VisitsSchedule::query()
                        ->where('date', '=', $newDate->format('Y-m-d H:i:s'))
                        ->where('client_branch_id', '=', $branch->getId())
                        ->where('type', '=', VisitTypes::CUMULATIVE)
                        ->withTrashed()
                        ->first();

                    if ($visit instanceof VisitsSchedule) {
                        if ($visit->trashed()) {
                            $this->info('Branch: ' . $branch->getLabel() . ' date: ' . $newDate->format('d.m.Y'));
                            $visit->restore();
                        }
                    }
                }
            }

            $this->info('Visit migration completed.');
        });
    }

    public function handle(): void
    {
        $dateFrom = now();
        $dateTo = Carbon::parse('2027-01-01');

        $newBranchesM = $this->parseSource(
            path:           'data/1x2hotline_062025.csv',
            branchIndex:    1,
            dateFirstIndex: 6,
            dateLastIndex:  10,
            dateFrom:       $dateFrom,
            dateTo:         $dateTo
        );

        $newBranchesL = $this->parseSource(
            path:           'data/1x_hotilne_062025.csv',
            branchIndex:    1,
            dateFirstIndex: 6,
            dateLastIndex:  10,
            dateFrom:       $dateFrom,
            dateTo:         $dateTo
        );

        $result = ArrayHelper::merge($newBranchesM, $newBranchesL);
        $this->restoreVisits($result);
    }
}
