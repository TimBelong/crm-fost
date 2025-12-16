<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Orders;
use App\Services\WageCalculator;
use Carbon\Carbon;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class WageCalculationController extends Controller
{
    public function __construct(
        private WageCalculator $wageCalculator
    ) {}

    /**
     * Calculate wage for a specific order
     */
    public function calculateForOrder(Request $request, int $orderId): JsonResponse
    {
        $order = Orders::find($orderId);
        
        if (!$order) {
            return response()->json(['error' => 'Order not found'], 404);
        }

        if (!$order->work_start_time || !$order->work_end_time) {
            return response()->json(['error' => 'Order does not have work start/end times set'], 400);
        }

        $isEmergency = $request->boolean('emergency', false);
        
        $result = $this->wageCalculator->calculate(
            $order->work_start_time, 
            $order->work_end_time, 
            $isEmergency
        );

        return response()->json([
            'order_id' => $orderId,
            'work_start' => $order->work_start_time->format('Y-m-d H:i:s'),
            'work_end' => $order->work_end_time->format('Y-m-d H:i:s'),
            'is_emergency' => $isEmergency,
            'calculation' => $result,
        ]);
    }

    /**
     * Calculate wage for a custom time period
     */
    public function calculateForPeriod(Request $request): JsonResponse
    {
        $request->validate([
            'start_time' => 'required|date_format:Y-m-d H:i:s',
            'end_time' => 'required|date_format:Y-m-d H:i:s|after:start_time',
            'emergency' => 'boolean',
        ]);

        try {
            $startTime = Carbon::createFromFormat('Y-m-d H:i:s', $request->start_time);
            $endTime = Carbon::createFromFormat('Y-m-d H:i:s', $request->end_time);
        } catch (\Exception $e) {
            return response()->json(['error' => 'Invalid date format'], 400);
        }

        $isEmergency = $request->boolean('emergency', false);
        
        $result = $this->wageCalculator->calculate($startTime, $endTime, $isEmergency);

        return response()->json([
            'work_start' => $request->start_time,
            'work_end' => $request->end_time,
            'is_emergency' => $isEmergency,
            'calculation' => $result,
        ]);
    }

    /**
     * Get all available wage rates and their rules
     */
    public function getWageRates(): JsonResponse
    {
        $rates = \App\Models\WageRates::with('rules')->get();
        
        return response()->json([
            'wage_rates' => $rates->map(function ($rate) {
                return [
                    'id' => $rate->id,
                    'name' => $rate->name,
                    'amount' => $rate->amount,
                    'rules' => $rate->rules->map(function ($rule) {
                        return [
                            'id' => $rule->id,
                            'time_start' => $rule->time_start,
                            'time_end' => $rule->time_end,
                            'days_mask' => $rule->days_mask,
                            'weekday_names' => $rule->getWeekdayNames(),
                            'requires_weekend' => $rule->requires_weekend,
                            'applies_on_holiday' => $rule->applies_on_holiday,
                            'requires_emergency' => $rule->requires_emergency,
                            'hardmatch' => $rule->hardmatch,
                            'priority' => $rule->priority,
                        ];
                    }),
                ];
            }),
        ]);
    }

    /**
     * Get holidays for a specific year
     */
    public function getHolidays(Request $request): JsonResponse
    {
        $year = $request->get('year', date('Y'));
        
        $holidays = \App\Models\CalendarHoliday::getHolidaysForYear((int) $year);
        
        return response()->json([
            'year' => $year,
            'holidays' => $holidays->map(function ($holiday) {
                return [
                    'id' => $holiday->id,
                    'date' => $holiday->holiday_date->format('Y-m-d'),
                    'name' => $holiday->name,
                    'is_active' => $holiday->is_active,
                ];
            }),
        ]);
    }
}
