<?php

namespace DFS\Types;

use DFS\Core\Json\JsonSerializableType;
use DFS\Core\Json\JsonProperty;

/**
 * Error response when a subscription can't be converted (not found, not canceled or deactivated, or payment already collected).
 */
class ConvertSubscriptionErrorResponse extends JsonSerializableType
{
    /**
     * @var ?string $action Action being performed.
     */
    #[JsonProperty('action')]
    public ?string $action;

    /**
     * @var ?string $result Result of the action.
     */
    #[JsonProperty('result')]
    public ?string $result;

    /**
     * @var ?ConvertSubscriptionErrorResponseError $error Details about the error encountered.
     */
    #[JsonProperty('error')]
    public ?ConvertSubscriptionErrorResponseError $error;

    /**
     * @param array{
     *   action?: ?string,
     *   result?: ?string,
     *   error?: ?ConvertSubscriptionErrorResponseError,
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
