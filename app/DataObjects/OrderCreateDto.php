<?php

declare(strict_types=1);

namespace App\DataObjects;

class OrderCreateDto
{
    public function __construct(
        public ?int $companyId = null,
        public ?string $orderNumber = null,
        public ?int $clientBranchId = null,
        public ?string $untilDate = null,
        public ?string $type = null,
        public ?string $note = null,
        public ?string $clientNotificationMail = null,
        public ?string $hmg = null,
        public ?string $run = null,
        public ?string $status = null,
        public ?string $internalNumber = null
    ) {
    }

    public function toArray(): array
    {
        return [
            'company_id' => $this->companyId,
            'order_number' => $this->orderNumber,
            'client_branch_id' => $this->clientBranchId,
            'until_date' => $this->untilDate,
            'type' => $this->type,
            'note' => $this->note ?? '',
            'client_notification_mail' => $this->clientNotificationMail,
            'hmg' => $this->hmg,
            'run' => $this->run,
            'status' => $this->status,
            'internal_number' => $this->internalNumber,
        ];
    }
}
