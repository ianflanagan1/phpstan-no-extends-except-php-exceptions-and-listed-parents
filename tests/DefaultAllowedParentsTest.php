<?php

declare(strict_types=1);

namespace IanFlanagan\PhpstanRules\NoExtendsExceptPhpExceptionsAndListedParents\Tests;

use IanFlanagan\PhpstanRules\NoExtendsExceptPhpExceptionsAndListedParents\NoExtendsExceptPhpExceptionsAndListedParentsRule;
use Override;
use PHPStan\Rules\Rule;
use PHPStan\Testing\RuleTestCase;

/**
 * The rule as rules.neon builds it, with no allowedParents set
 *
 * @extends RuleTestCase<NoExtendsExceptPhpExceptionsAndListedParentsRule>
 */
class DefaultAllowedParentsTest extends RuleTestCase
{
    public function test_with_no_allowed_parents_set_only_phps_own_exceptions_may_be_extended(): void
    {
        $this->analyse([__DIR__ . '/data/default-config.php'], [
            [
                '`OrderController` extends `Controller`, so it takes `Controller`\'s code by inheritance.',
                10,
                'If `Controller` is a framework\'s base class that must be extended, list `IanFlanagan\\PhpstanRules\\NoExtendsExceptPhpExceptionsAndListedParents\\Tests\\data\\Vendor\\Framework\\Controller` in the rule\'s `allowedParents`. Otherwise take what `Controller` shares as a collaborator in the constructor, and implement an interface for the type.',
            ],
        ]);
    }

    #[Override]
    public static function getAdditionalConfigFiles(): array
    {
        return [__DIR__ . '/../rules.neon'];
    }

    #[Override]
    protected function getRule(): Rule
    {
        return self::getContainer()->getByType(NoExtendsExceptPhpExceptionsAndListedParentsRule::class);
    }
}
