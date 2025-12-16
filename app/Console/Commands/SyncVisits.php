<?php

namespace App\Console\Commands;

use App\Enums\VisitTypes;
use App\Models\VisitsSchedule;
use Carbon\Carbon;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

class SyncVisits extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'app:sync-visits';
    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Command description';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $today = now();

        while ($today->format('Y-m-d') <= now()->addDays(300)->format('Y-m-d')) {
            $branches = DB::table('visits_schedule')
                ->select(
                    [
                        'client_branches.id',
                        DB::raw('CONCAT(client_branches.city, " | ", client_branches.address) as name'),
                        DB::raw('COUNT(visits_schedule.id) as visits_count'),
                    ]
                )
                ->leftJoin('client_branches', 'client_branches.id', '=', 'visits_schedule.client_branch_id')
                ->whereBetween('date', [$today->format('Y-m-d 00:00:00'), $today->format('Y-m-d 23:59:59')])
                ->where('visits_schedule.type', '=', VisitTypes::CUMULATIVE)
                ->groupBy('client_branch_id')
                ->having('visits_count', '>', 1)
                ->get();

            foreach ($branches as $branch) {
                echo $today->format('d.m.Y') . ': ' . $branch->name . ' - ' . $branch->visits_count . PHP_EOL;

                $visits = DB::table('visits_schedule')
                    ->select(
                        [
                            'visits_schedule.id',
                            'visits_schedule.date',
                            DB::raw('COUNT(orders.id) as orders_count'),
                        ]
                    )
                    ->leftJoin('orders', 'orders.visit_date_id', '=', 'visits_schedule.id')
                    ->where('visits_schedule.type', '=', VisitTypes::CUMULATIVE)
                    ->where('visits_schedule.client_branch_id', '=', $branch->id)
                    ->whereBetween('date', [$today->format('Y-m-d 00:00:00'), $today->format('Y-m-d 23:59:59')])
                    ->groupBy('visits_schedule.id')
                    ->get();

                foreach ($visits as $visit) {
                    echo '    ' . Carbon::parse($visit->date)->format('d.m.Y') . ': ' . $visit->id . ' - '
                        . $visit->orders_count . PHP_EOL;
                    if ($visit->orders_count <= 0) {
                        VisitsSchedule::query()->where('visits_schedule.id', '=', $visit->id)->delete();
                    }
                }
            }

            $today->addDay();
        }
    }
}
