<?php

namespace App\Exceptions\Services;

use App\Exceptions\BaseException;
use Throwable;

class ServiceException extends BaseException
{
    protected $code = 10000;

    public function __construct(
        ?string $message = null,
        mixed $extra = null,
        bool $verbose = true,
        ?Throwable $previous = null,
    ) {
        parent::__construct($message, $extra, $verbose, $this->code, $previous);
    }
}