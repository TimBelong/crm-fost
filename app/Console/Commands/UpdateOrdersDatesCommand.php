<?php

namespace App\Console\Commands;

use App\Models\VisitsSchedule;
use App\Repositories\OrdersRepository;
use Carbon\Carbon;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Log;
use Throwable;

class UpdateOrdersDatesCommand extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'orders:update-cumulative-dates';
    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Update until_date field for all cumulative orders based on their visits dates';

    /**
     * Execute the console command.
     *
     */
    public function handle(): void
    {
        $this->info('Starting update of cumulative orders dates...');

        /** @var OrdersRepository $ordersRepository */
        $ordersRepository = app(OrdersRepository::class);
        $cumulativeOrders = $ordersRepository->findCumulativeOrders();

        $this->info("Found {$cumulativeOrders->count()} cumulative orders to process");

        $updatedCount = 0;

        foreach ($cumulativeOrders as $order) {
            try {
                $lastVisit = $order->visits()->orderBy('date', 'desc')->first();

                if ($lastVisit instanceof VisitsSchedule === false) {
                    continue;
                }

                $currentUntilDate = $order->getUntilDate();
                $lastVisitDate = Carbon::parse($lastVisit->getDate());

                if ($currentUntilDate === null) {
                    $this->info("Updating order #{$order->getId()} until_date from null to {$lastVisitDate->format('Y-m-d')}");
                    $order->setUntilDate(Carbon::parse($lastVisit->getDate())->format('Y-m-d'));
                    $order->save();
                    $updatedCount++;
                    continue;
                }

                if ($currentUntilDate->notEqualTo($lastVisitDate)) {
                    $this->info("Updating order #{$order->getId()} until_date from {$currentUntilDate->format('Y-m-d')} to {$lastVisitDate->format('Y-m-d')}");
                    $order->setUntilDate(Carbon::parse($lastVisit->getDate())->format('Y-m-d'));
                    $order->save();
                    $updatedCount++;
                }

            } catch (Throwable $e) {
                Log::error("Error updating order #{$order->getId()}: " . $e->getMessage());
                $this->error("Error updating order #{$order->getId()}: " . $e->getMessage());
            }
        }

        $this->newLine();
        $this->info("Completed! Updated {$updatedCount} orders successfully.");
    }
}