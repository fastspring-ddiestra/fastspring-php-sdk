<?php

namespace DFS\Types;

use DFS\Core\Json\JsonSerializableType;
use DFS\Core\Json\JsonProperty;
use DFS\Core\Types\ArrayType;

class SubscriptionEntriesErrorResponse extends JsonSerializableType
{
    /**
     * @var ?string $message Descriptive error message explaining the issue.
     */
    #[JsonProperty('message')]
    public ?string $message;

    /**
     * @var ?array<string> $params List of parameters related to the error. Typically empty in this scenario.
     */
    #[JsonProperty('params'), ArrayType(['string'])]
    public ?array $params;

    /**
     * @param array{
     *   message?: ?string,
     *   params?: ?array<string>,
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
