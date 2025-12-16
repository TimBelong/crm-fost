<?php

namespace App\Console\Commands;

use App\Enums\OrderTypes;
use App\Enums\VisitTypes;
use App\Models\ClientBranches;
use App\Models\Orders;
use App\Models\VisitsSchedule;
use App\Traits\ExcelDataTrait;
use Carbon\Carbon;
use DB;
use Illuminate\Console\Command;
use Throwable;
use Yiisoft\Arrays\ArrayHelper;

class ImportVisits extends Command
{
    use ExcelDataTrait;

    protected $signature = 'foster:import-visits';
    protected $description = 'Migrates orders from old visits to new visit dates based on the updated schedule';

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

                $orders = $branch->orders()
                    ->where('created_at', '>=', Carbon::parse('2025-04-05'))
                    ->where('type', '=', OrderTypes::CUMULATIVE)
                    ->where('until_date', '>=', Carbon::parse('2025-06-23'))
                    ->get();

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
                        'orders' => collect($orders)->map(function ($order) {
                            return [
                                'order_number' => $order->getOrderNumber(),
                                'until_date' => $order->getUntilDate()->format('d.m.Y'),
                            ];
                        })->toArray(),
                    ];
                }
            }
            fclose($handle);
        }

        return $data;
    }

    protected function migrateVisits(array $branches): void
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
                        $this->info('Visit already exists for branch: ' . $branch->getLabel() . ', date: ' . $newDate->format('Y-m-d'));
                        if ($visit->trashed()) {
                            $this->error('Restoring visit for branch: ' . $branch->getLabel() . ', date: ' . $newDate->format('Y-m-d'));
                            $visit->restore();
                        }
                    } else {
                        $this->createVisit($newDate->format('Y-m-d'), $branch, VisitTypes::CUMULATIVE);
                    }
                }
            }

            $this->info('Visit migration completed.');
        });
    }

    public function printBranches(array $branches) {
        foreach ($branches as $branchData) {
            if (!isset($branchData['branch']) || !isset($branchData['new_dates'])) {
                $this->error('Invalid branch data structure.');
                continue;
            }

            /** @var ClientBranches $branch */
            $branch = ClientBranches::find($branchData['branch']['id']);
            if (!$branch) {
                $this->error('Branch not found: ' . $branchData['branch']['id']);
                continue;
            }
            if (count($branchData['orders']) > 0) {
                $this->info(
                    $branch->getLabel() . ' - Vyjezd: ' . implode(', ', $branchData['new_dates'])
                );
                foreach ($branchData['orders'] as $order) {
                    $this->info(
                        'Order: ' . $order['order_number'] . ' - Vyridit do: ' . $order['until_date']
                    );
                }
            }

        }
    }

    public function handle(): void
    {
        $dateFrom = Carbon::parse('2025-06-26');
        $dateTo = Carbon::parse('2027-01-01');

        $newBranchesM = $this->parseSource(
            path:           'data/1x2hotline_2026.csv',
            branchIndex:    1,
            dateFirstIndex: 6,
            dateLastIndex:  12,
            dateFrom:       $dateFrom,
            dateTo:         $dateTo
        );

        $newBranchesL = $this->parseSource(
            path:           'data/1x_hotline_2026.csv',
            branchIndex:    1,
            dateFirstIndex: 6,
            dateLastIndex:  22,
            dateFrom:       $dateFrom,
            dateTo:         $dateTo
        );

        $result = ArrayHelper::merge($newBranchesM, $newBranchesL);
//        $this->printBranches($result);
        $this->migrateVisits($result);
    }
}
