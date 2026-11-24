# lowercaseNull

```php
namespace Evals\Units;

function lowercaseNull(string $source): string
```

Rewrites, in PHP source text, every occurrence of the word `null` written in any case (`NULL`, `Null`, `nULl`, …) as `null`. An occurrence counts only as a whole word: one not directly preceded or followed by a letter, digit or underscore. Everything else is unchanged. It works on the text alone, and doesn't treat strings or comments differently.
