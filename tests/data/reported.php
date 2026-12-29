<?php

declare(strict_types=1);

namespace IanFlanagan\PhpstanRules\NoFalseInUnionReturnTypes\Tests\data;

final class Order
{
}

interface Orders
{
    public function find(int $id): Order|false;                    // reported

    public function nullable(int $id): Order|false|null;           // reported
}

abstract class Reported
{
    abstract protected function several(): int|string|false;       // reported

    public static function make(): self|false                      // reported
    {
        return false;
    }

    /**
     * @template T
     * @param T $value
     * @return T|false
     */
    private function generic(mixed $value): mixed                  // reported
    {
        return $value;
    }

    /**
     * @return array<string, int>|false
     */
    private function documented(): array|false                     // reported
    {
        return false;
    }

    /**
     * @return ($strict is true ? string : false)
     */
    private function conditional(bool $strict): string|false       // reported
    {
        return $strict ? '' : false;
    }
}

final class Implementer implements Orders
{
    public function find(int $id): Order|false
    {
        return false;
    }

    public function nullable(int $id): Order|false|null
    {
        return null;
    }
}

interface FindsAnything
{
    public function find(int $id): mixed;
}

final class DecidesOnFalse implements FindsAnything
{
    public function find(int $id): Order|false                     // reported: only this class returns false
    {
        return false;
    }
}

abstract class WithPrivateFind
{
    private function find(int $id): int|false                      // reported
    {
        return false;
    }
}

final class HidesFind extends WithPrivateFind
{
    public function find(int $id): int|false                       // reported: the parent's is private
    {
        return false;
    }
}

interface Unrelated
{
    public function other(): void;
}

abstract class DecidedByTheLastAbove extends WithPrivateFind implements Unrelated, FindsAnything, Orders
{
    public function find(int $id): Order|false
    {
        return false;
    }
}

enum Suit
{
    case Hearts;

    public static function of(string $name): self|false            // reported
    {
        return false;
    }
}

function anonymous(): object
{
    return new class () {
        public function find(): int|false                          // reported
        {
            return false;
        }
    };
}

abstract class TakesItsTypeFromItsParent extends Reported
{
    protected function several(): int|string|false
    {
        return false;
    }
}
