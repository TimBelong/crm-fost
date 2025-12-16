<?php

namespace App\Enums;

class CarStatuses extends BaseEnum
{
    public const ON_THE_WAY = 'on_the_way';
    public const ARRIVED = 'arrived';
    public static $list
        = [
            self::ON_THE_WAY => 'On the way',
            self::ARRIVED => 'Arrived',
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
