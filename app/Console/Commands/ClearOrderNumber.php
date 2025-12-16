<?php

namespace App\Console\Commands;

use App\Models\Orders;
use Illuminate\Console\Command;

class ClearOrderNumber extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'app:clear-order-number';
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
        $orders = Orders::whereNotNull('order_number')
            ->where('order_number', '!=', '')
            ->whereRaw("order_number REGEXP '[^0-9]'")
            ->get();

        /** @var Orders $order */
        foreach ($orders as $order) {
            $this->info('Clearing order number for order ID: ' . $order->getId() . ' - ' . $order->getOrderNumber());
            $order->setOrderNumber(preg_replace('/\D/', '', $order->order_number));
            $order->save();
        }
    }
}
