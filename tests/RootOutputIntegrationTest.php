<?php

declare(strict_types=1);

namespace Jerowork\GraphqlAttributeSchema\Test;

use GraphQL\GraphQL;
use GraphQL\Type\Schema;
use Jerowork\GraphqlAttributeSchema\ParserFactory;
use Jerowork\GraphqlAttributeSchema\SchemaBuilderFactory;
use Jerowork\GraphqlAttributeSchema\Test\Doubles\Container\TestContainer;
use Jerowork\GraphqlAttributeSchema\Test\Doubles\RootOutput\ItemLoader;
use Jerowork\GraphqlAttributeSchema\Test\Doubles\RootOutput\RootMutation;
use Jerowork\GraphqlAttributeSchema\Test\Doubles\RootOutput\RootQuery;
use Override;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;

/**
 * @internal
 */
final class RootOutputIntegrationTest extends TestCase
{
    private Schema $schema;

    #[Override]
    protected function setUp(): void
    {
        parent::setUp();

        $container = new TestContainer();
        $container->set(RootQuery::class, new RootQuery());
        $container->set(RootMutation::class, new RootMutation());
        $container->set(ItemLoader::class, new ItemLoader());

        $this->schema = (new SchemaBuilderFactory())->create($container)->build(
            (new ParserFactory())->create()->parse(__DIR__ . '/Doubles/RootOutput'),
        );
    }

    /**
     * @param array<string, mixed> $expectedData
     */
    #[DataProvider('provideQueries')]
    #[Test]
    public function itShouldResolveRootOutput(string $query, array $expectedData): void
    {
        self::assertSame(['data' => $expectedData], GraphQL::executeQuery($this->schema, $query)->toArray());
    }

    /**
     * @return iterable<string, array{string, array<string, mixed>}>
     */
    public static function provideQueries(): iterable
    {
        yield 'query: enum is serialized by value' => [
            '{ status }',
            ['status' => 'open'],
        ];

        yield 'query: list of enums is serialized by value' => [
            '{ statuses }',
            ['statuses' => ['open', 'closed']],
        ];

        yield 'query: nullable enum' => [
            '{ nullableStatus }',
            ['nullableStatus' => null],
        ];

        yield 'mutation: enum is serialized by value' => [
            'mutation { closeStatus(status: open) }',
            ['closeStatus' => 'closed'],
        ];

        yield 'query: union' => [
            '{ item { ... on Item { id status } } }',
            ['item' => ['id' => 'item', 'status' => 'closed']],
        ];

        yield 'field: union' => [
            '{ item { ... on Item { related { ... on Other { name } } } } }',
            ['item' => ['related' => ['name' => 'related']]],
        ];

        yield 'query: deferred type loader' => [
            '{ deferredItem { id } }',
            ['deferredItem' => ['id' => 'deferred']],
        ];
    }
}
