<?php

declare(strict_types=1);

namespace IanFlanagan\PhpstanRules\NoExtendsExceptPhpExceptionsAndListedParents\Tests\data\ThisProjectsClass;

interface Identifiable
{
}

abstract class Entity implements Identifiable
{
}

final class Order extends Entity
{
}

class Base
{
}

final class Report extends Base
{
}

function make(): object
{
    return new class extends Base {
    };
}
