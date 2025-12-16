<?php

namespace App\Console\Commands;

use App\Enums\OrderTypes;
use App\Models\Orders;
use Illuminate\Console\Command;

class VisitsDates extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'app:visits-dates';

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
        $orders = Orders::query()
            ->where('type', '=', OrderTypes::CUMULATIVE)
            ->whereNotNull('until_date')
            ->get();

        /** @var \App\Models\Orders[] $orders */
        foreach ($orders as $order) {
            echo $order->getOrderNumber() . '   ' . $order->branch?->getLabel() . PHP_EOL;
        }
    }
}
