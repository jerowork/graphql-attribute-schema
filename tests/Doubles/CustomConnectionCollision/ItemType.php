<?php

declare(strict_types=1);

namespace Jerowork\GraphqlAttributeSchema\Test\Doubles\CustomConnectionCollision;

use Jerowork\GraphqlAttributeSchema\Attribute\Field;
use Jerowork\GraphqlAttributeSchema\Attribute\Type;

#[Type(name: 'Item')]
final readonly class ItemType
{
    public function __construct(
        #[Field]
        public string $id,
    ) {}
}
