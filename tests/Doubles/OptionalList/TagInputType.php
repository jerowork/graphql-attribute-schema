<?php

declare(strict_types=1);

namespace Jerowork\GraphqlAttributeSchema\Test\Doubles\OptionalList;

use Jerowork\GraphqlAttributeSchema\Attribute\Field;
use Jerowork\GraphqlAttributeSchema\Attribute\InputType;

#[InputType(name: 'TagInput')]
final readonly class TagInputType
{
    public function __construct(
        #[Field]
        public string $name,
    ) {}
}
