<?php

namespace App\Exceptions\Services;

class NotExistsServiceException extends ServiceException
{
    protected $message = 'The requested resource does not exist';
    protected $code = 10004;
}