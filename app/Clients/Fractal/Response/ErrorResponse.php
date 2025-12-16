<?php

declare(strict_types=1);

namespace App\Clients\Fractal\Response;

use App\Clients\Response\ResponseInterface;
use Symfony\Component\Serializer\Attribute\SerializedName;
use Symfony\Component\Serializer\Attribute\SerializedPath;

class ErrorResponse implements ResponseInterface
{
    public function __construct(
        public ?string $status,
        #[SerializedPath('[errors][errorCode]')]
        #[SerializedName('errorCode')]
        public ?string $errorCode,
        #[SerializedPath('[errors][message]')]
        #[SerializedName('message')]
        public ?string $message,
    ) {
    }

    public function getStatus(): ?string
    {
        return $this->status;
    }

    public function getErrorCode(): ?string
    {
        return $this->errorCode;
    }

    public function getMessage(): ?string
    {
        return $this->message;
    }
}
