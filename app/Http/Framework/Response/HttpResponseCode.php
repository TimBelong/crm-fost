<?php
declare(strict_types=1);

namespace App\Http\Framework\Response;

class HttpResponseCode
{

    const S200_OK = 200;
    const S500_INTERNAL_SERVER_ERROR = 500;
    const S400_BAD_REQUEST = 400;
    const S401_UNAUTHORIZED = 401;
    const S403_FORBIDDEN = 403;
    const S404_NOT_FOUND = 404;
    const S405_METHOD_NOT_ALLOWED = 405;
    const S409_CONFLICT = 409;
    const S413_REQUEST_ENTITY_TOO_LARGE = 413;
    const S422_UNPROCESSABLE_ENTITY = 422;
    const S503_SERVICE_UNAVAILABLE = 503;

}
