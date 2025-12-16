<?php

namespace App\Enums;

class CalendarModes extends BaseEnum
{
    public const MONTH = 'month';
    public const DAY = 'day';
    public static $list
        = [
            self::MONTH => 'month',
            self::DAY => 'day',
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

        return self::$list[$value];
    }
}
