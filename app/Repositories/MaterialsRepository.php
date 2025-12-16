<?php

declare(strict_types=1);

namespace App\Repositories;

use App\Filters\Api\MaterialFilters;
use App\Models\Materials;
use App\Models\OrderHasMaterials;
use DB;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Pagination\LengthAwarePaginator;

class MaterialsRepository extends AbstractRepository
{
    public function all(): Collection|array
    {
        return Materials::all();
    }

    public function find($id): Model|Collection|array|null
    {
        return Materials::find($id);
    }

    public function findPivot(int $pivotId): Model|OrderHasMaterials|array|null
    {
        return OrderHasMaterials::find($pivotId);
    }

    public function findByName(string $name): Model|Collection|array|null
    {
        return Materials::where('name', $name)->first();
    }

    public function create($attributes): Model|Materials
    {
        return Materials::create($attributes);
    }

    public function update($id, array $attributes): bool|null
    {
        return Materials::find($id)->update($attributes);
    }

    public function delete($id): ?bool
    {
        return Materials::find($id)->delete();
    }

    public function search(string $term, int $page): array
    {
        $query = Materials::query()
            ->select(
                [
                    'materials.id',
                    DB::raw('materials.name AS text'),
                ]
            )->where(function (Builder $builder) use ($term) {
                if (!empty($term)) {
                    $builder
                        ->orWhere('materials.name', 'like', '%' . $term . '%');
                }
            });

        return selectList($query, $page);
    }

    public function filteredAll(MaterialFilters $filters): LengthAwarePaginator
    {
        $query = Materials::filter(Materials::query()->select(['materials.*']), $filters);

        return $query->paginate(perPage: $query->count(), page: 1);
    }
}