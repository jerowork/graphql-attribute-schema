<?php

declare(strict_types=1);

namespace Jerowork\GraphqlAttributeSchema\Test\Doubles\CustomConnection;

use Jerowork\GraphqlAttributeSchema\Attribute\Option\ConnectionType;
use Jerowork\GraphqlAttributeSchema\Attribute\Query;
use Jerowork\GraphqlAttributeSchema\Type\Connection\EdgeArgs;

final readonly class UsersQuery
{
    #[Query(type: new ConnectionType(UserType::class))]
    public function users(string $status, EdgeArgs $edgeArgs): UserConnection
    {
        return new UserConnection([new UserType('u1'), new UserType('u2')], true, 'u2', $status);
    }
}
