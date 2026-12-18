<?php

declare(strict_types=1);

namespace Jerowork\GraphqlAttributeSchema\Test\Doubles\RootOutput;

use Jerowork\GraphqlAttributeSchema\Attribute\Mutation;

final readonly class RootMutation
{
    #[Mutation]
    public function closeStatus(StatusEnum $status): StatusEnum
    {
        return $status === StatusEnum::Open ? StatusEnum::Closed : StatusEnum::Open;
    }
}
