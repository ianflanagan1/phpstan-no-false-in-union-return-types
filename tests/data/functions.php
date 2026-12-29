<?php

declare(strict_types=1);

namespace IanFlanagan\PhpstanRules\NoFalseInUnionReturnTypes\Tests\data;

use Closure;

function positionOf(string $needle, string $text): int|false       // reported
{
    return strpos($text, $needle);
}

/**
 * @return list<string>|false
 */
function lines(string $path)                                       // reported
{
    return file($path);
}

/**
 * @return non-empty-string
 */
function narrowedByPhpDoc(): string|false                          // reported: the native type says so
{
    return 'a';
}

/**
 * @return Closure(): int|false
 */
function closureOrFalse(): Closure|false                           // reported: PHPDoc reads it as (Closure(): int)|false
{
    return false;
}

function isWeekend(int $day): bool
{
    return $day > 5;
}

/**
 * @return Closure(): (int|false)
 */
function closureThatMayReturnFalse(): Closure
{
    return static fn (): int|false => strpos('a', 'b');
}

function closures(): void
{
    $position = static function (string $text): int|false {
        return strpos($text, 'a');
    };
}
