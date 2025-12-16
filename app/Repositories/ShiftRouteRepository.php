<?php

declare(strict_types=1);

namespace App\Repositories;

use App\Models\ShiftRoute;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;

class ShiftRouteRepository extends AbstractRepository
{
    public function all(): Collection|array
    {
        return ShiftRoute::all();
    }

    public function find($id): Model|Collection|ShiftRoute|array|null
    {
        return ShiftRoute::find($id);
    }

    public function create($attributes): Model|ShiftRoute
    {
        return ShiftRoute::create($attributes);
    }

    public function update($id, array $attributes): bool|null
    {
        return ShiftRoute::find($id)?->update($attributes);
    }

    public function delete($id): ?bool
    {
        return ShiftRoute::find($id)?->delete();
    }

    public function getItemsByShiftId(int $shiftId): Collection
    {
        return ShiftRoute::where('shift_id', $shiftId)->get();
    }

    public function deleteItems(array $ids): void
    {
        ShiftRoute::whereIn('id', $ids)->delete();
    }
}