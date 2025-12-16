<?php

namespace App\Enums;

class AttendanceWageRatesTypes extends BaseEnum
{
    public const FIXED = 'fixed';
    public const HOUR = 'hour';
    public static $list
        = [
            self::FIXED => 'Fixed',
            self::HOUR => 'Hour',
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

    public static function getSuffix($value): string
    {
        return match ($value) {
            self::HOUR => __('CZK/h'),
            self::FIXED => __('CZK'),
            default => __('CZK'),
        };
    }
}

