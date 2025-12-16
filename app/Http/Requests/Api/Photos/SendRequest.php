<?php

declare(strict_types=1);

namespace App\Http\Requests\Api\Photos;

use App\Http\Requests\Api\BaseRequest;

class SendRequest extends BaseRequest
{
    public ?int $visit_id = null;
    public ?string $status = null;
    public ?int $order_id = null;
    /**
     * @var string[]|null
     */
    public ?array $photos = null;
    public ?int $date = null;
    public ?int $car_control_id = null;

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
                $serialized, SendRequest::class, 'json',
                [
                    'object_to_populate' => $this,
                ]
            );
        }
    }

    public function rules(): array
    {
        return [
            'order_id' => 'integer|required_without_all:visit_id,car_control_id|nullable',
            'visit_id' => 'integer|required_without_all:order_id,car_control_id|nullable',
            'car_control_id' => 'integer|required_without_all:order_id,visit_id|nullable',
            'status' => 'string|nullable',
            'photos' => 'array|nullable',
            'date' => 'integer|nullable',
        ];
    }

    public function getDate(): ?int
    {
        return $this->date;
    }

    public function getOrderId(): ?int
    {
        return $this->order_id;
    }

    public function getStatus(): ?string
    {
        return $this->status;
    }

    public function getVisitId(): ?int
    {
        return $this->visit_id;
    }

    public function getPhotos(): ?array
    {
        return $this->photos;
    }

    public function getCarControlId(): ?int
    {
        return $this->car_control_id;
    }
}