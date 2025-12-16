<?php

declare(strict_types=1);

namespace App\Clients\Fractal;

use App\Clients\Exceptions\ApiException;
use App\Clients\Fractal\Requests\ExtractOrderRequest;
use App\Clients\Fractal\Response\ErrorResponse;
use App\Clients\Fractal\Response\ExtractOrderResponse;
use App\Clients\Request\FileRequestInterface;
use App\Clients\Request\GetRequestInterface;
use App\Clients\Request\PostRequestInterface;
use App\Clients\Request\PutRequestInterface;
use App\Clients\Request\RequestInterface;
use App\Clients\Response\ResponseInterface;
use Symfony\Component\Serializer\Encoder\JsonEncoder;
use Symfony\Component\Serializer\Normalizer\AbstractObjectNormalizer;
use Symfony\Component\Serializer\Serializer;
use Throwable;

class Client
{
    public const HTTP_GET_METHOD = 'GET';
    public const HTTP_PUT_METHOD = 'PUT';
    public const HTTP_POST_METHOD = 'POST';

    public function __construct(
        public Serializer $serializer,
        public ?string $baseUrl = 'https://fractal-pdf.bccp.online'
    ) {
    }

    private function httpMethod(RequestInterface $request): string
    {
        if ($request instanceof GetRequestInterface) {
            return self::HTTP_GET_METHOD;
        }

        if ($request instanceof PostRequestInterface) {
            return self::HTTP_POST_METHOD;
        }

        if ($request instanceof PutRequestInterface) {
            return self::HTTP_PUT_METHOD;
        }

        return self::HTTP_GET_METHOD;
    }

    public function extractOrder(string $path, string $filename): ResponseInterface|ExtractOrderResponse
    {
        $request = new ExtractOrderRequest(
            fields: [
                        'pdf_file_name',
                        'Objednavka%20cislo',
                        'Prodejna',
                        'Nakladove%20stredisko',
                        'Dodaci%20adresa',
                        'Misto%20vykonu%20Pobocka%20Lidlu',
                        'Kumulativni%20objednavka',
                        'Termin%20vyjezdu%20do',
                        'Provest%20do',
                        'Inv%20predmet',
                        'Typ%20problemu',
                        'Emailova%20adresa'
                    ],
            filePath: $path,
            filename: $filename
        );

        return $this->makeQuery($request, ExtractOrderResponse::class);
    }

    /**
     * @param RequestInterface $request
     * @param string           $responseInterface
     *
     * @return ResponseInterface
     * @throws ApiException
     */
    private function makeQuery(
        RequestInterface $request,
        string $responseInterface
    ): ResponseInterface {
        try {
            $payload = $this->serializer->serialize(
                $request,
                JsonEncoder::FORMAT,
                [AbstractObjectNormalizer::SKIP_NULL_VALUES => true]
            );

            $url = $this->baseUrl . $request->endpoint() . $request->queryString();

            $options = [
                CURLOPT_URL => $url,
                CURLOPT_HTTPHEADER => $request->headers(),
                CURLOPT_USERAGENT => 'Mozilla/5.0 (compatible; Client;)',
                CURLOPT_CUSTOMREQUEST => $this->httpMethod($request),
                CURLOPT_RETURNTRANSFER => true,
                CURLOPT_TIMEOUT => 30,
                CURLOPT_CONNECTTIMEOUT => 30,
                CURLOPT_VERBOSE => true,
                CURLINFO_HEADER_OUT => true,
            ];

            if ($request instanceof PostRequestInterface || $request instanceof PutRequestInterface) {
                if ($request instanceof FileRequestInterface) {
                    $payloadArray = json_decode($payload, true);
                    $payloadArray['file'] = $request->file();
                    $payload = json_encode($payloadArray);
                }

                $options[CURLOPT_POSTFIELDS] = $payloadArray;
            }

            // Send cURL request and extract raw response for further processing
            $curl = curl_init();
            curl_setopt_array($curl, $options);
            $rawResponse = curl_exec($curl);
//            https://fractal-pdf.bccp.online/api/pdf/extract-order?fields=Objednavka&fields=Prodejna&fields=Dodaci_adresa
//            https://fractal-pdf.bccp.online/api/pdf/extract-order?fields=Objednavka&fields=Prodejna&fields=Dodaci_adresa

            // Extract info about executed request from cURL handler
            $status = curl_getinfo($curl, CURLINFO_HTTP_CODE);
            $error = ['text' => curl_error($curl), 'code' => curl_errno($curl)];

            // Close cURL handler
            curl_close($curl);

            // Basic error handling of executed request
            if ($rawResponse === false) {
                throw new ApiException(
                    sprintf('API error. Status: %s, Error: %s | %s', $status, $error['code'], $error['text'])
                );
            }

            $response = match ($status) {
                /** @var ResponseInterface $response */
                200, 201, 202 => $this->serializer->deserialize($rawResponse, $responseInterface, JsonEncoder::FORMAT),
                404 => $this->serializer->deserialize($rawResponse, ErrorResponse::class, JsonEncoder::FORMAT),
//            400, 500 => $this->serializer->deserialize($rawResponse, ErrorResponse::class, JsonEncoder::FORMAT),
                default => throw new ApiException('Unexpected response status')
            };

            if ($response === null) {
                throw new ApiException('Empty response');
            }

            return $response;
        } catch (Throwable $e) {
            throw new ApiException($e->getMessage());
        }
    }
}
