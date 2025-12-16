<?php

declare(strict_types=1);

namespace App\DataObjects;

use App\Models\ClientBranches;
use App\Models\Clients;
use App\Models\VisitsSchedule;

class OrderScanResult
{
    public function __construct(
        public ?string $orderNumber = null,
        public ?ClientBranches $branch = null,
        public ?Clients $client = null,
        public ?string $type = null,
        public ?string $visitDate = null,
        public ?VisitsSchedule $visit = null,
        public ?string $note = null,
        public ?string $clientNotificationMail = null,
        public ?bool $error = false,
        public ?string $errorMessage = null,
    ) {
    }

    /**
     * @return string|null
     */
    public function getOrderNumber(): ?string
    {
        return $this->orderNumber;
    }

    /**
     * @return \App\Models\ClientBranches|null
     */
    public function getBranch(): ?ClientBranches
    {
        return $this->branch;
    }

    /**
     * @return \App\Models\Clients|null
     */
    public function getClient(): ?Clients
    {
        return $this->client;
    }

    /**
     * @return \App\Models\VisitsSchedule|null
     */
    public function getVisit(): ?VisitsSchedule
    {
        return $this->visit;
    }

    /**
     * @return string|null
     */
    public function getType(): ?string
    {
        return $this->type;
    }

    /**
     * @return string|null
     */
    public function getVisitDate(): ?string
    {
        return $this->visitDate;
    }

    public function isOk(): bool
    {
        return $this->error === false;
    }

    public function getErrorMessage(): ?string
    {
        return $this->errorMessage;
    }

    public function getNote(): ?string
    {
        return $this->note;
    }

    /**
     * @return string|null
     */
    public function getClientNotificationMail(): ?string
    {
        return $this->clientNotificationMail;
    }

    /**
     * @param string|null $clientNotificationMail
     *
     * @return OrderScanResult
     */
    public function setClientNotificationMail(?string $clientNotificationMail): OrderScanResult
    {
        $this->clientNotificationMail = $clientNotificationMail;

        return $this;
    }

    public function setOrderNumber(?string $orderNumber): OrderScanResult
    {
        $this->orderNumber = $orderNumber;

        return $this;
    }

    public function setBranch(?ClientBranches $branch): OrderScanResult
    {
        $this->branch = $branch;

        return $this;
    }

    public function setClient(?Clients $client): OrderScanResult
    {
        $this->client = $client;

        return $this;
    }

    public function setType(?string $type): OrderScanResult
    {
        $this->type = $type;

        return $this;
    }

    public function setVisitDate(?string $visitDate): OrderScanResult
    {
        $this->visitDate = $visitDate;

        return $this;
    }

    public function setVisit(?VisitsSchedule $visit): OrderScanResult
    {
        $this->visit = $visit;

        return $this;
    }

    public function setNote(?string $note): OrderScanResult
    {
        $this->note = $note;

        return $this;
    }

    public function setError(?bool $error): OrderScanResult
    {
        $this->error = $error;

        return $this;
    }

    public function setErrorMessage(?string $errorMessage): OrderScanResult
    {
        $this->errorMessage = $errorMessage;

        return $this;
    }

    public function toJson(): string|false
    {
        return json_encode($this->toArray());
    }

    public function toArray(): array
    {
        return (array) $this;
    }
}