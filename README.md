# Unit test guidance

Guidance for writing unit tests, to be imported into the skills and prompts that generate them. Each guidance file is framework-agnostic. It defines its own terms, the files in `bindings/` map those terms onto a single test framework, and the files in `languages/` add what a language's types and static checker need. Each binding names its language file.

| Guidance | What it settles |
|---|---|
| [Spec-drawn examples](spec-drawn-examples.md) | Which examples a test runs, chosen from the spec rather than the implementation, and how they are grouped under behaviours. |

| Binding | Framework |
|---|---|
| [PHPUnit](bindings/phpunit.md) | PHPUnit test methods and data providers |
| [Rector fixtures](bindings/rector-fixtures.md) | `.php.inc` fixtures run by `AbstractRectorTestCase` |

| Language file | Language |
|---|---|
| [PHP](languages/php.md) | PHP, built with strict PHPStan |

## Importing

A skill tells Claude to read each guidance file it applies, together with the binding for the framework it writes tests in and that binding's language file, by absolute path: `~/projects/claude/unit-test-guidance/spec-drawn-examples.md`. Skills point to these files and never copy them, so this repository stays the only copy.

To add guidance, write a file named for it and add a row to the first table. To add a framework, write a binding that maps every term the guidance defines, name its language file, and add a row to the second table. To add a language, write its file and add a row to the third table.

## Evals

`evals/` measures how many wrong implementations tests written with this guidance catch, against tests written without it. See [its README](evals/README.md).

## Nix

`flake.nix` packages every Markdown file here except those in `evals/`, keeping the directory layout, under `share/unit-test-guidance/` in its default package. Build it with `nix build`, or add this repository as a flake input to install it elsewhere.
