<?php

namespace App\Enums;

class PhotoStatuses extends BaseEnum
{
    public const BEFORE = 'before';
    public const AFTER = 'after';
    public const VISIT = 'visit';
    public const OUT_OF_ORDER = 'out_of_order';
    public const TICKET_FILES = 'ticket_files';
    public const CAR_CONTROL = 'car_control';
    public const ORDER_REPORT = 'order_report';

    public static $list = [
        self::BEFORE => 'Before',
        self::AFTER => 'After',
        self::VISIT => 'Visit',
        self::OUT_OF_ORDER => 'Out of order',
        self::TICKET_FILES => 'Ticket files',
        self::CAR_CONTROL => 'Car control',
        self::ORDER_REPORT => 'Order report',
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
