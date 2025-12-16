<?php

namespace App\Enums;

class TicketPriorities extends BaseEnum
{
    public const LOW = 'low';
    public const MEDIUM = 'medium';
    public const HIGH = 'high';
    public const URGENT = 'urgent';

    public static $list = [
        self::LOW => 'Low',
        self::MEDIUM => 'Medium',
        self::HIGH => 'High',
        self::URGENT => 'Urgent',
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