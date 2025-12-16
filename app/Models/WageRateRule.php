<?php

declare(strict_types=1);

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * @property int                         $id
 * @property int                         $wage_rate_id
 * @property string|null                 $time_start
 * @property string|null                 $time_end
 * @property int|null                    $days_mask
 * @property bool                        $requires_weekend
 * @property bool                        $applies_on_holiday
 * @property bool                        $requires_emergency
 * @property bool                        $hardmatch
 * @property int                         $priority
 * @property string                      $created_at
 * @property string                      $updated_at
 *
 * @property WageRates                   $wageRate
 */
class WageRateRule extends Model
{
    use HasFactory;

    protected $table = 'wage_rate_rules';
    
    protected $fillable = [
        'wage_rate_id',
        'time_start',
        'time_end',
        'days_mask',
        'requires_weekend',
        'applies_on_holiday',
        'requires_emergency',
        'hardmatch',
        'priority',
    ];

    protected $casts = [
        'requires_weekend' => 'boolean',
        'applies_on_holiday' => 'boolean',
        'requires_emergency' => 'boolean',
        'hardmatch' => 'boolean',
        'priority' => 'integer',
        'days_mask' => 'integer',
    ];

    public function wageRate(): BelongsTo
    {
        return $this->belongsTo(WageRates::class, 'wage_rate_id');
    }

    /**
     * Check if this rule matches the given timestamp and conditions
     */
    public function matches(Carbon $timestamp, bool $isEmergency, bool $isHoliday): bool
    {
        // Check emergency requirement
        if ($this->requires_emergency && !$isEmergency) {
            return false;
        }

        // Check holiday requirement
        if ($this->applies_on_holiday && !$isHoliday) {
            return false;
        }

        // Check weekend requirement
        if ($this->requires_weekend) {
            $dayOfWeek = $timestamp->dayOfWeek;
            if ($dayOfWeek !== Carbon::SATURDAY && $dayOfWeek !== Carbon::SUNDAY) {
                return false;
            }
        }

        // Check days mask
        if ($this->days_mask !== null) {
            $dayBit = 1 << ($timestamp->dayOfWeek === 0 ? 6 : $timestamp->dayOfWeek - 1); // Convert to bitmask
            if (($this->days_mask & $dayBit) === 0) {
                return false;
            }
        }

        // Check time window
        if ($this->time_start !== null && $this->time_end !== null) {
            $time = $timestamp->format('H:i:s');
            
            if ($this->time_start <= $this->time_end) {
                // Normal case: time window doesn't cross midnight
                if ($time < $this->time_start || $time > $this->time_end) {
                    return false;
                }
            } else {
                // Time window crosses midnight (e.g., 22:00 to 06:00)
                if ($time < $this->time_start && $time > $this->time_end) {
                    return false;
                }
            }
        }

        return true;
    }

    /**
     * Get weekday names from days_mask
     */
    public function getWeekdayNames(): array
    {
        if ($this->days_mask === null) {
            return [];
        }

        $weekdays = ['Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday', 'Sunday'];
        $result = [];

        for ($i = 0; $i < 7; $i++) {
            if (($this->days_mask & (1 << $i)) !== 0) {
                $result[] = $weekdays[$i];
            }
        }

        return $result;
    }
}
