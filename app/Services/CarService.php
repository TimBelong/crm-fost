<?php

namespace App\Services;

use App\Enums\CarStatuses;
use App\Exceptions\Services\NotExistsServiceException;
use App\Models\Cars;

class CarService
{
    public function update(string $number, ?string $lat = null, ?string $lng = null): Cars
    {
        $car = Cars::query()->with(['controls'])->where('number', '=', $number)->first();

        if (!$car instanceof Cars) {
            throw new NotExistsServiceException(__('Car not found'));
        }

        if ($lat === $car->getLatitude() && $lng === $car->getLongitude()) {
            $car->setStatus(null);
        } else {
            $car->setStatus(CarStatuses::ON_THE_WAY);
        }

        $car->setLatitude($lat);
        $car->setLongitude($lng);
        $car->save();

        return $car;
    }
}