<?php

namespace DFS\Types;

use DFS\Core\Json\JsonSerializableType;
use DFS\Core\Json\JsonProperty;

/**
 * Present only when `result` is `error`.
 */
class ChargeSubscriptionResponseSubscriptionsItemError extends JsonSerializableType
{
    /**
     * @var ?string $subscription The decline reason.
     */
    #[JsonProperty('subscription')]
    public ?string $subscription;

    /**
     * @var ?string $reasonCodeMessage The detailed decline reason.
     */
    #[JsonProperty('reasonCodeMessage')]
    public ?string $reasonCodeMessage;

    /**
     * @var ?bool $retry Whether FastSpring will retry this charge later. `false` means it will not retry again.
     */
    #[JsonProperty('retry')]
    public ?bool $retry;

    /**
     * @param array{
     *   subscription?: ?string,
     *   reasonCodeMessage?: ?string,
     *   retry?: ?bool,
     * } $values
     */
    public function __construct(
        array $values = [],
    ) {
        $this->subscription = $values['subscription'] ?? null;
        $this->reasonCodeMessage = $values['reasonCodeMessage'] ?? null;
        $this->retry = $values['retry'] ?? null;
    }

    /**
     * @return string
     */
    public function __toString(): string
    {
        return $this->toJson();
    }
}
