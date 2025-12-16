<?php

namespace App\Enums;

class Months extends BaseEnum
{
    public const JANUARY = 'january';
    public const FEBRUARY = 'february';
    public const MARCH = 'march';
    public const APRIL = 'april';
    public const MAY = 'may';
    public const JUNE = 'june';
    public const JULY = 'july';
    public const AUGUST = 'august';
    public const SEPTEMBER = 'september';
    public const OCTOBER = 'october';
    public const NOVEMBER = 'november';
    public const DECEMBER = 'december';

    public static $list = [
        self::JANUARY => 'January',
        self::FEBRUARY => 'February',
        self::MARCH => 'March',
        self::APRIL => 'April',
        self::MAY => 'May',
        self::JUNE => 'June',
        self::JULY => 'July',
        self::AUGUST => 'August',
        self::SEPTEMBER => 'September',
        self::OCTOBER => 'October',
        self::NOVEMBER => 'November',
        self::DECEMBER => 'December',
    ];

    /**
     * Получить список месяцев с переводами.
     */
    public static function listData(): array
    {
        $result = [];
        foreach (static::$list as $index => $item) {
            $result[$index] = __($item);
        }

        return $result;
    }

    /**
     * Перевести название месяца в числовой формат.
     */
    public static function toNumber(string $value): int
    {
        return match ($value) {
            self::JANUARY => 1,
            self::FEBRUARY => 2,
            self::MARCH => 3,
            self::APRIL => 4,
            self::MAY => 5,
            self::JUNE => 6,
            self::JULY => 7,
            self::AUGUST => 8,
            self::SEPTEMBER => 9,
            self::OCTOBER => 10,
            self::NOVEMBER => 11,
            self::DECEMBER => 12,
            default => 0,
        };
    }

    /**
     * Получить перевод по названию месяца.
     */
    public static function getLabel($value): string
    {
        if (!isset(self::$list[$value])) {
            return '';
        }

        return __(self::$list[$value]);
    }
}