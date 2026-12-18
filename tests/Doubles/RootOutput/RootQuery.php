<?php

declare(strict_types=1);

namespace Jerowork\GraphqlAttributeSchema\Test\Doubles\RootOutput;

use Jerowork\GraphqlAttributeSchema\Attribute\Option\ListType;
use Jerowork\GraphqlAttributeSchema\Attribute\Query;

final readonly class RootQuery
{
    public function __construct(
        private ?StatusEnum $nullableStatus = null,
        private bool $itemIsOther = false,
    ) {}

    #[Query]
    public function status(): StatusEnum
    {
        return StatusEnum::Open;
    }

    /**
     * @return list<StatusEnum>
     */
    #[Query(type: new ListType(StatusEnum::class))]
    public function statuses(): array
    {
        return [StatusEnum::Open, StatusEnum::Closed];
    }

    #[Query]
    public function nullableStatus(): ?StatusEnum
    {
        return $this->nullableStatus;
    }

    #[Query]
    public function item(): ItemType|OtherType
    {
        return $this->itemIsOther ? new OtherType('item') : new ItemType('item');
    }

    #[Query(type: ItemType::class, deferredTypeLoader: ItemLoader::class)]
    public function deferredItem(): string
    {
        return 'deferred';
    }
}
