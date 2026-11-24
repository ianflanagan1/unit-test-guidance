# initials

```php
namespace Evals\Units;

/** @param non-empty-string $name */
function initials(string $name): string
```

Gives the initials of a person's name: the first character of each word, upper-cased, in order. Words are separated by one or more spaces, and spaces before the first word or after the last are ignored. A name with no words gives `''`. Names may contain any Unicode letters.
