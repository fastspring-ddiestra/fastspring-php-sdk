<?php

namespace DFS\Types;

use DFS\Core\Json\JsonSerializableType;
use DFS\Core\Json\JsonProperty;
use DFS\Core\Types\ArrayType;
use DFS\Core\Types\Union;

class ListAllQuotesResponseEmbeddedQuotesItemItemsItem extends JsonSerializableType
{
    /**
     * @var ?string $product Product identifier or name.
     */
    #[JsonProperty('product')]
    public ?string $product;

    /**
     * @var ?array<string, ?string> $attributes Custom key-value pairs set on this quote item. Returns `null` when no attributes were set.
     */
    #[JsonProperty('attributes'), ArrayType(['string' => new Union('string', 'null')])]
    public ?array $attributes;

    /**
     * @var ?bool $customPrice Indicates if the price is custom.
     */
    #[JsonProperty('customPrice')]
    public ?bool $customPrice;

    /**
     * @var ?string $display Display name for the product.
     */
    #[JsonProperty('display')]
    public ?string $display;

    /**
     * @var ?string $image Image filename or URL, if applicable.
     */
    #[JsonProperty('image')]
    public ?string $image;

    /**
     * @var ?string $intervalCount Number of intervals (e.g., for a subscription).
     */
    #[JsonProperty('intervalCount')]
    public ?string $intervalCount;

    /**
     * @var ?string $period Billing period for the product (e.g., Monthly).
     */
    #[JsonProperty('period')]
    public ?string $period;

    /**
     * @var ?string $periodDays Number of days in the billing period.
     */
    #[JsonProperty('periodDays')]
    public ?string $periodDays;

    /**
     * @var ?int $quantity Quantity of the product.
     */
    #[JsonProperty('quantity')]
    public ?int $quantity;

    /**
     * @var ?array<ListAllQuotesResponseEmbeddedQuotesItemItemsItemRenewIntoProductsItem> $renewIntoProducts Array of product(s) into which this item can renew.
     */
    #[JsonProperty('renewIntoProducts'), ArrayType([ListAllQuotesResponseEmbeddedQuotesItemItemsItemRenewIntoProductsItem::class])]
    public ?array $renewIntoProducts;

    /**
     * @var ?array<ListAllQuotesResponseEmbeddedQuotesItemItemsItemTaxesItem> $taxes Tax details for this item.
     */
    #[JsonProperty('taxes'), ArrayType([ListAllQuotesResponseEmbeddedQuotesItemItemsItemTaxesItem::class])]
    public ?array $taxes;

    /**
     * @var ?int $trialDays Number of trial days, if applicable.
     */
    #[JsonProperty('trialDays')]
    public ?int $trialDays;

    /**
     * @var ?bool $subscription Indicates if the item is a subscription.
     */
    #[JsonProperty('subscription')]
    public ?bool $subscription;

    /**
     * @var ?float $unitTrialPrice Trial price per unit, if applicable.
     */
    #[JsonProperty('unitTrialPrice')]
    public ?float $unitTrialPrice;

    /**
     * @var ?float $trialPriceWithoutTax Trial price without tax, if any.
     */
    #[JsonProperty('trialPriceWithoutTax')]
    public ?float $trialPriceWithoutTax;

    /**
     * @var ?float $trialExtendedPrice Extended price for the trial, if any.
     */
    #[JsonProperty('trialExtendedPrice')]
    public ?float $trialExtendedPrice;

    /**
     * @var ?float $trialExtendedPriceWithoutTax Extended trial price without tax.
     */
    #[JsonProperty('trialExtendedPriceWithoutTax')]
    public ?float $trialExtendedPriceWithoutTax;

    /**
     * @var ?float $trialUnitTax Tax per unit during trial.
     */
    #[JsonProperty('trialUnitTax')]
    public ?float $trialUnitTax;

    /**
     * @var ?float $trialExtendedTax Extended trial tax, if any.
     */
    #[JsonProperty('trialExtendedTax')]
    public ?float $trialExtendedTax;

    /**
     * @var ?string $driver Driver or source reference, if any.
     */
    #[JsonProperty('driver')]
    public ?string $driver;

    /**
     * @var ?string $type Additional type info.
     */
    #[JsonProperty('type')]
    public ?string $type;

    /**
     * @var ?float $unitCouponDiscount Discount per unit from a coupon.
     */
    #[JsonProperty('unitCouponDiscount')]
    public ?float $unitCouponDiscount;

    /**
     * @var ?string $unitCouponDiscountDisplay Display format of coupon discount per unit.
     */
    #[JsonProperty('unitCouponDiscountDisplay')]
    public ?string $unitCouponDiscountDisplay;

    /**
     * @var ?float $unitCouponDiscountInPayoutCurrency Coupon discount in the payout currency.
     */
    #[JsonProperty('unitCouponDiscountInPayoutCurrency')]
    public ?float $unitCouponDiscountInPayoutCurrency;

    /**
     * @var ?string $unitCouponDiscountInPayoutCurrencyDisplay Display format of the coupon discount in payout currency.
     */
    #[JsonProperty('unitCouponDiscountInPayoutCurrencyDisplay')]
    public ?string $unitCouponDiscountInPayoutCurrencyDisplay;

    /**
     * @var ?float $unitDiscount Amount of discount per unit in base currency.
     */
    #[JsonProperty('unitDiscount')]
    public ?float $unitDiscount;

    /**
     * @var ?float $unitDiscountWithoutTax Per-unit discount before tax.
     */
    #[JsonProperty('unitDiscountWithoutTax')]
    public ?float $unitDiscountWithoutTax;

    /**
     * @var ?string $unitDiscountDisplay Formatted display of the discount per unit.
     */
    #[JsonProperty('unitDiscountDisplay')]
    public ?string $unitDiscountDisplay;

    /**
     * @var ?float $unitDiscountInPayoutCurrency Per-unit discount in payout currency.
     */
    #[JsonProperty('unitDiscountInPayoutCurrency')]
    public ?float $unitDiscountInPayoutCurrency;

    /**
     * @var ?string $unitDiscountInPayoutCurrencyDisplay Display format of the discount in payout currency.
     */
    #[JsonProperty('unitDiscountInPayoutCurrencyDisplay')]
    public ?string $unitDiscountInPayoutCurrencyDisplay;

    /**
     * @var ?float $unitListPrice List price per unit in the base currency.
     */
    #[JsonProperty('unitListPrice')]
    public ?float $unitListPrice;

    /**
     * @var ?string $unitListPriceDisplay Formatted display of the list price per unit in base currency.
     */
    #[JsonProperty('unitListPriceDisplay')]
    public ?string $unitListPriceDisplay;

    /**
     * @var ?float $unitListPriceInPayoutCurrency Per-unit list price in payout currency.
     */
    #[JsonProperty('unitListPriceInPayoutCurrency')]
    public ?float $unitListPriceInPayoutCurrency;

    /**
     * @var ?string $unitListPriceInPayoutCurrencyDisplay Formatted display of the list price in payout currency.
     */
    #[JsonProperty('unitListPriceInPayoutCurrencyDisplay')]
    public ?string $unitListPriceInPayoutCurrencyDisplay;

    /**
     * @var ?float $unitPrice Final price per unit in base currency.
     */
    #[JsonProperty('unitPrice')]
    public ?float $unitPrice;

    /**
     * @var ?string $unitPriceDisplay Formatted display of the final unit price.
     */
    #[JsonProperty('unitPriceDisplay')]
    public ?string $unitPriceDisplay;

    /**
     * @var ?float $unitPriceInPayoutCurrency Final price per unit in the payout currency.
     */
    #[JsonProperty('unitPriceInPayoutCurrency')]
    public ?float $unitPriceInPayoutCurrency;

    /**
     * @var ?string $unitPriceInPayoutCurrencyDisplay Formatted display of the final unit price in payout currency.
     */
    #[JsonProperty('unitPriceInPayoutCurrencyDisplay')]
    public ?string $unitPriceInPayoutCurrencyDisplay;

    /**
     * @var ?float $unitPriceWithoutTax Final unit price without tax.
     */
    #[JsonProperty('unitPriceWithoutTax')]
    public ?float $unitPriceWithoutTax;

    /**
     * @var ?string $unitPriceWithoutTaxDisplay Formatted display of the unit price without tax.
     */
    #[JsonProperty('unitPriceWithoutTaxDisplay')]
    public ?string $unitPriceWithoutTaxDisplay;

    /**
     * @var ?float $unitListPriceWithoutTax Original list price per unit before tax.
     */
    #[JsonProperty('unitListPriceWithoutTax')]
    public ?float $unitListPriceWithoutTax;

    /**
     * @var ?string $unitListPriceWithoutTaxDisplay Formatted display of the list price before tax.
     */
    #[JsonProperty('unitListPriceWithoutTaxDisplay')]
    public ?string $unitListPriceWithoutTaxDisplay;

    /**
     * @var ?string $grossModeOption Gross mode option, if applicable.
     */
    #[JsonProperty('grossModeOption')]
    public ?string $grossModeOption;

    /**
     * @var ?string $taxMode Whether tax is NET or GROSS for this item.
     */
    #[JsonProperty('taxMode')]
    public ?string $taxMode;

    /**
     * @var ?ListAllQuotesResponseEmbeddedQuotesItemItemsItemPriceDetail $priceDetail Detailed breakdown of the item's pricing.
     */
    #[JsonProperty('priceDetail')]
    public ?ListAllQuotesResponseEmbeddedQuotesItemItemsItemPriceDetail $priceDetail;

    /**
     * @var ?string $quantityBehavior Determines how quantity changes are handled.
     */
    #[JsonProperty('quantityBehavior')]
    public ?string $quantityBehavior;

    /**
     * @var ?int $quantityDefault Default quantity if none is specified.
     */
    #[JsonProperty('quantityDefault')]
    public ?int $quantityDefault;

    /**
     * @var ?int $discountDuration Number of intervals the discount remains valid.
     */
    #[JsonProperty('discountDuration')]
    public ?int $discountDuration;

    /**
     * @var ?string $cancellationChoice Cancellation policy (e.g., AFTER_LAST_NOTIFICATION).
     */
    #[JsonProperty('cancellationChoice')]
    public ?string $cancellationChoice;

    /**
     * @var ?bool $startNewTerm Whether a new subscription term should begin.
     */
    #[JsonProperty('startNewTerm')]
    public ?bool $startNewTerm;

    /**
     * @var ?bool $subscriptionCancelDisabled Indicates if subscription cancellation is disabled.
     */
    #[JsonProperty('subscriptionCancelDisabled')]
    public ?bool $subscriptionCancelDisabled;

    /**
     * @var ?array<ListAllQuotesResponseEmbeddedQuotesItemItemsItemNotificationsItem> $notifications Notification rules for different events.
     */
    #[JsonProperty('notifications'), ArrayType([ListAllQuotesResponseEmbeddedQuotesItemItemsItemNotificationsItem::class])]
    public ?array $notifications;

    /**
     * @var ?ListAllQuotesResponseEmbeddedQuotesItemItemsItemProductDescriptions $productDescriptions Localized display and summary of the product.
     */
    #[JsonProperty('productDescriptions')]
    public ?ListAllQuotesResponseEmbeddedQuotesItemItemsItemProductDescriptions $productDescriptions;

    /**
     * @param array{
     *   product?: ?string,
     *   attributes?: ?array<string, ?string>,
     *   customPrice?: ?bool,
     *   display?: ?string,
     *   image?: ?string,
     *   intervalCount?: ?string,
     *   period?: ?string,
     *   periodDays?: ?string,
     *   quantity?: ?int,
     *   renewIntoProducts?: ?array<ListAllQuotesResponseEmbeddedQuotesItemItemsItemRenewIntoProductsItem>,
     *   taxes?: ?array<ListAllQuotesResponseEmbeddedQuotesItemItemsItemTaxesItem>,
     *   trialDays?: ?int,
     *   subscription?: ?bool,
     *   unitTrialPrice?: ?float,
     *   trialPriceWithoutTax?: ?float,
     *   trialExtendedPrice?: ?float,
     *   trialExtendedPriceWithoutTax?: ?float,
     *   trialUnitTax?: ?float,
     *   trialExtendedTax?: ?float,
     *   driver?: ?string,
     *   type?: ?string,
     *   unitCouponDiscount?: ?float,
     *   unitCouponDiscountDisplay?: ?string,
     *   unitCouponDiscountInPayoutCurrency?: ?float,
     *   unitCouponDiscountInPayoutCurrencyDisplay?: ?string,
     *   unitDiscount?: ?float,
     *   unitDiscountWithoutTax?: ?float,
     *   unitDiscountDisplay?: ?string,
     *   unitDiscountInPayoutCurrency?: ?float,
     *   unitDiscountInPayoutCurrencyDisplay?: ?string,
     *   unitListPrice?: ?float,
     *   unitListPriceDisplay?: ?string,
     *   unitListPriceInPayoutCurrency?: ?float,
     *   unitListPriceInPayoutCurrencyDisplay?: ?string,
     *   unitPrice?: ?float,
     *   unitPriceDisplay?: ?string,
     *   unitPriceInPayoutCurrency?: ?float,
     *   unitPriceInPayoutCurrencyDisplay?: ?string,
     *   unitPriceWithoutTax?: ?float,
     *   unitPriceWithoutTaxDisplay?: ?string,
     *   unitListPriceWithoutTax?: ?float,
     *   unitListPriceWithoutTaxDisplay?: ?string,
     *   grossModeOption?: ?string,
     *   taxMode?: ?string,
     *   priceDetail?: ?ListAllQuotesResponseEmbeddedQuotesItemItemsItemPriceDetail,
     *   quantityBehavior?: ?string,
     *   quantityDefault?: ?int,
     *   discountDuration?: ?int,
     *   cancellationChoice?: ?string,
     *   startNewTerm?: ?bool,
     *   subscriptionCancelDisabled?: ?bool,
     *   notifications?: ?array<ListAllQuotesResponseEmbeddedQuotesItemItemsItemNotificationsItem>,
     *   productDescriptions?: ?ListAllQuotesResponseEmbeddedQuotesItemItemsItemProductDescriptions,
     * } $values
     */
    public function __construct(
        array $values = [],
    ) {
        $this->product = $values['product'] ?? null;
        $this->attributes = $values['attributes'] ?? null;
        $this->customPrice = $values['customPrice'] ?? null;
        $this->display = $values['display'] ?? null;
        $this->image = $values['image'] ?? null;
        $this->intervalCount = $values['intervalCount'] ?? null;
        $this->period = $values['period'] ?? null;
        $this->periodDays = $values['periodDays'] ?? null;
        $this->quantity = $values['quantity'] ?? null;
        $this->renewIntoProducts = $values['renewIntoProducts'] ?? null;
        $this->taxes = $values['taxes'] ?? null;
        $this->trialDays = $values['trialDays'] ?? null;
        $this->subscription = $values['subscription'] ?? null;
        $this->unitTrialPrice = $values['unitTrialPrice'] ?? null;
        $this->trialPriceWithoutTax = $values['trialPriceWithoutTax'] ?? null;
        $this->trialExtendedPrice = $values['trialExtendedPrice'] ?? null;
        $this->trialExtendedPriceWithoutTax = $values['trialExtendedPriceWithoutTax'] ?? null;
        $this->trialUnitTax = $values['trialUnitTax'] ?? null;
        $this->trialExtendedTax = $values['trialExtendedTax'] ?? null;
        $this->driver = $values['driver'] ?? null;
        $this->type = $values['type'] ?? null;
        $this->unitCouponDiscount = $values['unitCouponDiscount'] ?? null;
        $this->unitCouponDiscountDisplay = $values['unitCouponDiscountDisplay'] ?? null;
        $this->unitCouponDiscountInPayoutCurrency = $values['unitCouponDiscountInPayoutCurrency'] ?? null;
        $this->unitCouponDiscountInPayoutCurrencyDisplay = $values['unitCouponDiscountInPayoutCurrencyDisplay'] ?? null;
        $this->unitDiscount = $values['unitDiscount'] ?? null;
        $this->unitDiscountWithoutTax = $values['unitDiscountWithoutTax'] ?? null;
        $this->unitDiscountDisplay = $values['unitDiscountDisplay'] ?? null;
        $this->unitDiscountInPayoutCurrency = $values['unitDiscountInPayoutCurrency'] ?? null;
        $this->unitDiscountInPayoutCurrencyDisplay = $values['unitDiscountInPayoutCurrencyDisplay'] ?? null;
        $this->unitListPrice = $values['unitListPrice'] ?? null;
        $this->unitListPriceDisplay = $values['unitListPriceDisplay'] ?? null;
        $this->unitListPriceInPayoutCurrency = $values['unitListPriceInPayoutCurrency'] ?? null;
        $this->unitListPriceInPayoutCurrencyDisplay = $values['unitListPriceInPayoutCurrencyDisplay'] ?? null;
        $this->unitPrice = $values['unitPrice'] ?? null;
        $this->unitPriceDisplay = $values['unitPriceDisplay'] ?? null;
        $this->unitPriceInPayoutCurrency = $values['unitPriceInPayoutCurrency'] ?? null;
        $this->unitPriceInPayoutCurrencyDisplay = $values['unitPriceInPayoutCurrencyDisplay'] ?? null;
        $this->unitPriceWithoutTax = $values['unitPriceWithoutTax'] ?? null;
        $this->unitPriceWithoutTaxDisplay = $values['unitPriceWithoutTaxDisplay'] ?? null;
        $this->unitListPriceWithoutTax = $values['unitListPriceWithoutTax'] ?? null;
        $this->unitListPriceWithoutTaxDisplay = $values['unitListPriceWithoutTaxDisplay'] ?? null;
        $this->grossModeOption = $values['grossModeOption'] ?? null;
        $this->taxMode = $values['taxMode'] ?? null;
        $this->priceDetail = $values['priceDetail'] ?? null;
        $this->quantityBehavior = $values['quantityBehavior'] ?? null;
        $this->quantityDefault = $values['quantityDefault'] ?? null;
        $this->discountDuration = $values['discountDuration'] ?? null;
        $this->cancellationChoice = $values['cancellationChoice'] ?? null;
        $this->startNewTerm = $values['startNewTerm'] ?? null;
        $this->subscriptionCancelDisabled = $values['subscriptionCancelDisabled'] ?? null;
        $this->notifications = $values['notifications'] ?? null;
        $this->productDescriptions = $values['productDescriptions'] ?? null;
    }

    /**
     * @return string
     */
    public function __toString(): string
    {
        return $this->toJson();
    }
}
