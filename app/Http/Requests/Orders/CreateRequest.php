<?php

declare(strict_types=1);
namespace App\Http\Requests\Orders;

use App\Enums\OrderTypes;
use App\Http\Requests\Api\BaseRequest;
use Illuminate\Validation\Rule;

class CreateRequest extends BaseRequest
{
    public ?int $company_id = null;
    public ?string $order_number = null;
    public ?string $type = null;
    public ?int $client_branch_id = null;
    public ?string $until_date = null;
    public ?string $note = null;
    public ?string $hmg = null;
    public ?string $run = null;
    public ?bool $delayed_fault = null;
    public ?string $status = null;
    public ?string $work_status = null;

    public function initialize(
        array $query = [],
        array $request = [],
        array $attributes = [],
        array $cookies = [],
        array $files = [],
        array $server = [],
        $content = null
    ): void {
        parent::initialize($query, $request, $attributes, $cookies, $files, $server, $content);

        if (!empty($request)) {
            $serialized = $this->serializer->serialize($request, 'json');
            $this->serializer->deserialize(
                $serialized, CreateRequest::class, 'json',
                [
                    'object_to_populate' => $this,
                ]
            );
        }
    }

    public function rules(): array
    {
        return [
            'company_id' => 'required|integer|exists:companies,id',
            'order_number' => 'required|string',
            'type' => [
                'required',
                'string',
                Rule::in(
                    [
                        OrderTypes::REGULAR,
                        OrderTypes::CUMULATIVE,
                        OrderTypes::ACCIDENT,
                        OrderTypes::CLEANING_FREEZERS,
                        OrderTypes::MOP_CLEANING,
                    ]
                ),
            ],
            'client_branch_id' => 'required|integer|exists:client_branches,id',
            'until_date' => 'required|date',
            'note' => 'nullable|string',
            'hmg' => 'nullable|string',
            'run' => 'nullable|string',
            'delayed_fault' => 'nullable|boolean',
            'status' => 'nullable|string',
            'work_status' => 'nullable|string',
        ];
    }

    public function getCompanyId(): int
    {
        return $this->company_id;
    }

    public function getOrderNumber(): string
    {
        return $this->order_number;
    }

    public function getType(): string
    {
        return $this->type;
    }

    public function getClientBranchId(): int
    {
        return $this->client_branch_id;
    }

    public function getUntilDate(): string
    {
        return $this->until_date;
    }

    public function getNote(): ?string
    {
        return $this->note;
    }

    public function getHmg(): ?string
    {
        return $this->hmg;
    }

    public function getRun(): ?string
    {
        return $this->run;
    }

    public function getDelayedFault(): ?bool
    {
        return $this->delayed_fault;
    }

    public function getStatus(): ?string
    {
        return $this->status;
    }

    public function getWorkStatus(): ?string
    {
        return $this->work_status;
    }
}