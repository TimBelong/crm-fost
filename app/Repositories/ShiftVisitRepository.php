<?php

declare(strict_types=1);

namespace App\Repositories;

use App\Models\ShiftVisit;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;

class ShiftVisitRepository extends AbstractRepository
{
    public function all(): Collection|array
    {
        return ShiftVisit::all();
    }

    public function find($id): Model|Collection|ShiftVisit|array|null
    {
        return ShiftVisit::find($id);
    }

    public function create($attributes): Model|ShiftVisit
    {
        return ShiftVisit::create($attributes);
    }

    public function update($id, array $attributes): bool|null
    {
        return ShiftVisit::find($id)?->update($attributes);
    }

    public function delete($id): ?bool
    {
        return ShiftVisit::find($id)?->delete();
    }

    public function findByVisit(int $visitId): Collection|array
    {
        return ShiftVisit::where('visit_id', $visitId)->get();
    }

    public function findByShift(int $shiftId): Collection|array
    {
        return ShiftVisit::where('shift_id', $shiftId)->get();
    }

    public function getVisitIdsByShiftIds(array $shiftIds): array
    {
        return ShiftVisit::query()
            ->whereIn('shift_id', $shiftIds)
            ->pluck('visit_id')
            ->unique()
            ->toArray();
    }
}