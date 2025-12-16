<?php

namespace App\Enums;

class OrderWorkStatusesExtended extends OrderWorkStatuses
{
    public const NOT_DONE = 'not_done';

    public static function listData(): array
    {
        $result = parent::listData();
        $result[self::NOT_DONE] = __('Not done');

        return $result;
    }

    public static function getLabel($value)
    {
        if ($value === self::NOT_DONE) {
            return __('Not done');
        }

        return parent::getLabel($value);
    }
}
