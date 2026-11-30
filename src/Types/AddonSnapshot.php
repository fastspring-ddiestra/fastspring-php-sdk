<?php

namespace DFS\Types;

use DFS\Core\Json\JsonSerializableType;
use DFS\Core\Json\JsonProperty;

/**
 * Snapshot of an add-on product.
 */
class AddonSnapshot extends JsonSerializableType
{
    /**
     * @var ?string $display Display name of the add-on.
     */
    #[JsonProperty('display')]
    public ?string $display;

    /**
     * @var ?string $product Product path ID of the add-on.
     */
    #[JsonProperty('product')]
    public ?string $product;

    /**
     * @var ?string $priceDisplay Formatted price of the add-on.
     */
    #[JsonProperty('priceDisplay')]
    public ?string $priceDisplay;

    /**
     * @var ?string $proratedItemChargeDisplay Formatted prorated charge for the add-on.
     */
    #[JsonProperty('proratedItemChargeDisplay')]
    public ?string $proratedItemChargeDisplay;

    /**
     * @param array{
     *   display?: ?string,
     *   product?: ?string,
     *   priceDisplay?: ?string,
     *   proratedItemChargeDisplay?: ?string,
     * } $values
     */
    public function __construct(
        array $values = [],
    ) {
        $this->display = $values['display'] ?? null;
        $this->product = $values['product'] ?? null;
        $this->priceDisplay = $values['priceDisplay'] ?? null;
        $this->proratedItemChargeDisplay = $values['proratedItemChargeDisplay'] ?? null;
    }

    /**
     * @return string
     */
    public function __toString(): string
    {
        return $this->toJson();
    }
}
