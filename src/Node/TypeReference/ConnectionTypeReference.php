<?php

declare(strict_types=1);

namespace Jerowork\GraphqlAttributeSchema\Node\TypeReference;

use Jerowork\GraphqlAttributeSchema\Type\Connection\Connection;

/**
 * @phpstan-type ConnectionReferencePayload array{
 *     className: class-string,
 *     isValueNullable: bool,
 *     connectionClassName?: null|class-string<Connection>
 * }
 *
 * @internal
 */
final class ConnectionTypeReference implements TypeReference
{
    use TypeReferenceTrait;

    /**
     * @param class-string $className
     * @param null|class-string<Connection> $connectionClassName Custom Connection subclass, null for the base Connection
     */
    public function __construct(
        public readonly string $className,
        bool $isValueNullable,
        public readonly ?string $connectionClassName = null,
    ) {
        $this->isValueNullable = $isValueNullable;
    }

    /**
     * @param class-string $className
     * @param null|class-string<Connection> $connectionClassName
     */
    public static function create(string $className, ?string $connectionClassName = null): self
    {
        return new self($className, false, $connectionClassName);
    }

    /**
     * @return ConnectionReferencePayload
     */
    public function toArray(): array
    {
        return [
            'className' => $this->className,
            'isValueNullable' => $this->isValueNullable(),
            'connectionClassName' => $this->connectionClassName,
        ];
    }

    /**
     * @param ConnectionReferencePayload $payload
     */
    public static function fromArray(array $payload): ConnectionTypeReference
    {
        return new self(
            $payload['className'],
            $payload['isValueNullable'],
            $payload['connectionClassName'] ?? null,
        );
    }

    public function equals(TypeReference $reference): bool
    {
        return $reference instanceof self
            && $reference->className === $this->className
            && $reference->isValueNullable === $this->isValueNullable
            && $reference->connectionClassName === $this->connectionClassName;
    }
}
