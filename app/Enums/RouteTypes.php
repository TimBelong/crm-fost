<?php

namespace App\Enums;

class RouteTypes extends BaseEnum
{
    public const TO = 'to';
    public const BACK = 'back';
    public const WAREHOUSE = 'warehouse';
    public const OTHER = 'other';
    public static $list
        = [
            self::TO => 'To',
            self::BACK => 'Back',
            self::WAREHOUSE => 'Warehouse',
            self::OTHER => 'Other',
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
