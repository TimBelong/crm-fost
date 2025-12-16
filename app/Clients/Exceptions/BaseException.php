<?php

declare(strict_types=1);
/**
 * Copyright (c) 2018-2022 Fas Finance Company s.r.o.
 * All Rights Reserved
 * Unauthorized copying of this file via any medium is strictly prohibited
 * Proprietary and confidential
 */

namespace App\Clients\Exceptions;

use Exception;

/**
 * Class BaseException
 *
 * Base class for various types of exceptions.
 * Provides ability to provide an extra data to the Sentry Logger.
 */
class BaseException extends Exception
{
    protected $message = 'Something went wrong. Please, contact support';
}
