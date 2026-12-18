<?php

declare(strict_types=1);

namespace Jerowork\GraphqlAttributeSchema\Test\Doubles\RootOutput;

use Jerowork\GraphqlAttributeSchema\Attribute\Field;
use Jerowork\GraphqlAttributeSchema\Attribute\Type;

#[Type(name: 'Other')]
final readonly class OtherType
{
    public function __construct(
        #[Field]
        public string $name,
    ) {}
}
