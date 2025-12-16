<?php

namespace App\Exceptions\Repositories;

use App\Exceptions\BaseException;
use Throwable;

class RepositoryException extends BaseException
{
    protected $code = 20004;

    public function __construct(
        ?string $message = null,
        mixed $extra = null,
        bool $verbose = true,
        ?Throwable $previous = null,
    ) {
        parent::__construct($message, $extra, $verbose, $this->code, $previous);
    }
}