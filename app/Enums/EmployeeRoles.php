<?php

namespace App\Enums;

class EmployeeRoles extends BaseEnum
{
    public const SUPERADMIN = 'superadmin';
    public const SUPERVISOR = 'supervisor';
    public const WATCHER = 'watcher';
    public const EMPLOYEE = 'employee';
    public const SUBSUPPLIER = 'subsupplier';
    public const RETAIL_NON_HMG = 'retail_non_hmg';

    public static $list
        = [
            self::SUPERADMIN => 'Superadmin',
            self::SUPERVISOR => 'Supervisor',
//            self::WATCHER => 'Watcher',
            self::EMPLOYEE => 'Employee',
            self::SUBSUPPLIER => 'Subsupplier',
            self::RETAIL_NON_HMG => 'Retail non HMG',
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
