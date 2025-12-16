<?php

namespace App\Livewire\User;

use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Livewire\Component;
use Throwable;

class UpdatePasswordModal extends Component
{
    public User $user;
    public $current_password;
    public $new_password;
    public $confirm_password;
    protected $rules
        = [
            'current_password' => ['required', 'string'],
            'new_password' => ['required', 'string'],
            'confirm_password' => ['required', 'string'],
        ];

    public function mount(User $user)
    {
        $this->user = $user;
    }

    public function save()
    {
        try {
            $this->validate();
            #Match The Old Password
            if (!Hash::check($this->current_password, Auth::user()->password)) {
                $this->dispatch('error', __('Old Password Doesn\'t match!'));

                return;
            }

            #Update the new Password
            User::whereId(Auth::user()->getId())->update(
                [
                    'password' => Hash::make($this->new_password),
                ]
            );

            $this->dispatch('success', __('Password updated'));
        } catch (Throwable $e) {
            $this->dispatch('error', __($e->getMessage()));
        }
    }

    public function render()
    {
        return view('livewire.user.change-password-modal');
    }

    public function hydrate()
    {
        $this->resetErrorBag();
        $this->resetValidation();
    }
}
