<?php

namespace DFS\Types;

use DFS\Core\Json\JsonSerializableType;
use DFS\Core\Json\JsonProperty;

class GetASubscriptionResponseAddonsItem extends JsonSerializableType
{
    /**
     * @var ?string $product Product path of the add-on.
     */
    #[JsonProperty('product')]
    public ?string $product;

    /**
     * @var ?string $sku SKU of the add-on.
     */
    #[JsonProperty('sku')]
    public ?string $sku;

    /**
     * @var ?string $display Display name of the add-on.
     */
    #[JsonProperty('display')]
    public ?string $display;

    /**
     * @var ?int $quantity Quantity of the add-on product.
     */
    #[JsonProperty('quantity')]
    public ?int $quantity;

    /**
     * @var ?float $price Price of the add-on product.
     */
    #[JsonProperty('price')]
    public ?float $price;

    /**
     * @var ?string $priceDisplay Human-readable display of the add-on price.
     */
    #[JsonProperty('priceDisplay')]
    public ?string $priceDisplay;

    /**
     * @param array{
     *   product?: ?string,
     *   sku?: ?string,
     *   display?: ?string,
     *   quantity?: ?int,
     *   price?: ?float,
     *   priceDisplay?: ?string,
     * } $values
     */
    public function __construct(
        array $values = [],
    ) {
        $this->product = $values['product'] ?? null;
        $this->sku = $values['sku'] ?? null;
        $this->display = $values['display'] ?? null;
        $this->quantity = $values['quantity'] ?? null;
        $this->price = $values['price'] ?? null;
        $this->priceDisplay = $values['priceDisplay'] ?? null;
    }

    /**
     * @return string
     */
    public function __toString(): string
    {
        return $this->toJson();
    }
}
