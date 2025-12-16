<?php

namespace App\Clients\Request;

use JetBrains\PhpStorm\Pure;

abstract class AbstractRequest implements RequestInterface
{
    protected string $endpoint = '/';

    /**
     * Make the place-holder replacements on a line.
     *
     * @param string $line
     * @param array  $replace
     *
     * @return string
     */
    public function makeReplacements(string $line, array $replace): string
    {
        if (empty($replace)) {
            return $line;
        }

        $shouldReplace = [];

        foreach ($replace as $key => $value) {
            $shouldReplace[':' . ucfirst($key ?? '')] = ucfirst($value ?? '');
            $shouldReplace[':' . strtoupper($key ?? '')] = strtoupper($value ?? '');
            $shouldReplace[':' . $key] = $value;
        }

        return strtr($line, $shouldReplace);
    }

    #[Pure]
    public function endpoint(): string
    {
        return $this->endpoint;
    }

    public function queryString(): string
    {
        return '';
    }

    public function headers(): array
    {
        return [
            'Content-Type: application/json',
            'Accept: */*',
        ];
    }
}
