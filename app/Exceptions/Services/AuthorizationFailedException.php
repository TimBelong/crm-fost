<?php

namespace App\Exceptions\Services;

class AuthorizationFailedException extends ServiceException
{
    protected $message = 'Unauthorized access to the resource';
    protected $code = 10401;
}