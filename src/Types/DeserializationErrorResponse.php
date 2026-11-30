<?php

namespace DFS\Types;

use DFS\Core\Json\JsonSerializableType;
use DFS\Core\Json\JsonProperty;
use DFS\Core\Types\ArrayType;

/**
 * Returned as a true `400 Bad Request` when the request body contains
 * unknown or unsupported fields.
 */
class DeserializationErrorResponse extends JsonSerializableType
{
    /**
     * @var ?string $message Error category.
     */
    #[JsonProperty('message')]
    public ?string $message;

    /**
     * @var ?array<mixed> $params Additional error context. Currently always returns an empty array.
     */
    #[JsonProperty('params'), ArrayType(['mixed'])]
    public ?array $params;

    /**
     * @param array{
     *   message?: ?string,
     *   params?: ?array<mixed>,
     * } $values
     */
    public function __construct(
        array $values = [],
    ) {
        $this->message = $values['message'] ?? null;
        $this->params = $values['params'] ?? null;
    }

    /**
     * @return string
     */
    public function __toString(): string
    {
        return $this->toJson();
    }
}
