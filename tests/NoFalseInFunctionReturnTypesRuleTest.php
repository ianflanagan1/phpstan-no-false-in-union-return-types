<?php

declare(strict_types=1);

namespace IanFlanagan\PhpstanRules\NoFalseInUnionReturnTypes\Tests;

use IanFlanagan\PhpstanRules\NoFalseInUnionReturnTypes\NoFalseInFunctionReturnTypesRule;
use Override;
use PHPStan\Rules\Rule;
use PHPStan\Testing\RuleTestCase;

/**
 * @extends RuleTestCase<NoFalseInFunctionReturnTypesRule>
 */
final class NoFalseInFunctionReturnTypesRuleTest extends RuleTestCase
{
    public function test_a_function_that_returns_false_beside_another_type_is_reported(): void
    {
        $this->analyse([__DIR__ . '/data/functions.php'], [
            self::falseUnion(9, 'positionOf'),
            self::falseUnion(17, 'lines'),
            self::falseUnion(25, 'narrowedByPhpDoc'),
            self::falseUnion(33, 'closureOrFalse'),
        ]);
    }

    #[Override]
    public static function getAdditionalConfigFiles(): array
    {
        return [__DIR__ . '/../rules.neon'];
    }

    #[Override]
    protected function getRule(): Rule
    {
        return self::getContainer()->getByType(NoFalseInFunctionReturnTypesRule::class);
    }

    /**
     * @return array{string, int, string}
     */
    private static function falseUnion(int $line, string $function): array
    {
        return [
            "`{$function}()` returns `false` beside another type, so its `false` stands for a failure without saying which, and passes for a result where nothing checks it.",
            $line,
            'Return `null` in its place where it means that the one thing asked for doesn\'t exist, and a value that names the failure where it means anything else.',
        ];
    }
}
