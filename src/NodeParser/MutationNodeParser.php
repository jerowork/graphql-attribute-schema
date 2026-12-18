<?php

declare(strict_types=1);

namespace Jerowork\GraphqlAttributeSchema\NodeParser;

use Generator;
use Jerowork\GraphqlAttributeSchema\Attribute\Mutation;
use Jerowork\GraphqlAttributeSchema\Node\MutationNode;
use Jerowork\GraphqlAttributeSchema\Node\TypeReference\ConnectionTypeReference;
use Jerowork\GraphqlAttributeSchema\NodeParser\Child\MethodArgumentsNodeParser;
use Jerowork\GraphqlAttributeSchema\Type\Connection\Connection;
use Override;
use ReflectionClass;
use ReflectionMethod;
use ReflectionNamedType;
use Stringable;

/**
 * @internal
 */
final readonly class MutationNodeParser implements NodeParser
{
    use RetrieveNameForFieldTrait;
    use GetAttributeTrait;

    private const array ALLOWED_SCALAR_TYPES_FOR_DEFERRED_TYPE_LOADER = ['string', 'int', 'array'];

    public function __construct(
        private TypeReferenceDecider $typeReferenceDecider,
        private MethodArgumentsNodeParser $methodArgumentsNodeParser,
    ) {}

    #[Override]
    public function parse(string $attribute, ReflectionClass $class, ?ReflectionMethod $method): Generator
    {
        if ($attribute !== Mutation::class) {
            return;
        }

        if ($method === null) {
            throw new ParseException('Logic: Missing ReflectionMethod');
        }

        $attribute = $this->getAttribute($method, Mutation::class);
        $returnType = $method->getReturnType();

        $reference = $this->typeReferenceDecider->getTypeReference($returnType, $attribute);

        if ($reference === null) {
            throw ParseException::invalidReturnType($class->getName(), $method->getName());
        }

        // When reference is ConnectionType, the mutation needs to have Connection (or a subclass) as return type
        if ($reference instanceof ConnectionTypeReference) {
            if (!$returnType instanceof ReflectionNamedType || !is_a($returnType->getName(), Connection::class, true)) {
                throw ParseException::invalidConnectionReturnType($class->getName(), $method->getName());
            }
        }

        // When it has a deferred type loader, the return type needs to be an integer, string or Stringable
        if ($attribute->deferredTypeLoader !== null) {
            if ($returnType === null) {
                throw ParseException::missingDeferredTypeLoaderReturnType($class->getName(), $method->getName());
            }

            if ($returnType instanceof ReflectionNamedType
                && $returnType->isBuiltin()
                && !in_array($returnType->getName(), self::ALLOWED_SCALAR_TYPES_FOR_DEFERRED_TYPE_LOADER, true)
            ) {
                throw ParseException::invalidDeferredTypeLoaderReturnType($class->getName(), $method->getName());
            }

            if ($returnType instanceof ReflectionNamedType
                && !$returnType->isBuiltin()
                && !is_a($returnType->getName(), Stringable::class, true)
            ) {
                throw ParseException::invalidDeferredTypeLoaderReturnType($class->getName(), $method->getName());
            }
        }

        yield new MutationNode(
            $class->getName(),
            $this->retrieveNameForField($method, $attribute),
            $attribute->description,
            array_values([...$this->methodArgumentsNodeParser->parse($method)]),
            $reference,
            $method->getName(),
            $attribute->deprecationReason,
            $attribute->deferredTypeLoader,
        );
    }
}
