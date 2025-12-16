<?php

declare(strict_types=1);

namespace App\Clients\Fractal\Response;

use App\Clients\Response\ResponseInterface;

class BaseResponse implements ResponseInterface
{
    public string $result;

    public function isOk(): bool
    {
        return $this->result === 'OK';
    }
}