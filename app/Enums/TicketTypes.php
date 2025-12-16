<?php

namespace App\Enums;

class TicketTypes extends BaseEnum
{
    public const SINGLE = 'single';
    public const RECURRING = 'recurring';

    public static $list = [
        self::SINGLE => 'Single',
        self::RECURRING => 'Recurring',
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
}