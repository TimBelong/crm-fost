<?php

declare(strict_types=1);

namespace App\Console\Commands;

use App\Models\User;
use Illuminate\Console\Command;
use Spatie\Permission\Models\Role;

class RevokeRole extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'app:revoke-role {user} {role}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Command description';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $userMail = $this->argument('user');
        $roleName = $this->argument('role');

        $user = User::query()->where('email', $userMail)->first();
        $role = Role::query()->where('name', $roleName)->first();

        if ($role instanceof Role) {
            /** @var User $user */
            $user->removeRole($role);
        }
    }
}
