<?php

namespace DFS\Products\Types;

use DFS\Core\Json\JsonSerializableType;
use DFS\Core\Json\JsonProperty;

/**
 * Cancellation details for the product pricing.
 */
class CreateoneormorenewproductsRequestProductsItemPricingCancellation extends JsonSerializableType
{
    /**
     * @var ?value-of<CreateoneormorenewproductsRequestProductsItemPricingCancellationInterval> $interval The cancellation interval.
     */
    #[JsonProperty('interval')]
    public ?string $interval;

    /**
     * @var ?int $intervalLength Length of the cancellation interval.
     */
    #[JsonProperty('intervalLength')]
    public ?int $intervalLength;

    /**
     * @param array{
     *   interval?: ?value-of<CreateoneormorenewproductsRequestProductsItemPricingCancellationInterval>,
     *   intervalLength?: ?int,
     * } $values
     */
    public function __construct(
        array $values = [],
    ) {
        $this->interval = $values['interval'] ?? null;
        $this->intervalLength = $values['intervalLength'] ?? null;
    }

    /**
     * @return string
     */
    public function __toString(): string
    {
        return $this->toJson();
    }
}
