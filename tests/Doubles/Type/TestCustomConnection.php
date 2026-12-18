<?php

declare(strict_types=1);

namespace Jerowork\GraphqlAttributeSchema\Test\Doubles\Type;

use Jerowork\GraphqlAttributeSchema\Attribute\Field;
use Jerowork\GraphqlAttributeSchema\Attribute\Type;
use Jerowork\GraphqlAttributeSchema\Type\Connection\Connection;

#[Type(name: 'TestCustomConnection', description: 'A custom connection')]
final readonly class TestCustomConnection extends Connection
{
    /**
     * @param array<mixed> $nodes
     */
    public function __construct(
        array $nodes,
        #[Field]
        public int $totalCount,
    ) {
        parent::__construct($nodes);
    }
}
