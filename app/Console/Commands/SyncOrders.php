<?php

namespace App\Console\Commands;

use App\Enums\VisitTypes;
use App\Models\Orders;
use App\Models\VisitsSchedule;
use App\Repositories\VisitsScheduleRepository;
use Carbon\Carbon;
use Illuminate\Console\Command;

class SyncOrders extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'app:sync-orders';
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
        $this->info('Syncing orders...');

        $ordersJson = file_get_contents(storage_path('data/orders.json'));
        $orders = json_decode($ordersJson, true);

        if (empty($orders)) {
            $this->error('No orders found in the JSON file.');

            return;
        }

        foreach ($orders as $orderNumber => $order) {
            $visitDates = $order['visitDates'] ?? [];
            /** @var Orders $order */
            $order = Orders::where('order_number', $orderNumber)->first();
            if (!$order) {
                $this->error("Order with number {$orderNumber} not found.");
                continue;
            }

            foreach ($visitDates as $visitDate) {
                $date = Carbon::parse($visitDate);
                $visitType = VisitTypes::typeByOrder($order->getType());
                $visit = VisitsSchedule::query()
                    ->where('date', '=', $date)
                    ->where('client_branch_id', '=', $order->getClientBranchId())
                    ->where('type', '=', $visitType)
                    ->withTrashed()
                    ->first();

                if ($visit instanceof VisitsSchedule === false) {
                    $this->error("Visit for order with number {$orderNumber} not found.");
                } else {
                    if ($visit->trashed()) {
                        $visit->restore();
                    }

                    $orderIds = $visit->orders()->pluck('orders.id')->toArray();
                    $orderIds[] = $order->getId();

                    $visit->orders()->sync($orderIds);
                }
            }
        }
    }
}
