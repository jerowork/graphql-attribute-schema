<?php

declare(strict_types=1);

namespace Jerowork\GraphqlAttributeSchema\Resolver\Type;

use Closure;
use GraphQL\Type\Definition\NullableType;
use GraphQL\Type\Definition\ObjectType;
use GraphQL\Type\Definition\Type;
use Jerowork\GraphqlAttributeSchema\AstContainer;
use Jerowork\GraphqlAttributeSchema\Node\Child\ArgumentNode;
use Jerowork\GraphqlAttributeSchema\Node\Child\FieldNode;
use Jerowork\GraphqlAttributeSchema\Node\InterfaceTypeNode;
use Jerowork\GraphqlAttributeSchema\Node\TypeNode;
use Jerowork\GraphqlAttributeSchema\Node\TypeReference\ConnectionTypeReference;
use Jerowork\GraphqlAttributeSchema\Node\TypeReference\ObjectTypeReference;
use Jerowork\GraphqlAttributeSchema\Node\TypeReference\TypeReference;
use Jerowork\GraphqlAttributeSchema\Resolver\BuiltTypesRegistry;
use Jerowork\GraphqlAttributeSchema\Resolver\Type\Connection\EdgeTypeResolver;
use Jerowork\GraphqlAttributeSchema\Resolver\Type\Connection\PageInfoTypeResolver;
use Jerowork\GraphqlAttributeSchema\Resolver\Type\Field\FieldResolver;
use Jerowork\GraphqlAttributeSchema\Type\Connection\Connection;
use LogicException;
use Override;

/**
 * @internal
 */
final class ConnectionTypeResolver implements TypeResolver
{
    use TypeResolverSelectorAwareTrait;
    use GetNodeFromReferenceTrait;

    /**
     * @var array<string, string> Connection type name => node class and connection class it was built for
     */
    private array $builtConnections = [];

    public function __construct(
        private readonly AstContainer $astContainer,
        private readonly BuiltTypesRegistry $builtTypesRegistry,
        private readonly PageInfoTypeResolver $pageInfoTypeResolver,
        private readonly EdgeTypeResolver $edgeTypeResolver,
        private readonly FieldResolver $fieldResolver,
    ) {}

    #[Override]
    public function supports(TypeReference $reference): bool
    {
        return $reference instanceof ConnectionTypeReference;
    }

    #[Override]
    public function createType(TypeReference $reference): Type
    {
        try {
            $node = $this->getNodeFromReference($reference, $this->astContainer->getAst(), TypeNode::class);
        } catch (LogicException) {
            $node = $this->getNodeFromReference($reference, $this->astContainer->getAst(), InterfaceTypeNode::class);
        }

        if (!$reference instanceof ConnectionTypeReference) {
            throw new LogicException('Reference is not a ConnectionTypeReference');
        }

        // A custom Connection subclass provides the name, description and additional fields
        $connectionNode = $reference->connectionClassName !== null
            ? $this->getNodeFromReference(ObjectTypeReference::create($reference->connectionClassName), $this->astContainer->getAst(), TypeNode::class)
            : null;

        $connectionName = $connectionNode->name ?? sprintf('%sConnection', $node->name);

        $this->guardUniqueConnectionName($connectionName, $node->getClassName(), $reference->connectionClassName);

        if ($this->builtTypesRegistry->hasType($connectionName)) {
            return $this->builtTypesRegistry->getType($connectionName);
        }

        /** @var Type&NullableType $pageInfo */
        $pageInfo = $this->pageInfoTypeResolver->createPageInfo();

        $connection = new ObjectType([
            'name' => $connectionName,
            'description' => $connectionNode?->description,
            'fields' => fn() => [
                [
                    'name' => 'edges',
                    'type' => fn() => Type::nonNull(Type::listOf(
                        $this->edgeTypeResolver->createEdgeType($reference, $node, $this->getTypeResolverSelector()),
                    )),
                    'resolve' => fn(Connection $connection) => $connection,
                ],
                [
                    'name' => 'pageInfo',
                    'type' => Type::nonNull($pageInfo),
                    'resolve' => fn(Connection $connection) => [
                        'hasPreviousPage' => $connection->hasPreviousPage,
                        'hasNextPage' => $connection->hasNextPage,
                        'startCursor' => $connection->startCursor,
                        'endCursor' => $connection->endCursor,
                    ],
                ],
                ...($connectionNode !== null ? $this->fieldResolver->getFields($connectionNode->fieldNodes, $this->getTypeResolverSelector()) : []),
            ],
        ]);

        $this->builtTypesRegistry->addType($connectionName, $connection);

        return $connection;
    }

    /**
     * Two different connections resolving to the same type name would result in an invalid schema.
     */
    private function guardUniqueConnectionName(string $connectionName, string $nodeClassName, ?string $connectionClassName): void
    {
        $builtFor = sprintf('%s (%s)', $connectionClassName ?? Connection::class, $nodeClassName);

        $this->builtConnections[$connectionName] ??= $builtFor;

        if ($this->builtConnections[$connectionName] !== $builtFor) {
            throw new LogicException(sprintf(
                'Connection type name %s is used by both %s and %s',
                $connectionName,
                $this->builtConnections[$connectionName],
                $builtFor,
            ));
        }
    }

    #[Override]
    public function resolve(TypeReference $reference, Closure $callback): mixed
    {
        return $callback($reference);
    }

    #[Override]
    public function abstract(ArgumentNode|FieldNode $node, array $args): mixed
    {
        throw new LogicException('ConnectionType does not need to abstract');
    }
}
