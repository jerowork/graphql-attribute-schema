<?php

declare(strict_types=1);

namespace Jerowork\GraphqlAttributeSchema\Test\Doubles\Mutation;

use Jerowork\GraphqlAttributeSchema\Attribute\Mutation;
use Jerowork\GraphqlAttributeSchema\Attribute\Option\ConnectionType;
use Jerowork\GraphqlAttributeSchema\Test\Doubles\Type\TestCustomConnection;
use Jerowork\GraphqlAttributeSchema\Test\Doubles\Type\TestType;

final readonly class TestMutationWithCustomConnection
{
    #[Mutation(type: new ConnectionType(TestType::class))]
    public function mutation(): TestCustomConnection
    {
        return new TestCustomConnection([], 0);
    }
}
