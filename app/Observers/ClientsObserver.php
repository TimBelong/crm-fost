<?php

namespace App\Observers;

use App\Models\Clients;
use App\Models\ClientsSettings;
use App\Repositories\ClientsSettingsRepository;

class ClientsObserver
{
    public function __construct(protected ClientsSettingsRepository $settingsRepository)
    {
    }

    /**
     * Handle the Clients "created" event.
     */
    public function created(Clients $client): void
    {
        $settings = $this->settingsRepository->findByClientId($client->getId());

        if ($settings instanceof ClientsSettings === false) {
            $this->settingsRepository->add($client->getId());
        }
    }
}
