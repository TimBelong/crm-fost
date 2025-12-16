<?php

declare(strict_types=1);

namespace App\Repositories;

use App\Models\CarControls;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;

class CarControlsRepository extends AbstractRepository
{
    /**
     * @return CarControls[]|Collection
     */
    public function all(): Collection|array
    {
        return CarControls::all();
    }

    public function find($id): Model|Collection|CarControls|array|null
    {
        return CarControls::find($id);
    }

    public function create($attributes): Model|CarControls
    {
        return CarControls::create($attributes);
    }

    public function update($id, array $attributes): bool|null
    {
        return CarControls::find($id)->update($attributes);
    }

    public function delete($id): ?bool
    {
        return CarControls::find($id)->delete();
    }

    public function findByCarId($car_id): Collection
    {
        return CarControls::where('car_id', $car_id)->get();
    }

    public function findByCarIdAndDate($carId, Carbon $date)
    {
        return CarControls::where('car_id', $carId)
            ->whereDate('date', $date)
            ->first();
    }
}