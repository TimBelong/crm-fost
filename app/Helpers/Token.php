<?php

declare(strict_types=1);

namespace App\Helpers;

use Illuminate\Support\Facades\DB;
use OTPHP\TOTP;

class Token
{
    public static function generate(int $length = 16, string $codeAlphabet = 'ABCDEFGHIJKLMNOPQRSTUVWXYZ'): string
    {
        $token = '';
        $max = strlen($codeAlphabet); // edited

        for ($i = 0; $i < $length; $i++) {
            $token .= $codeAlphabet[self::cryptoRandSecure(0, $max - 1)];
        }

        return $token;
    }

    public static function cryptoRandSecure($min, $max)
    {
        $range = $max - $min;

        if ($range < 1) {
            return $min;
        } // not so random...

        $log = ceil(log($range, 2));
        $bytes = (int) ($log / 8) + 1; // length in bytes
        $bits = (int) $log + 1; // length in bits
        $filter = (int) (1 << $bits) - 1; // set all lower bits to 1
        do {
            $pseudoBytes = openssl_random_pseudo_bytes($bytes);
            $rnd = hexdec(bin2hex($pseudoBytes));
            $rnd = $rnd & $filter; // discard irrelevant bits
        } while ($rnd > $range);
        return $min + $rnd;
    }

    public static function generatePin(int $pinLength): string
    {
        $secret = Token::generate();

        $pin = TOTP::create($secret, 30, 'sha1', $pinLength)->at(time());

        $exists = DB::table('employees')
            ->where('pin', '=', $pin)
            ->exists();

        if ($exists) {
            return self::generatePin($pinLength);
        }

        return $pin;
    }
}
