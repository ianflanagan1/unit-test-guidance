# formatLimit

```php
namespace Evals\Units;

/** @param int<0, max>|null $limit */
function formatLimit(?int $limit): string
```

Describes, for display, how many items a user may store.

- `null` means there is no limit, and gives `'unlimited'`.
- `0` gives `'none'`.
- `1` gives `'1 item'`.
- Any other number gives the number in decimal digits, with no separators, followed by `' items'`: `'2 items'`.
