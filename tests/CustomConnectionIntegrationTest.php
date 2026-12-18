<?php

declare(strict_types=1);

namespace Jerowork\GraphqlAttributeSchema\Test;

use GraphQL\GraphQL;
use Jerowork\GraphqlAttributeSchema\ParserFactory;
use Jerowork\GraphqlAttributeSchema\SchemaBuilderFactory;
use Jerowork\GraphqlAttributeSchema\Test\Doubles\Container\TestContainer;
use Jerowork\GraphqlAttributeSchema\Test\Doubles\CustomConnection\NoopMutation;
use Jerowork\GraphqlAttributeSchema\Test\Doubles\CustomConnection\UserCounter;
use Jerowork\GraphqlAttributeSchema\Test\Doubles\CustomConnection\UsersQuery;
use Jerowork\GraphqlAttributeSchema\Test\Doubles\CustomConnectionCollision\ItemsQuery;
use Jerowork\GraphqlAttributeSchema\Test\Doubles\CustomConnectionCollision\NoopMutation as CollisionNoopMutation;
use LogicException;
use Override;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;

/**
 * @internal
 */
final class CustomConnectionIntegrationTest extends TestCase
{
    private TestContainer $container;
    private UserCounter $userCounter;

    #[Override]
    protected function setUp(): void
    {
        parent::setUp();

        $this->container = new TestContainer();
        $this->container->set(UsersQuery::class, new UsersQuery());
        $this->container->set(NoopMutation::class, new NoopMutation());
        $this->container->set(UserCounter::class, $this->userCounter = new UserCounter());
    }

    #[Test]
    public function itShouldBuildCustomConnectionType(): void
    {
        $schema = (new SchemaBuilderFactory())->create($this->container)->build(
            (new ParserFactory())->create()->parse(__DIR__ . '/Doubles/CustomConnection'),
        );

        $schema->assertValid();

        AssertSchemaConfig::assertObjectType([
            'name' => 'PaginatedUsers',
            'description' => 'Paginated users',
            'fields' => [
                [
                    'name' => 'edges',
                    'type' => '[UserEdge!]!',
                    'description' => null,
                    'deprecationReason' => null,
                    'args' => [],
                ],
                [
                    'name' => 'pageInfo',
                    'type' => 'PageInfo!',
                    'description' => null,
                    'deprecationReason' => null,
                    'args' => [],
                ],
                [
                    'name' => 'status',
                    'type' => 'String!',
                    'description' => 'Applied status filter',
                    'deprecationReason' => null,
                    'args' => [],
                ],
                [
                    'name' => 'totalCount',
                    'type' => 'Int!',
                    'description' => 'Total number of users',
                    'deprecationReason' => null,
                    'args' => [],
                ],
            ],
        ], $schema->getType('PaginatedUsers'));

        self::assertNull($schema->getType('UserConnection'));
    }

    #[Test]
    public function itShouldResolveCustomConnectionFields(): void
    {
        $schema = (new SchemaBuilderFactory())->create($this->container)->build(
            (new ParserFactory())->create()->parse(__DIR__ . '/Doubles/CustomConnection'),
        );

        $result = GraphQL::executeQuery(
            $schema,
            '{ users(status: "active", first: 2) { totalCount status edges { cursor node { id } } pageInfo { hasNextPage endCursor } } }',
        )->toArray();

        self::assertSame([
            'data' => [
                'users' => [
                    'totalCount' => 42,
                    'status' => 'active',
                    'edges' => [
                        ['cursor' => 'u1', 'node' => ['id' => 'u1']],
                        ['cursor' => 'u2', 'node' => ['id' => 'u2']],
                    ],
                    'pageInfo' => [
                        'hasNextPage' => true,
                        'endCursor' => 'u2',
                    ],
                ],
            ],
        ], $result);

        self::assertSame(1, $this->userCounter->calls);
    }

    #[Test]
    public function itShouldNotResolveCustomConnectionFieldWhenNotRequested(): void
    {
        $schema = (new SchemaBuilderFactory())->create($this->container)->build(
            (new ParserFactory())->create()->parse(__DIR__ . '/Doubles/CustomConnection'),
        );

        $result = GraphQL::executeQuery($schema, '{ users(status: "active") { edges { node { id } } } }')->toArray();

        self::assertArrayNotHasKey('errors', $result);
        self::assertSame(0, $this->userCounter->calls);
    }

    #[Test]
    public function itShouldGuardDuplicateConnectionTypeName(): void
    {
        $container = new TestContainer();
        $container->set(ItemsQuery::class, new ItemsQuery());
        $container->set(CollisionNoopMutation::class, new CollisionNoopMutation());

        self::expectException(LogicException::class);
        self::expectExceptionMessage('Connection type name ItemConnection is used by both');

        (new SchemaBuilderFactory())->create($container)->build(
            (new ParserFactory())->create()->parse(__DIR__ . '/Doubles/CustomConnectionCollision'),
        )->assertValid();
    }
}
