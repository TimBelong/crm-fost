<?php

namespace App\Enums;

use App\Models\CarControls;
use App\Models\Employees;
use App\Models\Orders;
use App\Models\Shift;
use App\Models\Suppliers;
use App\Models\Tickets;
use App\Models\VisitsSchedule;

class FileRelationTypes extends BaseEnum
{
    public const ORDER = 'order';
    public const VISIT = 'visit';
    public const TICKET = 'ticket';
    public const OTHER = 'other';
    public const CAR_CONTROL = 'car_control';
    public const INVOICE = 'invoice';
    public const EMPLOYEE = 'employee';
    public const SUPPLIER = 'supplier';
    public const SHIFT = 'shift';
    public static $list
        = [
            self::ORDER => 'Order',
            self::VISIT => 'Visit',
            self::TICKET => 'Ticket',
            self::OTHER => 'Other',
            self::CAR_CONTROL => 'Car control',
            self::INVOICE => 'Invoice',
            self::EMPLOYEE => 'Employee',
            self::SUPPLIER => 'Supplier',
            self::SHIFT => 'Shift',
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

    public static function getClassByRelationType(string $value): ?string
    {
        return match ($value) {
            self::ORDER => Orders::class,
            self::VISIT => VisitsSchedule::class,
            self::TICKET => Tickets::class,
            self::CAR_CONTROL => CarControls::class,
            self::EMPLOYEE => Employees::class,
            self::SUPPLIER => Suppliers::class,
            self::SHIFT => Shift::class,
            default => null,
        };
    }
}