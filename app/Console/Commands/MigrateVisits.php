<?php

declare(strict_types=1);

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

class MigrateVisits extends Command
{
    use ExcelDataTrait;

    protected $signature = 'foster:migrate-visits';
    protected $description = 'Migrates orders from old visits to new visit dates based on the updated schedule';

    protected function migrateVisits(string $path): void
    {
        DB::transaction(function () use ($path) {
            $branches = $this->parseSource($path);

            foreach ($branches as $branchData) {
                /** @var ClientBranches $branch */
                $branch = $branchData['branch'];
                $newDates = $branchData['new_dates'];

                $branchOrders = $branch->orders()
                    ->where('created_at', '>=', Carbon::parse('2025-05-05'))
                    ->where('type', '=', OrderTypes::CUMULATIVE)
                    ->where('until_date', '>=', Carbon::parse('2025-06-23'))
                    ->get();

                $branchVisits = $branch->visits()
                    ->where('type', '=', OrderTypes::CUMULATIVE)
                    ->where('date', '>=', Carbon::parse('2025-06-27'))
                    ->withTrashed()
                    ->get();

                /** @var VisitsSchedule $branchVisit */
                foreach ($branchVisits as $branchVisit) {
                    $branchVisit->delete();
                }

                foreach ($newDates as $newDate) {
                    $visit = VisitsSchedule::query()
                        ->where('date', '=', $newDate->format('Y-m-d H:i:s'))
                        ->where('client_branch_id', '=', $branch->getId())
                        ->where('type', '=', VisitTypes::CUMULATIVE)
                        ->withTrashed()
                        ->first();

                    if ($visit instanceof VisitsSchedule) {
                        if ($visit->trashed()) {
                            $visit->restore();
                        }
                    } else {
                        $this->createVisit($newDate->format('Y-m-d'), $branch, VisitTypes::CUMULATIVE);
                    }
                }

                /** @var Orders $order */
                foreach ($branchOrders as $order) {
                    $order->visits()->detach();

                    $orderVisit = VisitsSchedule::query()
                        ->where('client_branch_id', '=', $order->getClientBranchId())
                        ->where('date', '>=', Carbon::parse('2025-06-23'))
                        ->where('type', '=', VisitTypes::CUMULATIVE)
                        ->orderBy('date')
                        ->first();

                    $nextVisit = VisitsSchedule::query()
                        ->where('client_branch_id', '=', $order->getClientBranchId())
                        ->where('date', '>', Carbon::parse($orderVisit->getDate())->format('Y-m-d H:i:s'))
                        ->where('type', '=', VisitTypes::CUMULATIVE)
                        ->orderBy('date')
                        ->first();

                    $this->info(
                        $branch->getNumber() . ': Processing order: ' . $order->getOrderNumber() . ' until date: '
                        . $order->getUntilDate() . ' visit dates: ' . $orderVisit->getDate() . ' next visit: '
                        . ($nextVisit ? $nextVisit->getDate() : 'none')
                    );

                    if (Carbon::parse($nextVisit->getDate())->lt(Carbon::parse($order->getUntilDate()))) {
                        $this->error(
                            'Next visit date is before order until date for order: ' . $order->getOrderNumber()
                        );
                    }

                    if (Carbon::parse($orderVisit->getDate())->gt(Carbon::parse($order->getUntilDate()))) {
                        $this->error(
                            'Order visit date is before order until date for order: ' . $order->getOrderNumber()
                        );
                    }

                    $order->visits()->attach($orderVisit);
                }
            }

            $this->info('Visit migration completed.');
        });
    }

    public function handle()
    {
        $this->migrateVisits('data/1x2hotline_062025.csv');
        $this->migrateVisits('data/1x_hotilne_062025.csv');
    }
}