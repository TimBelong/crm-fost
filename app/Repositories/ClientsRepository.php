<?php

declare(strict_types=1);

namespace App\Repositories;

use App\Models\Clients;
use DB;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;

class ClientsRepository extends AbstractRepository
{
    /**
     * @return Clients[]|Collection
     */
    public function all(): Collection|array
    {
        return Clients::all();
    }

    public function find($id): Model|Collection|Clients|array|null
    {
        return Clients::find($id);
    }

    public function findByName(string $name): Model|Collection|Clients|array|null
    {
        return Clients::where('name', $name)->first();
    }

    public function create($attributes): Model|Clients
    {
        return Clients::create($attributes);
    }

    public function update($id, array $attributes): bool|null
    {
        return Clients::find($id)->update($attributes);
    }

    public function delete($id): ?bool
    {
        return Clients::find($id)->delete();
    }

    public function search(string $term, int $page = 1): array
    {
        $query = Clients::query()
            ->select(
                [
                    'clients.id',
                    DB::raw('clients.name AS text'),
                ]
            )
            ->where('clients.company_id', '=', Auth::user()->activeCompany->getId())
            ->where(function (Builder $builder) use ($term) {
                if (!empty($term)) {
                    $builder
                        ->orWhere('clients.id', 'like', '%' . $term . '%')
                        ->orWhere('clients.name', 'like', '%' . $term . '%');
                }
            });

        return selectList($query, $page);
    }
}