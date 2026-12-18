<?php

declare(strict_types=1);

namespace Jerowork\GraphqlAttributeSchema\Test\Doubles\CustomConnection;

final class UserCounter
{
    public int $calls = 0;

    public function count(string $status): int
    {
        ++$this->calls;

        return $status === 'active' ? 42 : 0;
    }
}
