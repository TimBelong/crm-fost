<?php

namespace App\Console\Commands;

use App\Models\Orders;
use Carbon\Carbon;
use Illuminate\Console\Command;

class TestOrderWageCalculationCommand extends Command
{
    protected $signature = 'order:wage-test {order-id : The ID of the order to test} {--emergency : Mark as emergency order}';
    protected $description = 'Test wage calculation for a specific order';

    public function handle()
    {
        $orderId = $this->argument('order-id');
        $isEmergency = $this->option('emergency');
        
        $order = Orders::find($orderId);
        
        if (!$order) {
            $this->error("Order with ID {$orderId} not found.");
            return 1;
        }
        
        $this->info("Testing wage calculation for Order #{$order->order_number} (ID: {$order->getId()})");
        $this->info("Work Start: " . ($order->getWorkStartTime() ? $order->getWorkStartTime()->format('Y-m-d H:i:s') : 'Not set'));
        $this->info("Work End: " . ($order->getWorkEndTime() ? $order->getWorkEndTime()->format('Y-m-d H:i:s') : 'Not set'));
        $this->info("Workers Quantity: " . ($order->workers_quantity ?? 1));
        $this->info("Emergency: " . ($isEmergency ? 'Yes' : 'No'));
        
        // Simple calculation
        $this->info("\n=== Simple Calculation ===");
        $totalAmount = $order->calculateWorkAmount();
        $this->info("Total Amount: " . number_format($totalAmount, 2) . " CZK");
        
        // Detailed calculation
        $this->info("\n=== Detailed Calculation ===");
        $calculation = $order->getDetailedWageCalculation($isEmergency);
        
        if (isset($calculation['error'])) {
            $this->error("Error: " . $calculation['error']);
        } else {
            $this->displayCalculationResult($calculation);
        }
        
        return 0;
    }
    
    private function displayCalculationResult(array $calculation)
    {
        $this->info("Total Wage: " . number_format($calculation['total_wage'], 2) . " CZK");
        $this->info("Workers Quantity: " . $calculation['workers_qty']);
        $this->info("Total Minutes: " . $calculation['total_minutes']);
        $this->info("Total Hours: " . number_format($calculation['total_minutes'] / 60, 2));
        
        if (!empty($calculation['segments'])) {
            $this->info("\nCalculation Segments:");
            foreach ($calculation['segments'] as $segment) {
                $this->info("- {$segment['start']} to {$segment['end']}");
                $this->info("  Minutes: {$segment['minutes']}, Rate: {$segment['rate_name']} ({$segment['rate_amount']} CZK/h)");
                $this->info("  Subtotal: " . number_format($segment['subtotal'], 2) . " CZK");
                $this->info("  Holiday: " . ($segment['is_holiday'] ? 'Yes' : 'No') . ", Emergency: " . ($segment['is_emergency'] ? 'Yes' : 'No'));
            }
        }
    }
}
