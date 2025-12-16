<?php

namespace App\Console\Commands;

use App\Models\Orders;
use App\Services\WageCalculator;
use Carbon\Carbon;
use Illuminate\Console\Command;

class CalculateWageCommand extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'wage:calculate 
                            {--order-id= : Calculate wage for specific order ID}
                            {--start= : Start time (Y-m-d H:i:s format)}
                            {--end= : End time (Y-m-d H:i:s format)}
                            {--emergency : Mark as emergency work}
                            {--demo : Run demo calculations}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Calculate wage for work period using the new flexible wage rate system';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $wageCalculator = new WageCalculator();

        if ($this->option('demo')) {
            $this->runDemoCalculations($wageCalculator);
            return;
        }

        $orderId = $this->option('order-id');
        $startTime = $this->option('start');
        $endTime = $this->option('end');
        $isEmergency = $this->option('emergency');

        if ($orderId) {
            $this->calculateForOrder($wageCalculator, (int) $orderId, $isEmergency);
        } elseif ($startTime && $endTime) {
            $this->calculateForPeriod($wageCalculator, $startTime, $endTime, $isEmergency);
        } else {
            $this->error('Please provide either --order-id or both --start and --end options');
            $this->info('Use --demo to see example calculations');
        }
    }

    private function calculateForOrder(WageCalculator $calculator, int $orderId, bool $isEmergency): void
    {
        $order = Orders::find($orderId);
        
        if (!$order) {
            $this->error("Order with ID {$orderId} not found");
            return;
        }

        if (!$order->work_start_time || !$order->work_end_time) {
            $this->error("Order {$orderId} doesn't have work start/end times set");
            return;
        }

        $this->info("Calculating wage for Order #{$orderId}");
        $this->info("Work period: {$order->work_start_time} to {$order->work_end_time}");
        $this->info("Emergency: " . ($isEmergency ? 'Yes' : 'No'));
        $this->line('');

        $result = $calculator->calculate($order->work_start_time, $order->work_end_time, $isEmergency);
        $this->displayResult($result);
    }

    private function calculateForPeriod(WageCalculator $calculator, string $startTime, string $endTime, bool $isEmergency): void
    {
        try {
            $start = Carbon::createFromFormat('Y-m-d H:i:s', $startTime);
            $end = Carbon::createFromFormat('Y-m-d H:i:s', $endTime);
        } catch (\Exception $e) {
            $this->error('Invalid date format. Use Y-m-d H:i:s (e.g., 2025-01-15 08:00:00)');
            return;
        }

        $this->info("Calculating wage for custom period");
        $this->info("Work period: {$startTime} to {$endTime}");
        $this->info("Emergency: " . ($isEmergency ? 'Yes' : 'No'));
        $this->line('');

        $result = $calculator->calculate($start, $end, $isEmergency);
        $this->displayResult($result);
    }

    private function runDemoCalculations(WageCalculator $calculator): void
    {
        $this->info('=== WAGE CALCULATION DEMO ===');
        $this->line('');

        $demos = [
            [
                'name' => 'Regular day shift (8:00-16:00)',
                'start' => '2025-01-15 08:00:00',
                'end' => '2025-01-15 16:00:00',
                'emergency' => false,
            ],
            [
                'name' => 'Night shift (22:00-06:00)',
                'start' => '2025-01-15 22:00:00',
                'end' => '2025-01-16 06:00:00',
                'emergency' => false,
            ],
            [
                'name' => 'Weekend emergency (Saturday 10:00-18:00)',
                'start' => '2025-01-18 10:00:00',
                'end' => '2025-01-18 18:00:00',
                'emergency' => true,
            ],
            [
                'name' => 'Holiday work (New Year 8:00-16:00)',
                'start' => '2025-01-01 08:00:00',
                'end' => '2025-01-01 16:00:00',
                'emergency' => false,
            ],
            [
                'name' => 'Holiday emergency night (Christmas Eve 22:00-06:00)',
                'start' => '2025-12-24 22:00:00',
                'end' => '2025-12-25 06:00:00',
                'emergency' => true,
            ],
        ];

        foreach ($demos as $demo) {
            $this->info("--- {$demo['name']} ---");
            
            try {
                $start = Carbon::createFromFormat('Y-m-d H:i:s', $demo['start']);
                $end = Carbon::createFromFormat('Y-m-d H:i:s', $demo['end']);
                
                $result = $calculator->calculate($start, $end, $demo['emergency']);
                $this->displayResult($result);
            } catch (\Exception $e) {
                $this->error("Error calculating: " . $e->getMessage());
            }
            
            $this->line('');
        }
    }

    private function displayResult(array $result): void
    {
        $this->info("Total Wage: " . number_format($result['total_wage'], 2) . " CZK");
        $this->info("Total Minutes: {$result['total_minutes']}");
        $this->line('');

        $this->info('Segment Breakdown:');
        $this->table(
            ['Start', 'End', 'Minutes', 'Rate', 'Amount', 'Holiday', 'Emergency'],
            array_map(function ($segment) {
                return [
                    $segment['start'],
                    $segment['end'],
                    $segment['minutes'],
                    $segment['rate_name'] . ' (' . $segment['rate_amount'] . ' CZK/h)',
                    number_format($segment['subtotal'], 2) . ' CZK',
                    $segment['is_holiday'] ? 'Yes' : 'No',
                    $segment['is_emergency'] ? 'Yes' : 'No',
                ];
            }, $result['segments'])
        );
    }
}
