<?php

declare(strict_types=1);

return [
    'function' => 'Evals\Units\formatLimit',
    'probes' => [
        [[null], 'unlimited'],
        [[0], 'none'],
        [[1], '1 item'],
        [[2], '2 items'],
        [[1000], '1000 items'],
    ],
];
