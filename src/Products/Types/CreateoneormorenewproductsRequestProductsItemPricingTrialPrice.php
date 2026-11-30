<?php

namespace DFS\Products\Types;

use DFS\Core\Json\JsonSerializableType;
use DFS\Core\Json\JsonProperty;

/**
 * The price for the trial period in different currencies. This is mandatory if `paidTrial` is true.
 */
class CreateoneormorenewproductsRequestProductsItemPricingTrialPrice extends JsonSerializableType
{
    /**
     * @var ?float $usd Trial price in USD.
     */
    #[JsonProperty('USD')]
    public ?float $usd;

    /**
     * @var ?float $eur Trial price in EUR.
     */
    #[JsonProperty('EUR')]
    public ?float $eur;

    /**
     * @param array{
     *   usd?: ?float,
     *   eur?: ?float,
     * } $values
     */
    public function __construct(
        array $values = [],
    ) {
        $this->usd = $values['usd'] ?? null;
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
