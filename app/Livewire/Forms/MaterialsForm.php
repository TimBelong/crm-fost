<?php

declare(strict_types=1);

namespace App\Livewire\Forms;

use App\Models\Materials;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Livewire\Attributes\Validate;
use Livewire\Form;
use Throwable;

class MaterialsForm extends Form
{
    public ?Materials $material = null;
    #[Validate('required|string')]
    public ?string $name = null;
    #[Validate('nullable|string')]
    public ?string $package_size = null;
    #[Validate('nullable|string')]
    public ?string $package_price = null;
    #[Validate('nullable|string')]
    public ?string $package_absolute_size = null;
    #[Validate('nullable|string')]
    public ?string $package_absolute_price = null;

    public function setMaterial(Materials $material)
    {
        $this->material = $material;

        $this->setName($material->getName());
        $this->setPackageSize($material->getPackageSize());
        $this->setPackagePrice($material->getPackagePrice());
        $this->setPackageAbsoluteSize($material->getPackageAbsolutSize());
        $this->setPackageAbsolutePrice($material->getPackageAbsolutPrice());

    }

    public function getName(): ?string
    {
        return $this->name;
    }

    public function setName(?string $name): MaterialsForm
    {
        $this->name = $name;

        return $this;
    }

    /**
     * @return string|null
     */
    public function getPackageSize(): ?string
    {
        return $this->package_size;
    }

    /**
     * @param string|null $package_size
     *
     * @return MaterialsForm
     */
    public function setPackageSize(?string $package_size): MaterialsForm
    {
        $this->package_size = $package_size;

        return $this;
    }

    /**
     * @return string|null
     */
    public function getPackagePrice(): ?string
    {
        return $this->package_price;
    }

    /**
     * @param string|null $package_price
     *
     * @return MaterialsForm
     */
    public function setPackagePrice(?string $package_price): MaterialsForm
    {
        $this->package_price = $package_price;

        return $this;
    }

    /**
     * @return string|null
     */
    public function getPackageAbsoluteSize(): ?string
    {
        return $this->package_absolute_size;
    }

    /**
     * @param string|null $package_absolute_size
     *
     * @return MaterialsForm
     */
    public function setPackageAbsoluteSize(?string $package_absolute_size): MaterialsForm
    {
        $this->package_absolute_size = $package_absolute_size;

        return $this;
    }

    /**
     * @return string|null
     */
    public function getPackageAbsolutePrice(): ?string
    {
        return $this->package_absolute_price;
    }

    /**
     * @param string|null $package_absolute_price
     *
     * @return MaterialsForm
     */
    public function setPackageAbsolutePrice(?string $package_absolute_price): MaterialsForm
    {
        $this->package_absolute_price = $package_absolute_price;

        return $this;
    }

    /**
     * @return true
     * @throws ValidationException|Throwable
     */
    public function store(): true
    {
        $this->validate();

        DB::transaction(function () {
            Materials::create(
                [
                    'name' => $this->getName(),
                    'package_size' => $this->getPackageSize(),
                    'package_price' => $this->getPackagePrice(),
                    'package_absolute_size' => $this->getPackageAbsoluteSize(),
                    'package_absolute_price' => $this->getPackageAbsolutePrice(),
                ]
            );
        });

        $this->reset();

        return true;
    }

    public function update(): void
    {
        $this->validate();
        $this->material->update(
            [
                'name' => $this->getName(),
                'package_size' => $this->getPackageSize(),
                'package_price' => $this->getPackagePrice(),
                'package_absolut_size' => $this->getPackageAbsoluteSize(),
                'package_absolut_price' => $this->getPackageAbsolutePrice(),
            ]
        );
        $this->reset();
    }
}