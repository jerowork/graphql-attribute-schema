<?php

declare(strict_types=1);

namespace Jerowork\GraphqlAttributeSchema\Test;

use GraphQL\GraphQL;
use GraphQL\Type\Schema;
use Jerowork\GraphqlAttributeSchema\ParserFactory;
use Jerowork\GraphqlAttributeSchema\SchemaBuilderFactory;
use Jerowork\GraphqlAttributeSchema\Test\Doubles\Container\TestContainer;
use Jerowork\GraphqlAttributeSchema\Test\Doubles\OptionalList\NoopMutation;
use Jerowork\GraphqlAttributeSchema\Test\Doubles\OptionalList\SearchQuery;
use Override;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;

/**
 * @internal
 */
final class OptionalListIntegrationTest extends TestCase
{
    private Schema $schema;

    #[Override]
    protected function setUp(): void
    {
        parent::setUp();

        $container = new TestContainer();
        $container->set(SearchQuery::class, new SearchQuery());
        $container->set(NoopMutation::class, new NoopMutation());

        $this->schema = (new SchemaBuilderFactory())->create($container)->build(
            (new ParserFactory())->create()->parse(__DIR__ . '/Doubles/OptionalList'),
        );
    }

    /**
     * @param array<string, mixed> $expectedData
     */
    #[DataProvider('provideQueries')]
    #[Test]
    public function itShouldResolveOptionalLists(string $query, array $expectedData): void
    {
        self::assertSame(['data' => $expectedData], GraphQL::executeQuery($this->schema, $query)->toArray());
    }

    /**
     * @return iterable<string, array{string, array<string, mixed>}>
     */
    public static function provideQueries(): iterable
    {
        yield 'input: optional lists absent' => [
            '{ search(filter: {isResolved: false}) { status statusWithNulls tagNames } }',
            ['search' => ['status' => null, 'statusWithNulls' => null, 'tagNames' => null]],
        ];

        yield 'input: optional lists null' => [
            '{ search(filter: {isResolved: false, status: null, statusWithNulls: null, tags: null}) { status statusWithNulls tagNames } }',
            ['search' => ['status' => null, 'statusWithNulls' => null, 'tagNames' => null]],
        ];

        yield 'input: enum list present, other optional lists absent' => [
            '{ search(filter: {isResolved: false, status: [open, closed]}) { status statusWithNulls tagNames } }',
            ['search' => ['status' => ['open', 'closed'], 'statusWithNulls' => null, 'tagNames' => null]],
        ];

        yield 'input: enum list with null item' => [
            '{ search(filter: {isResolved: false, statusWithNulls: [open, null]}) { statusWithNulls } }',
            ['search' => ['statusWithNulls' => ['open', null]]],
        ];

        yield 'input: input object list present' => [
            '{ search(filter: {isResolved: false, tags: [{name: "a"}, {name: "b"}]}) { tagNames } }',
            ['search' => ['tagNames' => ['a', 'b']]],
        ];

        yield 'arg: optional enum list absent' => [
            '{ searchByStatus { argStatus } }',
            ['searchByStatus' => ['argStatus' => null]],
        ];

        yield 'arg: optional enum list null' => [
            '{ searchByStatus(status: null) { argStatus } }',
            ['searchByStatus' => ['argStatus' => null]],
        ];

        yield 'arg: optional enum list present' => [
            '{ searchByStatus(status: [closed]) { argStatus } }',
            ['searchByStatus' => ['argStatus' => ['closed']]],
        ];

        yield 'arg: required enum list present' => [
            '{ searchByRequiredStatus(status: [open]) { argStatus } }',
            ['searchByRequiredStatus' => ['argStatus' => ['open']]],
        ];
    }

    #[Test]
    public function itShouldRequireNonNullList(): void
    {
        $result = GraphQL::executeQuery($this->schema, '{ searchByRequiredStatus { argStatus } }')->toArray();

        self::assertArrayNotHasKey('data', $result);
        self::assertIsArray($result['errors'] ?? null);
        self::assertSame(
            'Field "searchByRequiredStatus" argument "status" of type "[Status!]!" is required but not provided.',
            $result['errors'][0]['message'] ?? null,
        );
    }
}
