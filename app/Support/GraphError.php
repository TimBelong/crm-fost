<?php
namespace App\Support;

use Microsoft\Kiota\Abstractions\ApiException;
use Microsoft\Graph\Generated\Models\ODataErrors\ODataError;

class GraphError
{
    public static function describe(\Throwable $e): string
    {
        // Базовое сообщение
        $msg = get_class($e) . ': ' . $e->getMessage();

        // Если это исключение от Kiota
        if ($e instanceof ApiException) {
            $status = $e->getResponseStatusCode();
            $headers = $e->getResponseHeaders() ?? [];

            $reqId = $headers['request-id'][0] ?? $headers['client-request-id'][0] ?? null;
            $date  = $headers['Date'][0] ?? null;

            $msg .= "\nHTTP status: " . ($status ?? 'n/a');

            if ($reqId) $msg .= "\nrequest-id: " . $reqId;
            if ($date)  $msg .= "\nDate: " . $date;

            // Тело ответа может быть смоделировано как ODataError
            $body = $e->getResponseBody();

            if ($body instanceof ODataError) {
                $code = $body->getError()?->getCode();
                $text = $body->getError()?->getMessage();
                $inner = $body->getError()?->getInnerError();
                $msg .= "\nODataError.code: " . ($code ?? 'n/a');
                $msg .= "\nODataError.message: " . ($text ?? 'n/a');

                if ($inner) {
                    $msg .= "\nInner error:";
                    $msg .= "\n  date: " . ($inner->getDate() ?? 'n/a');
                    $msg .= "\n  request-id: " . ($inner->getRequestId() ?? 'n/a');
                    $msg .= "\n  client-request-id: " . ($inner->getClientRequestId() ?? 'n/a');
                }
            } elseif (is_string($body) && $body !== '') {
                // Иногда приходит строка/JSON — выведем как есть (коротко)
                $msg .= "\nBody: " . mb_strimwidth($body, 0, 2000, '…');
            }
        }

        return $msg;
    }
}