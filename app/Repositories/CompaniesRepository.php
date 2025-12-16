<?php

namespace App\Repositories;

use App\Models\Companies;
use DB;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;

class CompaniesRepository extends AbstractRepository
{
    /**
     * @return Companies[]|Collection
     */
    public function all(): Collection|array
    {
        return Companies::all();
    }

    public function find($id): Model|Collection|Companies|array|null
    {
        return Companies::find($id);
    }

    public function activeCompany(): Companies
    {
        $companies = $this->all();

        $activeCompany = null;

        foreach ($companies as $company) {
            if ($company->getCode() === Auth::user()->activeCompany->getCode()) {
                $activeCompany = $company;
            }
        }

        if ($activeCompany === null) {
            return $companies[0];
        }

        return $activeCompany;
    }

    public function create($attributes): Model|Companies
    {
        return Companies::create($attributes);
    }

    public function update($id, array $attributes): bool|null
    {
        return Companies::find($id)->update($attributes);
    }

    public function delete($id): ?bool
    {
        return Companies::find($id)->delete();
    }

    public function search(string $term, int $page = 1): array
    {
        $query = Companies::query()
            ->select(
                [
                    'companies.id',
                    DB::raw('companies.name AS text'),
                ]
            )->where(function (Builder $builder) use ($term) {
                if (!empty($term)) {
                    $builder
                        ->orWhere('companies.name', 'like', '%' . $term . '%');
                }
            });

        return selectList($query, $page);
    }
}