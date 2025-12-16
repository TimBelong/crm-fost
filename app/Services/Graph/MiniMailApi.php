<?php

namespace App\Services\Graph;

use Http\Promise\Promise as HttpPromise;
use Microsoft\Graph\Generated\Models\FileAttachment;
use Microsoft\Graph\Generated\Users\Item\Messages\MessagesRequestBuilderGetQueryParameters;
use Microsoft\Graph\Generated\Users\Item\Messages\MessagesRequestBuilderGetRequestConfiguration;
use Microsoft\Graph\GraphServiceClient;

class MiniMailApi
{
    public function __construct(private readonly GraphServiceClient $client)
    {
    }

    /**
     * Delta sync for new/changed order messages from the inbox.
     *
     * @return array{messages: array<int, array<string,mixed>>, cursor: ?string}
     */
    public function syncNewOrderMessages(string $upn, ?string $cursor = null, int $pageSize = 100): array
    {
        // Build request according to whether a cursor URL is provided
        $select = ['id', 'subject', 'receivedDateTime', 'hasAttachments', 'from', 'body'];
        $preferHeaders = [
            'Prefer' => 'outlook.body-content-type="html"',
        ];

        $response = null;
        try {
            if ($cursor) {
                // Direct GET to the delta/next link using the request adapter
                $adapter = $this->client->getRequestAdapter();
                $requestInfo = new \Microsoft\Kiota\Abstractions\RequestInformation();
                $requestInfo->setUri($cursor);
                $requestInfo->httpMethod = \Microsoft\Kiota\Abstractions\HttpMethod::GET;
                foreach ($preferHeaders as $k => $v) {
                    $requestInfo->addHeaders([$k => $v]);
                }
                $response = $adapter->sendAsync($requestInfo, [\Microsoft\Graph\Generated\Users\Item\MailFolders\Item\Messages\Delta\DeltaGetResponse::class, 'createFromDiscriminatorValue'], [])->wait();
            } else {
                // Start a new delta query on inbox messages
                $builder = $this->client
                    ->users()
                    ->byUserId($upn)
                    ->mailFolders()
                    ->byMailFolderId('inbox')
                    ->messages()
                    ->delta();

                // Configure request using generated DeltaRequestBuilderGetRequestConfiguration
                $cfg = new \Microsoft\Graph\Generated\Users\Item\MailFolders\Item\Messages\Delta\DeltaRequestBuilderGetRequestConfiguration(
                    headers: $preferHeaders,
                    options: null,
                    queryParameters: \Microsoft\Graph\Generated\Users\Item\MailFolders\Item\Messages\Delta\DeltaRequestBuilderGetRequestConfiguration::createQueryParameters(
                        select: $select,
                        top: $pageSize,
                    ),
                );
                $response = $builder->get($cfg)->wait();
            }
        } catch (\Throwable $e) {
            throw $e; // let caller decide retry strategy
        }

        if (!\is_object($response)) {
            throw new \RuntimeException('Unexpected response from Graph delta');
        }

        $items = method_exists($response, 'getValue') ? ($response->getValue() ?? []) : [];

        $re = '~^(Kumulativní objednávka|Objednávka)\s*-\sProdejna:\s(CZ\d{4})\s*-\sObjednávka č.\s-\s*(\d+)~u';

        $mapped = array_values(array_filter(array_map(function ($m) use ($re) {
            $subject = (string) (method_exists($m, 'getSubject') ? $m->getSubject() : '');
            if ($subject === '' || !preg_match($re, $subject, $mm)) {
                return null;
            }
            $type = mb_strtolower($mm[1], 'UTF-8') === 'kumulativní objednávka' ? 'kumulativni' : 'objednavka';
            $storeCode = $mm[2];
            $orderNumber = $mm[3];
            $received = method_exists($m, 'getReceivedDateTime') ? $m->getReceivedDateTime() : null;
            return [
                'id' => method_exists($m, 'getId') ? $m->getId() : null,
                'type' => $type,
                'storeCode' => $storeCode,
                'orderNumber' => $orderNumber,
                'subject' => $subject,
                'receivedDateTime' => $received instanceof \DateTimeInterface ? $received->format(\DateTimeInterface::ATOM) : null,
                'hasAttachments' => (bool)(method_exists($m, 'getHasAttachments') ? $m->getHasAttachments() : false),
                'from' => method_exists($m, 'getFrom') ? ($m->getFrom()?->getEmailAddress()?->getAddress()) : null,
                'bodyHtml' => method_exists($m, 'getBody') ? ($m->getBody()?->getContent() ?? '') : '',
            ];
        }, $items)));

        // Sort DESC by receivedDateTime
        usort($mapped, function ($a, $b) {
            return strcmp((string)($b['receivedDateTime'] ?? ''), (string)($a['receivedDateTime'] ?? ''));
        });

        // Determine next cursor (nextLink or deltaLink)
        $nextCursor = null;
        if (method_exists($response, 'getOdataNextLink') && $response->getOdataNextLink()) {
            $nextCursor = (string)$response->getOdataNextLink();
        } elseif (method_exists($response, 'getOdataDeltaLink') && $response->getOdataDeltaLink()) {
            $nextCursor = (string)$response->getOdataDeltaLink();
        }

        return ['messages' => $mapped, 'cursor' => $nextCursor];
    }

    /**
     * Fetch only PDF attachments and return decoded bytes with safe names.
     * @return array<int, array{name: string, size: int, bytes: string}>
     */
    public function getPdfAttachments(string $upn, string $messageId): array
    {
        // First list attachments with select to avoid fetching large payloads
        $list = $this->client
            ->users()
            ->byUserId($upn)
            ->messages()
            ->byMessageId($messageId)
            ->attachments()
            ->get((function () {
                $cfg = new \Microsoft\Graph\Generated\Users\Item\Messages\Item\Attachments\AttachmentsRequestBuilderGetRequestConfiguration();
                $cfg->queryParameters = new \Microsoft\Graph\Generated\Users\Item\Messages\Item\Attachments\AttachmentsRequestBuilderGetQueryParameters(
                    select: ['id', 'name', 'contentType', 'size', 'isInline']
                );
                return $cfg;
            })());

        if ($list instanceof HttpPromise) {
            $list = $list->wait();
        }
        if (!\is_object($list) || !method_exists($list, 'getValue')) {
            return [];
        }

        $pdfs = [];
        foreach ($list->getValue() ?? [] as $att) {
            // Using generic properties via methods; some may not be FileAttachment in the listing
            $name = method_exists($att, 'getName') ? (string)$att->getName() : '';
            $ctype = strtolower((string)(method_exists($att, 'getContentType') ? $att->getContentType() : ''));
            $id = method_exists($att, 'getId') ? (string)$att->getId() : '';
            $size = (int)(method_exists($att, 'getSize') ? $att->getSize() : 0);

            $isPdf = ($ctype === 'application/pdf') || ($name !== '' && str_ends_with(strtolower($name), '.pdf'));
            if (!$isPdf || $id === '') {
                continue;
            }

            // Fetch the full attachment entity by id
            $full = $this->client
                ->users()
                ->byUserId($upn)
                ->messages()
                ->byMessageId($messageId)
                ->attachments()
                ->byAttachmentId($id)
                ->get();
            if ($full instanceof HttpPromise) {
                $full = $full->wait();
            }
            if (!$full instanceof FileAttachment) {
                // Only file attachments are supported for contentBytes
                continue;
            }
            $contentB64 = (string)($full->getContentBytes() ?? '');
            if ($contentB64 === '') {
                continue;
            }
            $bytes = base64_decode($contentB64, true);
            if ($bytes === false) {
                continue;
            }
            $safeName = preg_replace('/[^\w\-. ]+/', '_', $name) ?: 'attachment.pdf';
            $pdfs[] = [
                'name' => $safeName,
                'size' => $size > 0 ? $size : strlen($bytes),
                'bytes' => $bytes,
            ];
        }

        return $pdfs;
    }
}
