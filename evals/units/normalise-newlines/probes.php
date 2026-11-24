<?php

declare(strict_types=1);

return [
    'function' => 'Evals\Units\normaliseNewlines',
    'probes' => [
        [["a\nb"], "a\nb"],
        [["a\r\nb"], "a\nb"],
        [["a\rb"], "a\nb"],
        [["a\r\n\rb"], "a\n\nb"],
        [[''], ''],
    ],
];
