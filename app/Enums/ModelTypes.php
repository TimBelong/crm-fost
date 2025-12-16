<?php

namespace App\Enums;

class ModelTypes extends BaseEnum
{
    public const TICKET = 'ticket';


    public static $list = [
        self::TICKET => 'Ticket',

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
