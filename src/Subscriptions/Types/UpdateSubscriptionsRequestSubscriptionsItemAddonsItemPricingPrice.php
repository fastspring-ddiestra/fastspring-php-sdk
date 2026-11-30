<?php

namespace DFS\Subscriptions\Types;

use DFS\Core\Json\JsonSerializableType;
use DFS\Core\Json\JsonProperty;

/**
 * Price for the add-on in various currencies.
 */
class UpdateSubscriptionsRequestSubscriptionsItemAddonsItemPricingPrice extends JsonSerializableType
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
