<?php

declare(strict_types=1);

namespace Jerowork\GraphqlAttributeSchema\Test\Doubles\CustomConnectionCollision;

use Jerowork\GraphqlAttributeSchema\Attribute\Option\ConnectionType;
use Jerowork\GraphqlAttributeSchema\Attribute\Query;
use Jerowork\GraphqlAttributeSchema\Type\Connection\Connection;
use Jerowork\GraphqlAttributeSchema\Type\Connection\EdgeArgs;

final readonly class ItemsQuery
{
    #[Query(type: new ConnectionType(ItemType::class))]
    public function items(EdgeArgs $edgeArgs): Connection
    {
        return new Connection([]);
    }

    #[Query(type: new ConnectionType(ItemType::class))]
    public function customItems(EdgeArgs $edgeArgs): ItemConnection
    {
        return new ItemConnection([]);
    }
}
