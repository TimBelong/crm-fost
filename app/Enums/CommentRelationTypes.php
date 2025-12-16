<?php

namespace App\Enums;

use App\Models\CarControls;
use App\Models\Cars;
use App\Models\Files;
use App\Models\Orders;
use App\Models\VisitsSchedule;

class CommentRelationTypes extends BaseEnum
{
    public const FILES = 'files';
    public const CARS = 'cars';
    public const ORDERS = 'orders';
    public const VISITS = 'visits';
    public const CAR_CONTROLS = 'car_controls';
    public const TICKETS = 'tickets';

    public static $list = [
        self::FILES => 'Files',
        self::CARS => 'Cars',
        self::ORDERS => 'Orders',
        self::VISITS => 'Visits',
        self::CAR_CONTROLS => 'Car controls',
        self::TICKETS => 'Tickets',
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

    public static function getRelationClass(string $value): ?string
    {
        return match ($value) {
            self::FILES => Files::class,
            self::CARS => Cars::class,
            self::ORDERS => Orders::class,
            self::VISITS => VisitsSchedule::class,
            self::CAR_CONTROLS => CarControls::class,
            default => null,
        };
    }
}