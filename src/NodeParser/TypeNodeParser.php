<?php

declare(strict_types=1);

namespace Jerowork\GraphqlAttributeSchema\NodeParser;

use Generator;
use Jerowork\GraphqlAttributeSchema\Attribute\Type;
use Jerowork\GraphqlAttributeSchema\Node\Child\FieldNode;
use Jerowork\GraphqlAttributeSchema\Node\TypeNode;
use Jerowork\GraphqlAttributeSchema\NodeParser\Child\ClassFieldsNodeParser;
use Jerowork\GraphqlAttributeSchema\NodeParser\Child\CursorNodeParser;
use Jerowork\GraphqlAttributeSchema\Type\Connection\Connection;
use Override;
use ReflectionClass;
use ReflectionMethod;

/**
 * @internal
 */
final readonly class TypeNodeParser implements NodeParser
{
    use RetrieveNameForTypeTrait;
    use GetAttributeTrait;
    use GetInterfaceTypesTrait;

    private const array RESERVED_CONNECTION_FIELD_NAMES = ['edges', 'pageInfo'];

    public function __construct(
        private ClassFieldsNodeParser $classFieldsNodeParser,
        private CursorNodeParser $cursorNodeParser,
    ) {}

    #[Override]
    public function parse(string $attribute, ReflectionClass $class, ?ReflectionMethod $method): Generator
    {
        if ($attribute !== Type::class) {
            return;
        }

        $attribute = $this->getAttribute($class, Type::class);
        $fieldNodes = $this->classFieldsNodeParser->parse($class);
        $interfaceTypes = $this->getInterfaceTypes($class);

        if ($class->isSubclassOf(Connection::class)) {
            $this->guardCustomConnection($class->getName(), $fieldNodes, $interfaceTypes);
        }

        yield new TypeNode(
            $class->getName(),
            $this->retrieveNameForType($class, $attribute),
            $attribute->description,
            $fieldNodes,
            $this->cursorNodeParser->parse($class),
            $interfaceTypes,
        );
    }

    /**
     * @param list<FieldNode> $fieldNodes
     * @param list<class-string> $interfaceTypes
     *
     * @throws ParseException
     */
    private function guardCustomConnection(string $className, array $fieldNodes, array $interfaceTypes): void
    {
        foreach ($fieldNodes as $fieldNode) {
            if (in_array($fieldNode->name, self::RESERVED_CONNECTION_FIELD_NAMES, true)) {
                throw ParseException::reservedConnectionFieldName($className, $fieldNode->name);
            }
        }

        // Interface implementations are eagerly built as plain object types (without edges and pageInfo)
        if ($interfaceTypes !== []) {
            throw ParseException::connectionCannotImplementInterface($className);
        }
    }
}
