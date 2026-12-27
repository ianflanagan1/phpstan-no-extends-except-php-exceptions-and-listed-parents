<?php

declare(strict_types=1);

namespace IanFlanagan\PhpstanRules\NoExtendsExceptPhpExceptionsAndListedParents\Tests\data\Allowed;

use DomainException;
use Error;
use Exception;
use IanFlanagan\PhpstanRules\NoExtendsExceptPhpExceptionsAndListedParents\Tests\data\Vendor\Framework\Command;
use IanFlanagan\PhpstanRules\NoExtendsExceptPhpExceptionsAndListedParents\Tests\data\Vendor\Framework\Controller;
use JsonException;

final class OrderController extends Controller
{
}

final class ImportCommand extends Command
{
}

final class OrderNotFound extends DomainException
{
}

final class Unreachable extends Error
{
}

final class Failure extends Exception
{
}

final class BadJson extends JsonException
{
}

interface Named
{
}

interface Labelled
{
}

interface Product extends Named, Labelled
{
}

final class Plain implements Product
{
}

function make(): object
{
    return new class extends Exception {
    };
}
