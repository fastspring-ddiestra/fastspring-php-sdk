<?php

namespace DFS\Types;

use DFS\Core\Json\JsonSerializableType;
use DFS\Core\Json\JsonProperty;

/**
 * Details about the error that occurred.
 */
class PauseSubscriptionErrorResponseError extends JsonSerializableType
{
    /**
     * @var ?string $subscriptionsPause Error message specific to the pause subscription action.
     */
    #[JsonProperty('subscriptions.pause')]
    public ?string $subscriptionsPause;

    /**
     * @param array{
     *   subscriptionsPause?: ?string,
     * } $values
     */
    public function __construct(
        array $values = [],
    ) {
        $this->subscriptionsPause = $values['subscriptionsPause'] ?? null;
    }

    /**
     * @return string
     */
    public function __toString(): string
    {
        return $this->toJson();
    }
}
