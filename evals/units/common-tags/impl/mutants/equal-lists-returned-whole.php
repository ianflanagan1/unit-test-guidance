<?php

declare(strict_types=1);

namespace Evals\Units;

/**
 * @param list<string> $a
 * @param list<string> $b
 * @return list<string>
 */
function commonTags(array $a, array $b): array
{
    if ($a === $b) {
        return $a;
    }

    $common = [];
    foreach ($a as $tag) {
        if (in_array($tag, $b, true) && !in_array($tag, $common, true)) {
            $common[] = $tag;
        }
    }

    return $common;
}
