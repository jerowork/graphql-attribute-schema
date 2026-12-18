<?php

declare(strict_types=1);

namespace Jerowork\GraphqlAttributeSchema\Test\Doubles\OptionalList;

use Jerowork\GraphqlAttributeSchema\Attribute\Arg;
use Jerowork\GraphqlAttributeSchema\Attribute\Option\ListType;
use Jerowork\GraphqlAttributeSchema\Attribute\Option\NullableType;
use Jerowork\GraphqlAttributeSchema\Attribute\Query;

final readonly class SearchQuery
{
    #[Query]
    public function search(FilterInputType $filter): FilterResultType
    {
        return new FilterResultType($filter);
    }

    /**
     * @param null|list<StatusEnum> $status
     */
    #[Query]
    public function searchByStatus(
        #[Arg(type: new NullableType(new ListType(StatusEnum::class)))]
        ?array $status = null,
    ): FilterResultType {
        return new FilterResultType(null, $status);
    }

    /**
     * @param list<StatusEnum> $status
     */
    #[Query]
    public function searchByRequiredStatus(
        #[Arg(type: new ListType(StatusEnum::class))]
        array $status,
    ): FilterResultType {
        return new FilterResultType(null, $status);
    }
}
