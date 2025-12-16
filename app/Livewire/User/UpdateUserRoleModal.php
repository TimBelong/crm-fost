<?php

namespace App\Livewire\User;

use App\Models\User;
use Livewire\Component;
use Spatie\Permission\Models\Role;
use Throwable;

class UpdateUserRoleModal extends Component
{
    public User $user;
    public $name;
    public $roles = [];
    public $allRoles = [];
    protected $rules
        = [
            'roles' => ['required', 'array', 'min:1'],
            'roles.*' => ['required', 'string'],
        ];

    public function mount(User $user)
    {
        $allRoles = Role::all();
        $userRoles = $user->roles->pluck('id')->toArray();

        foreach ($allRoles as $role) {
            if (in_array($role->id, $userRoles)) {
                $this->roles[] = $role->name;
            }
        }
        $this->user = $user;
        $this->name = $user->name;
        $this->allRoles = $allRoles;

    }

    public function update()
    {
        $this->validate();
        try {

            foreach ($this->allRoles as $role) {
                if (in_array($role->name, $this->roles)) {
                    $this->user->assignRole($role->name);
                } else {
                    $this->user->removeRole($role->name);
                }
            }

            $this->dispatch('success', __('Roles assigned'));
        } catch (Throwable $e) {
            $this->dispatch('error', __($e->getMessage()));
        }
    }

    public function render()
    {
        return view('livewire.user.edit-user-role-modal');
    }

    public function hydrate()
    {
        $this->resetErrorBag();
        $this->resetValidation();
    }
}
