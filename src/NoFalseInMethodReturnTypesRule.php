<?php

declare(strict_types=1);

namespace IanFlanagan\PhpstanRules\NoFalseInUnionReturnTypes;

use Override;
use PhpParser\Node;
use PHPStan\Analyser\Scope;
use PHPStan\Node\InClassMethodNode;
use PHPStan\Reflection\ClassReflection;
use PHPStan\Rules\Rule;

/**
 * Reports a method whose return type is a union with false. One that overrides or implements a
 * method declared outside the project is left alone, as is one that takes its type from a method
 * reported already.
 *
 * @implements Rule<InClassMethodNode>
 */
final readonly class NoFalseInMethodReturnTypesRule implements Rule
{
    #[Override]
    public function getNodeType(): string
    {
        return InClassMethodNode::class;
    }

    #[Override]
    public function processNode(Node $node, Scope $scope): array
    {
        $name = $node->getOriginalNode()->name;

        if (! FalseUnion::isReturnedBy($node->getMethodReflection()) || self::isDecidedAbove($node->getClassReflection(), $name->toString())) {
            return [];
        }

        return [FalseUnion::error($name)];
    }

    /**
     * Whether a method above this one decides its return type: one declared outside the project, or
     * one that returns a union with false itself, which is reported there
     */
    private static function isDecidedAbove(ClassReflection $class, string $method): bool
    {
        foreach ([...$class->getParents(), ...$class->getInterfaces()] as $ancestor) {
            if (! $ancestor->hasNativeMethod($method)) {
                continue;
            }

            $inherited = $ancestor->getNativeMethod($method);

            // PHP holds no method to a private one
            if ($inherited->isPrivate()) {
                continue;
            }

            if (OutsideCode::declares($inherited->getDeclaringClass()) || FalseUnion::isReturnedBy($inherited->getVariants()[0])) {
                return true;
            }
        }

        return false;
    }
}
