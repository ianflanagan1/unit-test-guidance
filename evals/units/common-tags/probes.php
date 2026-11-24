<?php

declare(strict_types=1);

return [
    'function' => 'Evals\Units\commonTags',
    'probes' => [
        [[[], []], []],
        [[['php', 'go'], []], []],
        [[['php', 'go', 'rust'], ['rust', 'php']], ['php', 'rust']],
        [[['php', 'php', 'go'], ['php']], ['php']],
        [[['php', 'php'], ['php', 'php']], ['php']],
        [[['PHP'], ['php']], []],
    ],
];
