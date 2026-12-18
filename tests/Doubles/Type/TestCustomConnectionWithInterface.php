<?php

declare(strict_types=1);

namespace Jerowork\GraphqlAttributeSchema\Test\Doubles\Type;

use Jerowork\GraphqlAttributeSchema\Attribute\Type;
use Jerowork\GraphqlAttributeSchema\Test\Doubles\InterfaceType\TestInterfaceType;
use Jerowork\GraphqlAttributeSchema\Type\Connection\Connection;

#[Type]
final readonly class TestCustomConnectionWithInterface extends Connection implements TestInterfaceType
{
    public function getId(): int
    {
        return 1;
    }

    public function getName(): ?string
    {
        return null;
    }

    public function cursor(): ?string
    {
        return null;
    }
}
