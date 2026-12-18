<?php

declare(strict_types=1);

namespace Jerowork\GraphqlAttributeSchema\Test\Doubles\Query;

use Jerowork\GraphqlAttributeSchema\Attribute\Option\ConnectionType;
use Jerowork\GraphqlAttributeSchema\Attribute\Option\NullableType;
use Jerowork\GraphqlAttributeSchema\Attribute\Query;
use Jerowork\GraphqlAttributeSchema\Test\Doubles\Type\TestCustomConnection;
use Jerowork\GraphqlAttributeSchema\Test\Doubles\Type\TestType;

final readonly class TestQueryWithCustomConnection
{
    #[Query(type: new ConnectionType(TestType::class))]
    public function __invoke(): TestCustomConnection
    {
        return new TestCustomConnection([], 0);
    }

    #[Query(type: new NullableType(new ConnectionType(TestType::class)))]
    public function nullable(bool $found): ?TestCustomConnection
    {
        return $found ? new TestCustomConnection([], 0) : null;
    }
}
