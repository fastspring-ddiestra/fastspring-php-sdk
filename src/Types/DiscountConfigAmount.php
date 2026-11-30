<?php

namespace DFS\Types;

use DFS\Core\Json\JsonSerializableType;
use DFS\Core\Json\JsonProperty;

/**
 * Per-currency flat discount amounts. Required when `type` is `flat`. All values must be greater than `0`.
 */
class DiscountConfigAmount extends JsonSerializableType
{
    /**
     * @var ?float $usd US Dollar amount.
     */
    #[JsonProperty('USD')]
    public ?float $usd;

    /**
     * @var ?float $eur Euro amount.
     */
    #[JsonProperty('EUR')]
    public ?float $eur;

    /**
     * @var ?float $gbp British Pound amount.
     */
    #[JsonProperty('GBP')]
    public ?float $gbp;

    /**
     * @param array{
     *   usd?: ?float,
     *   eur?: ?float,
     *   gbp?: ?float,
     * } $values
     */
    public function __construct(
        array $values = [],
    ) {
        $this->usd = $values['usd'] ?? null;
        $this->eur = $values['eur'] ?? null;
        $this->gbp = $values['gbp'] ?? null;
    }

    /**
     * @return string
     */
    public function __toString(): string
    {
        return $this->toJson();
    }
}
