<?php

namespace App\Enums;

class BooleanEnum extends BaseEnum
{
    public const YES = 1;
    public const NO = 0;

    public static $list = [
        self::YES => 'Yes',
        self::NO => 'No',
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
