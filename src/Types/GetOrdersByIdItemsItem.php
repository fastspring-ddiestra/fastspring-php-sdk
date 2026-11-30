<?php

namespace DFS\Types;

use DFS\Core\Json\JsonSerializableType;
use DFS\Core\Json\JsonProperty;
use DFS\Core\Types\ArrayType;

class GetOrdersByIdItemsItem extends JsonSerializableType
{
    /**
     * @var ?string $product Unique identifier for the product.
     */
    #[JsonProperty('product')]
    public ?string $product;

    /**
     * @var ?int $quantity Quantity of the product ordered.
     */
    #[JsonProperty('quantity')]
    public ?int $quantity;

    /**
     * @var ?string $display Display name of the product.
     */
    #[JsonProperty('display')]
    public ?string $display;

    /**
     * @var ?string $sku Stock keeping unit (SKU) identifier if available.
     */
    #[JsonProperty('sku')]
    public ?string $sku;

    /**
     * @var ?string $imageUrl URL link to the product image.
     */
    #[JsonProperty('imageUrl')]
    public ?string $imageUrl;

    /**
     * @var ?string $shortDisplay Abbreviated or short display name for the product.
     */
    #[JsonProperty('shortDisplay')]
    public ?string $shortDisplay;

    /**
     * @var ?float $subtotal Subtotal amount for this product in the base currency.
     */
    #[JsonProperty('subtotal')]
    public ?float $subtotal;

    /**
     * @var ?string $subtotalDisplay Formatted display for subtotal.
     */
    #[JsonProperty('subtotalDisplay')]
    public ?string $subtotalDisplay;

    /**
     * @var ?float $subtotalInPayoutCurrency Subtotal amount in payout currency.
     */
    #[JsonProperty('subtotalInPayoutCurrency')]
    public ?float $subtotalInPayoutCurrency;

    /**
     * @var ?string $subtotalInPayoutCurrencyDisplay Formatted display for subtotal in payout currency.
     */
    #[JsonProperty('subtotalInPayoutCurrencyDisplay')]
    public ?string $subtotalInPayoutCurrencyDisplay;

    /**
     * @var ?float $discount Discount amount for the product in base currency.
     */
    #[JsonProperty('discount')]
    public ?float $discount;

    /**
     * @var ?string $discountDisplay Formatted display for the discount amount.
     */
    #[JsonProperty('discountDisplay')]
    public ?string $discountDisplay;

    /**
     * @var ?float $discountInPayoutCurrency Discount amount in payout currency.
     */
    #[JsonProperty('discountInPayoutCurrency')]
    public ?float $discountInPayoutCurrency;

    /**
     * @var ?string $discountInPayoutCurrencyDisplay Formatted display for the discount amount in payout currency.
     */
    #[JsonProperty('discountInPayoutCurrencyDisplay')]
    public ?string $discountInPayoutCurrencyDisplay;

    /**
     * @var ?bool $isAddon Indicates if the item is an add-on product.
     */
    #[JsonProperty('isAddon')]
    public ?bool $isAddon;

    /**
     * @var ?array<string, mixed> $fulfillments Details about the fulfillment of the item. Properties vary by fulfillment type (e.g. license keys, file downloads).
     */
    #[JsonProperty('fulfillments'), ArrayType(['string' => 'mixed'])]
    public ?array $fulfillments;

    /**
     * @var ?GetOrdersByIdItemsItemDriver $driver Driver information for cross-sell or upsell features.
     */
    #[JsonProperty('driver')]
    public ?GetOrdersByIdItemsItemDriver $driver;

    /**
     * @var ?GetOrdersByIdItemsItemWithholdings $withholdings Details on withholdings applicable to the item.
     */
    #[JsonProperty('withholdings')]
    public ?GetOrdersByIdItemsItemWithholdings $withholdings;

    /**
     * @var ?float $proratedItemChangeAmount Prorated change amount for the item in base currency.
     */
    #[JsonProperty('proratedItemChangeAmount')]
    public ?float $proratedItemChangeAmount;

    /**
     * @var ?string $proratedItemChangeAmountDisplay Formatted display for prorated change amount.
     */
    #[JsonProperty('proratedItemChangeAmountDisplay')]
    public ?string $proratedItemChangeAmountDisplay;

    /**
     * @var ?float $proratedItemChangeAmountInPayoutCurrency Prorated change amount in payout currency.
     */
    #[JsonProperty('proratedItemChangeAmountInPayoutCurrency')]
    public ?float $proratedItemChangeAmountInPayoutCurrency;

    /**
     * @var ?string $proratedItemChangeAmountInPayoutCurrencyDisplay Formatted display for prorated change amount in payout currency.
     */
    #[JsonProperty('proratedItemChangeAmountInPayoutCurrencyDisplay')]
    public ?string $proratedItemChangeAmountInPayoutCurrencyDisplay;

    /**
     * @var ?float $proratedItemProratedCharge Prorated charge amount in base currency.
     */
    #[JsonProperty('proratedItemProratedCharge')]
    public ?float $proratedItemProratedCharge;

    /**
     * @var ?string $proratedItemProratedChargeDisplay Formatted display for prorated charge amount.
     */
    #[JsonProperty('proratedItemProratedChargeDisplay')]
    public ?string $proratedItemProratedChargeDisplay;

    /**
     * @var ?float $proratedItemProratedChargeInPayoutCurrency Prorated charge amount in payout currency.
     */
    #[JsonProperty('proratedItemProratedChargeInPayoutCurrency')]
    public ?float $proratedItemProratedChargeInPayoutCurrency;

    /**
     * @var ?string $proratedItemProratedChargeInPayoutCurrencyDisplay Formatted display for prorated charge amount in payout currency.
     */
    #[JsonProperty('proratedItemProratedChargeInPayoutCurrencyDisplay')]
    public ?string $proratedItemProratedChargeInPayoutCurrencyDisplay;

    /**
     * @var ?float $proratedItemCreditAmount Prorated credit amount in base currency.
     */
    #[JsonProperty('proratedItemCreditAmount')]
    public ?float $proratedItemCreditAmount;

    /**
     * @var ?string $proratedItemCreditAmountDisplay Formatted display for prorated credit amount.
     */
    #[JsonProperty('proratedItemCreditAmountDisplay')]
    public ?string $proratedItemCreditAmountDisplay;

    /**
     * @var ?float $proratedItemCreditAmountInPayoutCurrency Prorated credit amount in payout currency.
     */
    #[JsonProperty('proratedItemCreditAmountInPayoutCurrency')]
    public ?float $proratedItemCreditAmountInPayoutCurrency;

    /**
     * @var ?string $proratedItemCreditAmountInPayoutCurrencyDisplay Formatted display for prorated credit amount in payout currency.
     */
    #[JsonProperty('proratedItemCreditAmountInPayoutCurrencyDisplay')]
    public ?string $proratedItemCreditAmountInPayoutCurrencyDisplay;

    /**
     * @var ?float $proratedItemTaxAmount Prorated tax amount in base currency.
     */
    #[JsonProperty('proratedItemTaxAmount')]
    public ?float $proratedItemTaxAmount;

    /**
     * @var ?string $proratedItemTaxAmountDisplay Formatted display for prorated tax amount.
     */
    #[JsonProperty('proratedItemTaxAmountDisplay')]
    public ?string $proratedItemTaxAmountDisplay;

    /**
     * @var ?float $proratedItemTaxAmountInPayoutCurrency Prorated tax amount in payout currency.
     */
    #[JsonProperty('proratedItemTaxAmountInPayoutCurrency')]
    public ?float $proratedItemTaxAmountInPayoutCurrency;

    /**
     * @var ?string $proratedItemTaxAmountInPayoutCurrencyDisplay Formatted display for prorated tax amount in payout currency.
     */
    #[JsonProperty('proratedItemTaxAmountInPayoutCurrencyDisplay')]
    public ?string $proratedItemTaxAmountInPayoutCurrencyDisplay;

    /**
     * @var ?float $proratedItemTotal Total prorated amount in base currency.
     */
    #[JsonProperty('proratedItemTotal')]
    public ?float $proratedItemTotal;

    /**
     * @var ?string $proratedItemTotalDisplay Formatted display for prorated total amount.
     */
    #[JsonProperty('proratedItemTotalDisplay')]
    public ?string $proratedItemTotalDisplay;

    /**
     * @var ?float $proratedItemTotalInPayoutCurrency Total prorated amount in payout currency.
     */
    #[JsonProperty('proratedItemTotalInPayoutCurrency')]
    public ?float $proratedItemTotalInPayoutCurrency;

    /**
     * @var ?string $proratedItemTotalInPayoutCurrencyDisplay Formatted display for prorated total amount in payout currency.
     */
    #[JsonProperty('proratedItemTotalInPayoutCurrencyDisplay')]
    public ?string $proratedItemTotalInPayoutCurrencyDisplay;

    /**
     * @param array{
     *   product?: ?string,
     *   quantity?: ?int,
     *   display?: ?string,
     *   sku?: ?string,
     *   imageUrl?: ?string,
     *   shortDisplay?: ?string,
     *   subtotal?: ?float,
     *   subtotalDisplay?: ?string,
     *   subtotalInPayoutCurrency?: ?float,
     *   subtotalInPayoutCurrencyDisplay?: ?string,
     *   discount?: ?float,
     *   discountDisplay?: ?string,
     *   discountInPayoutCurrency?: ?float,
     *   discountInPayoutCurrencyDisplay?: ?string,
     *   isAddon?: ?bool,
     *   fulfillments?: ?array<string, mixed>,
     *   driver?: ?GetOrdersByIdItemsItemDriver,
     *   withholdings?: ?GetOrdersByIdItemsItemWithholdings,
     *   proratedItemChangeAmount?: ?float,
     *   proratedItemChangeAmountDisplay?: ?string,
     *   proratedItemChangeAmountInPayoutCurrency?: ?float,
     *   proratedItemChangeAmountInPayoutCurrencyDisplay?: ?string,
     *   proratedItemProratedCharge?: ?float,
     *   proratedItemProratedChargeDisplay?: ?string,
     *   proratedItemProratedChargeInPayoutCurrency?: ?float,
     *   proratedItemProratedChargeInPayoutCurrencyDisplay?: ?string,
     *   proratedItemCreditAmount?: ?float,
     *   proratedItemCreditAmountDisplay?: ?string,
     *   proratedItemCreditAmountInPayoutCurrency?: ?float,
     *   proratedItemCreditAmountInPayoutCurrencyDisplay?: ?string,
     *   proratedItemTaxAmount?: ?float,
     *   proratedItemTaxAmountDisplay?: ?string,
     *   proratedItemTaxAmountInPayoutCurrency?: ?float,
     *   proratedItemTaxAmountInPayoutCurrencyDisplay?: ?string,
     *   proratedItemTotal?: ?float,
     *   proratedItemTotalDisplay?: ?string,
     *   proratedItemTotalInPayoutCurrency?: ?float,
     *   proratedItemTotalInPayoutCurrencyDisplay?: ?string,
     * } $values
     */
    public function __construct(
        array $values = [],
    ) {
        $this->product = $values['product'] ?? null;
        $this->quantity = $values['quantity'] ?? null;
        $this->display = $values['display'] ?? null;
        $this->sku = $values['sku'] ?? null;
        $this->imageUrl = $values['imageUrl'] ?? null;
        $this->shortDisplay = $values['shortDisplay'] ?? null;
        $this->subtotal = $values['subtotal'] ?? null;
        $this->subtotalDisplay = $values['subtotalDisplay'] ?? null;
        $this->subtotalInPayoutCurrency = $values['subtotalInPayoutCurrency'] ?? null;
        $this->subtotalInPayoutCurrencyDisplay = $values['subtotalInPayoutCurrencyDisplay'] ?? null;
        $this->discount = $values['discount'] ?? null;
        $this->discountDisplay = $values['discountDisplay'] ?? null;
        $this->discountInPayoutCurrency = $values['discountInPayoutCurrency'] ?? null;
        $this->discountInPayoutCurrencyDisplay = $values['discountInPayoutCurrencyDisplay'] ?? null;
        $this->isAddon = $values['isAddon'] ?? null;
        $this->fulfillments = $values['fulfillments'] ?? null;
        $this->driver = $values['driver'] ?? null;
        $this->withholdings = $values['withholdings'] ?? null;
        $this->proratedItemChangeAmount = $values['proratedItemChangeAmount'] ?? null;
        $this->proratedItemChangeAmountDisplay = $values['proratedItemChangeAmountDisplay'] ?? null;
        $this->proratedItemChangeAmountInPayoutCurrency = $values['proratedItemChangeAmountInPayoutCurrency'] ?? null;
        $this->proratedItemChangeAmountInPayoutCurrencyDisplay = $values['proratedItemChangeAmountInPayoutCurrencyDisplay'] ?? null;
        $this->proratedItemProratedCharge = $values['proratedItemProratedCharge'] ?? null;
        $this->proratedItemProratedChargeDisplay = $values['proratedItemProratedChargeDisplay'] ?? null;
        $this->proratedItemProratedChargeInPayoutCurrency = $values['proratedItemProratedChargeInPayoutCurrency'] ?? null;
        $this->proratedItemProratedChargeInPayoutCurrencyDisplay = $values['proratedItemProratedChargeInPayoutCurrencyDisplay'] ?? null;
        $this->proratedItemCreditAmount = $values['proratedItemCreditAmount'] ?? null;
        $this->proratedItemCreditAmountDisplay = $values['proratedItemCreditAmountDisplay'] ?? null;
        $this->proratedItemCreditAmountInPayoutCurrency = $values['proratedItemCreditAmountInPayoutCurrency'] ?? null;
        $this->proratedItemCreditAmountInPayoutCurrencyDisplay = $values['proratedItemCreditAmountInPayoutCurrencyDisplay'] ?? null;
        $this->proratedItemTaxAmount = $values['proratedItemTaxAmount'] ?? null;
        $this->proratedItemTaxAmountDisplay = $values['proratedItemTaxAmountDisplay'] ?? null;
        $this->proratedItemTaxAmountInPayoutCurrency = $values['proratedItemTaxAmountInPayoutCurrency'] ?? null;
        $this->proratedItemTaxAmountInPayoutCurrencyDisplay = $values['proratedItemTaxAmountInPayoutCurrencyDisplay'] ?? null;
        $this->proratedItemTotal = $values['proratedItemTotal'] ?? null;
        $this->proratedItemTotalDisplay = $values['proratedItemTotalDisplay'] ?? null;
        $this->proratedItemTotalInPayoutCurrency = $values['proratedItemTotalInPayoutCurrency'] ?? null;
        $this->proratedItemTotalInPayoutCurrencyDisplay = $values['proratedItemTotalInPayoutCurrencyDisplay'] ?? null;
    }

    /**
     * @return string
     */
    public function __toString(): string
    {
        return $this->toJson();
    }
}
