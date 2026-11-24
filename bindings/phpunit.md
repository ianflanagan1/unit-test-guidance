# Binding: PHPUnit

How the terms of [spec-drawn examples](../spec-drawn-examples.md) map onto PHPUnit.

Language: [PHP](../languages/php.md).

- **Behaviour**: a test method, `test_<behaviour>`.
- **Examples**: a data provider attached with `#[DataProvider('<behaviour>_examples')]`. It is a `public static` method that yields one example per entry, keyed by the example's name: `yield 'an upper-case TRUE' => ['TRUE'];`. PHPUnit prints the key when that example fails.
- **Shared examples**: when a behaviour runs on another behaviour's examples, as "leaves its input unchanged" does, its provider yields from the other provider rather than copying its entries, keeping each example's name and passing on only the arguments its own method takes: `foreach (self::sorts_examples() as $name => [$input]) { yield $name => [$input]; }`. Don't attach the other behaviour's provider to the method directly: PHPUnit warns when a data set has more arguments than the method takes. Since a provider builds its examples afresh each time it's called, no test sees an object that another test changed.
- **A behaviour with one example** still gets a provider with one entry.
- Don't use `#[TestWith]`, since it can't name its examples.
