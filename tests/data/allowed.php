<?php

declare(strict_types=1);

namespace IanFlanagan\PhpstanRules\NoFalseInUnionReturnTypes\Tests\data;

use Iterator;
use PHPUnit\Framework\MockObject\Invocation;
use PHPUnit\Framework\MockObject\Stub\Stub;
use SessionHandlerInterface;

abstract class Allowed
{
    public function nullable(): ?string
    {
        return null;
    }

    public function predicate(): bool
    {
        return true;
    }

    public function maybe(): ?bool
    {
        return null;
    }

    public function anyScalar(): bool|int|string|null
    {
        return null;
    }

    public function trueOrAnError(): string|true
    {
        return true;
    }

    public function never(): false
    {
        return false;
    }

    public function falseOrNull(): ?false
    {
        return null;
    }

    public function anything(): mixed
    {
        return false;
    }

    public function untyped()
    {
        return false;
    }

    public function nothing(): void
    {
    }

    /**
     * @return array<string, int|false>
     */
    public function valuesThatMayBeFalse(): array
    {
        return [];
    }

    /**
     * @template T of string|false
     * @param T $value
     * @return T
     */
    public function templated($value)
    {
        return $value;
    }

    public function parameter(string|false $read): void
    {
    }
}

final class Session implements SessionHandlerInterface
{
    public function close(): bool
    {
        return true;
    }

    public function destroy(string $id): bool
    {
        return true;
    }

    public function gc(int $max_lifetime): int|false
    {
        return 0;
    }

    public function open(string $path, string $name): bool
    {
        return true;
    }

    public function read(string $id): string|false
    {
        return '';
    }

    public function write(string $id, string $data): bool
    {
        return true;
    }
}

/**
 * @implements Iterator<int, string|false>
 */
abstract class Lines implements Iterator
{
    public function current(): string|false
    {
        return false;
    }
}

final class PackagesSignature implements Stub
{
    public function invoke(Invocation $invocation): int|false
    {
        return false;
    }
}
