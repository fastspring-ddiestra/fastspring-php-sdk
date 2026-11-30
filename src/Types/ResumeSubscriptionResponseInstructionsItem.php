<?php

namespace DFS\Types;

use DFS\Core\Json\JsonSerializableType;
use DFS\Core\Json\JsonProperty;
use DateTime;
use DFS\Core\Types\Date;

class ResumeSubscriptionResponseInstructionsItem extends JsonSerializableType
{
    /**
     * @var ?string $product Identifier for the product associated with the instruction.
     */
    #[JsonProperty('product')]
    public ?string $product;

    /**
     * @var ?string $type Type of the instruction (e.g., regular, discounted).
     */
    #[JsonProperty('type')]
    public ?string $type;

    /**
     * @var ?bool $isNotTrial Indicates whether the instruction is not for a trial period.
     */
    #[JsonProperty('isNotTrial')]
    public ?bool $isNotTrial;

    /**
     * @var ?int $periodStartDate Timestamp of the period start date in milliseconds.
     */
    #[JsonProperty('periodStartDate')]
    public ?int $periodStartDate;

    /**
     * @var ?int $periodStartDateValue Value of the period start date in milliseconds.
     */
    #[JsonProperty('periodStartDateValue')]
    public ?int $periodStartDateValue;

    /**
     * @var ?int $periodStartDateInSeconds Period start date in seconds.
     */
    #[JsonProperty('periodStartDateInSeconds')]
    public ?int $periodStartDateInSeconds;

    /**
     * @var ?string $periodStartDateDisplay Formatted display of the period start date.
     */
    #[JsonProperty('periodStartDateDisplay')]
    public ?string $periodStartDateDisplay;

    /**
     * @var ?DateTime $periodStartDateDisplayIso8601 ISO 8601 formatted period start date.
     */
    #[JsonProperty('periodStartDateDisplayISO8601'), Date(Date::TYPE_DATE)]
    public ?DateTime $periodStartDateDisplayIso8601;

    /**
     * @var ?int $periodEndDate Timestamp of the period end date in milliseconds. Can be null if not applicable.
     */
    #[JsonProperty('periodEndDate')]
    public ?int $periodEndDate;

    /**
     * @var ?int $periodEndDateValue Value of the period end date in milliseconds. Can be null if not applicable.
     */
    #[JsonProperty('periodEndDateValue')]
    public ?int $periodEndDateValue;

    /**
     * @var ?int $periodEndDateInSeconds Period end date in seconds. Can be null if not applicable.
     */
    #[JsonProperty('periodEndDateInSeconds')]
    public ?int $periodEndDateInSeconds;

    /**
     * @var ?string $periodEndDateDisplay Formatted display of the period end date. Can be null if not applicable.
     */
    #[JsonProperty('periodEndDateDisplay')]
    public ?string $periodEndDateDisplay;

    /**
     * @var ?DateTime $periodEndDateDisplayIso8601 ISO 8601 formatted period end date. Can be null if not applicable.
     */
    #[JsonProperty('periodEndDateDisplayISO8601'), Date(Date::TYPE_DATE)]
    public ?DateTime $periodEndDateDisplayIso8601;

    /**
     * @var ?string $intervalUnit Unit of the subscription interval (e.g., year, month).
     */
    #[JsonProperty('intervalUnit')]
    public ?string $intervalUnit;

    /**
     * @var ?int $intervalLength Length of the subscription interval.
     */
    #[JsonProperty('intervalLength')]
    public ?int $intervalLength;

    /**
     * @var ?float $discountPercent Discount percentage applied during the period.
     */
    #[JsonProperty('discountPercent')]
    public ?float $discountPercent;

    /**
     * @var ?float $discountPercentValue Value of the discount percentage.
     */
    #[JsonProperty('discountPercentValue')]
    public ?float $discountPercentValue;

    /**
     * @var ?string $discountPercentDisplay Formatted display of the discount percentage.
     */
    #[JsonProperty('discountPercentDisplay')]
    public ?string $discountPercentDisplay;

    /**
     * @var ?float $discountTotal Total discount amount during the period.
     */
    #[JsonProperty('discountTotal')]
    public ?float $discountTotal;

    /**
     * @var ?string $discountTotalDisplay Formatted display of the total discount amount.
     */
    #[JsonProperty('discountTotalDisplay')]
    public ?string $discountTotalDisplay;

    /**
     * @var ?float $discountTotalInPayoutCurrency Total discount amount in payout currency during the period.
     */
    #[JsonProperty('discountTotalInPayoutCurrency')]
    public ?float $discountTotalInPayoutCurrency;

    /**
     * @var ?string $discountTotalInPayoutCurrencyDisplay Formatted display of the total discount amount in payout currency.
     */
    #[JsonProperty('discountTotalInPayoutCurrencyDisplay')]
    public ?string $discountTotalInPayoutCurrencyDisplay;

    /**
     * @var ?float $unitDiscount Discount per unit during the period.
     */
    #[JsonProperty('unitDiscount')]
    public ?float $unitDiscount;

    /**
     * @var ?string $unitDiscountDisplay Formatted display of the discount per unit.
     */
    #[JsonProperty('unitDiscountDisplay')]
    public ?string $unitDiscountDisplay;

    /**
     * @var ?float $unitDiscountInPayoutCurrency Discount per unit in payout currency during the period.
     */
    #[JsonProperty('unitDiscountInPayoutCurrency')]
    public ?float $unitDiscountInPayoutCurrency;

    /**
     * @var ?string $unitDiscountInPayoutCurrencyDisplay Formatted display of the discount per unit in payout currency.
     */
    #[JsonProperty('unitDiscountInPayoutCurrencyDisplay')]
    public ?string $unitDiscountInPayoutCurrencyDisplay;

    /**
     * @var ?float $price Price per unit during the period.
     */
    #[JsonProperty('price')]
    public ?float $price;

    /**
     * @var ?string $priceDisplay Formatted display of the price per unit.
     */
    #[JsonProperty('priceDisplay')]
    public ?string $priceDisplay;

    /**
     * @var ?float $priceInPayoutCurrency Price per unit in payout currency during the period.
     */
    #[JsonProperty('priceInPayoutCurrency')]
    public ?float $priceInPayoutCurrency;

    /**
     * @var ?string $priceInPayoutCurrencyDisplay Formatted display of the price per unit in payout currency.
     */
    #[JsonProperty('priceInPayoutCurrencyDisplay')]
    public ?string $priceInPayoutCurrencyDisplay;

    /**
     * @var ?float $priceTotal Total price during the period.
     */
    #[JsonProperty('priceTotal')]
    public ?float $priceTotal;

    /**
     * @var ?string $priceTotalDisplay Formatted display of the total price.
     */
    #[JsonProperty('priceTotalDisplay')]
    public ?string $priceTotalDisplay;

    /**
     * @var ?float $priceTotalInPayoutCurrency Total price in payout currency during the period.
     */
    #[JsonProperty('priceTotalInPayoutCurrency')]
    public ?float $priceTotalInPayoutCurrency;

    /**
     * @var ?string $priceTotalInPayoutCurrencyDisplay Formatted display of the total price in payout currency.
     */
    #[JsonProperty('priceTotalInPayoutCurrencyDisplay')]
    public ?string $priceTotalInPayoutCurrencyDisplay;

    /**
     * @var ?float $unitPrice Price per unit during the period.
     */
    #[JsonProperty('unitPrice')]
    public ?float $unitPrice;

    /**
     * @var ?string $unitPriceDisplay Formatted display of the price per unit.
     */
    #[JsonProperty('unitPriceDisplay')]
    public ?string $unitPriceDisplay;

    /**
     * @var ?float $unitPriceInPayoutCurrency Price per unit in payout currency during the period.
     */
    #[JsonProperty('unitPriceInPayoutCurrency')]
    public ?float $unitPriceInPayoutCurrency;

    /**
     * @var ?string $unitPriceInPayoutCurrencyDisplay Formatted display of the price per unit in payout currency.
     */
    #[JsonProperty('unitPriceInPayoutCurrencyDisplay')]
    public ?string $unitPriceInPayoutCurrencyDisplay;

    /**
     * @var ?float $total Total amount for the period.
     */
    #[JsonProperty('total')]
    public ?float $total;

    /**
     * @var ?string $totalDisplay Formatted display of the total amount.
     */
    #[JsonProperty('totalDisplay')]
    public ?string $totalDisplay;

    /**
     * @var ?float $totalInPayoutCurrency Total amount in payout currency during the period.
     */
    #[JsonProperty('totalInPayoutCurrency')]
    public ?float $totalInPayoutCurrency;

    /**
     * @var ?string $totalInPayoutCurrencyDisplay Formatted display of the total amount in payout currency.
     */
    #[JsonProperty('totalInPayoutCurrencyDisplay')]
    public ?string $totalInPayoutCurrencyDisplay;

    /**
     * @var ?float $totalWithTaxes Total amount including taxes for the period.
     */
    #[JsonProperty('totalWithTaxes')]
    public ?float $totalWithTaxes;

    /**
     * @var ?string $totalWithTaxesDisplay Formatted display of the total amount including taxes.
     */
    #[JsonProperty('totalWithTaxesDisplay')]
    public ?string $totalWithTaxesDisplay;

    /**
     * @var ?float $totalWithTaxesInPayoutCurrency Total amount including taxes in payout currency during the period.
     */
    #[JsonProperty('totalWithTaxesInPayoutCurrency')]
    public ?float $totalWithTaxesInPayoutCurrency;

    /**
     * @var ?string $totalWithTaxesInPayoutCurrencyDisplay Formatted display of the total amount including taxes in payout currency.
     */
    #[JsonProperty('totalWithTaxesInPayoutCurrencyDisplay')]
    public ?string $totalWithTaxesInPayoutCurrencyDisplay;

    /**
     * @param array{
     *   product?: ?string,
     *   type?: ?string,
     *   isNotTrial?: ?bool,
     *   periodStartDate?: ?int,
     *   periodStartDateValue?: ?int,
     *   periodStartDateInSeconds?: ?int,
     *   periodStartDateDisplay?: ?string,
     *   periodStartDateDisplayIso8601?: ?DateTime,
     *   periodEndDate?: ?int,
     *   periodEndDateValue?: ?int,
     *   periodEndDateInSeconds?: ?int,
     *   periodEndDateDisplay?: ?string,
     *   periodEndDateDisplayIso8601?: ?DateTime,
     *   intervalUnit?: ?string,
     *   intervalLength?: ?int,
     *   discountPercent?: ?float,
     *   discountPercentValue?: ?float,
     *   discountPercentDisplay?: ?string,
     *   discountTotal?: ?float,
     *   discountTotalDisplay?: ?string,
     *   discountTotalInPayoutCurrency?: ?float,
     *   discountTotalInPayoutCurrencyDisplay?: ?string,
     *   unitDiscount?: ?float,
     *   unitDiscountDisplay?: ?string,
     *   unitDiscountInPayoutCurrency?: ?float,
     *   unitDiscountInPayoutCurrencyDisplay?: ?string,
     *   price?: ?float,
     *   priceDisplay?: ?string,
     *   priceInPayoutCurrency?: ?float,
     *   priceInPayoutCurrencyDisplay?: ?string,
     *   priceTotal?: ?float,
     *   priceTotalDisplay?: ?string,
     *   priceTotalInPayoutCurrency?: ?float,
     *   priceTotalInPayoutCurrencyDisplay?: ?string,
     *   unitPrice?: ?float,
     *   unitPriceDisplay?: ?string,
     *   unitPriceInPayoutCurrency?: ?float,
     *   unitPriceInPayoutCurrencyDisplay?: ?string,
     *   total?: ?float,
     *   totalDisplay?: ?string,
     *   totalInPayoutCurrency?: ?float,
     *   totalInPayoutCurrencyDisplay?: ?string,
     *   totalWithTaxes?: ?float,
     *   totalWithTaxesDisplay?: ?string,
     *   totalWithTaxesInPayoutCurrency?: ?float,
     *   totalWithTaxesInPayoutCurrencyDisplay?: ?string,
     * } $values
     */
    public function __construct(
        array $values = [],
    ) {
        $this->product = $values['product'] ?? null;
        $this->type = $values['type'] ?? null;
        $this->isNotTrial = $values['isNotTrial'] ?? null;
        $this->periodStartDate = $values['periodStartDate'] ?? null;
        $this->periodStartDateValue = $values['periodStartDateValue'] ?? null;
        $this->periodStartDateInSeconds = $values['periodStartDateInSeconds'] ?? null;
        $this->periodStartDateDisplay = $values['periodStartDateDisplay'] ?? null;
        $this->periodStartDateDisplayIso8601 = $values['periodStartDateDisplayIso8601'] ?? null;
        $this->periodEndDate = $values['periodEndDate'] ?? null;
        $this->periodEndDateValue = $values['periodEndDateValue'] ?? null;
        $this->periodEndDateInSeconds = $values['periodEndDateInSeconds'] ?? null;
        $this->periodEndDateDisplay = $values['periodEndDateDisplay'] ?? null;
        $this->periodEndDateDisplayIso8601 = $values['periodEndDateDisplayIso8601'] ?? null;
        $this->intervalUnit = $values['intervalUnit'] ?? null;
        $this->intervalLength = $values['intervalLength'] ?? null;
        $this->discountPercent = $values['discountPercent'] ?? null;
        $this->discountPercentValue = $values['discountPercentValue'] ?? null;
        $this->discountPercentDisplay = $values['discountPercentDisplay'] ?? null;
        $this->discountTotal = $values['discountTotal'] ?? null;
        $this->discountTotalDisplay = $values['discountTotalDisplay'] ?? null;
        $this->discountTotalInPayoutCurrency = $values['discountTotalInPayoutCurrency'] ?? null;
        $this->discountTotalInPayoutCurrencyDisplay = $values['discountTotalInPayoutCurrencyDisplay'] ?? null;
        $this->unitDiscount = $values['unitDiscount'] ?? null;
        $this->unitDiscountDisplay = $values['unitDiscountDisplay'] ?? null;
        $this->unitDiscountInPayoutCurrency = $values['unitDiscountInPayoutCurrency'] ?? null;
        $this->unitDiscountInPayoutCurrencyDisplay = $values['unitDiscountInPayoutCurrencyDisplay'] ?? null;
        $this->price = $values['price'] ?? null;
        $this->priceDisplay = $values['priceDisplay'] ?? null;
        $this->priceInPayoutCurrency = $values['priceInPayoutCurrency'] ?? null;
        $this->priceInPayoutCurrencyDisplay = $values['priceInPayoutCurrencyDisplay'] ?? null;
        $this->priceTotal = $values['priceTotal'] ?? null;
        $this->priceTotalDisplay = $values['priceTotalDisplay'] ?? null;
        $this->priceTotalInPayoutCurrency = $values['priceTotalInPayoutCurrency'] ?? null;
        $this->priceTotalInPayoutCurrencyDisplay = $values['priceTotalInPayoutCurrencyDisplay'] ?? null;
        $this->unitPrice = $values['unitPrice'] ?? null;
        $this->unitPriceDisplay = $values['unitPriceDisplay'] ?? null;
        $this->unitPriceInPayoutCurrency = $values['unitPriceInPayoutCurrency'] ?? null;
        $this->unitPriceInPayoutCurrencyDisplay = $values['unitPriceInPayoutCurrencyDisplay'] ?? null;
        $this->total = $values['total'] ?? null;
        $this->totalDisplay = $values['totalDisplay'] ?? null;
        $this->totalInPayoutCurrency = $values['totalInPayoutCurrency'] ?? null;
        $this->totalInPayoutCurrencyDisplay = $values['totalInPayoutCurrencyDisplay'] ?? null;
        $this->totalWithTaxes = $values['totalWithTaxes'] ?? null;
        $this->totalWithTaxesDisplay = $values['totalWithTaxesDisplay'] ?? null;
        $this->totalWithTaxesInPayoutCurrency = $values['totalWithTaxesInPayoutCurrency'] ?? null;
        $this->totalWithTaxesInPayoutCurrencyDisplay = $values['totalWithTaxesInPayoutCurrencyDisplay'] ?? null;
    }

    /**
     * @return string
     */
    public function __toString(): string
    {
        return $this->toJson();
    }
}
