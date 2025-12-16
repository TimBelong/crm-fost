<?php

namespace App\Enums;

class AuditLogEvents extends BaseEnum
{
    public const ADDED = 'added';
    public const UPDATED = 'updated';
    public const REMOVED = 'removed';
    public const EXTRACTED_FROM_PDF = 'extracted_from_pdf';
    public static $list
        = [
            self::ADDED => 'added',
            self::UPDATED => 'updated',
            self::REMOVED => 'removed',
            self::EXTRACTED_FROM_PDF => 'extracted from pdf',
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
