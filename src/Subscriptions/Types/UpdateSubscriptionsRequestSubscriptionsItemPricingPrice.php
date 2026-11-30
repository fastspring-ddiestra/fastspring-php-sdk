<?php

namespace DFS\Subscriptions\Types;

use DFS\Core\Json\JsonSerializableType;
use DFS\Core\Json\JsonProperty;

/**
 * Base price for the subscription in various currencies.
 */
class UpdateSubscriptionsRequestSubscriptionsItemPricingPrice extends JsonSerializableType
{
    /**
     * @var ?float $usd Price in USD.
     */
    #[JsonProperty('USD')]
    public ?float $usd;

    /**
     * @param array{
     *   usd?: ?float,
     * } $values
     */
    public function __construct(
        array $values = [],
    ) {
        $this->usd = $values['usd'] ?? null;
    }

    /**
     * @return string
     */
    public function __toString(): string
    {
        return $this->toJson();
    }
}
