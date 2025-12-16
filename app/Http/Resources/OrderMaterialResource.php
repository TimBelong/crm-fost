<?php

declare(strict_types=1);

namespace App\Http\Resources;

use App\Models\Materials;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class OrderMaterialResource extends JsonResource
{
    /**
     * @var Materials
     */
    public $resource;

    public function toArray(Request $request): array
    {
        return [
            'id' => $this->pivot->id,
            'material_id' => $this->id,
            'name' => $this->name, // или другое поле из Material
            'qty' => $this->pivot->qty,
            'size' => $this->pivot->size,
            'note' => $this->pivot->note,
        ];
    }
}
