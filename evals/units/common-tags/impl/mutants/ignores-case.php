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
    foreach ($a as $tag) {
        if (in_array(mb_strtolower($tag), array_map(mb_strtolower(...), $b), true) && !in_array($tag, $common, true)) {
            $common[] = $tag;
        }
    }

    return $common;
}
