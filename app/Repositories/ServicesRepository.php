<?php

declare(strict_types=1);

namespace App\Repositories;

use App\Models\Services;
use DB;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;

class ServicesRepository extends AbstractRepository
{
    /**
     * @return Services[]|Collection
     */
    public function all(): Collection|array
    {
        return Services::all();
    }

    public function find($id): Model|Collection|Services|array|null
    {
        return Services::find($id);
    }

    public function create($attributes): Model|Services
    {
        return Services::create($attributes);
    }

    public function update($id, array $attributes): bool|null
    {
        return Services::find($id)->update($attributes);
    }

    public function delete($id): ?bool
    {
        return Services::find($id)->delete();
    }

    public function search(string $term, int $page = 1): array
    {
        $query = Services::query()
            ->select(
                [
                    'services.id',
                    DB::raw('services.name AS text'),
                ]
            )->where(function (Builder $builder) use ($term) {
                if (!empty($term)) {
                    $builder
                        ->orWhere('services.name', 'like', '%' . $term . '%');
                }
            });

        return selectList($query, $page);
    }
}