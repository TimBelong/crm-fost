<?php

namespace App\Enums;

class VisitStatuses extends BaseEnum
{
    public const NEW = 'new';
    public const WORK_IN_PROGRESS = 'work_in_progress';
    public const WORK_FINISHED = 'work_finished';
    public const WORK_APPROVED = 'work_approved';
    public static $list
        = [
            self::NEW => 'New',
            self::WORK_IN_PROGRESS => 'Work in progress',
            self::WORK_FINISHED => 'Work finished',
            self::WORK_APPROVED => 'Work approved',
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
