<?php

namespace DFS\Types;

use DFS\Core\Json\JsonSerializableType;
use DFS\Core\Json\JsonProperty;

class PostReturns400ErrorResponseReturnsItem extends JsonSerializableType
{
    /**
     * @var ?string $action The action performed on the return.
     */
    #[JsonProperty('action')]
    public ?string $action;

    /**
     * @var ?string $return Unique identifier for the return attempt.
     */
    #[JsonProperty('return')]
    public ?string $return;

    /**
     * @var ?string $result The result of the action (e.g., success or error).
     */
    #[JsonProperty('result')]
    public ?string $result;

    /**
     * @var ?PostReturns400ErrorResponseReturnsItemError $error Map of error codes (or field names) to human-readable messages.
     */
    #[JsonProperty('error')]
    public ?PostReturns400ErrorResponseReturnsItemError $error;

    /**
     * @param array{
     *   action?: ?string,
     *   return?: ?string,
     *   result?: ?string,
     *   error?: ?PostReturns400ErrorResponseReturnsItemError,
     * } $values
     */
    public function __construct(
        array $values = [],
    ) {
        $this->action = $values['action'] ?? null;
        $this->return = $values['return'] ?? null;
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
