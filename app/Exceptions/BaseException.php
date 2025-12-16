<?php

declare(strict_types=1);
/**
 * Copyright (c) 2018-2022 Fas Finance Company s.r.o.
 * All Rights Reserved
 * Unauthorized copying of this file via any medium is strictly prohibited
 * Proprietary and confidential
 */

namespace App\Exceptions;

use Exception;
use Throwable;
use Yiisoft\Json\Json;

/**
 * Class BaseException
 *
 * Base class for various types of exceptions.
 * Provides ability to provide an extra data to the Sentry Logger.
 */
class BaseException extends Exception implements SentryExtraException
{
    protected mixed $extra;
    protected $message = 'Something went wrong. Please, contact support';

    public function __construct(
        ?string $message = null,
        mixed $extra = null,
        bool $verbose = true,
        $code = 500,
        ?Throwable $previous = null,
    ) {
        $message = $message ?? __($this->message);
        $this->extra = $extra;

        parent::__construct($message, $code, $previous);

        if ($verbose) {
            logger()->error($this);
        }
    }

    /**
     * @return array
     */
    public function getExtra(): array
    {
        if (\is_object($this->extra) || \is_array($this->extra)) {
            $extra = [
                'data' => Json::decode(Json::encode($this->extra)),
            ];
        } elseif (\is_string($this->extra) || is_numeric($this->extra) || \is_bool($this->extra)) {
            $extra = [
                'data' => $this->extra,
            ];
        } else {
            $extra = ['data' => 'Unsupported type of extra data passed'];
        }

        return $extra;
    }
}
