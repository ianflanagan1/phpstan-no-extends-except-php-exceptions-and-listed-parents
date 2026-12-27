<?php

declare(strict_types=1);

namespace IanFlanagan\PhpstanRules\NoExtendsExceptPhpExceptionsAndListedParents\Tests\data\ThisProjectsException;

use RuntimeException;

abstract class AppException extends RuntimeException
{
}

final class OrderNotFound extends AppException
{
}

final class StockNotFound extends OrderNotFoundBase
{
}

class OrderNotFoundBase extends AppException
{
}
