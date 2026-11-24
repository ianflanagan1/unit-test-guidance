<?php

declare(strict_types=1);

use Evals\Units\Size;

return [
    'function' => 'Evals\Units\cssClasses',
    'probes' => [
        [[false, false, Size::Normal], ''],
        [[true, false, Size::Normal], 'bold'],
        [[false, true, Size::Normal], 'italic'],
        [[false, false, Size::Small], 'text-small'],
        [[true, true, Size::Normal], 'bold italic'],
        [[true, true, Size::Large], 'bold italic text-large'],
    ],
];
