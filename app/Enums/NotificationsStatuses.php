<?php

namespace App\Enums;

class NotificationsStatuses extends BaseEnum
{
    public const NEW = 'new';
    public const SENDING = 'sending';
    public const SENT = 'sent';
}