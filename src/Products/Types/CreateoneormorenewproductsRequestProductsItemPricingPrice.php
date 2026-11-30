<?php

namespace DFS\Products\Types;

use DFS\Core\Json\JsonSerializableType;
use DFS\Core\Json\JsonProperty;

/**
 * The price for the product in different currencies.
 */
class CreateoneormorenewproductsRequestProductsItemPricingPrice extends JsonSerializableType
{
    /**
     * @var float $usd Price in USD.
     */
    #[JsonProperty('USD')]
    public float $usd;

    /**
     * @var ?float $eur Price in EUR.
     */
    #[JsonProperty('EUR')]
    public ?float $eur;

    /**
     * @param array{
     *   usd: float,
     *   eur?: ?float,
     * } $values
     */
    public function __construct(
        array $values,
    ) {
        $this->usd = $values['usd'];
        $this->eur = $values['eur'] ?? null;
    }

    /**
     * @return string
     */
    public function __toString(): string
    {
        return $this->toJson();
    }
}
