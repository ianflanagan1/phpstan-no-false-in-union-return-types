<?php

declare(strict_types=1);

namespace IanFlanagan\PhpstanRules\NoFalseInUnionReturnTypes\Tests;

use IanFlanagan\PhpstanRules\NoFalseInUnionReturnTypes\NoFalseInMethodReturnTypesRule;
use Override;
use PHPStan\Rules\Rule;
use PHPStan\Testing\RuleTestCase;

/**
 * @extends RuleTestCase<NoFalseInMethodReturnTypesRule>
 */
final class NoFalseInMethodReturnTypesRuleTest extends RuleTestCase
{
    public function test_a_method_that_returns_false_beside_another_type_is_reported_where_its_type_is_decided(): void
    {
        $this->analyse([__DIR__ . '/data/reported.php'], [
            self::falseUnion(13, 'find'),
            self::falseUnion(15, 'nullable'),
            self::falseUnion(20, 'several'),
            self::falseUnion(22, 'make'),
            self::falseUnion(32, 'generic'),
            self::falseUnion(40, 'documented'),
            self::falseUnion(48, 'conditional'),
            self::falseUnion(74, 'find'),
            self::falseUnion(82, 'find'),
            self::falseUnion(90, 'find'),
            self::falseUnion(113, 'of'),
            self::falseUnion(122, 'find'),
        ]);
    }

    public function test_a_traits_method_is_reported_where_a_class_uses_it(): void
    {
        $this->analyse([__DIR__ . '/data/trait.php'], [
            self::falseUnion(9, 'look'),
        ]);
    }

    public function test_null_a_boolean_and_a_type_declared_outside_the_project_are_allowed(): void
    {
        $this->analyse([__DIR__ . '/data/allowed.php'], []);
    }

    #[Override]
    public static function getAdditionalConfigFiles(): array
    {
        return [__DIR__ . '/../rules.neon'];
    }

    #[Override]
    protected function getRule(): Rule
    {
        return self::getContainer()->getByType(NoFalseInMethodReturnTypesRule::class);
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
