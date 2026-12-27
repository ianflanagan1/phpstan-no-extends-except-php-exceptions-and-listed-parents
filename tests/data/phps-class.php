<?php

declare(strict_types=1);

namespace IanFlanagan\PhpstanRules\NoExtendsExceptPhpExceptionsAndListedParents\Tests\data\PhpsClass;

use ArrayObject;

/**
 * @extends ArrayObject<int, string>
 */
final class Names extends ArrayObject
{
}

final class Moment extends \DateTimeImmutable
{
}
