<?php

namespace DFS\Types;

use DFS\Core\Json\JsonSerializableType;
use DFS\Core\Json\JsonProperty;
use DFS\Core\Types\ArrayType;

/**
 * Error response returned when the request fails.
 */
class ErrorResponse extends JsonSerializableType
{
    /**
     * @var ?string $action The action that was attempted
     */
    #[JsonProperty('action')]
    public ?string $action;

    /**
     * @var ?string $result Result status
     */
    #[JsonProperty('result')]
    public ?string $result;

    /**
     * @var ?array<string, string> $error Map of field names to error messages
     */
    #[JsonProperty('error'), ArrayType(['string' => 'string'])]
    public ?array $error;

    /**
     * @param array{
     *   action?: ?string,
     *   result?: ?string,
     *   error?: ?array<string, string>,
     * } $values
     */
    public function __construct(
        array $values = [],
    ) {
        $this->action = $values['action'] ?? null;
        $this->result = $values['result'] ?? null;
        $this->error = $values['error'] ?? null;
    }

    /**
     * @return string
     */
    public function __toString(): string
    {
        return $this->toJson();
    }
}
