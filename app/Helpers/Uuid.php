<?php
declare(strict_types=1);

namespace App\Helpers;

class Uuid
{

    public static function generate(int $length = 16): string
    {
        $data = random_bytes($length);
        $data[6] = chr(ord($data[6]) & 0x0f | 0x40);
        $data[8] = chr(ord($data[8]) & 0x3f | 0x80);

        return vsprintf('%s%s-%s-%s-%s-%s%s%s', str_split(bin2hex($data), 4));
    }

    public static function pin(int $length = 4): string
    {
        return substr(str_shuffle('0123456789'), 0, $length);
    }

}
