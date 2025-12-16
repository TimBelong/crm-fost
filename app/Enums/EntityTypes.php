<?php

namespace App\Enums;

class EntityTypes extends BaseEnum
{
    public const CLIENT = 'client';

    public static $list = [
        self::CLIENT => 'Client',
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
