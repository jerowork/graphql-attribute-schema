<?php

declare(strict_types=1);

namespace Jerowork\GraphqlAttributeSchema\Resolver\Type;

use Closure;
use GraphQL\Type\Definition\NullableType;
use GraphQL\Type\Definition\Type;
use Jerowork\GraphqlAttributeSchema\Node\Child\ArgNode;
use Jerowork\GraphqlAttributeSchema\Node\Child\ArgumentNode;
use Jerowork\GraphqlAttributeSchema\Node\Child\FieldNode;
use Jerowork\GraphqlAttributeSchema\Node\TypeReference\ListableTypeReference;
use Jerowork\GraphqlAttributeSchema\Node\TypeReference\TypeReference;
use Override;

/**
 * @internal
 */
final readonly class ListAndNullableTypeResolverDecorator implements TypeResolver
{
    public function __construct(
        private TypeResolver $typeResolver,
    ) {}

    #[Override]
    public function setTypeResolverSelector(TypeResolverSelector $typeResolverSelector): void
    {
        $this->typeResolver->setTypeResolverSelector($typeResolverSelector);
    }

    #[Override]
    public function getTypeResolverSelector(): TypeResolverSelector
    {
        return $this->typeResolver->getTypeResolverSelector();
    }

    #[Override]
    public function supports(TypeReference $reference): bool
    {
        return $this->typeResolver->supports($reference);
    }

    #[Override]
    public function createType(TypeReference $reference): Type
    {
        $type = $this->typeResolver->createType($reference);

        if (!$reference->isValueNullable()) {
            /** @var Type&NullableType $nullableType */
            $nullableType = $type;
            $type = Type::nonNull($nullableType);
        }

        if ($reference instanceof ListableTypeReference && $reference->isList()) {
            $type = Type::listOf($type);

            if (!$reference->isListNullable()) {
                $type = Type::nonNull($type);
            }
        }

        return $type;
    }

    /**
     * A list that resolves to null is passed as null, the inner resolver only handles present lists.
     * Nullability is enforced by GraphQL (completing a non-null field with null errors).
     */
    #[Override]
    public function resolve(TypeReference $reference, Closure $callback): mixed
    {
        if ($reference instanceof ListableTypeReference && $reference->isList()) {
            $value = $callback();

            if ($value === null) {
                return null;
            }

            return $this->typeResolver->resolve($reference, fn() => $value);
        }

        return $this->typeResolver->resolve($reference, $callback);
    }

    /**
     * A list that is absent or null in the input is passed as null, the inner resolver only handles present lists.
     * Nullability is enforced by GraphQL validation (a non-null list cannot be absent or null).
     */
    #[Override]
    public function abstract(ArgumentNode|FieldNode $node, array $args): mixed
    {
        if (($node instanceof ArgNode || $node instanceof FieldNode)
            && $node->reference instanceof ListableTypeReference
            && $node->reference->isList()
            && ($args[$node->name] ?? null) === null
        ) {
            return null;
        }

        return $this->typeResolver->abstract($node, $args);
    }
}
