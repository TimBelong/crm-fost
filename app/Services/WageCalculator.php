<?php

declare(strict_types=1);

namespace App\Services;

use App\Models\CalendarHoliday;
use App\Models\WageRateRule;
use App\Models\WageRates;
use Carbon\Carbon;

class WageCalculator
{
    /**
     * Calculate wage for a work period
     *
     * @param Carbon $workStartTime
     * @param Carbon $workEndTime
     * @param bool $isEmergency
     * @return array
     */
    public function calculate(Carbon $workStartTime, Carbon $workEndTime, bool $isEmergency = false): array
    {
        $segments = $this->splitWorkPeriod($workStartTime, $workEndTime);
        $totalWage = 0;
        $segmentDetails = [];

        foreach ($segments as $segment) {
            $segmentStart = $segment['start'];
            $segmentEnd = $segment['end'];
            $minutes = $segment['minutes'];
            
            $isHoliday = CalendarHoliday::isHoliday($segmentStart);
            
            // Find the best matching wage rate for this segment
            $bestRate = $this->findBestWageRate($segmentStart, $isEmergency, $isHoliday);
            
            if ($bestRate) {
                $subtotal = ($minutes / 60) * $bestRate->amount;
                $totalWage += $subtotal;
                
                $segmentDetails[] = [
                    'start' => $segmentStart->format('Y-m-d H:i:s'),
                    'end' => $segmentEnd->format('Y-m-d H:i:s'),
                    'minutes' => $minutes,
                    'rate_name' => $bestRate->name,
                    'rate_amount' => $bestRate->amount,
                    'subtotal' => $subtotal,
                    'is_holiday' => $isHoliday,
                    'is_emergency' => $isEmergency,
                ];
            }
        }

        return [
            'total_wage' => $totalWage,
            'segments' => $segmentDetails,
            'work_start' => $workStartTime->format('Y-m-d H:i:s'),
            'work_end' => $workEndTime->format('Y-m-d H:i:s'),
            'total_minutes' => $workStartTime->diffInMinutes($workEndTime),
        ];
    }

    /**
     * Split work period into segments at significant boundaries
     */
    private function splitWorkPeriod(Carbon $start, Carbon $end): array
    {
        $segments = [];
        $current = $start->copy();
        
        while ($current->lt($end)) {
            $segmentEnd = $this->getNextBoundary($current, $end);
            $minutes = $current->diffInMinutes($segmentEnd);
            
            $segments[] = [
                'start' => $current->copy(),
                'end' => $segmentEnd,
                'minutes' => $minutes,
            ];
            
            $current = $segmentEnd;
        }
        
        return $segments;
    }

    /**
     * Get the next significant boundary
     */
    private function getNextBoundary(Carbon $current, Carbon $workEnd): Carbon
    {
        $boundaries = [];
        
        // Day/night boundaries (6:00 and 22:00)
        $dayStart = $current->copy()->setTime(6, 0, 0);
        $nightStart = $current->copy()->setTime(22, 0, 0);
        
        // Midnight
        $midnight = $current->copy()->addDay()->setTime(0, 0, 0);
        
        // Add relevant boundaries
        if ($current->lt($dayStart) && $dayStart->lt($workEnd)) {
            $boundaries[] = $dayStart;
        }
        
        if ($current->lt($nightStart) && $nightStart->lt($workEnd)) {
            $boundaries[] = $nightStart;
        }
        
        if ($current->lt($midnight) && $midnight->lt($workEnd)) {
            $boundaries[] = $midnight;
        }
        
        // Add work end if it's the closest
        $boundaries[] = $workEnd;
        
        // Return the earliest boundary
        return collect($boundaries)->sort()->first();
    }

    /**
     * Find the best matching wage rate for given conditions
     */
    private function findBestWageRate(Carbon $timestamp, bool $isEmergency, bool $isHoliday): ?WageRates
    {
        $allRates = WageRates::with('rules')->get();
        $bestRate = null;
        $bestPriority = -1;
        
        foreach ($allRates as $rate) {
            $matchingRule = $rate->getMatchingRule($timestamp, $isEmergency, $isHoliday);
            
            if ($matchingRule && $matchingRule->priority > $bestPriority) {
                $bestRate = $rate;
                $bestPriority = $matchingRule->priority;
            }
        }
        
        return $bestRate;
    }

    /**
     * Check if a given timestamp is a holiday
     */
    public function isHoliday(Carbon $timestamp): bool
    {
        return CalendarHoliday::isHoliday($timestamp);
    }
}
