<?php

declare(strict_types=1);

namespace Evals\Units;

/** @param int<0, max>|null $limit */
function formatLimit(?int $limit): string
{
    return match (true) {
        $limit === null => 'unlimited',
        $limit === 0 => 'none',
        $limit === 1 => '1 item',
        default => number_format($limit) . ' items',
    };
}
