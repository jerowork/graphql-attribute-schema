<?php

declare(strict_types=1);

namespace Jerowork\GraphqlAttributeSchema\Test\Doubles\Type;

use Jerowork\GraphqlAttributeSchema\Attribute\Field;
use Jerowork\GraphqlAttributeSchema\Attribute\Type;
use Jerowork\GraphqlAttributeSchema\Type\Connection\Connection;

#[Type]
final readonly class TestCustomConnectionWithReservedField extends Connection
{
    #[Field]
    public function edges(): int
    {
        return 0;
    }
}
