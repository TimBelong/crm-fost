<?php

declare(strict_types=1);

namespace App\Repositories;

use App\Models\VisitTypes;
use DB;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;

class VisitTypesRepository extends AbstractRepository
{
    public function all(): Collection|array
    {
        return VisitTypes::all();
    }

    public function find($id): Model|Collection|array|null
    {
        return VisitTypes::find($id);
    }

    public function create($attributes): Model
    {
        return VisitTypes::create($attributes);
    }

    public function update($id, array $attributes): bool|null
    {
        return VisitTypes::find($id)->update($attributes);
    }

    public function delete($id): ?bool
    {
        return VisitTypes::find($id)->delete();
    }

    public function search(string $term, int $page): array
    {
        $query = VisitTypes::query()
            ->select(
                [
                    'visit_types.id',
                    DB::raw('CONCAT(visit_types.title) AS text'),
                ]
            )->where(function (Builder $builder) use ($term) {
                if (!empty($term)) {
                    $builder
                        ->orWhere('visit_types.title', 'like', '%' . $term . '%');
                }
            })
            ->where('visit_types.is_active', 1);

        return selectList($query, $page);
    }

    public function findByVisitType($visitType): Model|VisitTypes|null
    {
        return VisitTypes::where('type', $visitType)->first();
    }
}




