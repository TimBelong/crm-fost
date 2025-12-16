<?php

namespace App\Enums;

class OrderPolicy extends BaseEnum
{
    public const DPH = 'dph';
    public const PDP = 'pdp';
    public static $list
        = [
            self::DPH => 'DPH',
            self::PDP => 'PDP',
        ];

    public static function listData(): array
    {
        $result = [];
        foreach (static::$list as $index => $item) {
            $result[$index] = $item;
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
