<?php

declare(strict_types=1);

namespace Jerowork\GraphqlAttributeSchema\Test\Doubles\RootOutput;

use Jerowork\GraphqlAttributeSchema\Type\Loader\DeferredType;
use Jerowork\GraphqlAttributeSchema\Type\Loader\DeferredTypeLoader;

final readonly class ItemLoader implements DeferredTypeLoader
{
    public function load(array $references): array
    {
        return array_map(
            fn($reference) => new DeferredType($reference, new ItemType((string) $reference)),
            $references,
        );
    }
}
