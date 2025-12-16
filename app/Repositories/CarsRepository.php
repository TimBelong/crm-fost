<?php

declare(strict_types=1);

namespace App\Repositories;

use App\Models\Cars;
use Carbon\Carbon;
use DB;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;

class CarsRepository extends AbstractRepository
{
    public function all(
        ?string $spz = null,
        ?int $controlDateFrom = null,
        ?int $controlDateTo = null
    ): Collection|array {
        $query = Cars::query();

        if ($spz !== null) {
            $query->where('number', 'like', '%' . $spz . '%');
        }

        if ($controlDateFrom !== null) {
            $query->whereHas('controls', function (Builder $builder) use ($controlDateFrom) {
                $builder->where('date', '>=', Carbon::parse($controlDateFrom)->format('Y-m-d H:i'));
            });
        }

        if ($controlDateTo !== null) {
            $query->whereHas('controls', function (Builder $builder) use ($controlDateTo) {
                $builder->where('date', '<=', Carbon::parse($controlDateTo)->format('Y-m-d H:i'));
            });
        }

        $query->orderBy('number');

        return $query->get();
    }

    public function find($id): Model|Collection|Cars|array|null
    {
        return Cars::find($id);
    }

    public function create($attributes): Model|Cars
    {
        return Cars::create($attributes);
    }

    public function update($id, array $attributes): bool|null
    {
        return Cars::find($id)->update($attributes);
    }

    public function delete($id): ?bool
    {
        return Cars::find($id)->delete();
    }

    public function search(string $term, int $page = 1): array
    {
        $query = Cars::query()
            ->select(
                [
                    'cars.id',
                    DB::raw('concat(cars.brand, " | ", cars.number) AS text'),
                ]
            )
            ->where(function (Builder $builder) use ($term) {
                if (!empty($term)) {
                    $builder
                        ->orWhere('cars.id', 'like', '%' . $term . '%')
                        ->orWhere('cars.brand', 'like', '%' . $term . '%');
                }
            });

        return selectList($query, $page);
    }
}