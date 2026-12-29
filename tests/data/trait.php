<?php

declare(strict_types=1);

namespace IanFlanagan\PhpstanRules\NoFalseInUnionReturnTypes\Tests\data;

trait Finds
{
    private function look(): int|false                             // reported
    {
        return false;
    }
}

final class UsesTrait
{
    use Finds;
}
