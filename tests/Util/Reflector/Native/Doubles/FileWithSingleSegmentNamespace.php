<?php

declare(strict_types=1);

namespace GraphqlAttributeSchemaTestDouble;

final readonly class SingleSegmentNamespaceClass {}

enum SingleSegmentNamespaceEnum: string
{
    case A = 'a';
}
