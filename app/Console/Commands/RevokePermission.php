<?php

declare(strict_types=1);

namespace App\Console\Commands;

use App\Models\User;
use Illuminate\Console\Command;
use Spatie\Permission\Models\Permission;

class RevokePermission extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'app:revoke-permission {user} {permission}';
    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Command description';

    /**
     * Execute the console command.
     */
    public function handle(): void
    {
        $userMail = $this->argument('user');
        $permissionName = $this->argument('permission');

        $user = User::query()->where('email', $userMail)->first();
        $permission = Permission::query()->where('name', $permissionName)->first();

        if ($permission instanceof Permission) {
            /** @var User $user */
            $user->revokePermissionTo($permission);
        }
    }
}
