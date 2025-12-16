<?php

declare(strict_types=1);

namespace App\Http\Requests\Api\Orders;

use App\Http\Requests\Api\BaseRequest;

class AddMaterialRequest extends BaseRequest
{
    public ?int $material_id = null;
    public ?float $qty = null;
    public ?float $size = null;
    public ?string $note = null;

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
                $serialized, AddMaterialRequest::class, 'json',
                [
                    'object_to_populate' => $this,
                ]
            );
        }
    }

    public function rules(): array
    {
        return [
            'material_id' => 'required|integer|exists:materials,id',
            'qty' => 'required|numeric|min:0',
            'size' => 'nullable|numeric|min:0',
            'note' => 'nullable|string|max:255',
        ];
    }

    public function getMaterialId(): ?int
    {
        return $this->material_id;
    }

    public function getQty(): ?float
    {
        return $this->qty;
    }

    public function getSize(): ?float
    {
        return $this->size;
    }

    public function getNote(): ?string
    {
        return $this->note;
    }
}