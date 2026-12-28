<?php

declare(strict_types=1);

namespace IanFlanagan\PhpstanRules\NoFalseInUnionTypes\Tests\data;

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
