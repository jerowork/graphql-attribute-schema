<?php

declare(strict_types=1);

namespace Jerowork\GraphqlAttributeSchema\Test\Doubles\RootOutput;

use Jerowork\GraphqlAttributeSchema\Attribute\Field;
use Jerowork\GraphqlAttributeSchema\Attribute\Type;

#[Type(name: 'Item')]
final readonly class ItemType
{
    public function __construct(
        #[Field]
        public string $id,
    ) {}

    #[Field]
    public function getStatus(): StatusEnum
    {
        return StatusEnum::Closed;
    }

    #[Field]
    public function getRelated(): ItemType|OtherType
    {
        return $this->id === 'related' ? $this : new OtherType('related');
    }
}
