<?php

declare(strict_types=1);

namespace App\Livewire\Cars;

use Illuminate\Contracts\Foundation\Application;
use Illuminate\Contracts\View\Factory;
use Illuminate\Contracts\View\View;
use Livewire\Attributes\Url;
use Livewire\Component;

class SearchCars extends Component
{
    #[Url]
    public ?string $car_brand = null;
    #[Url]
    public ?string $car_number = null;


    public function render(): Factory|\Illuminate\Foundation\Application|View|Application
    {
        return view('pages/cars.livewire.search-form', [
            'action' => 'search',
        ]);
    }

    public function search(): void
    {
        $this->dispatch('cars.search', $this->all());
    }


    public function resetForm(): void
    {
        $this->reset();
        $this->dispatch('cars.reset', $this->all());
    }

    /**
     * @return string|null
     */
    public function getCarNumber(): ?string
    {
        return $this->car_number;
    }

    /**
     * @param string|null $car_number
     *
     * @return SearchCars
     */
    public function setOrderNumber(?string $car_number): SearchCars
    {
        $this->car_number = $car_number;

        return $this;
    }

    /**
     * @return string|null
     */
    public function getCarBrand(): ?string
    {
        return $this->car_brand;
    }

    /**
     * @param string|null $car_brand
     *
     * @return SearchCars
     */
    public function setCarBrand(?string $car_brand): SearchCars
    {
        $this->car_brand = $car_brand;

        return $this;
    }
}
