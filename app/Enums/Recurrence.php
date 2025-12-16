<?php

namespace App\Enums;

class Recurrence extends BaseEnum
{
    public const DAY = 'day';
    public const WEEK = 'week';
    public const MONTH = 'month';
    public const QUARTER = 'quarter';
    public const HALF_YEAR = 'half_year';
    public const YEAR = 'year';
    public static $list
        = [
            self::DAY => 'Day',
            self::WEEK => 'Week',
            self::MONTH => 'Month',
            self::QUARTER => 'Quarter',
            self::HALF_YEAR => 'Half-year',
            self::YEAR => 'Year',
        ];

    public static function listData(): array
    {
        $result = [];
        foreach (static::$list as $index => $item) {
            $result[$index] = __($item);
        }

        return $result;
    }

    public static function getLabel($value)
    {
        if (!isset(self::$list[$value])) {
            return '';
        }

        return __(self::$list[$value]);
    }

    public static function toDays(string $value): int
    {
        return match ($value) {
            self::DAY => 1,
            self::WEEK => 7,
            self::MONTH => 30,
            self::QUARTER => 90,
            self::HALF_YEAR => 182,
            self::YEAR => 365,
            default => 1,
        };
    }

    public static function toValue($value): string
    {
        return match ($value) {
            7 => self::WEEK,
            30 => self::MONTH,
            90 => self::QUARTER,
            182 => self::HALF_YEAR,
            365 => self::YEAR,
            default => self::DAY,
        };
    }
}


