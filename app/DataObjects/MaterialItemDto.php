<?php

declare(strict_types=1);

namespace App\DataObjects;

use Illuminate\Contracts\Support\Arrayable;

class MaterialItemDto implements Arrayable
{
    public function __construct(
        public ?int $id = null,
        public ?string $name = null,
        public ?int $quantity = null,
        public ?string $package_size = null,
        public ?string $package_price = null,
    ) {
    }

    /**
     * @return int|null
     */
    public function getId(): ?int
    {
        return $this->id;
    }

    /**
     * @return string|null
     */
    public function getName(): ?string
    {
        return $this->name;
    }

    /**
     * @return int|null
     */
    public function getQuantity(): ?int
    {
        return $this->quantity;
    }

    /**
     * @return string|null
     */
    public function getPackageSize(): ?string
    {
        return $this->package_size;
    }

    /**
     * @return string|null
     */
    public function getPackagePrice(): ?string
    {
        return $this->package_price;
    }

    public function getTotalPrice(): float|int
    {
        return (float)$this->package_price *(float)$this->quantity;
    }

    public function toArray(): mixed
    {
        return [
            'id' => $this->id,
            'name' => $this->name,
            'quantity' => $this->quantity,
            'package_size' => $this->package_size,
            'package_price' => $this->package_price,
        ];
    }
}