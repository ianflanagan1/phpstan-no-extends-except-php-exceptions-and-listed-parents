<?php

declare(strict_types=1);

namespace IanFlanagan\PhpstanRules\NoExtendsExceptPhpExceptionsAndListedParents\Tests\data\DefaultConfig;

use IanFlanagan\PhpstanRules\NoExtendsExceptPhpExceptionsAndListedParents\Tests\data\Vendor\Framework\Controller;
use InvalidArgumentException;

final class OrderController extends Controller
{
}

final class BadInput extends InvalidArgumentException
{
}
