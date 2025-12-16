<?php

declare(strict_types=1);

namespace App\Clients\Request;

use CURLFile;

interface FileRequestInterface
{
    public function file(): ?CURLFile;
}
