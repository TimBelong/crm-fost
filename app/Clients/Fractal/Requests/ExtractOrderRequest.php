<?php

declare(strict_types=1);

namespace App\Clients\Fractal\Requests;

use App\Clients\Request\FileRequestInterface;
use App\Clients\Request\PostRequestInterface;
use App\Clients\Request\PublicRequest;
use App\Clients\Request\RequestInterface;
use CURLFile;
use Symfony\Component\Serializer\Annotation\Ignore;

class ExtractOrderRequest extends PublicRequest implements PostRequestInterface, FileRequestInterface, RequestInterface
{
    #[Ignore]
    protected string $endpoint = '/api/pdf/extract-order';

    public function __construct(
        #[Ignore]
        protected array $fields = [],
        #[Ignore]
        protected ?string $filePath = null,
        #[Ignore]
        protected ?string $filename = null
    ) {
    }

    public function queryString(): string
    {
        $query = '?';

        $index = 0;
        foreach ($this->fields as $field) {
            $query .= 'fields=' . $field;

            if ($index < count($this->fields) - 1) {
                $query .= '&';
            }

            $index++;
        }

        return $query;
    }

    public function headers(): array
    {
        return [
            'Authorization: Basic ' . env('FRACTAL_AUTH_TOKEN'),
            'Content-Type: multipart/form-data',
            'Accept: application/json',
        ];
    }

    public function file(): ?CURLFile
    {
        if ($this->filePath === null) {
            return null;
        }

        return new CURLFile($this->filePath, 'application/pdf', $this->filename);
    }
}
