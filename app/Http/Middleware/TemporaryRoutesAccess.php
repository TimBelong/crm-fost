<?php

declare(strict_types=1);

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Symfony\Component\HttpFoundation\Response;

class TemporaryRoutesAccess
{
    public function handle(Request $request, Closure $next): Response
    {
        $shiftId = (string) $request->route('shiftId');
        $routeName = (string) $request->route()?->getName();

        $type = str_contains($routeName, 'supervisor') ? 'supervisor' : 'employee';
        $cacheKey = self::cacheKey($type, $shiftId);

        if (!Cache::has($cacheKey)) {
            abort(403, __('This temporary link has expired or is not activated.'));
        }

        return $next($request);
    }

    public static function cacheKey(string $type, string $shiftId): string
    {
        return sprintf('shift_tmp_access:%s:%s', $type, $shiftId);
    }
}


