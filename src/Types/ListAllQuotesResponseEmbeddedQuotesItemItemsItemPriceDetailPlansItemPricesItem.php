<?php

namespace DFS\Types;

use DFS\Core\Json\JsonSerializableType;
use DFS\Core\Json\JsonProperty;
use DFS\Core\Types\ArrayType;

class ListAllQuotesResponseEmbeddedQuotesItemItemsItemPriceDetailPlansItemPricesItem extends JsonSerializableType
{
    /**
     * @var ?string $path Product path for pricing context.
     */
    #[JsonProperty('path')]
    public ?string $path;

    /**
     * @var ?float $showUnitListPrice Displayed list price per unit.
     */
    #[JsonProperty('showUnitListPrice')]
    public ?float $showUnitListPrice;

    /**
     * @var ?float $showUnitNetPrice Displayed net price per unit.
     */
    #[JsonProperty('showUnitNetPrice')]
    public ?float $showUnitNetPrice;

    /**
     * @var ?float $showExtendedNetPrice Displayed extended net price for all units.
     */
    #[JsonProperty('showExtendedNetPrice')]
    public ?float $showExtendedNetPrice;

    /**
     * @var ?float $showExtendedListPrice Displayed extended list price.
     */
    #[JsonProperty('showExtendedListPrice')]
    public ?float $showExtendedListPrice;

    /**
     * @var ?float $showUnitDiscountAmount Displayed discount amount per unit.
     */
    #[JsonProperty('showUnitDiscountAmount')]
    public ?float $showUnitDiscountAmount;

    /**
     * @var ?float $showExtendedDiscountAmount Displayed total discount across all units.
     */
    #[JsonProperty('showExtendedDiscountAmount')]
    public ?float $showExtendedDiscountAmount;

    /**
     * @var ?float $showExtendedTaxes Displayed total extended taxes.
     */
    #[JsonProperty('showExtendedTaxes')]
    public ?float $showExtendedTaxes;

    /**
     * @var ?float $showTaxPercent Displayed tax percentage.
     */
    #[JsonProperty('showTaxPercent')]
    public ?float $showTaxPercent;

    /**
     * @var ?float $subscriptionUnitListPrice Per-unit list price if this item is a subscription.
     */
    #[JsonProperty('subscriptionUnitListPrice')]
    public ?float $subscriptionUnitListPrice;

    /**
     * @var ?float $subscriptionExtendedNetPrice Extended net price for the subscription.
     */
    #[JsonProperty('subscriptionExtendedNetPrice')]
    public ?float $subscriptionExtendedNetPrice;

    /**
     * @var ?float $subscriptionUnitDiscountAmount Discount amount per subscription unit.
     */
    #[JsonProperty('subscriptionUnitDiscountAmount')]
    public ?float $subscriptionUnitDiscountAmount;

    /**
     * @var ?string $subscriptionTaxMode Tax mode for the subscription (NET or GROSS).
     */
    #[JsonProperty('subscriptionTaxMode')]
    public ?string $subscriptionTaxMode;

    /**
     * @var ?float $unitListPrice Raw list price per unit in base currency.
     */
    #[JsonProperty('unitListPrice')]
    public ?float $unitListPrice;

    /**
     * @var ?float $unitNetPrice Net price per unit in base currency.
     */
    #[JsonProperty('unitNetPrice')]
    public ?float $unitNetPrice;

    /**
     * @var ?float $unitDiscountAmount Discount amount per unit in base currency.
     */
    #[JsonProperty('unitDiscountAmount')]
    public ?float $unitDiscountAmount;

    /**
     * @var ?float $extendedListPrice Extended list price for all units.
     */
    #[JsonProperty('extendedListPrice')]
    public ?float $extendedListPrice;

    /**
     * @var ?float $extendedNetPrice Extended net price for all units.
     */
    #[JsonProperty('extendedNetPrice')]
    public ?float $extendedNetPrice;

    /**
     * @var ?float $extendedDiscountAmount Extended total discount across all units.
     */
    #[JsonProperty('extendedDiscountAmount')]
    public ?float $extendedDiscountAmount;

    /**
     * @var ?float $withTaxUnitListPrice Per-unit list price with tax included.
     */
    #[JsonProperty('withTaxUnitListPrice')]
    public ?float $withTaxUnitListPrice;

    /**
     * @var ?float $withTaxUnitNetPrice Per-unit net price with tax included.
     */
    #[JsonProperty('withTaxUnitNetPrice')]
    public ?float $withTaxUnitNetPrice;

    /**
     * @var ?float $withTaxUnitDiscountAmount Discount per unit, tax included.
     */
    #[JsonProperty('withTaxUnitDiscountAmount')]
    public ?float $withTaxUnitDiscountAmount;

    /**
     * @var ?float $withTaxExtendedListPrice Extended list price with tax included.
     */
    #[JsonProperty('withTaxExtendedListPrice')]
    public ?float $withTaxExtendedListPrice;

    /**
     * @var ?float $withTaxExtendedNetPrice Extended net price with tax included.
     */
    #[JsonProperty('withTaxExtendedNetPrice')]
    public ?float $withTaxExtendedNetPrice;

    /**
     * @var ?float $withTaxExtendedDiscountAmount Extended discount amount with tax included.
     */
    #[JsonProperty('withTaxExtendedDiscountAmount')]
    public ?float $withTaxExtendedDiscountAmount;

    /**
     * @var ?float $withoutTaxUnitListPrice List price per unit without tax.
     */
    #[JsonProperty('withoutTaxUnitListPrice')]
    public ?float $withoutTaxUnitListPrice;

    /**
     * @var ?float $withoutTaxUnitNetPrice Net price per unit without tax.
     */
    #[JsonProperty('withoutTaxUnitNetPrice')]
    public ?float $withoutTaxUnitNetPrice;

    /**
     * @var ?float $withoutTaxUnitDiscountAmount Discount per unit without tax.
     */
    #[JsonProperty('withoutTaxUnitDiscountAmount')]
    public ?float $withoutTaxUnitDiscountAmount;

    /**
     * @var ?float $withoutTaxExtendedListPrice Extended list price without tax.
     */
    #[JsonProperty('withoutTaxExtendedListPrice')]
    public ?float $withoutTaxExtendedListPrice;

    /**
     * @var ?float $withoutTaxExtendedNetPrice Extended net price without tax.
     */
    #[JsonProperty('withoutTaxExtendedNetPrice')]
    public ?float $withoutTaxExtendedNetPrice;

    /**
     * @var ?float $withoutTaxExtendedDiscountAmount Extended discount amount without tax.
     */
    #[JsonProperty('withoutTaxExtendedDiscountAmount')]
    public ?float $withoutTaxExtendedDiscountAmount;

    /**
     * @var ?float $discountPercent Percentage discount applied to this item.
     */
    #[JsonProperty('discountPercent')]
    public ?float $discountPercent;

    /**
     * @var ?float $withTaxUnitProductDiscount Product discount per unit, tax included.
     */
    #[JsonProperty('withTaxUnitProductDiscount')]
    public ?float $withTaxUnitProductDiscount;

    /**
     * @var ?float $withTaxExtendedProductDiscount Extended product discount with tax.
     */
    #[JsonProperty('withTaxExtendedProductDiscount')]
    public ?float $withTaxExtendedProductDiscount;

    /**
     * @var ?float $withoutTaxUnitProductDiscount Product discount per unit without tax.
     */
    #[JsonProperty('withoutTaxUnitProductDiscount')]
    public ?float $withoutTaxUnitProductDiscount;

    /**
     * @var ?float $withoutTaxExtendedProductDiscount Extended product discount without tax.
     */
    #[JsonProperty('withoutTaxExtendedProductDiscount')]
    public ?float $withoutTaxExtendedProductDiscount;

    /**
     * @var ?float $productDiscountPercent Discount percent specific to the product.
     */
    #[JsonProperty('productDiscountPercent')]
    public ?float $productDiscountPercent;

    /**
     * @var ?float $roundedWithoutTaxUnitNetPrice Rounded net unit price without tax.
     */
    #[JsonProperty('roundedWithoutTaxUnitNetPrice')]
    public ?float $roundedWithoutTaxUnitNetPrice;

    /**
     * @var ?float $roundedWithoutTaxExtendedNetPrice Rounded extended net price without tax.
     */
    #[JsonProperty('roundedWithoutTaxExtendedNetPrice')]
    public ?float $roundedWithoutTaxExtendedNetPrice;

    /**
     * @var ?float $roundedExtendedTaxes Rounded extended taxes.
     */
    #[JsonProperty('roundedExtendedTaxes')]
    public ?float $roundedExtendedTaxes;

    /**
     * @var ?float $roundedWithTaxExtendedNetPrice Rounded net price with tax included.
     */
    #[JsonProperty('roundedWithTaxExtendedNetPrice')]
    public ?float $roundedWithTaxExtendedNetPrice;

    /**
     * @var ?float $unitTaxes Tax per unit.
     */
    #[JsonProperty('unitTaxes')]
    public ?float $unitTaxes;

    /**
     * @var ?float $extendedTaxes Extended total taxes.
     */
    #[JsonProperty('extendedTaxes')]
    public ?float $extendedTaxes;

    /**
     * @var ?float $taxPercent Tax percentage.
     */
    #[JsonProperty('taxPercent')]
    public ?float $taxPercent;

    /**
     * @var ?float $sourceListPrice Source or original list price.
     */
    #[JsonProperty('sourceListPrice')]
    public ?float $sourceListPrice;

    /**
     * @var ?string $sourceCurrency Currency code used by the source price.
     */
    #[JsonProperty('sourceCurrency')]
    public ?string $sourceCurrency;

    /**
     * @var ?string $lineNumber Unique identifier for this price line.
     */
    #[JsonProperty('lineNumber')]
    public ?string $lineNumber;

    /**
     * @var ?float $withholdingAmount Withholding amount in base currency.
     */
    #[JsonProperty('withholdingAmount')]
    public ?float $withholdingAmount;

    /**
     * @var ?float $withholdingAmountUsd Withholding amount in USD, if different.
     */
    #[JsonProperty('withholdingAmountUSD')]
    public ?float $withholdingAmountUsd;

    /**
     * @var ?array<ListAllQuotesResponseEmbeddedQuotesItemItemsItemPriceDetailPlansItemPricesItemRulesItem> $rules Array of pricing rules applied.
     */
    #[JsonProperty('rules'), ArrayType([ListAllQuotesResponseEmbeddedQuotesItemItemsItemPriceDetailPlansItemPricesItemRulesItem::class])]
    public ?array $rules;

    /**
     * @var ?string $effectiveTaxMode Final tax mode determined by the plan.
     */
    #[JsonProperty('effectiveTaxMode')]
    public ?string $effectiveTaxMode;

    /**
     * @var ?bool $dateLimitsEnabled Indicates if date limits were enforced.
     */
    #[JsonProperty('dateLimitsEnabled')]
    public ?bool $dateLimitsEnabled;

    /**
     * @var ?array<ListAllQuotesResponseEmbeddedQuotesItemItemsItemPriceDetailPlansItemPricesItemDiscountTiersItem> $discountTiers Array of discount tier objects for this plan.
     */
    #[JsonProperty('discountTiers'), ArrayType([ListAllQuotesResponseEmbeddedQuotesItemItemsItemPriceDetailPlansItemPricesItemDiscountTiersItem::class])]
    public ?array $discountTiers;

    /**
     * @var ?array<DiscountApplied> $discounts Discounts applied at the plan level.
     */
    #[JsonProperty('discounts'), ArrayType([DiscountApplied::class])]
    public ?array $discounts;

    /**
     * @var ?float $withTaxStoreCurrencyExtendedNetPrice Extended net price (store currency) with tax.
     */
    #[JsonProperty('withTaxStoreCurrencyExtendedNetPrice')]
    public ?float $withTaxStoreCurrencyExtendedNetPrice;

    /**
     * @var ?float $withTaxUsdExtendedNetPrice Extended net price in USD with tax.
     */
    #[JsonProperty('withTaxUSDExtendedNetPrice')]
    public ?float $withTaxUsdExtendedNetPrice;

    /**
     * @var ?string $taxCode Code representing the tax classification.
     */
    #[JsonProperty('taxCode')]
    public ?string $taxCode;

    /**
     * @var ?string $taxFormat Format or category of tax (e.g., "DIGITAL_ONLY").
     */
    #[JsonProperty('taxFormat')]
    public ?string $taxFormat;

    /**
     * @var ?string $pricingPlanRenew Renewal policy for the pricing plan (e.g., "auto").
     */
    #[JsonProperty('pricingPlanRenew')]
    public ?string $pricingPlanRenew;

    /**
     * @var ?bool $customPrice Indicates if a custom price was used.
     */
    #[JsonProperty('customPrice')]
    public ?bool $customPrice;

    /**
     * @var ?bool $paidTrial Indicates if the trial period is paid.
     */
    #[JsonProperty('paidTrial')]
    public ?bool $paidTrial;

    /**
     * @var ?bool $paymentRequired Whether payment is required for the plan.
     */
    #[JsonProperty('paymentRequired')]
    public ?bool $paymentRequired;

    /**
     * @var ?bool $reactivationEnabled Indicates if reactivation is allowed.
     */
    #[JsonProperty('reactivationEnabled')]
    public ?bool $reactivationEnabled;

    /**
     * @var ?int $reactivationExpirationDays Days before a reactivation link expires.
     */
    #[JsonProperty('reactivationExpirationDays')]
    public ?int $reactivationExpirationDays;

    /**
     * @var ?float $taxExemptedUnitAmount Per-unit amount exempted from tax.
     */
    #[JsonProperty('taxExemptedUnitAmount')]
    public ?float $taxExemptedUnitAmount;

    /**
     * @var ?float $taxExemptedExtendedAmount Extended total amount exempted from tax.
     */
    #[JsonProperty('taxExemptedExtendedAmount')]
    public ?float $taxExemptedExtendedAmount;

    /**
     * @var ?float $withoutTaxExemptionUnitNetPrice Net price per unit when not tax-exempt.
     */
    #[JsonProperty('withoutTaxExemptionUnitNetPrice')]
    public ?float $withoutTaxExemptionUnitNetPrice;

    /**
     * @var ?float $withoutTaxExemptionUnitListPrice List price per unit when not tax-exempt.
     */
    #[JsonProperty('withoutTaxExemptionUnitListPrice')]
    public ?float $withoutTaxExemptionUnitListPrice;

    /**
     * @var ?int $quantity Quantity used in pricing calculations.
     */
    #[JsonProperty('quantity')]
    public ?int $quantity;

    /**
     * @var ?string $discountPath Path for applying the discount, if any.
     */
    #[JsonProperty('discountPath')]
    public ?string $discountPath;

    /**
     * @param array{
     *   path?: ?string,
     *   showUnitListPrice?: ?float,
     *   showUnitNetPrice?: ?float,
     *   showExtendedNetPrice?: ?float,
     *   showExtendedListPrice?: ?float,
     *   showUnitDiscountAmount?: ?float,
     *   showExtendedDiscountAmount?: ?float,
     *   showExtendedTaxes?: ?float,
     *   showTaxPercent?: ?float,
     *   subscriptionUnitListPrice?: ?float,
     *   subscriptionExtendedNetPrice?: ?float,
     *   subscriptionUnitDiscountAmount?: ?float,
     *   subscriptionTaxMode?: ?string,
     *   unitListPrice?: ?float,
     *   unitNetPrice?: ?float,
     *   unitDiscountAmount?: ?float,
     *   extendedListPrice?: ?float,
     *   extendedNetPrice?: ?float,
     *   extendedDiscountAmount?: ?float,
     *   withTaxUnitListPrice?: ?float,
     *   withTaxUnitNetPrice?: ?float,
     *   withTaxUnitDiscountAmount?: ?float,
     *   withTaxExtendedListPrice?: ?float,
     *   withTaxExtendedNetPrice?: ?float,
     *   withTaxExtendedDiscountAmount?: ?float,
     *   withoutTaxUnitListPrice?: ?float,
     *   withoutTaxUnitNetPrice?: ?float,
     *   withoutTaxUnitDiscountAmount?: ?float,
     *   withoutTaxExtendedListPrice?: ?float,
     *   withoutTaxExtendedNetPrice?: ?float,
     *   withoutTaxExtendedDiscountAmount?: ?float,
     *   discountPercent?: ?float,
     *   withTaxUnitProductDiscount?: ?float,
     *   withTaxExtendedProductDiscount?: ?float,
     *   withoutTaxUnitProductDiscount?: ?float,
     *   withoutTaxExtendedProductDiscount?: ?float,
     *   productDiscountPercent?: ?float,
     *   roundedWithoutTaxUnitNetPrice?: ?float,
     *   roundedWithoutTaxExtendedNetPrice?: ?float,
     *   roundedExtendedTaxes?: ?float,
     *   roundedWithTaxExtendedNetPrice?: ?float,
     *   unitTaxes?: ?float,
     *   extendedTaxes?: ?float,
     *   taxPercent?: ?float,
     *   sourceListPrice?: ?float,
     *   sourceCurrency?: ?string,
     *   lineNumber?: ?string,
     *   withholdingAmount?: ?float,
     *   withholdingAmountUsd?: ?float,
     *   rules?: ?array<ListAllQuotesResponseEmbeddedQuotesItemItemsItemPriceDetailPlansItemPricesItemRulesItem>,
     *   effectiveTaxMode?: ?string,
     *   dateLimitsEnabled?: ?bool,
     *   discountTiers?: ?array<ListAllQuotesResponseEmbeddedQuotesItemItemsItemPriceDetailPlansItemPricesItemDiscountTiersItem>,
     *   discounts?: ?array<DiscountApplied>,
     *   withTaxStoreCurrencyExtendedNetPrice?: ?float,
     *   withTaxUsdExtendedNetPrice?: ?float,
     *   taxCode?: ?string,
     *   taxFormat?: ?string,
     *   pricingPlanRenew?: ?string,
     *   customPrice?: ?bool,
     *   paidTrial?: ?bool,
     *   paymentRequired?: ?bool,
     *   reactivationEnabled?: ?bool,
     *   reactivationExpirationDays?: ?int,
     *   taxExemptedUnitAmount?: ?float,
     *   taxExemptedExtendedAmount?: ?float,
     *   withoutTaxExemptionUnitNetPrice?: ?float,
     *   withoutTaxExemptionUnitListPrice?: ?float,
     *   quantity?: ?int,
     *   discountPath?: ?string,
     * } $values
     */
    public function __construct(
        array $values = [],
    ) {
        $this->path = $values['path'] ?? null;
        $this->showUnitListPrice = $values['showUnitListPrice'] ?? null;
        $this->showUnitNetPrice = $values['showUnitNetPrice'] ?? null;
        $this->showExtendedNetPrice = $values['showExtendedNetPrice'] ?? null;
        $this->showExtendedListPrice = $values['showExtendedListPrice'] ?? null;
        $this->showUnitDiscountAmount = $values['showUnitDiscountAmount'] ?? null;
        $this->showExtendedDiscountAmount = $values['showExtendedDiscountAmount'] ?? null;
        $this->showExtendedTaxes = $values['showExtendedTaxes'] ?? null;
        $this->showTaxPercent = $values['showTaxPercent'] ?? null;
        $this->subscriptionUnitListPrice = $values['subscriptionUnitListPrice'] ?? null;
        $this->subscriptionExtendedNetPrice = $values['subscriptionExtendedNetPrice'] ?? null;
        $this->subscriptionUnitDiscountAmount = $values['subscriptionUnitDiscountAmount'] ?? null;
        $this->subscriptionTaxMode = $values['subscriptionTaxMode'] ?? null;
        $this->unitListPrice = $values['unitListPrice'] ?? null;
        $this->unitNetPrice = $values['unitNetPrice'] ?? null;
        $this->unitDiscountAmount = $values['unitDiscountAmount'] ?? null;
        $this->extendedListPrice = $values['extendedListPrice'] ?? null;
        $this->extendedNetPrice = $values['extendedNetPrice'] ?? null;
        $this->extendedDiscountAmount = $values['extendedDiscountAmount'] ?? null;
        $this->withTaxUnitListPrice = $values['withTaxUnitListPrice'] ?? null;
        $this->withTaxUnitNetPrice = $values['withTaxUnitNetPrice'] ?? null;
        $this->withTaxUnitDiscountAmount = $values['withTaxUnitDiscountAmount'] ?? null;
        $this->withTaxExtendedListPrice = $values['withTaxExtendedListPrice'] ?? null;
        $this->withTaxExtendedNetPrice = $values['withTaxExtendedNetPrice'] ?? null;
        $this->withTaxExtendedDiscountAmount = $values['withTaxExtendedDiscountAmount'] ?? null;
        $this->withoutTaxUnitListPrice = $values['withoutTaxUnitListPrice'] ?? null;
        $this->withoutTaxUnitNetPrice = $values['withoutTaxUnitNetPrice'] ?? null;
        $this->withoutTaxUnitDiscountAmount = $values['withoutTaxUnitDiscountAmount'] ?? null;
        $this->withoutTaxExtendedListPrice = $values['withoutTaxExtendedListPrice'] ?? null;
        $this->withoutTaxExtendedNetPrice = $values['withoutTaxExtendedNetPrice'] ?? null;
        $this->withoutTaxExtendedDiscountAmount = $values['withoutTaxExtendedDiscountAmount'] ?? null;
        $this->discountPercent = $values['discountPercent'] ?? null;
        $this->withTaxUnitProductDiscount = $values['withTaxUnitProductDiscount'] ?? null;
        $this->withTaxExtendedProductDiscount = $values['withTaxExtendedProductDiscount'] ?? null;
        $this->withoutTaxUnitProductDiscount = $values['withoutTaxUnitProductDiscount'] ?? null;
        $this->withoutTaxExtendedProductDiscount = $values['withoutTaxExtendedProductDiscount'] ?? null;
        $this->productDiscountPercent = $values['productDiscountPercent'] ?? null;
        $this->roundedWithoutTaxUnitNetPrice = $values['roundedWithoutTaxUnitNetPrice'] ?? null;
        $this->roundedWithoutTaxExtendedNetPrice = $values['roundedWithoutTaxExtendedNetPrice'] ?? null;
        $this->roundedExtendedTaxes = $values['roundedExtendedTaxes'] ?? null;
        $this->roundedWithTaxExtendedNetPrice = $values['roundedWithTaxExtendedNetPrice'] ?? null;
        $this->unitTaxes = $values['unitTaxes'] ?? null;
        $this->extendedTaxes = $values['extendedTaxes'] ?? null;
        $this->taxPercent = $values['taxPercent'] ?? null;
        $this->sourceListPrice = $values['sourceListPrice'] ?? null;
        $this->sourceCurrency = $values['sourceCurrency'] ?? null;
        $this->lineNumber = $values['lineNumber'] ?? null;
        $this->withholdingAmount = $values['withholdingAmount'] ?? null;
        $this->withholdingAmountUsd = $values['withholdingAmountUsd'] ?? null;
        $this->rules = $values['rules'] ?? null;
        $this->effectiveTaxMode = $values['effectiveTaxMode'] ?? null;
        $this->dateLimitsEnabled = $values['dateLimitsEnabled'] ?? null;
        $this->discountTiers = $values['discountTiers'] ?? null;
        $this->discounts = $values['discounts'] ?? null;
        $this->withTaxStoreCurrencyExtendedNetPrice = $values['withTaxStoreCurrencyExtendedNetPrice'] ?? null;
        $this->withTaxUsdExtendedNetPrice = $values['withTaxUsdExtendedNetPrice'] ?? null;
        $this->taxCode = $values['taxCode'] ?? null;
        $this->taxFormat = $values['taxFormat'] ?? null;
        $this->pricingPlanRenew = $values['pricingPlanRenew'] ?? null;
        $this->customPrice = $values['customPrice'] ?? null;
        $this->paidTrial = $values['paidTrial'] ?? null;
        $this->paymentRequired = $values['paymentRequired'] ?? null;
        $this->reactivationEnabled = $values['reactivationEnabled'] ?? null;
        $this->reactivationExpirationDays = $values['reactivationExpirationDays'] ?? null;
        $this->taxExemptedUnitAmount = $values['taxExemptedUnitAmount'] ?? null;
        $this->taxExemptedExtendedAmount = $values['taxExemptedExtendedAmount'] ?? null;
        $this->withoutTaxExemptionUnitNetPrice = $values['withoutTaxExemptionUnitNetPrice'] ?? null;
        $this->withoutTaxExemptionUnitListPrice = $values['withoutTaxExemptionUnitListPrice'] ?? null;
        $this->quantity = $values['quantity'] ?? null;
        $this->discountPath = $values['discountPath'] ?? null;
    }

    /**
     * @return string
     */
    public function __toString(): string
    {
        return $this->toJson();
    }
}
