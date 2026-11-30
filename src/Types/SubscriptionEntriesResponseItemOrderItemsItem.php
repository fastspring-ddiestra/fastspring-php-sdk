<?php

namespace DFS\Types;

use DFS\Core\Json\JsonSerializableType;
use DFS\Core\Json\JsonProperty;

class SubscriptionEntriesResponseItemOrderItemsItem extends JsonSerializableType
{
    /**
     * @var ?string $product Product identifier for the item.
     */
    #[JsonProperty('product')]
    public ?string $product;

    /**
     * @var ?int $quantity Quantity of the product in the order.
     */
    #[JsonProperty('quantity')]
    public ?int $quantity;

    /**
     * @var ?string $display Display name of the product.
     */
    #[JsonProperty('display')]
    public ?string $display;

    /**
     * @var ?string $sku Stock Keeping Unit (SKU) of the product.
     */
    #[JsonProperty('sku')]
    public ?string $sku;

    /**
     * @var ?string $imageUrl URL for the product image.
     */
    #[JsonProperty('imageUrl')]
    public ?string $imageUrl;

    /**
     * @var ?string $shortDisplay Shortened display name of the product.
     */
    #[JsonProperty('shortDisplay')]
    public ?string $shortDisplay;

    /**
     * @var ?float $subtotal Subtotal price for the product.
     */
    #[JsonProperty('subtotal')]
    public ?float $subtotal;

    /**
     * @var ?string $subtotalDisplay Subtotal price displayed in currency format.
     */
    #[JsonProperty('subtotalDisplay')]
    public ?string $subtotalDisplay;

    /**
     * @var ?float $subtotalInPayoutCurrency Subtotal in payout currency.
     */
    #[JsonProperty('subtotalInPayoutCurrency')]
    public ?float $subtotalInPayoutCurrency;

    /**
     * @var ?string $subtotalInPayoutCurrencyDisplay Subtotal in payout currency format.
     */
    #[JsonProperty('subtotalInPayoutCurrencyDisplay')]
    public ?string $subtotalInPayoutCurrencyDisplay;

    /**
     * @var ?SubscriptionEntriesResponseItemOrderItemsItemAttributes $attributes Additional attributes of the product.
     */
    #[JsonProperty('attributes')]
    public ?SubscriptionEntriesResponseItemOrderItemsItemAttributes $attributes;

    /**
     * @var ?float $discount Discount applied to the item.
     */
    #[JsonProperty('discount')]
    public ?float $discount;

    /**
     * @var ?string $discountDisplay Display format of the discount.
     */
    #[JsonProperty('discountDisplay')]
    public ?string $discountDisplay;

    /**
     * @var ?float $discountInPayoutCurrency Discount amount in payout currency.
     */
    #[JsonProperty('discountInPayoutCurrency')]
    public ?float $discountInPayoutCurrency;

    /**
     * @var ?string $discountInPayoutCurrencyDisplay Display of the discount in payout currency format.
     */
    #[JsonProperty('discountInPayoutCurrencyDisplay')]
    public ?string $discountInPayoutCurrencyDisplay;

    /**
     * @var ?bool $isSubscription Indicates if the item is a subscription.
     */
    #[JsonProperty('isSubscription')]
    public ?bool $isSubscription;

    /**
     * @var ?string $subscription Subscription identifier associated with the item.
     */
    #[JsonProperty('subscription')]
    public ?string $subscription;

    /**
     * @var ?SubscriptionEntriesResponseItemOrderItemsItemFulfillments $fulfillments Fulfillment details for the item.
     */
    #[JsonProperty('fulfillments')]
    public ?SubscriptionEntriesResponseItemOrderItemsItemFulfillments $fulfillments;

    /**
     * @var ?SubscriptionEntriesResponseItemOrderItemsItemWithholdings $withholdings Withholding details for the item.
     */
    #[JsonProperty('withholdings')]
    public ?SubscriptionEntriesResponseItemOrderItemsItemWithholdings $withholdings;

    /**
     * @var ?float $proratedItemChangeAmount Prorated change amount for the item.
     */
    #[JsonProperty('proratedItemChangeAmount')]
    public ?float $proratedItemChangeAmount;

    /**
     * @var ?string $proratedItemChangeAmountDisplay Prorated change amount display format.
     */
    #[JsonProperty('proratedItemChangeAmountDisplay')]
    public ?string $proratedItemChangeAmountDisplay;

    /**
     * @var ?float $proratedItemChangeAmountInPayoutCurrency Prorated change amount in payout currency.
     */
    #[JsonProperty('proratedItemChangeAmountInPayoutCurrency')]
    public ?float $proratedItemChangeAmountInPayoutCurrency;

    /**
     * @var ?string $proratedItemChangeAmountInPayoutCurrencyDisplay Display format of the prorated change amount in payout currency.
     */
    #[JsonProperty('proratedItemChangeAmountInPayoutCurrencyDisplay')]
    public ?string $proratedItemChangeAmountInPayoutCurrencyDisplay;

    /**
     * @var ?float $proratedItemProratedCharge Total prorated charge for the item.
     */
    #[JsonProperty('proratedItemProratedCharge')]
    public ?float $proratedItemProratedCharge;

    /**
     * @var ?string $proratedItemProratedChargeDisplay Prorated charge display format.
     */
    #[JsonProperty('proratedItemProratedChargeDisplay')]
    public ?string $proratedItemProratedChargeDisplay;

    /**
     * @var ?float $proratedItemProratedChargeInPayoutCurrency Prorated charge in payout currency.
     */
    #[JsonProperty('proratedItemProratedChargeInPayoutCurrency')]
    public ?float $proratedItemProratedChargeInPayoutCurrency;

    /**
     * @var ?string $proratedItemProratedChargeInPayoutCurrencyDisplay Display format of prorated charge in payout currency.
     */
    #[JsonProperty('proratedItemProratedChargeInPayoutCurrencyDisplay')]
    public ?string $proratedItemProratedChargeInPayoutCurrencyDisplay;

    /**
     * @var ?float $proratedItemCreditAmount Total credit amount for the item.
     */
    #[JsonProperty('proratedItemCreditAmount')]
    public ?float $proratedItemCreditAmount;

    /**
     * @var ?string $proratedItemCreditAmountDisplay Display format of the total credit amount.
     */
    #[JsonProperty('proratedItemCreditAmountDisplay')]
    public ?string $proratedItemCreditAmountDisplay;

    /**
     * @var ?float $proratedItemCreditAmountInPayoutCurrency Credit amount in payout currency.
     */
    #[JsonProperty('proratedItemCreditAmountInPayoutCurrency')]
    public ?float $proratedItemCreditAmountInPayoutCurrency;

    /**
     * @var ?string $proratedItemCreditAmountInPayoutCurrencyDisplay Display format of the credit amount in payout currency.
     */
    #[JsonProperty('proratedItemCreditAmountInPayoutCurrencyDisplay')]
    public ?string $proratedItemCreditAmountInPayoutCurrencyDisplay;

    /**
     * @var ?float $proratedItemTaxAmount Tax amount for the prorated item.
     */
    #[JsonProperty('proratedItemTaxAmount')]
    public ?float $proratedItemTaxAmount;

    /**
     * @var ?string $proratedItemTaxAmountDisplay Tax amount display format.
     */
    #[JsonProperty('proratedItemTaxAmountDisplay')]
    public ?string $proratedItemTaxAmountDisplay;

    /**
     * @var ?float $proratedItemTaxAmountInPayoutCurrency Tax amount in payout currency.
     */
    #[JsonProperty('proratedItemTaxAmountInPayoutCurrency')]
    public ?float $proratedItemTaxAmountInPayoutCurrency;

    /**
     * @var ?string $proratedItemTaxAmountInPayoutCurrencyDisplay Display format of tax amount in payout currency.
     */
    #[JsonProperty('proratedItemTaxAmountInPayoutCurrencyDisplay')]
    public ?string $proratedItemTaxAmountInPayoutCurrencyDisplay;

    /**
     * @var ?float $proratedItemTotal Total prorated amount for the item.
     */
    #[JsonProperty('proratedItemTotal')]
    public ?float $proratedItemTotal;

    /**
     * @var ?string $proratedItemTotalDisplay Total prorated amount display format.
     */
    #[JsonProperty('proratedItemTotalDisplay')]
    public ?string $proratedItemTotalDisplay;

    /**
     * @var ?float $proratedItemTotalInPayoutCurrency Total prorated amount in payout currency.
     */
    #[JsonProperty('proratedItemTotalInPayoutCurrency')]
    public ?float $proratedItemTotalInPayoutCurrency;

    /**
     * @var ?string $proratedItemTotalInPayoutCurrencyDisplay Display format of the prorated total in payout currency.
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
     *   attributes?: ?SubscriptionEntriesResponseItemOrderItemsItemAttributes,
     *   discount?: ?float,
     *   discountDisplay?: ?string,
     *   discountInPayoutCurrency?: ?float,
     *   discountInPayoutCurrencyDisplay?: ?string,
     *   isSubscription?: ?bool,
     *   subscription?: ?string,
     *   fulfillments?: ?SubscriptionEntriesResponseItemOrderItemsItemFulfillments,
     *   withholdings?: ?SubscriptionEntriesResponseItemOrderItemsItemWithholdings,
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
        $this->attributes = $values['attributes'] ?? null;
        $this->discount = $values['discount'] ?? null;
        $this->discountDisplay = $values['discountDisplay'] ?? null;
        $this->discountInPayoutCurrency = $values['discountInPayoutCurrency'] ?? null;
        $this->discountInPayoutCurrencyDisplay = $values['discountInPayoutCurrencyDisplay'] ?? null;
        $this->isSubscription = $values['isSubscription'] ?? null;
        $this->subscription = $values['subscription'] ?? null;
        $this->fulfillments = $values['fulfillments'] ?? null;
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
