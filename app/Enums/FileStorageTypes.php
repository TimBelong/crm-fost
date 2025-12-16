<?php

namespace App\Enums;

class FileStorageTypes extends BaseEnum
{
    public const LOCAL = 'local';
    public const S3 = 'S3';

    public static $list = [
        self::LOCAL => 'Local',
        self::S3 => 'S3',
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
