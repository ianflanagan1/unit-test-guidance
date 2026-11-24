# normaliseNewlines

```php
namespace Evals\Units;

function normaliseNewlines(string $text): string
```

Converts every line ending to `"\n"`: each `"\r\n"`, and each `"\r"` not followed by `"\n"`, becomes a single `"\n"`. Everything else is unchanged.
