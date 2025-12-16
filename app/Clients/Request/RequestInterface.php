<?php

declare(strict_types=1);
/**
 * Copyright (c) 2018-2022 Fas Finance Company s.r.o.
 * All Rights Reserved
 * Unauthorized copying of this file via any medium is strictly prohibited
 * Proprietary and confidential
 */

namespace App\Clients\Request;

use JetBrains\PhpStorm\Pure;

/**
 * Interface RequestInterface
 */
interface RequestInterface
{
    /**
     * Request's endpoint. Must be provided as relative to base URL w/o leading slash
     * @return string
     */
    #[Pure]
    public function endpoint(): string;

    public function queryString(): string;

    public function headers(): array;
}
