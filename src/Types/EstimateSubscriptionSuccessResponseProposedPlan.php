<?php

namespace DFS\Types;

use DFS\Core\Json\JsonSerializableType;
use DFS\Core\Json\JsonProperty;
use DFS\Core\Types\ArrayType;

/**
 * Details of the proposed subscription plan.
 */
class EstimateSubscriptionSuccessResponseProposedPlan extends JsonSerializableType
{
    /**
     * @var ?string $display Display name of the proposed plan.
     */
    #[JsonProperty('display')]
    public ?string $display;

    /**
     * @var ?string $product Product identifier of the proposed plan.
     */
    #[JsonProperty('product')]
    public ?string $product;

    /**
     * @var ?string $billingFrequency Frequency of billing for the proposed plan.
     */
    #[JsonProperty('billingFrequency')]
    public ?string $billingFrequency;

    /**
     * @var ?float $price Price of the proposed plan.
     */
    #[JsonProperty('price')]
    public ?float $price;

    /**
     * @var ?string $priceDisplay Human-readable format of the price.
     */
    #[JsonProperty('priceDisplay')]
    public ?string $priceDisplay;

    /**
     * @var ?float $discount Total discount applied to the proposed plan.
     */
    #[JsonProperty('discount')]
    public ?float $discount;

    /**
     * @var ?string $discountDisplay Human-readable format of the discount.
     */
    #[JsonProperty('discountDisplay')]
    public ?string $discountDisplay;

    /**
     * @var ?array<DiscountAddOn> $discounts Detailed discount information for the proposed plan.
     */
    #[JsonProperty('discounts'), ArrayType([DiscountAddOn::class])]
    public ?array $discounts;

    /**
     * @var ?int $quantity Quantity of the proposed plan.
     */
    #[JsonProperty('quantity')]
    public ?int $quantity;

    /**
     * @var ?float $subtotal Subtotal amount for the proposed plan.
     */
    #[JsonProperty('subtotal')]
    public ?float $subtotal;

    /**
     * @var ?string $subtotalDisplay Human-readable format of the subtotal.
     */
    #[JsonProperty('subtotalDisplay')]
    public ?string $subtotalDisplay;

    /**
     * @var ?float $tax Tax amount for the proposed plan.
     */
    #[JsonProperty('tax')]
    public ?float $tax;

    /**
     * @var ?string $taxDisplay Human-readable format of the tax.
     */
    #[JsonProperty('taxDisplay')]
    public ?string $taxDisplay;

    /**
     * @var ?float $total Total amount for the proposed plan.
     */
    #[JsonProperty('total')]
    public ?float $total;

    /**
     * @var ?string $totalDisplay Human-readable format of the total.
     */
    #[JsonProperty('totalDisplay')]
    public ?string $totalDisplay;

    /**
     * @var ?float $taxPercent Tax percentage applied to the proposed plan.
     */
    #[JsonProperty('taxPercent')]
    public ?float $taxPercent;

    /**
     * @var ?string $taxPercentDisplay Human-readable format of the tax percentage.
     */
    #[JsonProperty('taxPercentDisplay')]
    public ?string $taxPercentDisplay;

    /**
     * @var ?int $periodStartDate Start date of the proposed plan period in epoch milliseconds.
     */
    #[JsonProperty('periodStartDate')]
    public ?int $periodStartDate;

    /**
     * @var ?string $periodStartDateDisplay Human-readable format of the start date.
     */
    #[JsonProperty('periodStartDateDisplay')]
    public ?string $periodStartDateDisplay;

    /**
     * @var ?string $periodStartDateDisplayIso8601 ISO 8601 format of the start date.
     */
    #[JsonProperty('periodStartDateDisplayISO8601')]
    public ?string $periodStartDateDisplayIso8601;

    /**
     * @var ?int $periodEndDate End date of the proposed plan period in epoch milliseconds.
     */
    #[JsonProperty('periodEndDate')]
    public ?int $periodEndDate;

    /**
     * @var ?string $periodEndDateDisplay Human-readable format of the end date.
     */
    #[JsonProperty('periodEndDateDisplay')]
    public ?string $periodEndDateDisplay;

    /**
     * @var ?string $periodEndDateDisplayIso8601 ISO 8601 format of the end date.
     */
    #[JsonProperty('periodEndDateDisplayISO8601')]
    public ?string $periodEndDateDisplayIso8601;

    /**
     * @var ?float $proratedItemCharge Prorated charge amount.
     */
    #[JsonProperty('proratedItemCharge')]
    public ?float $proratedItemCharge;

    /**
     * @var ?string $proratedItemChargeDisplay Human-readable format of the prorated charge.
     */
    #[JsonProperty('proratedItemChargeDisplay')]
    public ?string $proratedItemChargeDisplay;

    /**
     * @var ?float $proratedItemCredit Prorated credit amount.
     */
    #[JsonProperty('proratedItemCredit')]
    public ?float $proratedItemCredit;

    /**
     * @var ?string $proratedItemCreditDisplay Human-readable format of the prorated credit.
     */
    #[JsonProperty('proratedItemCreditDisplay')]
    public ?string $proratedItemCreditDisplay;

    /**
     * @var ?float $proratedItemSubtotal Subtotal amount for the prorated items.
     */
    #[JsonProperty('proratedItemSubtotal')]
    public ?float $proratedItemSubtotal;

    /**
     * @var ?string $proratedItemSubtotalDisplay Human-readable format of the prorated subtotal.
     */
    #[JsonProperty('proratedItemSubtotalDisplay')]
    public ?string $proratedItemSubtotalDisplay;

    /**
     * @var ?float $proratedItemTax Prorated tax amount.
     */
    #[JsonProperty('proratedItemTax')]
    public ?float $proratedItemTax;

    /**
     * @var ?string $proratedItemTaxDisplay Human-readable format of the prorated tax.
     */
    #[JsonProperty('proratedItemTaxDisplay')]
    public ?string $proratedItemTaxDisplay;

    /**
     * @var ?float $proratedItemTotal Total prorated amount.
     */
    #[JsonProperty('proratedItemTotal')]
    public ?float $proratedItemTotal;

    /**
     * @var ?string $proratedItemTotalDisplay Human-readable format of the total prorated amount.
     */
    #[JsonProperty('proratedItemTotalDisplay')]
    public ?string $proratedItemTotalDisplay;

    /**
     * @var ?array<EstimateSubscriptionSuccessResponseProposedPlanAddonsItem> $addons Add-ons included in the plan.
     */
    #[JsonProperty('addons'), ArrayType([EstimateSubscriptionSuccessResponseProposedPlanAddonsItem::class])]
    public ?array $addons;

    /**
     * @var ?float $subscriptionSubtotal Subtotal amount for the proposed subscription.
     */
    #[JsonProperty('subscriptionSubtotal')]
    public ?float $subscriptionSubtotal;

    /**
     * @var ?string $subscriptionSubtotalDisplay Human-readable format of the subscription subtotal.
     */
    #[JsonProperty('subscriptionSubtotalDisplay')]
    public ?string $subscriptionSubtotalDisplay;

    /**
     * @var ?float $subscriptionTax Tax amount for the proposed subscription.
     */
    #[JsonProperty('subscriptionTax')]
    public ?float $subscriptionTax;

    /**
     * @var ?string $subscriptionTaxDisplay Human-readable format of the subscription tax.
     */
    #[JsonProperty('subscriptionTaxDisplay')]
    public ?string $subscriptionTaxDisplay;

    /**
     * @var ?float $subscriptionTotal Total amount for the proposed subscription.
     */
    #[JsonProperty('subscriptionTotal')]
    public ?float $subscriptionTotal;

    /**
     * @var ?string $subscriptionTotalDisplay Human-readable format of the subscription total.
     */
    #[JsonProperty('subscriptionTotalDisplay')]
    public ?string $subscriptionTotalDisplay;

    /**
     * @var ?float $subscriptionProratedCharge Prorated charge for the proposed subscription.
     */
    #[JsonProperty('subscriptionProratedCharge')]
    public ?float $subscriptionProratedCharge;

    /**
     * @var ?string $subscriptionProratedChargeDisplay Human-readable format of the prorated charge.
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
     *   discounts?: ?array<DiscountAddOn>,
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
     *   addons?: ?array<EstimateSubscriptionSuccessResponseProposedPlanAddonsItem>,
     *   subscriptionSubtotal?: ?float,
     *   subscriptionSubtotalDisplay?: ?string,
     *   subscriptionTax?: ?float,
     *   subscriptionTaxDisplay?: ?string,
     *   subscriptionTotal?: ?float,
     *   subscriptionTotalDisplay?: ?string,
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
        $this->discounts = $values['discounts'] ?? null;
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
