<?php

declare(strict_types=1);

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * @property int                         $id
 * @property string                      $holiday_date
 * @property string                      $name
 * @property bool                        $is_active
 * @property string                      $created_at
 * @property string                      $updated_at
 */
class CalendarHoliday extends Model
{
    use HasFactory;

    protected $table = 'calendar_holidays';
    
    protected $fillable = [
        'holiday_date',
        'name',
        'is_active',
    ];

    protected $casts = [
        'holiday_date' => 'date',
        'is_active' => 'boolean',
    ];

    /**
     * Check if a given date is a holiday
     */
    public static function isHoliday(Carbon $date): bool
    {
        return self::where('holiday_date', $date->format('Y-m-d'))
            ->where('is_active', true)
            ->exists();
    }

    /**
     * Get all active holidays for a given year
     */
    public static function getHolidaysForYear(int $year): \Illuminate\Database\Eloquent\Collection
    {
        return self::whereYear('holiday_date', $year)
            ->where('is_active', true)
            ->orderBy('holiday_date')
            ->get();
    }
}
