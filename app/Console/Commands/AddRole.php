<?php

namespace App\Console\Commands;

use App\Models\User;
use Illuminate\Console\Command;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class AddRole extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'app:add-role {user} {role}';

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

        if ($role instanceof Role === false) {
            $role = Role::create(['name' => $roleName]);
        }

        /** @var \App\Models\User $user */
        $user->assignRole($role);
    }
}
