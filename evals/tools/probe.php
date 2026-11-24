<?php

declare(strict_types=1);

// Usage: php tools/probe.php <implementation file> <probes file>
// Calls the implementation with each probe's arguments, lists every result that differs from the
// expected one, and exits 1 if any did.

require __DIR__ . '/../vendor/autoload.php';

if (!isset($argv) || count($argv) !== 3) {
    fwrite(STDERR, "Usage: php tools/probe.php <implementation file> <probes file>\n");
    exit(2);
}
[, $implementation, $probesFile] = $argv;
require $implementation;

/** @var array{function: callable-string, probes: list<array{list<mixed>, mixed}>} $probes */
$probes = require $probesFile;

$failed = 0;
foreach ($probes['probes'] as [$arguments, $expected]) {
    $actual = ($probes['function'])(...$arguments);
    if ($actual !== $expected) {
        $failed++;
        fwrite(STDERR, sprintf(
            "  %s: expected %s, got %s\n",
            var_export($arguments, true),
            var_export($expected, true),
            var_export($actual, true),
        ));
    }
}

exit($failed === 0 ? 0 : 1);
