<?php

declare(strict_types=1);

namespace IanFlanagan\PhpstanRules\NoExtendsExceptListedParents\Tests;

use IanFlanagan\PhpstanRules\NoExtendsExceptListedParents\NoExtendsExceptListedParentsRule;
use Override;
use PHPStan\Rules\Rule;
use PHPStan\Testing\RuleTestCase;

/**
 * The rule as rules.neon builds it, with allowedParents set by allowed-parents.neon
 *
 * @extends RuleTestCase<NoExtendsExceptListedParentsRule>
 */
class NoExtendsExceptListedParentsRuleTest extends RuleTestCase
{
    public function test_a_class_extending_this_projects_class_is_reported_with_the_interfaces_to_implement_instead(): void
    {
        $this->analyse([__DIR__ . '/data/this-projects-class.php'], [
            [
                '`Order` extends `Entity`, so it takes `Entity`\'s code by inheritance.',
                15,
                'Take what `Entity` shares as a collaborator in the constructor, and implement `IanFlanagan\\PhpstanRules\\NoExtendsExceptListedParents\\Tests\\data\\ThisProjectsClass\\Identifiable` for the type, as `Entity` does.',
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
        return self::getContainer()->getByType(NoExtendsExceptListedParentsRule::class);
    }
}
