<?php

declare(strict_types=1);

namespace IanFlanagan\PhpstanRules\NoExtendsExceptListedParents;

use Override;
use PhpParser\Node;
use PhpParser\Node\Name;
use PhpParser\Node\Stmt\Class_;
use PHPStan\Analyser\Scope;
use PHPStan\Node\InClassNode;
use PHPStan\Reflection\ClassReflection;
use PHPStan\Rules\Rule;
use PHPStan\Rules\RuleErrorBuilder;
use Throwable;

/**
 * Reports a class, named or anonymous, that extends a class other than one in allowedParents or
 * one of PHP's own exceptions. Inheritance shares code that a collaborator should, and lets a
 * subclass change what its parent's code does.
 *
 * @implements Rule<InClassNode>
 */
final readonly class NoExtendsExceptListedParentsRule implements Rule
{
    /**
     * @var list<string> lower case, with no leading backslash
     */
    private array $allowedParents;

    /**
     * @param list<string> $allowedParents
     */
    public function __construct(array $allowedParents)
    {
        $this->allowedParents = array_map(self::key(...), $allowedParents);
    }

    #[Override]
    public function getNodeType(): string
    {
        return InClassNode::class;
    }

    #[Override]
    public function processNode(Node $node, Scope $scope): array
    {
        $class = $node->getOriginalNode();

        if (!$class instanceof Class_ || $class->extends === null) {
            return [];
        }

        $reflection = $node->getClassReflection();
        $parent = $reflection->getParentClass();

        if ($this->isAllowed($class->extends, $parent)) {
            return [];
        }

        $parentName = self::written($class->extends);

        return [
            RuleErrorBuilder::message(sprintf(
                '%s extends `%s`, so it takes `%2$s`\'s code by inheritance.',
                $reflection->isAnonymous() ? 'The anonymous class' : sprintf('`%s`', $class->name?->toString()),
                $parentName,
            ))
                ->identifier('class.extends')
                ->line($class->extends->getStartLine())
                ->tip(self::tip($parentName, $parent))
                ->build(),
        ];
    }

    private function isAllowed(Name $extends, ?ClassReflection $parent): bool
    {
        return in_array(self::key($extends->toString()), $this->allowedParents, true)
            || ($parent !== null && $parent->isBuiltin() && $parent->implementsInterface(Throwable::class));
    }

    private static function tip(string $parentName, ?ClassReflection $parent): string
    {
        $interfaces = $parent === null ? [] : array_map(
            static fn (ClassReflection $interface): string => sprintf('`%s`', $interface->getName()),
            array_values($parent->getInterfaces()),
        );

        return sprintf(
            'Take what `%s` shares as a collaborator in the constructor, and %s.',
            $parentName,
            $interfaces === []
                ? 'implement an interface for the type'
                : sprintf('implement %s for the type, as `%s` does', self::andList($interfaces), $parentName),
        );
    }

    /**
     * @param non-empty-list<string> $items
     */
    private static function andList(array $items): string
    {
        $last = array_pop($items);

        return $items === [] ? $last : implode(', ', $items) . ' and ' . $last;
    }

    /**
     * The name as the source writes it
     */
    private static function written(Name $name): string
    {
        $original = $name->getAttribute('originalName');

        return $original instanceof Name ? $original->toString() : $name->toString();
    }

    private static function key(string $className): string
    {
        return strtolower(ltrim($className, '\\'));
    }
}
