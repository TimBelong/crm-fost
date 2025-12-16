<?php

declare(strict_types=1);

namespace App\Repositories;

use App\Models\Departments;
use DB;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;

class DepartmentsRepository extends AbstractRepository
{
    public function all(): Collection|array
    {
        return Departments::all();
    }

    public function find($id): Model|Collection|array|null
    {
        return Departments::find($id);
    }

    public function create($attributes): Model
    {
        return Departments::create($attributes);
    }

    public function update($id, array $attributes): bool|null
    {
        return Departments::find($id)->update($attributes);
    }

    public function delete($id): ?bool
    {
        return Departments::find($id)->delete();
    }

    public function search(string $term, int $page): array
    {
        $query = Departments::query()
            ->select(
                [
                    'departments.id',
                    DB::raw('departments.name AS text'),
                ]
            )->where(function (Builder $builder) use ($term) {
                if (!empty($term)) {
                    $builder
                        ->orWhere('departments.name', 'like', '%' . $term . '%');
                }
            });

        return selectList($query, $page);
    }
}