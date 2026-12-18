<?php

declare(strict_types=1);

namespace Jerowork\GraphqlAttributeSchema\Test\Doubles\CustomConnection;

use Jerowork\GraphqlAttributeSchema\Attribute\Autowire;
use Jerowork\GraphqlAttributeSchema\Attribute\Field;
use Jerowork\GraphqlAttributeSchema\Attribute\Type;
use Jerowork\GraphqlAttributeSchema\Type\Connection\Connection;

#[Type(name: 'PaginatedUsers', description: 'Paginated users')]
final readonly class UserConnection extends Connection
{
    /**
     * @param list<UserType> $nodes
     */
    public function __construct(
        array $nodes,
        bool $hasNextPage,
        ?string $endCursor,
        #[Field(description: 'Applied status filter')]
        public string $status,
    ) {
        parent::__construct($nodes, hasNextPage: $hasNextPage, endCursor: $endCursor);
    }

    #[Field(description: 'Total number of users')]
    public function getTotalCount(#[Autowire] UserCounter $counter): int
    {
        return $counter->count($this->status);
    }
}
