<?php

declare(strict_types=1);

namespace Jerowork\GraphqlAttributeSchema\Test\Doubles\CustomConnectionCollision;

use Jerowork\GraphqlAttributeSchema\Attribute\Field;
use Jerowork\GraphqlAttributeSchema\Attribute\Type;
use Jerowork\GraphqlAttributeSchema\Type\Connection\Connection;

/**
 * Same name as the default connection name for ItemType.
 */
#[Type(name: 'ItemConnection')]
final readonly class ItemConnection extends Connection
{
    #[Field]
    public function getTotalCount(): int
    {
        return 0;
    }
}
