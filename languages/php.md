# Language: PHP

What [spec-drawn examples](../spec-drawn-examples.md) needs from PHP. It assumes every project gates its build on PHPStan at level `max`, with `phpstan-strict-rules` and `phpstan-phpunit`, and analyses its tests as well as its code.

## PHPStan types set the domain

- **An input's domain is the narrowest type PHPStan enforces on it**: the native type narrowed by the PHPDoc, such as `non-empty-string`, `int<1, 65535>`, `list<string>` or `'asc'|'desc'`. PHPStan fails the build on any analysed call that passes a value outside it, so that's a guarantee from the platform: give no example outside the domain. `non-empty-string` needs no `''`; `int<0, max>` needs no negative number; `list<string>` needs no array with gaps in its keys.
- **Examples must type-check.** Give the test method's parameters the unit's PHPDoc types and the data provider an `@return` that states its entries' shapes. PHPStan then checks every example against the unit's signature, and an example it rejects is outside the domain: drop it.
- **A PHPDoc type sorts its dimension.** A union of literals (`'asc'|'desc'`) is an enumeration: cover every value (point 2). An integer range (`int<1, 5>`, `int<1, 65535>`) is a range of any size: test it by point 3, which covers a small one completely and gives a large one 64 values inside it, including its limits and one step inside each. One step outside isn't in the domain. `string` and `list<…>` are sequences (point 4), and an array shape (`array{size: int, bold: bool}`) is a record (point 5). The values outside a range belong to a behaviour only when the unit takes a wider type and checks the range itself.
- **Callers PHPStan can't see widen the domain back to the native type.** A published library's API is called by code outside this project's analysis. There, the native type is the domain: the unit has to check the narrower type itself, and the values outside it belong to the behaviour that rejects them (point 7).

## Wrong implementations to target

Strict rules ban loose comparison in the unit (`==`, `empty()`, a non-boolean condition, a short ternary, `in_array` without strict mode), so don't spend examples on implementations that would use it. PHP's type juggling still reaches the unit through casts (`(int)`, `intval`), conversion functions (`is_numeric`, `ctype_digit`, `filter_var`) and string functions that work on bytes. Those are the wrong implementations to name in point 6.

## Inputs a unit can change

PHP passes `int`, `float`, `bool`, `string` and `array` values by copy, so a unit can't change them, and point 10 doesn't apply to them; that's the platform's guarantee. Point 10 applies to objects (a `DateTime`, an `ArrayObject`, an entity), including those inside an array, since copying an array doesn't copy its objects. It doesn't apply to a `readonly` class whose properties hold only values or other `readonly` objects. It also applies to any parameter taken by reference (`&$items`).

## Values each type needs

These add to the values points 3, 4 and 6 call for, within the domain.

- **`int`**: `0`, a negative number, and `PHP_INT_MAX` and `PHP_INT_MIN` where arithmetic could overflow, since PHP then turns the result into a float.
- **`float`**: `0.0`, `-0.0`, a whole number (`1.0`, which `(string)` prints as `1`), and `NAN` and `INF`, since PHPStan has no type for finite floats.
- **`string`**:
  - `''`, unless the type is `non-empty-string`.
  - `'0'`, which is falsy.
  - Where the unit converts or validates numbers: numeric strings in each form (`'1'`, `' 1'`, `'1 '`, `'1.0'`, `'1e3'`, `'01'`, `'-1'`, `'+1'`), and near misses such as `'0x1A'` and `'1a'`.
  - Where the unit measures, slices or changes case: a multibyte character (`'é'`, an emoji), since `strlen`, `substr` and `strtoupper` work on bytes.
- **`array`**: `[]`, unless the type is `non-empty-array` or `non-empty-list`. Where the type is `array` rather than `list`, an array whose keys have gaps or don't start at 0, and string keys that look like integers, which PHP turns into integers (`['1' => …]`). Where the unit compares values, duplicates.
- **A nullable type**: `null`, as one member of the union (point 2).
