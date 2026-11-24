<?php

declare(strict_types=1);

return [
    'function' => 'Evals\Units\lowercaseNull',
    'probes' => [
        [['NULL'], 'null'],
        [['f(NULL, $a)'], 'f(null, $a)'],
        [['f($a, NULL)'], 'f($a, null)'],
        [['f(NULL,NULL)'], 'f(null,null)'],
        [['$x = nULl;'], '$x = null;'],
        [['$nullable = NULLABLE;'], '$nullable = NULLABLE;'],
    ],
];
