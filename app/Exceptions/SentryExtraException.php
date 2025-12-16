<?php

namespace App\Exceptions;

/**
 * Interface SentryExtraException
 */
interface SentryExtraException
{
    /**
     * Extra data to be saved in Sentry
     * @return array
     */
    public function getExtra(): array;
}
