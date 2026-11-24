<?php

declare(strict_types=1);

return [
    'function' => 'Evals\Units\parsePort',
    'probes' => [
        [['1'], 1],
        [['80'], 80],
        [['65535'], 65535],
        [['0'], null],
        [['65536'], null],
        [['080'], null],
        [[' 80'], null],
        [['8e1'], null],
        [['80.0'], null],
        [[''], null],
        [['-1'], null],
    ],
];
