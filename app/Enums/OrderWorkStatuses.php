<?php

namespace App\Enums;

class OrderWorkStatuses extends BaseEnum
{
    public const DONE = 'done';
    public const PARTIALLY_DONE = 'partially_done';
    public const IN_PROGRESS = 'in_progress';
    public const PLANNED = 'planned';
    public static $list = [
        self::DONE => 'Done',
        self::PARTIALLY_DONE => 'Partially done',
        self::IN_PROGRESS => 'In progress',
        self::PLANNED => 'Planned',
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