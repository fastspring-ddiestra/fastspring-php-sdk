<?php

namespace DFS\Types;

use DFS\Core\Json\JsonSerializableType;
use DFS\Core\Json\JsonProperty;

/**
 * Response schema for errors that occur during subscription cancellation.
 */
class SubscriptionCancelErrorResponse extends JsonSerializableType
{
    /**
     * @var ?string $subscription The unique identifier of the subscription for which the cancellation failed.
     */
    #[JsonProperty('subscription')]
    public ?string $subscription;

    /**
     * @var ?string $action The action attempted on the subscription.
     */
    #[JsonProperty('action')]
    public ?string $action;

    /**
     * @var ?string $result The result of the cancellation attempt (e.g., success or error).
     */
    #[JsonProperty('result')]
    public ?string $result;

    /**
     * @var ?SubscriptionCancelErrorResponseError $error Details about the error that occurred during the cancellation attempt.
     */
    #[JsonProperty('error')]
    public ?SubscriptionCancelErrorResponseError $error;

    /**
     * @param array{
     *   subscription?: ?string,
     *   action?: ?string,
     *   result?: ?string,
     *   error?: ?SubscriptionCancelErrorResponseError,
     * } $values
     */
    public function __construct(
        array $values = [],
    ) {
        $this->subscription = $values['subscription'] ?? null;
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
