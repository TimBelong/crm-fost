<?php

namespace App\Enums;

class CompanyCodes extends BaseEnum
{
    public const FF = 'ff';
    public const FH = 'fh';
    public const FB = 'fb';
    public const FA = 'fa';
    public static $list
        = [
            self::FF => 'FF',
            self::FH => 'FH',
            self::FB => 'FB',
            self::FA => 'FA',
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
