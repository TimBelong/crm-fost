<?php

namespace App\Console\Commands;

use App\Models\User;
use App\Traits\RbacAssigmentTrait;
use Illuminate\Console\Command;

class AddPermission extends Command
{
    use RbacAssigmentTrait;

    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'app:add-permission {user} {permission}';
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
        $permissionName = $this->argument('permission');

        /** @var User $user */
        $user = User::query()->where('email', $userMail)->first();
        $this->assignPermission($user, $permissionName);
    }
}
