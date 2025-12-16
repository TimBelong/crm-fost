<?php

declare(strict_types=1);

namespace App\Repositories;

use App\Models\User;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;

class UsersRepository extends AbstractRepository
{
    public function all(): Collection|array
    {
        return User::all();
    }

    public function find($id): Model|Collection|array|null
    {
        return User::query()->find($id);
    }

    public function create($attributes): Model|User
    {
        return User::create($attributes);
    }

    public function update($id, array $attributes): bool|null
    {
        return User::find($id)->update($attributes);
    }

    public function delete($id): ?bool
    {
        return User::find($id)->delete();
    }
}