<?php

declare(strict_types=1);

namespace IanFlanagan\PhpstanRules\NoFalseInUnionReturnTypes;

use Override;
use PhpParser\Node;
use PHPStan\Analyser\Scope;
use PHPStan\Node\InFunctionNode;
use PHPStan\Rules\Rule;

/**
 * Reports a function whose return type is a union with false
 *
 * @implements Rule<InFunctionNode>
 */
final readonly class NoFalseInFunctionReturnTypesRule implements Rule
{
    #[Override]
    public function getNodeType(): string
    {
        return InFunctionNode::class;
    }

    #[Override]
    public function processNode(Node $node, Scope $scope): array
    {
        return FalseUnion::isReturnedBy($node->getFunctionReflection()) ? [FalseUnion::error($node->getOriginalNode()->name)] : [];
    }
}
