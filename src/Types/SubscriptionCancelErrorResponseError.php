<?php

namespace DFS\Types;

use DFS\Core\Json\JsonSerializableType;
use DFS\Core\Json\JsonProperty;

/**
 * Details about the error that occurred during the cancellation attempt.
 */
class SubscriptionCancelErrorResponseError extends JsonSerializableType
{
    /**
     * @var ?string $subscription A message describing why the cancellation failed.
     */
    #[JsonProperty('subscription')]
    public ?string $subscription;

    /**
     * @param array{
     *   subscription?: ?string,
     * } $values
     */
    public function __construct(
        array $values = [],
    ) {
        $this->subscription = $values['subscription'] ?? null;
    }

    /**
     * @return string
     */
    public function __toString(): string
    {
        return $this->toJson();
    }
}
