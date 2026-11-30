<?php

namespace DFS\Types;

use DFS\Core\Json\JsonSerializableType;
use DFS\Core\Json\JsonProperty;

/**
 * Details about the error that occurred.
 */
class ResumeSubscriptionErrorResponseError extends JsonSerializableType
{
    /**
     * @var ?string $subscriptionsResume Error message specific to the pause subscription action.
     */
    #[JsonProperty('subscriptions.resume')]
    public ?string $subscriptionsResume;

    /**
     * @param array{
     *   subscriptionsResume?: ?string,
     * } $values
     */
    public function __construct(
        array $values = [],
    ) {
        $this->subscriptionsResume = $values['subscriptionsResume'] ?? null;
    }

    /**
     * @return string
     */
    public function __toString(): string
    {
        return $this->toJson();
    }
}
