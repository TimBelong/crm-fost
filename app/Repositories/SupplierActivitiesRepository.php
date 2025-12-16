<?php

declare(strict_types=1);

namespace App\Repositories;

use App\Models\SupplierActivities;
use DB;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;

class SupplierActivitiesRepository extends AbstractRepository
{
    /**
     * @return SupplierActivities[]|Collection
     */
    public function all(): Collection|array
    {
        return SupplierActivities::all();
    }

    public function find($id): Model|Collection|SupplierActivities|array|null
    {
        return SupplierActivities::find($id);
    }

    public function create($attributes): Model|SupplierActivities
    {
        return SupplierActivities::create($attributes);
    }

    public function update($id, array $attributes): bool|null
    {
        return SupplierActivities::find($id)->update($attributes);
    }

    public function delete($id): ?bool
    {
        return SupplierActivities::find($id)->delete();
    }

    public function search(string $term, int $page = 1): array
    {
        $query = SupplierActivities::query()
            ->select(
                [
                    'supplier_activities.id',
                    DB::raw('supplier_activities.name AS text'),
                ]
            )
            ->where(function (Builder $builder) use ($term) {
                if (!empty($term)) {
                    $builder->where('supplier_activities.name', 'like', '%' . $term . '%');
                }
            })->orderBy('id', 'desc');

        return selectList($query, $page);
    }

    public function findOrCreate(string $name): SupplierActivities
    {
        $existingActivity = SupplierActivities::where('name', $name)->first();

        if ($existingActivity) {
            return $existingActivity;
        }

        return $this->create(['name' => $name]);
    }
}