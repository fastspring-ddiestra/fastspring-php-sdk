<?php

namespace DFS\Types;

use DFS\Core\Json\JsonSerializableType;
use DFS\Core\Json\JsonProperty;
use DFS\Core\Types\ArrayType;

class GetReturnsResponseReturnsItemItemsItem extends JsonSerializableType
{
    /**
     * @var ?string $product Product identifier.
     */
    #[JsonProperty('product')]
    public ?string $product;

    /**
     * @var ?float $quantity Quantity of the product returned.
     */
    #[JsonProperty('quantity')]
    public ?float $quantity;

    /**
     * @var ?string $display Display name of the product.
     */
    #[JsonProperty('display')]
    public ?string $display;

    /**
     * @var ?string $sku SKU of the product.
     */
    #[JsonProperty('sku')]
    public ?string $sku;

    /**
     * @var ?string $refundType Type of refund (e.g., Partial Refund).
     */
    #[JsonProperty('refundType')]
    public ?string $refundType;

    /**
     * @var ?float $subtotal Subtotal amount for the item.
     */
    #[JsonProperty('subtotal')]
    public ?float $subtotal;

    /**
     * @var ?string $subtotalDisplay Formatted display of the subtotal amount.
     */
    #[JsonProperty('subtotalDisplay')]
    public ?string $subtotalDisplay;

    /**
     * @var ?float $subtotalInPayoutCurrency Subtotal amount in payout currency.
     */
    #[JsonProperty('subtotalInPayoutCurrency')]
    public ?float $subtotalInPayoutCurrency;

    /**
     * @var ?string $subtotalInPayoutCurrencyDisplay Formatted display of the subtotal amount in payout currency.
     */
    #[JsonProperty('subtotalInPayoutCurrencyDisplay')]
    public ?string $subtotalInPayoutCurrencyDisplay;

    /**
     * @var ?array<string, string> $attributes Attributes associated with the item.
     */
    #[JsonProperty('attributes'), ArrayType(['string' => 'string'])]
    public ?array $attributes;

    /**
     * @var ?GetReturnsResponseReturnsItemItemsItemWithholdings $withholdings Withholdings applied to the item.
     */
    #[JsonProperty('withholdings')]
    public ?GetReturnsResponseReturnsItemItemsItemWithholdings $withholdings;

    /**
     * @param array{
     *   product?: ?string,
     *   quantity?: ?float,
     *   display?: ?string,
     *   sku?: ?string,
     *   refundType?: ?string,
     *   subtotal?: ?float,
     *   subtotalDisplay?: ?string,
     *   subtotalInPayoutCurrency?: ?float,
     *   subtotalInPayoutCurrencyDisplay?: ?string,
     *   attributes?: ?array<string, string>,
     *   withholdings?: ?GetReturnsResponseReturnsItemItemsItemWithholdings,
     * } $values
     */
    public function __construct(
        array $values = [],
    ) {
        $this->product = $values['product'] ?? null;
        $this->quantity = $values['quantity'] ?? null;
        $this->display = $values['display'] ?? null;
        $this->sku = $values['sku'] ?? null;
        $this->refundType = $values['refundType'] ?? null;
        $this->subtotal = $values['subtotal'] ?? null;
        $this->subtotalDisplay = $values['subtotalDisplay'] ?? null;
        $this->subtotalInPayoutCurrency = $values['subtotalInPayoutCurrency'] ?? null;
        $this->subtotalInPayoutCurrencyDisplay = $values['subtotalInPayoutCurrencyDisplay'] ?? null;
        $this->attributes = $values['attributes'] ?? null;
        $this->withholdings = $values['withholdings'] ?? null;
    }

    /**
     * @return string
     */
    public function __toString(): string
    {
        return $this->toJson();
    }
}
