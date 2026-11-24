# parsePort

```php
namespace Evals\Units;

/** @return int<1, 65535>|null */
function parsePort(string $text): ?int
```

Parses a TCP port number written in decimal: ASCII digits only, with no sign, no leading zero and no whitespace, for a value from 1 to 65535. Any other text gives `null`.
