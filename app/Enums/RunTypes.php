<?php

namespace App\Enums;

class RunTypes extends BaseEnum
{
    public const BNL = 'BNL';
    public const CER = 'CER';
    public const MER = 'MER';
    public const OLO = 'OLO';
    public const BRA = 'BRA';
    public static $list
        = [
            self::BNL => 'BNL',
            self::CER => 'CER',
            self::MER => 'MER',
            self::OLO => 'OLO',
            self::BRA => 'BRA',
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

        return self::$list[$value];
    }
}
