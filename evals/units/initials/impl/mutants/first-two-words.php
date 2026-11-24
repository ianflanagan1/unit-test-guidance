<?php

declare(strict_types=1);

namespace Evals\Units;

/** @param non-empty-string $name */
function initials(string $name): string
{
    $initials = '';
    foreach (array_slice(words($name), 0, 2) as $word) {
        $initials .= mb_strtoupper(mb_substr($word, 0, 1));
    }

    return $initials;
}

/** @return list<non-empty-string> */
function words(string $name): array
{
    $words = preg_split('/ +/', $name, -1, PREG_SPLIT_NO_EMPTY);
    if ($words === false) {
        throw new \RuntimeException(preg_last_error_msg());
    }

    return $words;
}
