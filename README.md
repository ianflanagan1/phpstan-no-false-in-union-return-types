# phpstan-no-false-in-union-return-types

PHPStan rules that report a function that returns `false` beside another type, such as `Order|false`. The `false` stands for a failure without saying which, and code that doesn't check for it uses it as a result: `false` is 0 in a sum and an empty string in a text.

## Installation

```sh
composer require --dev ianflanagan1/phpstan-no-false-in-union-return-types
```

With [phpstan/extension-installer](https://github.com/phpstan/extension-installer) the package is enabled automatically. Otherwise, include it in your `phpstan.neon`:

```neon
includes:
    - vendor/ianflanagan1/phpstan-no-false-in-union-return-types/rules.neon
```

Requires PHP 8.3+ and PHPStan 2.4+.

## What it reports

A function or method, an interface's and an abstract one among them, whose return type is a union with `false`, by its native type or its PHPDoc, nullable or not. The identifier is `noFalseInUnionReturnTypes.return`.

```php
interface Orders
{
    public function find(int $id): Order|false;   // reported: return ?Order
}

/**
 * @return list<string>|false
 */
function lines(string $path): array|false         // reported: return a value that names the failure
```

A type that a project's own class or interface declares is reported there, and not again in each class that implements it.

PHPDoc's `Closure(): int|false` is reported as a return type: it means `(Closure(): int)|false`.

## What it allows

- a nullable type: `?Order`
- `bool`, alone or in a union, and `false` alone or with `null`
- a union with `true`, such as `string|true`: the `true` says that the function did what it was asked, and the other type names the failure
- a method that overrides or implements one that PHP or a package (code under a `vendor/` directory) declares, such as `SessionHandlerInterface::read()`
- a template type, such as `T of string|false`, since each call decides what it is. `T|false` is reported.
- `false` further inside the type, as in `list<int|false>` or `Closure(): (int|false)`
- a closure or arrow function: most declare no return type, so a report would only be of the ones that do

Another value set aside for a failure, such as `-1` or `''`, can't be told from a result, and isn't found.

## Development

The tools come from [devbox](https://www.jetify.com/devbox) and the tasks from [Task](https://taskfile.dev):

```sh
devbox run -- task setup   # once after cloning: install the Composer dependencies and turn on the git pre-commit hook
devbox run -- task check   # PHP-CS-Fixer, PHPStan, PHPUnit and Infection, failing on any problem
```

Before each commit the hook runs `task pre-commit`, which formats with PHP-CS-Fixer, then runs PHPStan and PHPUnit. Stage everything first (`git add -A`): the hook refuses a commit that leaves changes unstaged or files untracked.

To run parallel Claude Code sessions, each in its own worktree, start each with `task agent:start` from the repository root. That needs the agent-worktrees repository checked out at `~/projects/go/agent-worktrees`; the other tasks work without it.

The tests in `tests/` are built on PHPStan's `RuleTestCase`, with fixture files in `tests/data/`. The fixtures break the rule on purpose, so PHPStan and PHP-CS-Fixer skip them.

## License

MIT
