# commonTags

```php
namespace Evals\Units;

/**
 * @param list<string> $a
 * @param list<string> $b
 * @return list<string>
 */
function commonTags(array $a, array $b): array
```

Gives the tags that appear in both lists, each once, in the order they first appear in `$a`. Tags match only when they are identical, including case.
