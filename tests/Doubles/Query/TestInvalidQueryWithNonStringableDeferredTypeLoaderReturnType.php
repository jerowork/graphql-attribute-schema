<?php

declare(strict_types=1);

namespace Jerowork\GraphqlAttributeSchema\Test\Doubles\Query;

use DateTimeImmutable;
use Jerowork\GraphqlAttributeSchema\Attribute\Query;
use Jerowork\GraphqlAttributeSchema\Test\Doubles\Type\Loader\TestTypeLoader;
use Jerowork\GraphqlAttributeSchema\Test\Doubles\Type\TestType;

final readonly class TestInvalidQueryWithNonStringableDeferredTypeLoaderReturnType
{
    #[Query(type: TestType::class, deferredTypeLoader: TestTypeLoader::class)]
    public function __invoke(): DateTimeImmutable
    {
        return new DateTimeImmutable();
    }
}
