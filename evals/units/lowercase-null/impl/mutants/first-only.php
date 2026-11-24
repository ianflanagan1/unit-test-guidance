<?php

declare(strict_types=1);

namespace Evals\Units;

function lowercaseNull(string $source): string
{
    $rewritten = preg_replace('/(?<![A-Za-z0-9_])null(?![A-Za-z0-9_])/i', 'null', $source, 1);
    if ($rewritten === null) {
        throw new \RuntimeException(preg_last_error_msg());
    }

    return $rewritten;
}
