<?php

declare(strict_types=1);

namespace Evals\Units;

function lowercaseNull(string $source): string
{
    return str_ireplace('null', 'null', $source);
}
