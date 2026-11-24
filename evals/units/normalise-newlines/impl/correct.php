<?php

declare(strict_types=1);

namespace Evals\Units;

function normaliseNewlines(string $text): string
{
    return str_replace(["\r\n", "\r"], "\n", $text);
}
