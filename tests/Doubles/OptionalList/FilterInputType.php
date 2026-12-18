<?php

declare(strict_types=1);

namespace Jerowork\GraphqlAttributeSchema\Test\Doubles\OptionalList;

use Jerowork\GraphqlAttributeSchema\Attribute\Field;
use Jerowork\GraphqlAttributeSchema\Attribute\InputType;
use Jerowork\GraphqlAttributeSchema\Attribute\Option\ListType;
use Jerowork\GraphqlAttributeSchema\Attribute\Option\NullableType;

#[InputType(name: 'FilterInput')]
final readonly class FilterInputType
{
    /**
     * @param null|list<StatusEnum> $status
     * @param null|list<null|StatusEnum> $statusWithNulls
     * @param null|list<TagInputType> $tags
     */
    public function __construct(
        #[Field]
        public bool $isResolved,
        #[Field(type: new NullableType(new ListType(StatusEnum::class)))]
        public ?array $status = null,
        #[Field(type: new NullableType(new ListType(new NullableType(StatusEnum::class))))]
        public ?array $statusWithNulls = null,
        #[Field(type: new NullableType(new ListType(TagInputType::class)))]
        public ?array $tags = null,
    ) {}
}
