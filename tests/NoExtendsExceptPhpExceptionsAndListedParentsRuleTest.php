<?php

declare(strict_types=1);

namespace IanFlanagan\PhpstanRules\NoExtendsExceptPhpExceptionsAndListedParents\Tests;

use IanFlanagan\PhpstanRules\NoExtendsExceptPhpExceptionsAndListedParents\NoExtendsExceptPhpExceptionsAndListedParentsRule;
use Override;
use PHPStan\Rules\Rule;
use PHPStan\Testing\RuleTestCase;

/**
 * The rule as rules.neon builds it, with allowedParents set by allowed-parents.neon
 *
 * @extends RuleTestCase<NoExtendsExceptPhpExceptionsAndListedParentsRule>
 */
class NoExtendsExceptPhpExceptionsAndListedParentsRuleTest extends RuleTestCase
{
    public function test_a_class_extending_this_projects_class_is_reported_with_the_interfaces_to_implement_instead(): void
    {
        $this->analyse([__DIR__ . '/data/this-projects-class.php'], [
            [
                '`Order` extends `Entity`, so it takes `Entity`\'s code by inheritance.',
                15,
                'Take what `Entity` shares as a collaborator in the constructor, and implement `IanFlanagan\\PhpstanRules\\NoExtendsExceptPhpExceptionsAndListedParents\\Tests\\data\\ThisProjectsClass\\Identifiable` for the type, as `Entity` does.',
            ],
            [
                '`Report` extends `Base`, so it takes `Base`\'s code by inheritance.',
                23,
                'Take what `Base` shares as a collaborator in the constructor, and implement an interface for the type.',
            ],
            [
                'The anonymous class extends `Base`, so it takes `Base`\'s code by inheritance.',
                29,
                'Take what `Base` shares as a collaborator in the constructor, and implement an interface for the type.',
            ],
        ]);
    }

    public function test_a_class_extending_this_projects_exception_is_told_to_extend_phps_exception_that_it_extends(): void
    {
        $tip = static fn (string $parent): string => "Extend one of PHP's own exceptions directly, such as `RuntimeException`, which `{$parent}` extends.";

        $this->analyse([__DIR__ . '/data/this-projects-exception.php'], [
            ['`OrderNotFound` extends `AppException`, so it takes `AppException`\'s code by inheritance.', 13, $tip('AppException')],
            ['`StockNotFound` extends `OrderNotFoundBase`, so it takes `OrderNotFoundBase`\'s code by inheritance.', 17, $tip('OrderNotFoundBase')],
            ['`OrderNotFoundBase` extends `AppException`, so it takes `AppException`\'s code by inheritance.', 21, $tip('AppException')],
        ]);
    }

    public function test_a_class_extending_a_packages_class_is_told_it_may_list_a_framework_base_class(): void
    {
        $this->analyse([__DIR__ . '/data/a-packages-class.php'], [
            [
                '`Order` extends `Model`, so it takes `Model`\'s code by inheritance.',
                10,
                'If `Model` is a framework\'s base class that must be extended, list `IanFlanagan\\PhpstanRules\\NoExtendsExceptPhpExceptionsAndListedParents\\Tests\\data\\Vendor\\Framework\\Model` in the rule\'s `allowedParents`. Otherwise take what `Model` shares as a collaborator in the constructor, and implement an interface for the type.',
            ],
            [
                '`NotFound` extends `HttpException`, so it takes `HttpException`\'s code by inheritance.',
                14,
                'Extend one of PHP\'s own exceptions directly, such as `RuntimeException`, which `HttpException` extends. If a package handles `HttpException` itself, list `IanFlanagan\\PhpstanRules\\NoExtendsExceptPhpExceptionsAndListedParents\\Tests\\data\\Vendor\\Framework\\HttpException` in the rule\'s `allowedParents`.',
            ],
        ]);
    }

    public function test_a_class_extending_phps_own_class_that_is_not_an_exception_is_told_to_hold_one_instead(): void
    {
        $this->analyse([__DIR__ . '/data/phps-class.php'], [
            [
                '`Names` extends `ArrayObject`, so it takes `ArrayObject`\'s code by inheritance.',
                12,
                'Hold the `ArrayObject` in a property, set in the constructor, and declare only the methods callers need, each calling it.',
            ],
            [
                '`Moment` extends `DateTimeImmutable`, so it takes `DateTimeImmutable`\'s code by inheritance.',
                16,
                'Hold the `DateTimeImmutable` in a property, set in the constructor, and declare only the methods callers need, each calling it.',
            ],
        ]);
    }

    public function test_a_class_extending_a_class_phpstan_cannot_find_is_reported_with_both_fixes(): void
    {
        $this->analyse([__DIR__ . '/data/unknown-class.php'], [
            [
                '`Order` extends `Missing`, so it takes `Missing`\'s code by inheritance.',
                7,
                'PHPStan finds no class `IanFlanagan\\PhpstanRules\\NoExtendsExceptPhpExceptionsAndListedParents\\Tests\\data\\UnknownClass\\Missing`. Take what it shares as a collaborator in the constructor, and implement an interface for the type. If it is a framework\'s base class that must be extended, list it in the rule\'s `allowedParents`.',
            ],
        ]);
    }

    public function test_a_class_extending_a_listed_parent_or_phps_own_exception_and_an_interface_extending_interfaces_are_allowed(): void
    {
        $this->analyse([__DIR__ . '/data/allowed.php'], []);
    }

    #[Override]
    public static function getAdditionalConfigFiles(): array
    {
        return [__DIR__ . '/../rules.neon', __DIR__ . '/allowed-parents.neon'];
    }

    #[Override]
    protected function getRule(): Rule
    {
        return self::getContainer()->getByType(NoExtendsExceptPhpExceptionsAndListedParentsRule::class);
    }
}
