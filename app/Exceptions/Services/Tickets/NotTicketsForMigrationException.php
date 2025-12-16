<?php

namespace App\Exceptions\Services\Tickets;

use App\Exceptions\Services\ServiceException;

class NotTicketsForMigrationException extends ServiceException
{
    protected $code = 100404;
    protected $message = 'There are no tickets for migration';
}