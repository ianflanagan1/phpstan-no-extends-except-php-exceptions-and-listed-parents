<?php

declare(strict_types=1);

namespace IanFlanagan\PhpstanRules\NoExtendsExceptPhpExceptionsAndListedParents\Tests\data\Vendor\Framework;

use RuntimeException;

abstract class Controller
{
}

abstract class Command
{
}

abstract class Model
{
}

class HttpException extends RuntimeException
{
}
