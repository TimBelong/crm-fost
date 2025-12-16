<?php

declare(strict_types=1);

namespace App\Http\Requests\Api;

use Symfony\Component\Serializer\Annotation\SerializedName;
use Symfony\Component\Serializer\Annotation\SerializedPath;

class NotifyRequest extends BaseRequest
{
    public string $type;
    public string $contact_type;
    public string $status;
    public string $contact;
    #[SerializedName('content')]
    #[SerializedPath('[content]')]
    public ?string $notification_content = null;
    public ?string $user = null;

    public function initialize(
        array $query = [],
        array $request = [],
        array $attributes = [],
        array $cookies = [],
        array $files = [],
        array $server = [],
        $content = null
    ): void {
        parent::initialize(
            $query,
            $request,
            $attributes,
            $cookies,
            $files,
            $server,
            $content
        );

        if (!empty($request)) {
            $serialized = $this->serializer->serialize($request, 'json');
            $this->serializer->deserialize(
                $serialized, NotifyRequest::class, 'json',
                [
                    'object_to_populate' => $this,
                ]
            );
        }
    }

    public function rules(): array
    {
        return [
            'type' => 'required|string',
            'contact_type' => 'required|string',
            'status' => 'required|string',
            'contact' => 'required|string',
            'notification_content' => 'nullable|string',
            'user' => 'nullable|string',
        ];
    }
}