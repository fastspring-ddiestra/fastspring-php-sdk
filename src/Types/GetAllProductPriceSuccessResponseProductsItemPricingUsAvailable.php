<?php

namespace DFS\Types;

use DFS\Core\Json\JsonSerializableType;
use DFS\Core\Json\JsonProperty;

/**
 * Availability period for the pricing.
 */
class GetAllProductPriceSuccessResponseProductsItemPricingUsAvailable extends JsonSerializableType
{
    /**
     * @var ?string $start The start date of the pricing availability.
     */
    #[JsonProperty('start')]
    public ?string $start;

    /**
     * @var ?string $end The end date of the pricing availability.
     */
    #[JsonProperty('end')]
    public ?string $end;

    /**
     * @param array{
     *   start?: ?string,
     *   end?: ?string,
     * } $values
     */
    public function __construct(
        array $values = [],
    ) {
        $this->start = $values['start'] ?? null;
        $this->end = $values['end'] ?? null;
    }

    /**
     * @return string
     */
    public function __toString(): string
    {
        return $this->toJson();
    }
}
