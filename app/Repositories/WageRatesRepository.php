<?php

declare(strict_types=1);

namespace App\Repositories;

use App\Models\WageRates;
use DB;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;

class WageRatesRepository extends AbstractRepository
{
    public function all(): Collection|array
    {
        return WageRates::all();
    }

    public function find($id): Model|array|null
    {
        return WageRates::find($id);
    }

    public function create($attributes): Model|WageRates
    {
        return WageRates::create($attributes);
    }

    public function update($id, array $attributes): bool|null
    {
        return WageRates::find($id)->update($attributes);
    }

    public function delete($id): ?bool
    {
        return WageRates::find($id)->delete();
    }

    public function search(string $term, int $page): array
    {
        $query = WageRates::query()
            ->select(
                [
                    'wage_rates.id',
                    DB::raw("CONCAT(wage_rates.name, ' | ', wage_rates.amount) AS text"),
                ]
            )->where(function (Builder $builder) use ($term) {
                if (!empty($term)) {
                    $builder
                        ->orWhere('wage_rates.name', 'like', '%' . $term . '%')
                        ->orWhere('wage_rates.amount', 'like', '%' . $term . '%');
                }
            });

        return selectList($query, $page);
    }

    /**
     *
     * @param bool $dayRateDefault
     * @param bool $nightRateDefault
     * @param bool $overtimeRateDefault
     * @param int|null $excludeId
     * @return void
     */
    public function resetDefaultFlags(
        bool $dayRateDefault = false,
        bool $nightRateDefault = false,
        bool $overtimeRateDefault = false,
        ?int $excludeId = null
    ): void {
        if ($dayRateDefault) {
            $query = WageRates::query();
            if ($excludeId !== null) {
                $query->where('id', '!=', $excludeId);
            }
            $query->update(['day_rate_default' => 0]);
        }

        if ($nightRateDefault) {
            $query = WageRates::query();
            if ($excludeId !== null) {
                $query->where('id', '!=', $excludeId);
            }
            $query->update(['night_rate_default' => 0]);
        }

        if ($overtimeRateDefault) {
            $query = WageRates::query();
            if ($excludeId !== null) {
                $query->where('id', '!=', $excludeId);
            }
            $query->update(['overtime_rate_default' => 0]);
        }
    }
}