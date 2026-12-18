<?php

declare(strict_types=1);

namespace Jerowork\GraphqlAttributeSchema\Test\Doubles\Query;

use Jerowork\GraphqlAttributeSchema\Attribute\Query;
use Jerowork\GraphqlAttributeSchema\Test\Doubles\Type\TestCustomConnection;

final readonly class TestInvalidQueryWithConnectionWithoutConnectionType
{
    #[Query]
    public function __invoke(): TestCustomConnection
    {
        return new TestCustomConnection([], 0);
    }
}
