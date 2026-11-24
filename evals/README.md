# Evals

Measures whether tests written with the guidance in this repository catch wrong implementations, and whether they do better than tests written without it.

Each unit under `units/` is a small PHP function with:

- `spec.md`: the only thing the test writer sees.
- `impl/correct.php`: an implementation that meets the spec.
- `impl/mutants/*.php`: wrong implementations, each one a mistake someone might plausibly make, named for that mistake.
- `probes.php`: inputs with expected results, hidden from the test writer, that show each mutant is really wrong.

The guidance claims its tests fail under any wrong implementation their examples can expose. A test file's score is the number of mutants it kills: run against a mutant, at least one test fails.

## What each unit tests

| Unit | Assumption it tests | Mutants |
|---|---|---|
| `format-limit` | A nullable union covers `null` and tests the integer as a range (point 2, point 3) | `null` read as `0`; `1` pluralised; `0` read as a count; a thousands separator |
| `initials` | A `non-empty-string` input gets no `''` example, so the tests pass PHPStan (languages/php.md) | only two words; bytes instead of characters; no upper-casing |
| `common-tags` | Two inputs of the same kind are related: equal, empty, overlapping (point 8) | duplicates kept; `$b`'s order; equal lists returned whole; case ignored |
| `parse-port` | A range is tested at its limits, and numeric strings in each form (point 3, languages/php.md) | 65535 excluded; leading zeros accepted; any numeric string accepted |
| `normalise-newlines` | A behaviour fails a do-nothing implementation (point 9) | input returned unchanged; `\r\n` only; `\r` replaced first |
| `lowercase-null` | Position in a sequence, and every casing of a keyword (point 4, point 2) | first match only; a delimiter needed on each side; `NULL` and `Null` only; parts of words matched |
| `css-classes` | Every combination of enumerated inputs (point 5) | size dropped when bold and italic; a leading space when only a size applies |

## Running an eval

1. Run `devbox run -- task setup`, then `devbox run -- task validate`. Validation fails if an implementation doesn't pass PHPStan, if the correct one fails a probe, or if a mutant passes every probe.
2. For each unit and each prompt in `prompts/`, start a fresh agent with that prompt. Replace `{{SPEC}}` with the unit's `spec.md`, `{{CLASS}}` with a class name such as `FormatLimitTest`, and `{{OUTPUT}}` with `runs/<run>/<prompt>/<unit>/<class>.php`. Run each pair several times, since one sample says little.
3. Score each test file with `devbox run -- task score -- <unit> <test file>`. It reports whether PHPStan accepts the file, whether the file passes against the correct implementation (a file that doesn't is wrong, and isn't scored further), and which mutants it kills.

Compare the kill rates of `with-guidance` and `control` for each unit. A mutant that survives `with-guidance` runs points to a gap in the guidance; look at which assumption the unit tests.
