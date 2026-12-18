<?php

declare(strict_types=1);

namespace Jerowork\GraphqlAttributeSchema\Test\Doubles\OptionalList;

use Jerowork\GraphqlAttributeSchema\Attribute\Enum;

#[Enum(name: 'Status')]
enum StatusEnum: string
{
    case Open = 'open';
    case Closed = 'closed';
}
