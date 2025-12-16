<?php

namespace App\Services;

use App\Models\Clients;
use App\Repositories\ClientsSettingsRepository;

class ClientService
{
    private ClientsSettingsRepository $clientsSettingsRepository;
    public Clients $clients;

    public function __construct(ClientsSettingsRepository $clientsSettingsRepository)
    {
        $this->clientsSettingsRepository = $clientsSettingsRepository;
    }
    
}
