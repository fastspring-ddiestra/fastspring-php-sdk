<?php

namespace DFS\Types;

use DFS\Core\Json\JsonSerializableType;
use DFS\Core\Json\JsonProperty;
use DFS\Core\Types\ArrayType;
use DFS\Core\Types\Union;

/**
 * Pricing details for the US region.
 */
class GetAllProductPriceSuccessResponseProductsItemPricingUs extends JsonSerializableType
{
    /**
     * @var ?string $currency The currency used for the price.
     */
    #[JsonProperty('currency')]
    public ?string $currency;

    /**
     * @var ?float $price The price of the product.
     */
    #[JsonProperty('price')]
    public ?float $price;

    /**
     * @var ?string $display The price display format.
     */
    #[JsonProperty('display')]
    public ?string $display;

    /**
     * @var ?array<string, DiscountAppliedToProduct> $quantityDiscount Discounts applied based on quantity, keys are numeric strings.
     */
    #[JsonProperty('quantityDiscount'), ArrayType(['string' => DiscountAppliedToProduct::class])]
    public ?array $quantityDiscount;

    /**
     * @var (
     *    array<string, string>
     *   |string
     * )|null $discountReason Reason for the discount, keyed by language code (for example `{"en": "Seasonal Promotion"}`). When the product has no discount, the API returns the literal string `"null"` instead of an object.
     */
    #[JsonProperty('discountReason'), Union(['string' => 'string'], 'string', 'null')]
    public array|string|null $discountReason;

    /**
     * @var (
     *    int
     *   |string
     * )|null $discountPeriodCount The number of periods the discount is valid for. When the product has no discount, the API returns the literal string `"null"` instead of a number.
     */
    #[JsonProperty('discountPeriodCount'), Union('integer', 'string', 'null')]
    public int|string|null $discountPeriodCount;

    /**
     * @var ?GetAllProductPriceSuccessResponseProductsItemPricingUsAvailable $available Availability period for the pricing.
     */
    #[JsonProperty('available')]
    public ?GetAllProductPriceSuccessResponseProductsItemPricingUsAvailable $available;

    /**
     * @var ?float $setupFeePrice The setup fee for the product.
     */
    #[JsonProperty('setupFeePrice')]
    public ?float $setupFeePrice;

    /**
     * @var ?string $setupFeePriceDisplay The display format for the setup fee.
     */
    #[JsonProperty('setupFeePriceDisplay')]
    public ?string $setupFeePriceDisplay;

    /**
     * @var ?GetAllProductPriceSuccessResponseProductsItemPricingUsSetupFeeReason $setupFeeReason Reason for the setup fee.
     */
    #[JsonProperty('setupFeeReason')]
    public ?GetAllProductPriceSuccessResponseProductsItemPricingUsSetupFeeReason $setupFeeReason;

    /**
     * @param array{
     *   currency?: ?string,
     *   price?: ?float,
     *   display?: ?string,
     *   quantityDiscount?: ?array<string, DiscountAppliedToProduct>,
     *   discountReason?: (
     *    array<string, string>
     *   |string
     * )|null,
     *   discountPeriodCount?: (
     *    int
     *   |string
     * )|null,
     *   available?: ?GetAllProductPriceSuccessResponseProductsItemPricingUsAvailable,
     *   setupFeePrice?: ?float,
     *   setupFeePriceDisplay?: ?string,
     *   setupFeeReason?: ?GetAllProductPriceSuccessResponseProductsItemPricingUsSetupFeeReason,
     * } $values
     */
    public function __construct(
        array $values = [],
    ) {
        $this->currency = $values['currency'] ?? null;
        $this->price = $values['price'] ?? null;
        $this->display = $values['display'] ?? null;
        $this->quantityDiscount = $values['quantityDiscount'] ?? null;
        $this->discountReason = $values['discountReason'] ?? null;
        $this->discountPeriodCount = $values['discountPeriodCount'] ?? null;
        $this->available = $values['available'] ?? null;
        $this->setupFeePrice = $values['setupFeePrice'] ?? null;
        $this->setupFeePriceDisplay = $values['setupFeePriceDisplay'] ?? null;
        $this->setupFeeReason = $values['setupFeeReason'] ?? null;
    }

    /**
     * @return string
     */
    public function __toString(): string
    {
        return $this->toJson();
    }
}
