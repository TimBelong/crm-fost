<?php

namespace App\Console\Commands;

use App\Models\InvoiceItems;
use App\Models\Orders;
use App\Services\InvoicesService;
use Illuminate\Console\Command;

class TestInvoiceWorkAmountCommand extends Command
{
    protected $signature = 'invoice:test-work-amount {invoice-item-id : The ID of the invoice item to test}';
    protected $description = 'Test total work amount calculation for an invoice item';

    public function handle()
    {
        $invoiceItemId = $this->argument('invoice-item-id');
        
        $invoiceItem = InvoiceItems::with(['visitDate.activeOrders'])->find($invoiceItemId);
        
        if (!$invoiceItem) {
            $this->error("Invoice item with ID {$invoiceItemId} not found.");
            return 1;
        }
        
        $this->info("Testing work amount calculation for Invoice Item #{$invoiceItem->getId()}");
        $this->info("Visit Date ID: {$invoiceItem->getVisitDateId()}");
        $this->info("Workers Quantity: " . ($invoiceItem->getWorkersQty() ?? 'Not set'));
        $this->info("Current Total Work Amount: " . ($invoiceItem->getTotalWorkAmount() ?? 'Not set'));
        
        $visit = $invoiceItem->visitDate;
        if (!$visit) {
            $this->error("No visit date found for this invoice item.");
            return 1;
        }
        
        $this->info("\nActive Orders for this visit:");
        $totalCalculatedAmount = 0;
        
        foreach ($visit->activeOrders as $order) {
            $workAmount = $order->calculateWorkAmount();
            $this->info("- Order #{$order->order_number} (ID: {$order->getId()}): " . number_format($workAmount, 2) . " CZK");
            $this->info("  Work Start: " . ($order->getWorkStartTime() ? $order->getWorkStartTime()->format('Y-m-d H:i:s') : 'Not set'));
            $this->info("  Work End: " . ($order->getWorkEndTime() ? $order->getWorkEndTime()->format('Y-m-d H:i:s') : 'Not set'));
            $this->info("  Workers Qty: " . ($order->workers_quantity ?? 1));
            $this->info("  Type: {$order->getType()}");
            
            if ($order->getType() !== 'WAREHOUSE') {
                $totalCalculatedAmount += $workAmount;
            }
        }
        
        $this->info("\nTotal Calculated Amount (non-warehouse orders): " . number_format($totalCalculatedAmount, 2) . " CZK");
        
        // Test the detailed calculation
        $this->info("\n=== Detailed Calculation Test ===");
        foreach ($visit->activeOrders as $order) {
            if ($order->getType() !== 'WAREHOUSE') {
                $this->info("\n--- Order #{$order->order_number} ---");
                $details = $order->getDetailedWageCalculation();
                
                if (isset($details['error'])) {
                    $this->error("Error: " . $details['error']);
                } else {
                    $this->info("Total Wage: " . number_format($details['total_wage'], 2) . " CZK");
                    $this->info("Workers Quantity: " . $details['workers_qty']);
                    $this->info("Total Hours: " . number_format($details['total_minutes'] / 60, 2));
                    
                    if (!empty($details['segments'])) {
                        $this->info("Calculation Segments:");
                        foreach ($details['segments'] as $segment) {
                            $this->info("- {$segment['start']} to {$segment['end']}");
                            $this->info("  Rate: {$segment['rate_name']} ({$segment['rate_amount']} CZK/h)");
                            $this->info("  Subtotal: " . number_format($segment['subtotal'], 2) . " CZK");
                        }
                    }
                }
            }
        }
        
        return 0;
    }
}
