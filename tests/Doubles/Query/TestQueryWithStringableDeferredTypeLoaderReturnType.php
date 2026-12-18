<?php

declare(strict_types=1);

namespace Jerowork\GraphqlAttributeSchema\Test\Doubles\Query;

use Jerowork\GraphqlAttributeSchema\Attribute\Query;
use Jerowork\GraphqlAttributeSchema\Test\Doubles\Type\Loader\TestTypeLoader;
use Jerowork\GraphqlAttributeSchema\Test\Doubles\Type\TestType;
use Stringable;

final readonly class TestQueryWithStringableDeferredTypeLoaderReturnType
{
    #[Query(type: TestType::class, deferredTypeLoader: TestTypeLoader::class)]
    public function __invoke(): Stringable
    {
        return new class implements Stringable {
            public function __toString(): string
            {
                return 'id';
            }
        };
    }
}
