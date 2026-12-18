<?php

declare(strict_types=1);

namespace Jerowork\GraphqlAttributeSchema\Test\NodeParser;

use DateTimeImmutable;
use Jerowork\GraphqlAttributeSchema\Attribute\Mutation;
use Jerowork\GraphqlAttributeSchema\Attribute\Type;
use Jerowork\GraphqlAttributeSchema\Node\Child\ArgNode;
use Jerowork\GraphqlAttributeSchema\Node\MutationNode;
use Jerowork\GraphqlAttributeSchema\Node\TypeReference\ConnectionTypeReference;
use Jerowork\GraphqlAttributeSchema\Node\TypeReference\ObjectTypeReference;
use Jerowork\GraphqlAttributeSchema\Node\TypeReference\ScalarTypeReference;
use Jerowork\GraphqlAttributeSchema\NodeParser\Child\ArgNodeParser;
use Jerowork\GraphqlAttributeSchema\NodeParser\Child\AutowireNodeParser;
use Jerowork\GraphqlAttributeSchema\NodeParser\Child\EdgeArgsNodeParser;
use Jerowork\GraphqlAttributeSchema\NodeParser\Child\MapContextNodeParser;
use Jerowork\GraphqlAttributeSchema\NodeParser\Child\MethodArgumentsNodeParser;
use Jerowork\GraphqlAttributeSchema\NodeParser\MutationNodeParser;
use Jerowork\GraphqlAttributeSchema\NodeParser\ParseException;
use Jerowork\GraphqlAttributeSchema\NodeParser\TypeReferenceDecider;
use Jerowork\GraphqlAttributeSchema\Test\Doubles\Mutation\TestInvalidMutationWithInvalidConnectionReturnType;
use Jerowork\GraphqlAttributeSchema\Test\Doubles\Mutation\TestInvalidMutationWithInvalidReturnType;
use Jerowork\GraphqlAttributeSchema\Test\Doubles\Mutation\TestMutation;
use Jerowork\GraphqlAttributeSchema\Test\Doubles\Mutation\TestMutationWithCustomConnection;
use Jerowork\GraphqlAttributeSchema\Test\Doubles\Type\TestCustomConnection;
use Jerowork\GraphqlAttributeSchema\Test\Doubles\Type\TestType;
use Override;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;
use ReflectionClass;

/**
 * @internal
 */
final class MutationNodeParserTest extends TestCase
{
    private MutationNodeParser $parser;

    #[Override]
    protected function setUp(): void
    {
        parent::setUp();

        $this->parser = new MutationNodeParser(
            $typeReferenceDecider = new TypeReferenceDecider(),
            new MethodArgumentsNodeParser(
                new MapContextNodeParser(),
                new AutowireNodeParser(),
                new EdgeArgsNodeParser(),
                new ArgNodeParser($typeReferenceDecider),
            ),
        );
    }

    #[Test]
    public function itShouldSupportMutationOnly(): void
    {
        $class = new ReflectionClass(TestInvalidMutationWithInvalidReturnType::class);

        $nodes = iterator_to_array($this->parser->parse(Type::class, $class, $class->getMethod('mutation')));

        self::assertEmpty($nodes);
    }

    #[Test]
    public function itShouldGuardThatMethodHasValidReturnType(): void
    {
        self::expectException(ParseException::class);
        self::expectExceptionMessage('Invalid return type');

        $class = new ReflectionClass(TestInvalidMutationWithInvalidReturnType::class);

        iterator_to_array($this->parser->parse(Mutation::class, $class, $class->getMethod('mutation')));
    }

    #[Test]
    public function itShouldGuardConnectionReturnType(): void
    {
        self::expectException(ParseException::class);
        self::expectExceptionMessage('Invalid return type for connection');

        $class = new ReflectionClass(TestInvalidMutationWithInvalidConnectionReturnType::class);

        iterator_to_array($this->parser->parse(Mutation::class, $class, $class->getMethod('mutation')));
    }

    #[Test]
    public function itShouldParseMutation(): void
    {
        $class = new ReflectionClass(TestMutation::class);

        $nodes = iterator_to_array($this->parser->parse(Mutation::class, $class, $class->getMethod('testMutation')));

        self::assertEquals([new MutationNode(
            TestMutation::class,
            'testMutation',
            'Test mutation',
            [
                new ArgNode(
                    ObjectTypeReference::create(DateTimeImmutable::class),
                    'date',
                    null,
                    'date',
                ),
                new ArgNode(
                    ScalarTypeReference::create('string')->setNullableValue(),
                    'mutationId',
                    'Mutation ID',
                    'id',
                ),
            ],
            ScalarTypeReference::create('string'),
            'testMutation',
            null,
            null,
        )], $nodes);
    }

    #[Test]
    public function itShouldParseMutationWithCustomConnection(): void
    {
        $class = new ReflectionClass(TestMutationWithCustomConnection::class);

        $nodes = iterator_to_array($this->parser->parse(Mutation::class, $class, $class->getMethod('mutation')));

        self::assertCount(1, $nodes);
        self::assertInstanceOf(MutationNode::class, $nodes[0]);
        self::assertTrue($nodes[0]->outputReference->equals(
            ConnectionTypeReference::create(TestType::class, TestCustomConnection::class),
        ));
    }
}
