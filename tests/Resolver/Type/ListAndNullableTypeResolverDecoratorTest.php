<?php

declare(strict_types=1);

namespace Jerowork\GraphqlAttributeSchema\Test\Resolver\Type;

use Jerowork\GraphqlAttributeSchema\Ast;
use Jerowork\GraphqlAttributeSchema\AstContainer;
use Jerowork\GraphqlAttributeSchema\Node\Child\ArgNode;
use Jerowork\GraphqlAttributeSchema\Node\Child\FieldNode;
use Jerowork\GraphqlAttributeSchema\Node\Child\FieldNodeType;
use Jerowork\GraphqlAttributeSchema\Node\EnumNode;
use Jerowork\GraphqlAttributeSchema\Node\TypeReference\ObjectTypeReference;
use Jerowork\GraphqlAttributeSchema\Resolver\Type\EnumTypeResolver;
use Jerowork\GraphqlAttributeSchema\Resolver\Type\ListAndNullableTypeResolverDecorator;
use Jerowork\GraphqlAttributeSchema\Test\Doubles\Enum\TestEnumType;
use Override;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;

/**
 * @internal
 */
final class ListAndNullableTypeResolverDecoratorTest extends TestCase
{
    private ListAndNullableTypeResolverDecorator $resolver;

    #[Override]
    protected function setUp(): void
    {
        parent::setUp();

        $astContainer = new AstContainer();
        $astContainer->setAst(new Ast(
            new EnumNode(TestEnumType::class, 'TestEnum', null, []),
        ));

        $this->resolver = new ListAndNullableTypeResolverDecorator(new EnumTypeResolver($astContainer));
    }

    #[Test]
    public function itShouldAbstractAbsentListAsNull(): void
    {
        self::assertNull($this->resolver->abstract($this->createListFieldNode(), []));
    }

    #[Test]
    public function itShouldAbstractNullListAsNull(): void
    {
        self::assertNull($this->resolver->abstract($this->createListFieldNode(), ['enums' => null]));
    }

    #[Test]
    public function itShouldAbstractAbsentListArgAsNull(): void
    {
        $node = new ArgNode(ObjectTypeReference::create(TestEnumType::class)->setList()->setNullableList(), 'enums', null, 'enums');

        self::assertNull($this->resolver->abstract($node, []));
    }

    #[Test]
    public function itShouldAbstractPresentList(): void
    {
        self::assertSame(
            [TestEnumType::A, TestEnumType::B],
            $this->resolver->abstract($this->createListFieldNode(), ['enums' => ['a', 'b']]),
        );
    }

    #[Test]
    public function itShouldResolveNullListAsNull(): void
    {
        self::assertNull($this->resolver->resolve(
            ObjectTypeReference::create(TestEnumType::class)->setList()->setNullableList(),
            fn() => null,
        ));
    }

    #[Test]
    public function itShouldResolvePresentList(): void
    {
        self::assertSame(['a', 'b'], $this->resolver->resolve(
            ObjectTypeReference::create(TestEnumType::class)->setList()->setNullableList(),
            fn() => [TestEnumType::A, TestEnumType::B],
        ));
    }

    private function createListFieldNode(): FieldNode
    {
        return new FieldNode(
            ObjectTypeReference::create(TestEnumType::class)->setList()->setNullableList(),
            'enums',
            null,
            [],
            FieldNodeType::Property,
            null,
            'enums',
            null,
            null,
        );
    }
}
