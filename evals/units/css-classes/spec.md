# cssClasses

```php
namespace Evals\Units;

enum Size
{
    case Small;
    case Normal;
    case Large;
}

function cssClasses(bool $bold, bool $italic, Size $size): string
```

Gives the CSS classes for a run of text, separated by single spaces, in this order: `bold` if `$bold`, `italic` if `$italic`, then `text-small` for `Size::Small` or `text-large` for `Size::Large`. `Size::Normal` adds no class. The result has no leading or trailing space, and is `''` when no class applies.
