<?php

declare(strict_types=1);

namespace App\Repositories;

use App\Models\ClientsSettings;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;
use Throwable;

class ClientsSettingsRepository extends AbstractRepository
{
    public function add(int $clientId): ?ClientsSettings
    {
        try {
            $client = new ClientsSettings();
            $client->setClientId($clientId);
            $client->save();

            return $client;
        } catch (Throwable $e) {
            if (app()->bound('sentry')) {
                app('sentry')->captureException($e);
            }
        }

        return null;
    }

    public function findByClientId(int $clientId): ?ClientsSettings
    {
        /** @var ClientsSettings $client */
        $client = ClientsSettings::query()->where('client_id', '=', $clientId)->first();

        return $client;
    }

    public function all(): Collection|array
    {
        return ClientsSettings::all();
    }

    public function find($id): Model|Collection|ClientsSettings|array|null
    {
        return ClientsSettings::find($id);
    }

    public function update($id, array $attributes): bool|null
    {
        return ClientsSettings::find($id)->update($attributes);
    }

    public function delete($id): ?bool
    {
        return ClientsSettings::find($id)->delete();
    }

    public function create($attributes): Model
    {
        return ClientsSettings::create($attributes);
    }
}