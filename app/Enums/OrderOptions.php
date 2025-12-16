<?php

namespace App\Enums;

class OrderOptions extends BaseEnum
{
    public const HMG = 'hmg';
    public const EXT = 'ext';
    public static $list
        = [
            self::HMG => 'HMG',
            self::EXT => 'EXT',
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
