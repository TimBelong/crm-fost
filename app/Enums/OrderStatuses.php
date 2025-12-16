<?php

namespace App\Enums;

class OrderStatuses extends BaseEnum
{
    public const IN_PROGRESS = 'in_progress';
    public const DONE = 'done';
    public const MOVED = 'moved';
    public const CANCELED = 'canceled';
    public const PARTIALLY_DONE = 'partially_done';
    public static $list
        = [
            self::IN_PROGRESS => 'In progress',
            self::DONE => 'Done',
            self::MOVED => 'Moved',
            self::CANCELED => 'Canceled',
            self::PARTIALLY_DONE => 'Partially done',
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
