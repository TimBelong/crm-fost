<?php

namespace App\Http\Requests\Api\Orders;

use App\Http\Requests\Api\BaseRequest;
use Illuminate\Support\Arr;

class ListRequest extends BaseRequest
{
    public ?int $visit_id = null;
    public ?int $date = null;
    public ?int $page = 1;
    public ?int $per_page = 20;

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

        $this->setPage(Arr::get($query,'page', 1));
        $this->setPerPage(Arr::get($query,'per_page', 20));

        if (!empty($request)) {
            $serialized = $this->serializer->serialize($request, 'json');
            $this->serializer->deserialize(
                $serialized, ListRequest::class, 'json',
                [
                    'object_to_populate' => $this,
                ]
            );
        }
    }

    public function rules(): array
    {
        return [
            'visit_id' => 'nullable|integer',
            'date' => 'nullable|integer',
        ];
    }

    /**
     * @return int|null
     */
    public function getVisitId(): ?int
    {
        return $this->visit_id;
    }

    /**
     * @return int|null
     */
    public function getDate(): ?int
    {
        return $this->date;
    }

    /**
     * @return int|null
     */
    public function getPage(): ?int
    {
        return $this->page;
    }

    /**
     * @return int|null
     */
    public function getPerPage(): ?int
    {
        return $this->per_page;
    }

    public function setPage(int $page): void
    {
        $this->page = $page;
    }

    public function setPerPage(int $perPage): void
    {
        $this->per_page = $perPage;
    }
}