<?php

namespace App\Livewire\Forms;

use App\Models\Clients;
use App\Models\Services;
use Illuminate\Validation\ValidationException;
use Livewire\Attributes\Validate;
use Livewire\Form;
use Throwable;

class ClientServiceForm extends Form
{
    public ?Clients $clients = null;
    public ?Services $service = null;
    public ?string $service_name = null;
    #[Validate('required|integer|unique:client_service,client_id,service_id')]
    public ?int $client_id = null;
    #[Validate('required|integer|unique:client_service,client_id,service_id')]
    public ?int $service_id = null;

    public function setClient(Clients $clients)
    {
        $this->clients = $clients;
    }

    public function setService(Services $service)
    {
        $this->service = $service;
    }

    public function getServiceName(): ?string
    {
        return $this->service_name;
    }

    public function setServiceName(?string $service_name): void
    {
        $this->service_name = $service_name;
    }

    public function getService(): ?Services
    {
        return $this->service;
    }

    public function getClientId(): ?int
    {
        return $this->client_id;
    }

    public function setClientId(?int $client_id): void
    {
        $this->client_id = $client_id;
    }

    public function getServiceId(): ?int
    {
        return $this->service_id;
    }

    public function setServiceId(?int $service_id): void
    {
        $this->service_id = $service_id;
    }

    /**
     * @return true
     * @throws ValidationException|Throwable
     */
    public function store(): true
    {
//        $validatedData = $this->validate(
//            [
//                'serivce_id' => 'required|integer|unique:client_services,client_id,service_id',
//            ]
//        );
//
//        DB::transaction(function () {
//            ClientService::create($validatedData);
//        });

        $this->reset();

        return true;
    }

    public function update(): void
    {
        $this->validate();
        $this->clients->update($this->all());
        $this->reset();
    }
}
