<?php

namespace App\Enums;

class FileFormats extends BaseEnum
{
    public const PHOTOS = 'photos';
    public const VIDEOS = 'videos';


    public static $list = [
        self::PHOTOS => 'Photos',
        self::VIDEOS => 'Videos',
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
