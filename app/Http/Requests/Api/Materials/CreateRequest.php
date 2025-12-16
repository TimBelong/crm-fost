<?php

declare(strict_types=1);

namespace App\Http\Requests\Api\Materials;

use App\Http\Requests\Api\BaseRequest;

class CreateRequest extends BaseRequest
{
    public ?string $name;
    public ?string $package_size = null;
    public ?string $package_price = null;
    public ?string $package_absolute_size = null;
    public ?string $package_absolute_price = null;

    public function initialize(
        array $query = [],
        array $request = [],
        array $attributes = [],
        array $cookies = [],
        array $files = [],
        array $server = [],
        $content = null
    ): void {
        parent::initialize($query, $request, $attributes, $cookies, $files, $server, $content);

        if (!empty($request)) {
            $serialized = $this->serializer->serialize($request, 'json');
            $this->serializer->deserialize(
                $serialized, CreateRequest::class, 'json',
                [
                    'object_to_populate' => $this,
                ]
            );
        }
    }

    public function rules(): array
    {
        return [
            'name' => 'string|required',
            'package_size' => 'string|nullable',
            'package_price' => 'string|nullable',
            'package_absolute_size' => 'string|nullable',
            'package_absolute_price' => 'string|nullable',
        ];
    }

    public function getName(): ?string
    {
        return $this->name;
    }

    public function getPackageSize(): ?string
    {
        return $this->package_size;
    }

    public function getPackagePrice(): ?string
    {
        return $this->package_price;
    }

    public function getPackageAbsoluteSize(): ?string
    {
        return $this->package_absolute_size;
    }

    public function getPackageAbsolutePrice(): ?string
    {
        return $this->package_absolute_price;
    }
}