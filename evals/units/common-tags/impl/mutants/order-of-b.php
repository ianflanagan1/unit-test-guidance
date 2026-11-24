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
    $common = [];
    foreach ($b as $tag) {
        if (in_array($tag, $a, true) && !in_array($tag, $common, true)) {
            $common[] = $tag;
        }
    }

    return $common;
}
