<?php

declare(strict_types=1);

// PHPUnit bootstrap for scoring. Every implementation of a unit declares the same function, so a
// run loads only the one named in EVAL_IMPLEMENTATION.

require __DIR__ . '/../vendor/autoload.php';

$implementation = getenv('EVAL_IMPLEMENTATION');
if ($implementation === false || $implementation === '') {
    throw new RuntimeException('Set EVAL_IMPLEMENTATION to the implementation file the tests run against');
}
require $implementation;
