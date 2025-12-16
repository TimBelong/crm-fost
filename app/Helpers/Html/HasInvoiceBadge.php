<?php

namespace App\Helpers\Html;

class HasInvoiceBadge
{
    public static function render(?int $hasInvoice): string
    {
        return $hasInvoice === 1 
            ? 'bg-light-success text-success' 
            : 'bg-light-danger text-danger';
    }
}
