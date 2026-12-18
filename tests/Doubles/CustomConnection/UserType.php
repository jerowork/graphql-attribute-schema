<?php

declare(strict_types=1);

namespace Jerowork\GraphqlAttributeSchema\Test\Doubles\CustomConnection;

use Jerowork\GraphqlAttributeSchema\Attribute\Cursor;
use Jerowork\GraphqlAttributeSchema\Attribute\Field;
use Jerowork\GraphqlAttributeSchema\Attribute\Type;

#[Type(name: 'User')]
final readonly class UserType
{
    public function __construct(
        #[Cursor]
        #[Field]
        public string $id,
    ) {}
}
