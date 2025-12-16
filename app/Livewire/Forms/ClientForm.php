<?php

namespace App\Livewire\Forms;

use App\Models\Clients;
use App\Models\ClientsSettings;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Livewire\Attributes\Validate;
use Livewire\Form;
use Throwable;

class ClientForm extends Form
{
    public ?int $company_id = null;
    public ?Clients $client = null;
    public ?ClientsSettings $clientSettings = null;
    #[Validate('required|string')]
    public ?string $name = null;
    #[Validate('required_if:email_notifications,1|string|nullable')]
    public ?string $email = null;
    #[Validate('string|nullable')]
    public ?string $ico = null;
    #[Validate('string|nullable')]
    public ?string $dic = null;
    #[Validate('nullable|int')]
    public ?int $settings_id = null;
    public ?int $email_notifications = null;
    public ?int $sms_notifications = null;
    public ?int $push_notifications = null;
    public ?int $client_id = null;

    public function setClient(Clients $client)
    {
        $this->client = $client;
        $this->name = $client->name;
        $this->ico = $client->ico;
        $this->dic = $client->dic;
        $this->company_id = $client->company_id;

        $settings = $client->settings ?? new ClientsSettings();
        $this->setSettingsId($settings->id);
        $this->setSettings($settings);
        $this->setEmail($settings->email_address);
        $this->setEmailNotifications($settings->email_notifications);
        $this->setSmsNotifications($settings->sms_notifications);
        $this->setPushNotifications($settings->push_notifications);
    }

    /**
     * @return string|null
     */
    public function getEmail(): ?string
    {
        return $this->email;
    }

    /**
     * @param string|null $email
     *
     * @return ClientForm
     */
    public function setEmail(?string $email): ClientForm
    {
        $this->email = $email;

        return $this;
    }

    /**
     * @return int|null
     */
    public function getClientId(): ?int
    {
        return $this->client_id;
    }

    /**
     * @param int|null $client_id
     *
     * @return ClientForm
     */
    public function setClientId(?int $client_id): ClientForm
    {
        $this->client_id = $client_id;

        return $this;
    }

    public function getName(): string
    {
        return $this->name;
    }

    public function setName(string $name): void
    {
        $this->name = $name;
    }

    public function getSettingsId(): ?int
    {
        return $this->settings_id;
    }

    public function setSettingsId(?int $settings_id): ClientForm
    {
        $this->settings_id = $settings_id;

        return $this;
    }

    public function getSettings(): ?ClientsSettings
    {
        return $this->clientSettings;
    }

    function setSettings(?ClientsSettings $clientSettings): ClientForm
    {
        $this->clientSettings = $clientSettings;

        return $this;
    }

    public function getCompanyId(): ?int
    {
        return $this->company_id;
    }

    public function setCompanyId(?int $company_id): void
    {
        $this->company_id = $company_id;
    }

    /**
     * @return string|null
     */
    public function getIco(): ?string
    {
        return $this->ico;
    }

    /**
     * @param string|null $ico
     *
     * @return ClientForm
     */
    public function setIco(?string $ico): ClientForm
    {
        $this->ico = $ico;

        return $this;
    }

    /**
     * @return string|null
     */
    public function getDic(): ?string
    {
        return $this->dic;
    }

    /**
     * @param string|null $dic
     *
     * @return ClientForm
     */
    public function setDic(?string $dic): ClientForm
    {
        $this->dic = $dic;

        return $this;
    }

    /**
     * @return int|null
     */
    public function getEmailNotifications(): ?int
    {
        return $this->email_notifications;
    }

    /**
     * @param int|null $email_notifications
     *
     * @return ClientForm
     */
    public function setEmailNotifications(?int $email_notifications): ClientForm
    {
        $this->email_notifications = $email_notifications;

        return $this;
    }

    /**
     * @return int|null
     */
    public function getSmsNotifications(): ?int
    {
        return $this->sms_notifications;
    }

    /**
     * @param int|null $sms_notifications
     *
     * @return ClientForm
     */
    public function setSmsNotifications(?int $sms_notifications): ClientForm
    {
        $this->sms_notifications = $sms_notifications;

        return $this;
    }

    /**
     * @return int|null
     */
    public function getPushNotifications(): ?int
    {
        return $this->push_notifications;
    }

    /**
     * @param int|null $push_notifications
     *
     * @return ClientForm
     */
    public function setPushNotifications(?int $push_notifications): ClientForm
    {
        $this->push_notifications = $push_notifications;

        return $this;
    }

    /**
     * @return true
     * @throws ValidationException|Throwable
     */
    public function store(): true
    {
        $this->validate();

        DB::transaction(function () {
            Clients::create($this->all());
        });

        $this->reset();

        return true;
    }

    public function update(): void
    {
        $this->validate();
        $this->client->update($this->all());

        $params = [
            'email_address' => $this->getEmail() ?? '',
            'email_notifications' => $this->getEmailNotifications() ?? 0,
            'sms_notifications' => $this->getSmsNotifications() ?? 0,
            'push_notifications' => $this->getPushNotifications() ?? 0,
        ];

        if ($this->client->settings === null) {
            $this->client->settings()->create($params);
        } else {
            $this->client->settings()->update($params);
        }
    }
}
