<?php

declare(strict_types=1);

namespace App\Repositories;

use App\Models\Transportation;
use DB;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;

class TransportationRepository extends AbstractRepository
{
    public function all(): Collection|array
    {
        return Transportation::all();
    }

    public function find($id): Model|Collection|array|null
    {
        return Transportation::find($id);
    }

    public function search(string $term, int $page): array
    {
        $query = Transportation::query()
            ->select(
                [
                    'transportation.id',
                    DB::raw("CONCAT(transportation.name, ' | ', transportation.amount) AS text"),
                ]
            )->where(function (Builder $builder) use ($term) {
                if (!empty($term)) {
                    $builder
                        ->orWhere('transportation.amount', 'like', '%' . $term . '%')
                        ->orWhere('transportation.name', 'like', '%' . $term . '%');
                }
            });

        return selectList($query, $page);
    }

    public function create($attributes): Model
    {
        return Transportation::create($attributes);
    }

    public function update($id, array $attributes): bool|null
    {
        return Transportation::find($id)->update($attributes);
    }

    public function delete($id): ?bool
    {
        return Transportation::find($id)->delete();
    }
}
