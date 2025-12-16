<?php

namespace App\Enums;

class OrderTypes extends BaseEnum
{
    public const ALL = 'all';
    public const REGULAR = 'regular';
    public const CUMULATIVE = 'cumulative';
    public const ACCIDENT = 'accident';
    public const CLEANING_FREEZERS ='cleaning_freezers';
    public const MOP_CLEANING = 'mop_cleaning';
    public const WAREHOUSE = 'warehouse';

    public static $list = [
        self::REGULAR => 'Regular',
        self::CUMULATIVE => 'Cumulative',
        self::ACCIDENT => 'Accident',
        self::CLEANING_FREEZERS => 'Cleaning Freezers',
        self::MOP_CLEANING => 'Mop Cleaning',
        self::WAREHOUSE => 'Warehouse',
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