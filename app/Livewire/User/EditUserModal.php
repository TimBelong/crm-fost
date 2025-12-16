<?php

namespace App\Livewire\User;

use App\Models\User;
use Livewire\Component;
use Throwable;

class EditUserModal extends Component
{
    public User $user;
    public $name;
    protected $rules
        = [
            'name' => 'required|string',
        ];

    public function mount(User $user)
    {
        $this->user = $user;
        $this->name = $user->name;
    }

    public function update()
    {
        try {
            $this->validate();
            $this->user->update($this->all());
            $this->dispatch('success', __('User updated'));
        } catch (Throwable $e) {
            $this->dispatch('error', __($e->getMessage()));
        }
    }

    public function render()
    {
        return view('livewire.user.edit-user-modal');
    }

    public function hydrate()
    {
        $this->resetErrorBag();
        $this->resetValidation();
    }
}
