<?php

declare(strict_types=1);

namespace App\Livewire\Clients;

use App\Livewire\Forms\ClientServiceForm;
use App\Models\Clients;
use Illuminate\Validation\ValidationException;
use Livewire\Attributes\On;
use Livewire\Component;
use Throwable;

class AddServiceModal extends Component
{
    public ClientServiceForm $form;

    public function mount(Clients $client)
    {
        $this->form->setClient($client);
        $this->form->setClientId($client->getId());
    }

    public function render()
    {
        $action = 'add';
        return view('livewire.client.add-service-form', [
            'action' => $action,
        ]);
    }

    #[On('modal.change.service')]
    public function changeService(int $serviceId, ?string $serviceName = null)
    {
        $this->form->setServiceId($serviceId);
        $this->form->setServiceName($serviceName);
    }

    /**
     * @throws ValidationException
     */
    public function save(): void
    {
        try {
            $this->form->store();
            $this->dispatch('success', __('Service added'));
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
