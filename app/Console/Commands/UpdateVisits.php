<?php

namespace App\Console\Commands;

use App\Enums\OrderTypes;
use App\Enums\VisitTypes;
use App\Models\Orders;
use App\Models\VisitsSchedule;
use Illuminate\Console\Command;

class UpdateVisits extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'app:update-visits';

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
        $orders = Orders::all();

        /** @var Orders $order */
        foreach ($orders as $order) {
            if ($order->visit instanceof VisitsSchedule) {

                $visitType = match ($order->getType()) {
                    OrderTypes::ACCIDENT => VisitTypes::ACCIDENT,
                    OrderTypes::CUMULATIVE => VisitTypes::CUMULATIVE,
                    OrderTypes::REGULAR => VisitTypes::REGULAR,
                    default => null
                };

                if ($visitType !== null) {
                    $order->visit->setType($visitType);
                    $order->visit->save();
                }
            }
        }
    }
}
