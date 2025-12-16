<?php

namespace App\Traits;

use App\Models\User;
use Spatie\Permission\Models\Permission;

trait RbacAssigmentTrait
{
    public function assignPermission(User $user, string $permissionName): void
    {
        $permission = Permission::query()->where('name', $permissionName)->first();

        if ($permission instanceof Permission === false) {
            $permission = Permission::create(['name' => $permissionName]);
        }

        // Check if user already has the permission
        if ($user->hasPermissionTo($permissionName)) {
            return;
        }

        $user->givePermissionTo($permission);
    }
}