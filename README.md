# phpstan-no-extends-except-php-exceptions-and-listed-parents

A PHPStan rule that reports a class, named or anonymous, that extends another class, unless the parent is one its `allowedParents` parameter lists or one of PHP's own exceptions. Inheritance shares a parent's code with every subclass, which a collaborator passed to the constructor shares without tying the two classes' code together.

## Installation

```sh
composer require --dev ianflanagan1/phpstan-no-extends-except-php-exceptions-and-listed-parents
```

With [phpstan/extension-installer](https://github.com/phpstan/extension-installer) the rule is enabled automatically. Otherwise, include it in your `phpstan.neon`:

```neon
includes:
    - vendor/ianflanagan1/phpstan-no-extends-except-php-exceptions-and-listed-parents/rules.neon
```

Requires PHP 8.3+ and PHPStan 2.1+.

## Parameters

`allowedParents`: the classes a class may extend besides PHP's own exceptions, such as a framework's base class that must be extended. It is empty by default. A class may extend a listed class itself, not a class that extends it. Names are compared as PHP compares class names, ignoring case and a leading backslash.

```neon
parameters:
    noExtendsExceptPhpExceptionsAndListedParents:
        allowedParents:
            - PHPStan\Testing\RuleTestCase
```

## What it reports

A class that extends any class but one of these:

- a class in `allowedParents`
- one of PHP's own classes that implements `Throwable`: `Exception`, `Error`, `DomainException`, `JsonException` and the rest

```php
abstract class Entity implements Identifiable {}

final class Order extends Entity {}   // reported
```

The error is reported on the line of the parent's name. Its message names the class and its parent as the source writes it:

```
`Order` extends `Entity`, so it takes `Entity`'s code by inheritance.
```

For an anonymous class it reads "The anonymous class extends `Entity`, …".

Its tip is the fix, chosen by whose class the parent is. A package's class is one in a file under a `vendor/` directory; this project's is any other that is not PHP's own.

| Parent | Tip |
|---|---|
| This project's class | Take what `Entity` shares as a collaborator in the constructor, and implement `App\Identifiable` for the type, as `Entity` does. |
| This project's class that implements no interface | Take what `Base` shares as a collaborator in the constructor, and implement an interface for the type. |
| This project's exception | Extend one of PHP's own exceptions directly, such as `RuntimeException`, which `AppException` extends. |
| A package's class | If `Model` is a framework's base class that must be extended, list `Acme\Framework\Model` in the rule's `allowedParents`. Otherwise take what `Model` shares as a collaborator in the constructor, and implement an interface for the type. |
| A package's exception | Extend one of PHP's own exceptions directly, such as `RuntimeException`, which `HttpException` extends. If a package handles `HttpException` itself, list `Acme\Framework\HttpException` in the rule's `allowedParents`. |
| PHP's own class that is not an exception | Hold the `ArrayObject` in a property, set in the constructor, and declare only the methods callers need, each calling it. |
| A class PHPStan can't find | PHPStan finds no class `App\Missing`. Take what it shares as a collaborator in the constructor, and implement an interface for the type. If it is a framework's base class that must be extended, list it in the rule's `allowedParents`. |

The exception tips name the nearest of PHP's own exceptions that the parent extends.

```php
final readonly class Order implements Identifiable   // allowed: it holds what it shares
{
    public function __construct(private Identity $identity) {}
}

final class OrderNotFound extends DomainException {}   // allowed: one of PHP's own exceptions

interface Product extends Named, Labelled {}           // allowed: an interface extending interfaces
```

Identifier: `class.extends`.

## Development

The tools come from [devbox](https://www.jetify.com/devbox) and the tasks from [Task](https://taskfile.dev):

```sh
devbox run -- task setup   # once after cloning: install the Composer dependencies and turn on the git pre-commit hook
devbox run -- task check   # PHP-CS-Fixer, PHPStan and PHPUnit, failing on any problem
```

Before each commit the hook runs `task pre-commit`, which formats with PHP-CS-Fixer, then runs PHPStan and PHPUnit. Stage everything first (`git add -A`): the hook refuses a commit that leaves changes unstaged or files untracked.

To run parallel Claude Code sessions, each in its own worktree, start each with `task agent:start` from the repository root. That needs the agent-worktrees repository checked out at `~/projects/go/agent-worktrees`; the other tasks work without it.

The tests in `tests/` are built on PHPStan's `RuleTestCase`, with fixture files in `tests/data/`. The fixtures break the rule on purpose, so PHPStan and PHP-CS-Fixer skip them.

## License

MIT
