<?php

namespace App\Exceptions\Services;

class WrongParamsServiceException extends ServiceException
{
    protected $message = 'Wrong params provided';
    protected $code = 10005;
}