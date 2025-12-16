<?php

namespace App\Livewire\User;

use App\Models\User;
use App\Repositories\ClientsRepository;
use Livewire\Attributes\On;
use Livewire\Component;
use Livewire\WithFileUploads;
use Illuminate\Support\Facades\DB;
use Spatie\Permission\Models\Role;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Password;

class AddUserModal extends Component
{
    use WithFileUploads;

    public $user_id;
    public $name;
    public $username;
    public $email;
    public $role;
    public $client_id;
    public $client_name;

    public $edit_mode = false;

    protected ClientsRepository $clientsRepository;

    public function __construct()
    {
        $this->clientsRepository = app(ClientsRepository::class);
    }

    protected $rules = [
        'name' => 'required|string',
        'username' => 'required|string',
        'email' => 'required|email',
        'role' => 'required|string',
        'client_id' => 'nullable|integer',
        'client_name' => 'nullable|string',
    ];

    protected $listeners = [
        'delete_user' => 'deleteUser',
        'update_user' => 'updateUser',
    ];

    #[On('user.change.client_id')]
    public function changeClient($client_id)
    {
        $this->client_id = $client_id;
        $client = $this->clientsRepository->find($client_id);
        $this->client_name = $client->name;
    }

    public function render()
    {
        $roles = Role::all();
        return view('livewire.user.add-user-modal', compact('roles'));
    }

    public function submit()
    {
        // Validate the form input data
        $this->validate();

        DB::transaction(function () {
            // Prepare the data for creating a new user
            $data = [
                'name' => $this->name,
                'username' => $this->username ?? $this->email,
                'client_id' => $this->client_id ?? null,
                'email_verified_at' => now(),
            ];

            if (!$this->edit_mode) {
                $data['password'] = Hash::make($this->email);
            }

            // Create a new user record in the database
            $user = $this->user_id ? User::find($this->user_id) : User::updateOrCreate([
                'email' => $this->email,
            ], $data);

            if ($this->edit_mode) {
                foreach ($data as $k => $v) {
                    $user->$k = $v;
                }
            }

            if ($this->edit_mode) {
                // Assign selected role for user
                $user->syncRoles($this->role);

                // Emit a success event with a message
                $this->dispatch('success', __('User updated'));
            } else {
                // Assign selected role for user
                $user->assignRole($this->role);

                // Send a password reset link to the user's email
                Password::sendResetLink($user->only('email'));

                // Emit a success event with a message
                $this->dispatch('success', __('New user created'));
            }
        });

        // Reset the form fields after successful submission
        $this->reset();
    }

    public function deleteUser($id)
    {
        // Prevent deletion of current user
        if ($id == Auth::id()) {
            $this->dispatch('error', 'User cannot be deleted');
            return;
        }

        // Delete the user record with the specified ID
        User::destroy($id);

        // Emit a success event with a message
        $this->dispatch('success', 'User successfully deleted');
    }

    public function updateUser($id)
    {
        $this->edit_mode = true;

        $user = User::find($id);

        $this->user_id = $user->id;
        $this->name = $user->name;
        $this->username = $user->username;
        $this->email = $user->email;
        $this->role = $user->roles?->first()->name ?? '';
        $this->client_id = $user->client_id;
    }

    public function hydrate()
    {
        $this->resetErrorBag();
        $this->resetValidation();
    }
}
