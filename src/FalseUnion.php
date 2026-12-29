<?php

declare(strict_types=1);

namespace IanFlanagan\PhpstanRules\NoFalseInUnionReturnTypes;

use PhpParser\Node\Identifier;
use PHPStan\Reflection\ExtendedParametersAcceptor;
use PHPStan\Rules\IdentifierRuleError;
use PHPStan\Rules\RuleErrorBuilder;
use PHPStan\Type\Generic\TemplateType;
use PHPStan\Type\Type;
use PHPStan\Type\TypeCombinator;
use PHPStan\Type\UnionType;

/**
 * Tells a return type that sets false aside beside a result, such as `Order|false`
 */
final readonly class FalseUnion
{
    private function __construct()
    {
    }

    /**
     * Whether a function's return type is one, as PHPDoc and the native type give it together or as
     * the native type alone does
     */
    public static function isReturnedBy(ExtendedParametersAcceptor $function): bool
    {
        return self::is($function->getReturnType()) || self::is($function->getNativeReturnType());
    }

    public static function error(Identifier $name): IdentifierRuleError
    {
        return RuleErrorBuilder::message(sprintf(
            '`%s()` returns `false` beside another type, so its `false` stands for a failure without saying which, and passes for a result where nothing checks it.',
            $name->toString(),
        ))
            ->identifier('noFalseInUnionReturnTypes.return')
            ->line($name->getStartLine())
            ->tip('Return `null` in its place where it means that the one thing asked for doesn\'t exist, and a value that names the failure where it means anything else.')
            ->build();
    }

    /**
     * Whether it is false beside another type that isn't null. A boolean isn't one, nor is a template
     * type, since each call decides what it is.
     */
    private static function is(Type $declared): bool
    {
        $type = TypeCombinator::removeNull($declared);

        if (! $type instanceof UnionType || $type instanceof TemplateType) {
            return false;
        }

        foreach ($type->getTypes() as $member) {
            if ($member->isFalse()->yes()) {
                return true;
            }
        }

        return false;
    }
}
