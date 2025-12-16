<?php

declare(strict_types=1);

namespace App\Repositories;

use App\Models\ClientBranches;
use Auth;
use DB;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;

class ClientBranchesRepository extends AbstractRepository
{
    /**
     * @return ClientBranches[]|Collection
     */
    public function all(): Collection|array
    {
        return ClientBranches::all();
    }

    public function find($id): Model|Collection|ClientBranches|array|null
    {
        return ClientBranches::find($id);
    }

    public function findByNumber(string $number): Model|Collection|ClientBranches|array|null
    {
        return ClientBranches::where('number', $number)->first();
    }

    public function create($attributes): Model|ClientBranches
    {
        return ClientBranches::create($attributes);
    }

    public function update($id, array $attributes): bool|null
    {
        return ClientBranches::find($id)->update($attributes);
    }

    public function delete($id): ?bool
    {
        return ClientBranches::find($id)->delete();
    }

    public function search(string $term, int $page = 1, ?int $clientId = null): array
    {
        $limit = 20;

        $branchQuery = ClientBranches::query()
            ->select(
                [
                    DB::raw('client_branches.id'),
                    DB::raw(
                        'concat(client_branches.number, " | ", clients.name, " | ", client_branches.city, ", ", client_branches.address) AS text'
                    ),
                ]
            )
            ->leftJoin('orders', 'orders.client_branch_id', '=', 'client_branches.id')
            ->leftJoin('clients', 'clients.id', '=', 'client_branches.client_id')->where(
                function (Builder $builder) use ($term) {
                    if (!empty($term)) {
                        $builder
                            ->orWhere('clients.name', 'like', '%' . $term . '%')
                            ->orWhere('client_branches.name', 'like', '%' . $term . '%')
                            ->orWhere('client_branches.address', 'like', '%' . $term . '%')
                            ->orWhere('client_branches.number', 'like', '%' . $term . '%')
                            ->orWhere('client_branches.city', 'like', '%' . $term . '%');
                    }
                }
            )
            ->where('clients.company_id', '=', Auth::user()->activeCompany->getId())
            ->orderBy('orders.created_at', 'desc');

        if ($clientId !== null) {
            $branchQuery->where('client_branches.client_id', '=', $clientId);
        }

        $count = $branchQuery->count();
        $results = $branchQuery->get()->unique('id')->forPage($page, $limit);
        $newResults = [];

        foreach ($results as $result) {
            $newResults[] = [
                'id' => $result->id,
                'text' => $result->text,
            ];
        }

        $collection = collect($newResults);

        if ($count > 0) {
            $out['results'] = $collection->toArray();
            $out['total_count'] = $count;
        } else {
            $out['results'] = [];
            $out['total_count'] = $count;
        }

        return $out;
    }

    public function findBranchByCoordinates(string $latitude, string $longitude): ClientBranches|Model|null
    {
        $branches = ClientBranches::query()->whereNotNull('latitude')->whereNotNull('longitude')->get();

        /** @var ClientBranches $branch */
        foreach ($branches as $branch) {
            if ($this->isApproximatelyOneKilometerApart(
                (float)$latitude,
                (float)$longitude,
                (float)$branch->getLatitude(),
                (float)$branch->getLongitude()
            )) {
                return $branch;
            }
        }

        return ClientBranches::query()
            ->where('latitude', '=', $latitude)
            ->where('longitude', '=', $longitude)
            ->first();
    }

    protected function calculateDistance(float $lat1, float $lon1, float $lat2, float $lon2): float|int
    {
        $earthRadius = 6371; // Radius of the Earth in kilometers

        $dLat = deg2rad($lat2 - $lat1);
        $dLon = deg2rad($lon2 - $lon1);

        $a = sin($dLat / 2) * sin($dLat / 2) + cos(deg2rad($lat1)) * cos(deg2rad($lat2)) * sin($dLon / 2) * sin(
                $dLon / 2
            );
        $c = 2 * atan2(sqrt($a), sqrt(1 - $a));
        $distance = $earthRadius * $c; // Distance in kilometers

        return $distance;
    }

    protected function isApproximatelyOneKilometerApart(float $lat1, float $lon1, float $lat2, float $lon2): bool
    {
        $distance = $this->calculateDistance($lat1, $lon1, $lat2, $lon2);

        return $distance <= 0.4; // Check if the distance is less than or equal to 1 kilometer
    }

    public function getBranchesWithoutCoordinates(?int $clientId): Collection
    {
        $query = ClientBranches::whereHas('client', function (Builder $query) {
            $query->whereNull('deleted_at');
        })
            ->where(function (Builder $query) {
                $query->whereNull('latitude')
                    ->orWhereNull('longitude')
                    ->orWhere('latitude', '')
                    ->orWhere('longitude', '');
            })
            ->with(['client', 'company']);

        if ($clientId !== null) {
            $query->where('client_branches.client_id', '=', $clientId);
        }

        return $query->get();
    }

    public function countBranchesWithoutCoordinates(): int
    {
        $query = ClientBranches::whereHas('client', function (Builder $query) {
            $query->whereNull('deleted_at');
        })
            ->where(function (Builder $query) {
                $query->whereNull('latitude')
                    ->orWhereNull('longitude')
                    ->orWhere('latitude', '')
                    ->orWhere('longitude', '');
            });

        return $query->count();
    }

    public function findBranchesWithoutCoordinates(Builder $query): Builder
    {
        return $query->whereHas('client', function (Builder $query) {
            $query->whereNull('deleted_at');
        })->where(function ($query) {
            $query->whereNull('client_branches.latitude')
                ->orWhereNull('client_branches.longitude')
                ->orWhere('client_branches.latitude', '')
                ->orWhere('client_branches.longitude', '');
        });
    }
}