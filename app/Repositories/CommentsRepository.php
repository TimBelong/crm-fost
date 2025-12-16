<?php

namespace App\Repositories;

use App\Models\Comments;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;

class CommentsRepository extends AbstractRepository
{
    public $model = Comments::class;

    public function all(): Collection|array
    {
        return $this->model::all();
    }

    public function find($id): Model|Collection|Comments|array|null
    {
        return Comments::find($id);
    }

    public function findByModelInstance(int $recordId, string $recordInstance)
    {
        return Comments::where('relation_id', $recordId)
            ->where('relation_type', 'App\Models\\' . $recordInstance)
            ->get();
    }

    public function create($attributes): Model|Comments
    {
        return Comments::create($attributes);
    }

    public function update($id, array $attributes): bool|null
    {
        return Comments::find($id)->update($attributes);
    }

    public function delete($id): ?bool
    {
        return Comments::find($id)->delete();
    }
}