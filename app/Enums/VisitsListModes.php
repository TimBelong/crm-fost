<?php

namespace App\Enums;

class VisitsListModes extends BaseEnum
{
    public const FUTURE = 'future';
    public const PAST = 'past';
    public const ALL = 'all';


    public static $list = [
        self::FUTURE => 'Future',
        self::PAST => 'Past',
        self::ALL => 'All',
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
