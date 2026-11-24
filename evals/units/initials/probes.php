<?php

declare(strict_types=1);

return [
    'function' => 'Evals\Units\initials',
    'probes' => [
        [['Grace'], 'G'],
        [['ada lovelace'], 'AL'],
        [['john ronald reuel tolkien'], 'JRRT'],
        [['émile zola'], 'ÉZ'],
        [['  Ada   Lovelace '], 'AL'],
        [['   '], ''],
    ],
];
