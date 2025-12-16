<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * @property int     $id
 * @property int     $client_id
 * @property string  $email_address
 * @property string  $phone_number
 * @property int     $sms_notifications
 * @property int     $email_notifications
 * @property int     $push_notifications
 *
 * @property Clients $client
 */
class ClientsSettings extends Model
{
    use HasFactory;

    public $timestamps = false;

    protected $table = 'clients_settings';
    protected $fillable
        = [
            'client_id',
            'email_address',
            'phone_number',
            'sms_notifications',
            'email_notifications',
            'push_notifications',
        ];

    public function client(): BelongsTo
    {
        return $this->belongsTo(Clients::class);
    }

    public function getId(): int
    {
        return $this->id;
    }

    public function setId(int $id): void
    {
        $this->id = $id;
    }

    public function getClientId(): int
    {
        return $this->client_id;
    }

    public function setClientId(int $client_id): void
    {
        $this->client_id = $client_id;
    }

    public function getEmail(): string
    {
        return $this->email_address;
    }

    public function setEmail(string $email_address): void
    {
        $this->email_address = $email_address;
    }

    public function getPhone(): string
    {
        return $this->phone_number;
    }

    public function setPhone(string $phone_number): void
    {
        $this->phone_number = $phone_number;
    }

    public function getSmsNotifications(): int
    {
        return $this->sms_notifications;
    }

    public function setSmsNotifications(int $sms_notifications): void
    {
        $this->sms_notifications = $sms_notifications;
    }

    public function getEmailNotifications(): int
    {
        return $this->email_notifications;
    }

    public function setEmailNotifications(int $email_notifications): void
    {
        $this->email_notifications = $email_notifications;
    }

    public function isNotifiable(): bool
    {
        return $this->smsEnabled() || $this->emailEnabled() || $this->pushEnabled();
    }

    /**
     * @return string
     */
    public function getEmailAddress(): string
    {
        return $this->email_address;
    }

    /**
     * @param string $email_address
     *
     * @return ClientsSettings
     */
    public function setEmailAddress(string $email_address): ClientsSettings
    {
        $this->email_address = $email_address;

        return $this;
    }

    /**
     * @return string
     */
    public function getPhoneNumber(): string
    {
        return $this->phone_number;
    }

    /**
     * @param string $phone_number
     *
     * @return ClientsSettings
     */
    public function setPhoneNumber(string $phone_number): ClientsSettings
    {
        $this->phone_number = $phone_number;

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
     * @return ClientsSettings
     */
    public function setPushNotifications(?int $push_notifications): ClientsSettings
    {
        $this->push_notifications = $push_notifications;

        return $this;
    }

    public function pushEnabled(): bool
    {
        return $this->getPushNotifications() === 1;
    }

    public function emailEnabled(): bool
    {
        return $this->getEmailNotifications() === 1;
    }

    public function smsEnabled(): bool
    {
        return $this->getSmsNotifications() === 1;
    }
}
