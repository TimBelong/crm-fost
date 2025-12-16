<?php

namespace App\Livewire\Clients;

use App\Livewire\Forms\ClientForm;
use App\Models\Clients;
use App\Models\ClientsSettings;
use Illuminate\Validation\ValidationException;
use Livewire\Attributes\On;
use Livewire\Component;
use Throwable;

class ClientSettings extends Component
{
    public ClientForm $form;

    public function mount(Clients $client)
    {
        $this->form->setClient($client);

    }

    public function render()
    {
        return view('pages/clients.livewire.form', [
            'action' => 'update',

        ]);
    }

    public function save()
    {
        try {
            $this->form->update();
            $this->dispatch('success', __('Client updated'));
        } catch (ValidationException $e) {
            throw $e;
        } catch (Throwable $e) {
            $this->dispatch('error', __($e->getMessage()));
        }
    }

    public function hydrate(): void
    {
        $this->resetErrorBag();
        $this->resetValidation();
    }
}
