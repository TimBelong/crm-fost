<?php

declare(strict_types=1);

namespace App\Repositories;

use App\Models\Suppliers;
use DB;
use App\Models\Files;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Arr;

class SuppliersRepository extends AbstractRepository
{
    /**
     * @return Suppliers[]|Collection
     */
    public function all(): Collection|array
    {
        return Suppliers::all();
    }

    public function find($id): Model|Collection|Suppliers|array|null
    {
        return Suppliers::find($id);
    }

    public function create($attributes): Model|Suppliers
    {
        return Suppliers::create($attributes);
    }

    public function update($id, array $attributes): bool|null
    {
        return Suppliers::find($id)->update($attributes);
    }

    public function delete($id): ?bool
    {
        return Suppliers::find($id)->delete();
    }

    public function search(string $term, int $page = 1): array
    {
        $query = Suppliers::query()
            ->select(
                [
                    'suppliers.id',
                    DB::raw('suppliers.company_name AS text'),
                ]
            )->where(function (Builder $builder) use ($term) {
                if (!empty($term)) {
                    $builder
                        ->orWhere('suppliers.company_name', 'like', '%' . $term . '%');
                }
            });

        return selectList($query, $page);
    }
}