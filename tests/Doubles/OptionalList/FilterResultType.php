<?php

declare(strict_types=1);

namespace Jerowork\GraphqlAttributeSchema\Test\Doubles\OptionalList;

use Jerowork\GraphqlAttributeSchema\Attribute\Field;
use Jerowork\GraphqlAttributeSchema\Attribute\Option\ListType;
use Jerowork\GraphqlAttributeSchema\Attribute\Option\NullableType;
use Jerowork\GraphqlAttributeSchema\Attribute\Option\ScalarType;
use Jerowork\GraphqlAttributeSchema\Attribute\Type;

#[Type(name: 'FilterResult')]
final readonly class FilterResultType
{
    /**
     * @param null|list<StatusEnum> $argStatus
     */
    public function __construct(
        private ?FilterInputType $filter,
        private ?array $argStatus = null,
    ) {}

    /**
     * @return null|list<StatusEnum>
     */
    #[Field(type: new NullableType(new ListType(StatusEnum::class)))]
    public function getStatus(): ?array
    {
        return $this->filter?->status;
    }

    /**
     * @return null|list<null|StatusEnum>
     */
    #[Field(type: new NullableType(new ListType(new NullableType(StatusEnum::class))))]
    public function getStatusWithNulls(): ?array
    {
        return $this->filter?->statusWithNulls;
    }

    /**
     * @return null|list<string>
     */
    #[Field(type: new NullableType(new ListType(ScalarType::String)))]
    public function getTagNames(): ?array
    {
        if ($this->filter?->tags === null) {
            return null;
        }

        return array_map(fn(TagInputType $tag) => $tag->name, $this->filter->tags);
    }

    /**
     * @return null|list<StatusEnum>
     */
    #[Field(type: new NullableType(new ListType(StatusEnum::class)))]
    public function getArgStatus(): ?array
    {
        return $this->argStatus;
    }
}
