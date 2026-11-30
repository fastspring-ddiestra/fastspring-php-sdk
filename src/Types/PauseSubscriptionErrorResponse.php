<?php

namespace DFS\Types;

use DFS\Core\Json\JsonSerializableType;
use DFS\Core\Json\JsonProperty;

/**
 * Error response schema when pausing a subscription fails.
 */
class PauseSubscriptionErrorResponse extends JsonSerializableType
{
    /**
     * @var ?string $action The action that was attempted.
     */
    #[JsonProperty('action')]
    public ?string $action;

    /**
     * @var ?string $result The result of the action, indicating an error.
     */
    #[JsonProperty('result')]
    public ?string $result;

    /**
     * @var ?PauseSubscriptionErrorResponseError $error Details about the error that occurred.
     */
    #[JsonProperty('error')]
    public ?PauseSubscriptionErrorResponseError $error;

    /**
     * @param array{
     *   action?: ?string,
     *   result?: ?string,
     *   error?: ?PauseSubscriptionErrorResponseError,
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
