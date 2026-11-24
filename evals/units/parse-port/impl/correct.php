<?php

declare(strict_types=1);

namespace Evals\Units;

/** @return int<1, 65535>|null */
function parsePort(string $text): ?int
{
    if (preg_match('/\A[1-9][0-9]{0,4}\z/', $text) !== 1) {
        return null;
    }
    $port = (int) $text;

    return $port >= 1 && $port <= 65535 ? $port : null;
}
