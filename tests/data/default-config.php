<?php

declare(strict_types=1);

namespace IanFlanagan\PhpstanRules\NoExtendsExceptListedParents\Tests\data\DefaultConfig;

use IanFlanagan\PhpstanRules\NoExtendsExceptListedParents\Tests\data\Vendor\Framework\Controller;
use InvalidArgumentException;

final class OrderController extends Controller
{
}

final class BadInput extends InvalidArgumentException
{
}
