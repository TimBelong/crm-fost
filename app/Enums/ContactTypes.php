<?php

namespace App\Enums;

class ContactTypes extends BaseEnum
{
    public const EMAIL = 'email';
    public const SMS = 'sms';
    public const PUSH = 'push';
    public static $list
        = [
            self::EMAIL => 'email',
            self::SMS => 'sms',
            self::PUSH => 'push',
        ];

    public static function getLabel($value)
    {
        return __($value);
    }
}
