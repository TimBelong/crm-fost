<?php

namespace App\Enums;

class TicketStatuses extends BaseEnum
{
    public const OPEN = 'open';
    public const IN_PROGRESS = 'in_progress';
    public const RESOLVED = 'resolved';
    public const CLOSED = 'closed';
    public const REOPENED = 'reopened';
    public const EXPIRED = 'expired';

    public static $list = [
        self::OPEN => 'Open',
        self::IN_PROGRESS => 'In Progress',
        self::RESOLVED => 'Resolved',
        self::CLOSED => 'Closed',
        self::REOPENED => 'Reopened',
        self::EXPIRED => 'Ticket expired',
    ];

    public static array $ticketMigrateList = [
        self::OPEN => 'Open',
        self::IN_PROGRESS => 'In Progress',
        self::REOPENED => 'Reopened',
        self::EXPIRED => 'Expired',
    ];

    public static array $regularList = [
        self::OPEN => 'Open',
        self::IN_PROGRESS => 'In Progress',
        self::RESOLVED => 'Resolved',
        self::CLOSED => 'Closed',
        self::REOPENED => 'Reopened',
    ];

    public static array $activeList = [
        self::OPEN => 'Open',
        self::IN_PROGRESS => 'In Progress',
        self::REOPENED => 'Reopened',
    ];

    public static function listData(): array
    {
        $result = [];
        foreach (static::$list as $index => $item) {
            $result[$index] = __($item);
        }

        return $result;
    }

    public static function ticketMigrateListData(): array
    {
        $result = [];
        foreach (static::$ticketMigrateList as $index => $item) {
            $result[$index] = __($item);
        }

        return $result;
    }

    public static function regularListData(): array
    {
        $result = [];
        foreach (static::$regularList as $index => $item) {
            $result[$index] = __($item);
        }

        return $result;
    }

    public static function activeListData(): array
    {
        $result = [];
        foreach (static::$activeList as $index => $item) {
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