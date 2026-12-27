<?php

declare(strict_types=1);

namespace IanFlanagan\PhpstanRules\NoExtendsExceptListedParents\Tests\data\APackagesClass;

use IanFlanagan\PhpstanRules\NoExtendsExceptListedParents\Tests\data\Vendor\Framework\HttpException;
use IanFlanagan\PhpstanRules\NoExtendsExceptListedParents\Tests\data\Vendor\Framework\Model;

final class Order extends Model
{
}

final class NotFound extends HttpException
{
}
