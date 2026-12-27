<?php

declare(strict_types=1);

namespace IanFlanagan\PhpstanRules\NoExtendsExceptPhpExceptionsAndListedParents\Tests\data\APackagesClass;

use IanFlanagan\PhpstanRules\NoExtendsExceptPhpExceptionsAndListedParents\Tests\data\Vendor\Framework\HttpException;
use IanFlanagan\PhpstanRules\NoExtendsExceptPhpExceptionsAndListedParents\Tests\data\Vendor\Framework\Model;

final class Order extends Model
{
}

final class NotFound extends HttpException
{
}
