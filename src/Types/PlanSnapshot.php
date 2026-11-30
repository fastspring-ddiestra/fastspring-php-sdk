<?php

namespace DFS\Types;

use DFS\Core\Json\JsonSerializableType;
use DFS\Core\Json\JsonProperty;
use DFS\Core\Types\ArrayType;

/**
 * Snapshot of the pricing plan for estimation.
 */
class PlanSnapshot extends JsonSerializableType
{
    /**
     * @var ?string $display Display name of the product/plan.
     */
    #[JsonProperty('display')]
    public ?string $display;

    /**
     * @var ?string $product Product path ID.
     */
    #[JsonProperty('product')]
    public ?string $product;

    /**
     * @var ?string $billingFrequency Frequency of the billing cycle.
     */
    #[JsonProperty('billingFrequency')]
    public ?string $billingFrequency;

    /**
     * @var ?float $price Unit price of the product.
     */
    #[JsonProperty('price')]
    public ?float $price;

    /**
     * @var ?string $priceDisplay Formatted unit price.
     */
    #[JsonProperty('priceDisplay')]
    public ?string $priceDisplay;

    /**
     * @var ?float $discount Discount amount applied.
     */
    #[JsonProperty('discount')]
    public ?float $discount;

    /**
     * @var ?string $discountDisplay Formatted discount amount.
     */
    #[JsonProperty('discountDisplay')]
    public ?string $discountDisplay;

    /**
     * @var ?int $quantity Quantity of the product.
     */
    #[JsonProperty('quantity')]
    public ?int $quantity;

    /**
     * @var ?float $subtotal Subtotal before tax.
     */
    #[JsonProperty('subtotal')]
    public ?float $subtotal;

    /**
     * @var ?string $subtotalDisplay Formatted subtotal.
     */
    #[JsonProperty('subtotalDisplay')]
    public ?string $subtotalDisplay;

    /**
     * @var ?float $tax Tax amount.
     */
    #[JsonProperty('tax')]
    public ?float $tax;

    /**
     * @var ?string $taxDisplay Formatted tax amount.
     */
    #[JsonProperty('taxDisplay')]
    public ?string $taxDisplay;

    /**
     * @var ?float $total Total amount including tax.
     */
    #[JsonProperty('total')]
    public ?float $total;

    /**
     * @var ?string $totalDisplay Formatted total amount.
     */
    #[JsonProperty('totalDisplay')]
    public ?string $totalDisplay;

    /**
     * @var ?float $taxPercent Tax percentage applied.
     */
    #[JsonProperty('taxPercent')]
    public ?float $taxPercent;

    /**
     * @var ?string $taxPercentDisplay Formatted tax percentage.
     */
    #[JsonProperty('taxPercentDisplay')]
    public ?string $taxPercentDisplay;

    /**
     * @var ?int $periodStartDate Timestamp of plan period start.
     */
    #[JsonProperty('periodStartDate')]
    public ?int $periodStartDate;

    /**
     * @var ?string $periodStartDateDisplay Display string for period start.
     */
    #[JsonProperty('periodStartDateDisplay')]
    public ?string $periodStartDateDisplay;

    /**
     * @var ?string $periodStartDateDisplayIso8601 ISO8601 string for period start.
     */
    #[JsonProperty('periodStartDateDisplayISO8601')]
    public ?string $periodStartDateDisplayIso8601;

    /**
     * @var ?int $periodEndDate Timestamp of plan period end.
     */
    #[JsonProperty('periodEndDate')]
    public ?int $periodEndDate;

    /**
     * @var ?string $periodEndDateDisplay Display string for period end.
     */
    #[JsonProperty('periodEndDateDisplay')]
    public ?string $periodEndDateDisplay;

    /**
     * @var ?string $periodEndDateDisplayIso8601 ISO8601 string for period end.
     */
    #[JsonProperty('periodEndDateDisplayISO8601')]
    public ?string $periodEndDateDisplayIso8601;

    /**
     * @var ?int $prorationUtilizedDays Number of days utilized in the proration.
     */
    #[JsonProperty('prorationUtilizedDays')]
    public ?int $prorationUtilizedDays;

    /**
     * @var ?int $prorationRemainingDays Number of days remaining in the proration.
     */
    #[JsonProperty('prorationRemainingDays')]
    public ?int $prorationRemainingDays;

    /**
     * @var ?int $prorationTotalDays Total days in the proration period.
     */
    #[JsonProperty('prorationTotalDays')]
    public ?int $prorationTotalDays;

    /**
     * @var ?float $proratedItemCharge Charge amount for the prorated period.
     */
    #[JsonProperty('proratedItemCharge')]
    public ?float $proratedItemCharge;

    /**
     * @var ?string $proratedItemChargeDisplay Formatted prorated charge.
     */
    #[JsonProperty('proratedItemChargeDisplay')]
    public ?string $proratedItemChargeDisplay;

    /**
     * @var ?float $proratedItemCredit Credit amount for the prorated period.
     */
    #[JsonProperty('proratedItemCredit')]
    public ?float $proratedItemCredit;

    /**
     * @var ?string $proratedItemCreditDisplay Formatted prorated credit.
     */
    #[JsonProperty('proratedItemCreditDisplay')]
    public ?string $proratedItemCreditDisplay;

    /**
     * @var ?float $proratedItemSubtotal Subtotal of proration adjustments.
     */
    #[JsonProperty('proratedItemSubtotal')]
    public ?float $proratedItemSubtotal;

    /**
     * @var ?string $proratedItemSubtotalDisplay Formatted proration subtotal.
     */
    #[JsonProperty('proratedItemSubtotalDisplay')]
    public ?string $proratedItemSubtotalDisplay;

    /**
     * @var ?float $proratedItemTax Tax on the prorated amount.
     */
    #[JsonProperty('proratedItemTax')]
    public ?float $proratedItemTax;

    /**
     * @var ?string $proratedItemTaxDisplay Formatted proration tax.
     */
    #[JsonProperty('proratedItemTaxDisplay')]
    public ?string $proratedItemTaxDisplay;

    /**
     * @var ?float $proratedItemTotal Total prorated amount.
     */
    #[JsonProperty('proratedItemTotal')]
    public ?float $proratedItemTotal;

    /**
     * @var ?string $proratedItemTotalDisplay Formatted total prorated amount.
     */
    #[JsonProperty('proratedItemTotalDisplay')]
    public ?string $proratedItemTotalDisplay;

    /**
     * @var ?array<AddonSnapshot> $addons List of add-ons included in the plan.
     */
    #[JsonProperty('addons'), ArrayType([AddonSnapshot::class])]
    public ?array $addons;

    /**
     * @var ?float $subscriptionSubtotal Subscription subtotal.
     */
    #[JsonProperty('subscriptionSubtotal')]
    public ?float $subscriptionSubtotal;

    /**
     * @var ?string $subscriptionSubtotalDisplay Formatted subscription subtotal.
     */
    #[JsonProperty('subscriptionSubtotalDisplay')]
    public ?string $subscriptionSubtotalDisplay;

    /**
     * @var ?float $subscriptionTax Subscription tax.
     */
    #[JsonProperty('subscriptionTax')]
    public ?float $subscriptionTax;

    /**
     * @var ?string $subscriptionTaxDisplay Formatted subscription tax.
     */
    #[JsonProperty('subscriptionTaxDisplay')]
    public ?string $subscriptionTaxDisplay;

    /**
     * @var ?float $subscriptionTotal Subscription total.
     */
    #[JsonProperty('subscriptionTotal')]
    public ?float $subscriptionTotal;

    /**
     * @var ?string $subscriptionTotalDisplay Formatted subscription total.
     */
    #[JsonProperty('subscriptionTotalDisplay')]
    public ?string $subscriptionTotalDisplay;

    /**
     * @var ?float $subscriptionProratedCredit Credit amount for subscription proration.
     */
    #[JsonProperty('subscriptionProratedCredit')]
    public ?float $subscriptionProratedCredit;

    /**
     * @var ?string $subscriptionProratedCreditDisplay Formatted credit amount.
     */
    #[JsonProperty('subscriptionProratedCreditDisplay')]
    public ?string $subscriptionProratedCreditDisplay;

    /**
     * @var ?float $subscriptionProratedCharge Charge amount for subscription proration.
     */
    #[JsonProperty('subscriptionProratedCharge')]
    public ?float $subscriptionProratedCharge;

    /**
     * @var ?string $subscriptionProratedChargeDisplay Formatted charge amount.
     */
    #[JsonProperty('subscriptionProratedChargeDisplay')]
    public ?string $subscriptionProratedChargeDisplay;

    /**
     * @param array{
     *   display?: ?string,
     *   product?: ?string,
     *   billingFrequency?: ?string,
     *   price?: ?float,
     *   priceDisplay?: ?string,
     *   discount?: ?float,
     *   discountDisplay?: ?string,
     *   quantity?: ?int,
     *   subtotal?: ?float,
     *   subtotalDisplay?: ?string,
     *   tax?: ?float,
     *   taxDisplay?: ?string,
     *   total?: ?float,
     *   totalDisplay?: ?string,
     *   taxPercent?: ?float,
     *   taxPercentDisplay?: ?string,
     *   periodStartDate?: ?int,
     *   periodStartDateDisplay?: ?string,
     *   periodStartDateDisplayIso8601?: ?string,
     *   periodEndDate?: ?int,
     *   periodEndDateDisplay?: ?string,
     *   periodEndDateDisplayIso8601?: ?string,
     *   prorationUtilizedDays?: ?int,
     *   prorationRemainingDays?: ?int,
     *   prorationTotalDays?: ?int,
     *   proratedItemCharge?: ?float,
     *   proratedItemChargeDisplay?: ?string,
     *   proratedItemCredit?: ?float,
     *   proratedItemCreditDisplay?: ?string,
     *   proratedItemSubtotal?: ?float,
     *   proratedItemSubtotalDisplay?: ?string,
     *   proratedItemTax?: ?float,
     *   proratedItemTaxDisplay?: ?string,
     *   proratedItemTotal?: ?float,
     *   proratedItemTotalDisplay?: ?string,
     *   addons?: ?array<AddonSnapshot>,
     *   subscriptionSubtotal?: ?float,
     *   subscriptionSubtotalDisplay?: ?string,
     *   subscriptionTax?: ?float,
     *   subscriptionTaxDisplay?: ?string,
     *   subscriptionTotal?: ?float,
     *   subscriptionTotalDisplay?: ?string,
     *   subscriptionProratedCredit?: ?float,
     *   subscriptionProratedCreditDisplay?: ?string,
     *   subscriptionProratedCharge?: ?float,
     *   subscriptionProratedChargeDisplay?: ?string,
     * } $values
     */
    public function __construct(
        array $values = [],
    ) {
        $this->display = $values['display'] ?? null;
        $this->product = $values['product'] ?? null;
        $this->billingFrequency = $values['billingFrequency'] ?? null;
        $this->price = $values['price'] ?? null;
        $this->priceDisplay = $values['priceDisplay'] ?? null;
        $this->discount = $values['discount'] ?? null;
        $this->discountDisplay = $values['discountDisplay'] ?? null;
        $this->quantity = $values['quantity'] ?? null;
        $this->subtotal = $values['subtotal'] ?? null;
        $this->subtotalDisplay = $values['subtotalDisplay'] ?? null;
        $this->tax = $values['tax'] ?? null;
        $this->taxDisplay = $values['taxDisplay'] ?? null;
        $this->total = $values['total'] ?? null;
        $this->totalDisplay = $values['totalDisplay'] ?? null;
        $this->taxPercent = $values['taxPercent'] ?? null;
        $this->taxPercentDisplay = $values['taxPercentDisplay'] ?? null;
        $this->periodStartDate = $values['periodStartDate'] ?? null;
        $this->periodStartDateDisplay = $values['periodStartDateDisplay'] ?? null;
        $this->periodStartDateDisplayIso8601 = $values['periodStartDateDisplayIso8601'] ?? null;
        $this->periodEndDate = $values['periodEndDate'] ?? null;
        $this->periodEndDateDisplay = $values['periodEndDateDisplay'] ?? null;
        $this->periodEndDateDisplayIso8601 = $values['periodEndDateDisplayIso8601'] ?? null;
        $this->prorationUtilizedDays = $values['prorationUtilizedDays'] ?? null;
        $this->prorationRemainingDays = $values['prorationRemainingDays'] ?? null;
        $this->prorationTotalDays = $values['prorationTotalDays'] ?? null;
        $this->proratedItemCharge = $values['proratedItemCharge'] ?? null;
        $this->proratedItemChargeDisplay = $values['proratedItemChargeDisplay'] ?? null;
        $this->proratedItemCredit = $values['proratedItemCredit'] ?? null;
        $this->proratedItemCreditDisplay = $values['proratedItemCreditDisplay'] ?? null;
        $this->proratedItemSubtotal = $values['proratedItemSubtotal'] ?? null;
        $this->proratedItemSubtotalDisplay = $values['proratedItemSubtotalDisplay'] ?? null;
        $this->proratedItemTax = $values['proratedItemTax'] ?? null;
        $this->proratedItemTaxDisplay = $values['proratedItemTaxDisplay'] ?? null;
        $this->proratedItemTotal = $values['proratedItemTotal'] ?? null;
        $this->proratedItemTotalDisplay = $values['proratedItemTotalDisplay'] ?? null;
        $this->addons = $values['addons'] ?? null;
        $this->subscriptionSubtotal = $values['subscriptionSubtotal'] ?? null;
        $this->subscriptionSubtotalDisplay = $values['subscriptionSubtotalDisplay'] ?? null;
        $this->subscriptionTax = $values['subscriptionTax'] ?? null;
        $this->subscriptionTaxDisplay = $values['subscriptionTaxDisplay'] ?? null;
        $this->subscriptionTotal = $values['subscriptionTotal'] ?? null;
        $this->subscriptionTotalDisplay = $values['subscriptionTotalDisplay'] ?? null;
        $this->subscriptionProratedCredit = $values['subscriptionProratedCredit'] ?? null;
        $this->subscriptionProratedCreditDisplay = $values['subscriptionProratedCreditDisplay'] ?? null;
        $this->subscriptionProratedCharge = $values['subscriptionProratedCharge'] ?? null;
        $this->subscriptionProratedChargeDisplay = $values['subscriptionProratedChargeDisplay'] ?? null;
    }

    /**
     * @return string
     */
    public function __toString(): string
    {
        return $this->toJson();
    }
}
