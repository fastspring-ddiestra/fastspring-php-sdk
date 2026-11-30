<?php

namespace DFS\Types;

use DFS\Core\Json\JsonSerializableType;
use DFS\Core\Json\JsonProperty;
use DFS\Core\Types\ArrayType;

/**
 * Proposed plan details.
 */
class ProformaInvoiceResponseItemsProposedPlan extends JsonSerializableType
{
    /**
     * @var ?string $display Display name of the proposed plan.
     */
    #[JsonProperty('display')]
    public ?string $display;

    /**
     * @var ?string $product Product code of the proposed plan.
     */
    #[JsonProperty('product')]
    public ?string $product;

    /**
     * @var ?string $billingFrequency Billing frequency of the proposed plan.
     */
    #[JsonProperty('billingFrequency')]
    public ?string $billingFrequency;

    /**
     * @var ?float $price Price of the proposed plan.
     */
    #[JsonProperty('price')]
    public ?float $price;

    /**
     * @var ?string $priceDisplay Price display of the proposed plan.
     */
    #[JsonProperty('priceDisplay')]
    public ?string $priceDisplay;

    /**
     * @var ?float $discount Discount on the proposed plan.
     */
    #[JsonProperty('discount')]
    public ?float $discount;

    /**
     * @var ?string $discountDisplay Discount display on the proposed plan.
     */
    #[JsonProperty('discountDisplay')]
    public ?string $discountDisplay;

    /**
     * @var ?array<DiscountAddOn> $discounts List of discounts applied to the proposed plan.
     */
    #[JsonProperty('discounts'), ArrayType([DiscountAddOn::class])]
    public ?array $discounts;

    /**
     * @var ?int $quantity Quantity of the proposed plan.
     */
    #[JsonProperty('quantity')]
    public ?int $quantity;

    /**
     * @var ?float $subtotal Subtotal amount of the proposed plan.
     */
    #[JsonProperty('subtotal')]
    public ?float $subtotal;

    /**
     * @var ?string $subtotalDisplay Subtotal display amount of the proposed plan.
     */
    #[JsonProperty('subtotalDisplay')]
    public ?string $subtotalDisplay;

    /**
     * @var ?float $tax Tax amount of the proposed plan.
     */
    #[JsonProperty('tax')]
    public ?float $tax;

    /**
     * @var ?string $taxDisplay Tax display amount of the proposed plan.
     */
    #[JsonProperty('taxDisplay')]
    public ?string $taxDisplay;

    /**
     * @var ?float $total Total amount of the proposed plan.
     */
    #[JsonProperty('total')]
    public ?float $total;

    /**
     * @var ?string $totalDisplay Total display amount of the proposed plan.
     */
    #[JsonProperty('totalDisplay')]
    public ?string $totalDisplay;

    /**
     * @var ?float $taxPercent Tax percentage of the proposed plan.
     */
    #[JsonProperty('taxPercent')]
    public ?float $taxPercent;

    /**
     * @var ?string $taxPercentDisplay Tax percentage display of the proposed plan.
     */
    #[JsonProperty('taxPercentDisplay')]
    public ?string $taxPercentDisplay;

    /**
     * @var ?int $periodStartDate Start date of the period in epoch milliseconds.
     */
    #[JsonProperty('periodStartDate')]
    public ?int $periodStartDate;

    /**
     * @var ?string $periodStartDateDisplay Start date of the period in human-readable format.
     */
    #[JsonProperty('periodStartDateDisplay')]
    public ?string $periodStartDateDisplay;

    /**
     * @var ?string $periodStartDateDisplayIso8601 Start date of the period in ISO 8601 format.
     */
    #[JsonProperty('periodStartDateDisplayISO8601')]
    public ?string $periodStartDateDisplayIso8601;

    /**
     * @var ?int $periodEndDate End date of the period in epoch milliseconds.
     */
    #[JsonProperty('periodEndDate')]
    public ?int $periodEndDate;

    /**
     * @var ?string $periodEndDateDisplay End date of the period in human-readable format.
     */
    #[JsonProperty('periodEndDateDisplay')]
    public ?string $periodEndDateDisplay;

    /**
     * @var ?string $periodEndDateDisplayIso8601 End date of the period in ISO 8601 format.
     */
    #[JsonProperty('periodEndDateDisplayISO8601')]
    public ?string $periodEndDateDisplayIso8601;

    /**
     * @var ?int $prorationUtilizedDays Number of utilized proration days.
     */
    #[JsonProperty('prorationUtilizedDays')]
    public ?int $prorationUtilizedDays;

    /**
     * @var ?int $prorationRemainingDays Number of remaining proration days.
     */
    #[JsonProperty('prorationRemainingDays')]
    public ?int $prorationRemainingDays;

    /**
     * @var ?int $prorationTotalDays Total number of proration days.
     */
    #[JsonProperty('prorationTotalDays')]
    public ?int $prorationTotalDays;

    /**
     * @var ?float $proratedItemCharge Prorated item charge amount.
     */
    #[JsonProperty('proratedItemCharge')]
    public ?float $proratedItemCharge;

    /**
     * @var ?string $proratedItemChargeDisplay Prorated item charge display amount.
     */
    #[JsonProperty('proratedItemChargeDisplay')]
    public ?string $proratedItemChargeDisplay;

    /**
     * @var ?float $proratedItemCredit Prorated item credit amount.
     */
    #[JsonProperty('proratedItemCredit')]
    public ?float $proratedItemCredit;

    /**
     * @var ?string $proratedItemCreditDisplay Prorated item credit display amount.
     */
    #[JsonProperty('proratedItemCreditDisplay')]
    public ?string $proratedItemCreditDisplay;

    /**
     * @var ?float $proratedItemSubtotal Prorated item subtotal amount.
     */
    #[JsonProperty('proratedItemSubtotal')]
    public ?float $proratedItemSubtotal;

    /**
     * @var ?string $proratedItemSubtotalDisplay Prorated item subtotal display amount.
     */
    #[JsonProperty('proratedItemSubtotalDisplay')]
    public ?string $proratedItemSubtotalDisplay;

    /**
     * @var ?float $proratedItemTax Prorated item tax amount.
     */
    #[JsonProperty('proratedItemTax')]
    public ?float $proratedItemTax;

    /**
     * @var ?string $proratedItemTaxDisplay Prorated item tax display amount.
     */
    #[JsonProperty('proratedItemTaxDisplay')]
    public ?string $proratedItemTaxDisplay;

    /**
     * @var ?float $proratedItemTotal Prorated item total amount.
     */
    #[JsonProperty('proratedItemTotal')]
    public ?float $proratedItemTotal;

    /**
     * @var ?string $proratedItemTotalDisplay Prorated item total display amount.
     */
    #[JsonProperty('proratedItemTotalDisplay')]
    public ?string $proratedItemTotalDisplay;

    /**
     * @var ?array<ProformaInvoiceResponseItemsProposedPlanAddonsItem> $addons List of add-ons.
     */
    #[JsonProperty('addons'), ArrayType([ProformaInvoiceResponseItemsProposedPlanAddonsItem::class])]
    public ?array $addons;

    /**
     * @var ?float $subscriptionSubtotal Subtotal amount of the subscription.
     */
    #[JsonProperty('subscriptionSubtotal')]
    public ?float $subscriptionSubtotal;

    /**
     * @var ?string $subscriptionSubtotalDisplay Subtotal display amount of the subscription.
     */
    #[JsonProperty('subscriptionSubtotalDisplay')]
    public ?string $subscriptionSubtotalDisplay;

    /**
     * @var ?float $subscriptionTax Tax amount of the subscription.
     */
    #[JsonProperty('subscriptionTax')]
    public ?float $subscriptionTax;

    /**
     * @var ?string $subscriptionTaxDisplay Tax display amount of the subscription.
     */
    #[JsonProperty('subscriptionTaxDisplay')]
    public ?string $subscriptionTaxDisplay;

    /**
     * @var ?float $subscriptionTotal Total amount of the subscription.
     */
    #[JsonProperty('subscriptionTotal')]
    public ?float $subscriptionTotal;

    /**
     * @var ?string $subscriptionTotalDisplay Total display amount of the subscription.
     */
    #[JsonProperty('subscriptionTotalDisplay')]
    public ?string $subscriptionTotalDisplay;

    /**
     * @var ?float $subscriptionProratedCharge Prorated charge amount of the subscription.
     */
    #[JsonProperty('subscriptionProratedCharge')]
    public ?float $subscriptionProratedCharge;

    /**
     * @var ?string $subscriptionProratedChargeDisplay Prorated charge display amount of the subscription.
     */
    #[JsonProperty('subscriptionProratedChargeDisplay')]
    public ?string $subscriptionProratedChargeDisplay;

    /**
     * @var ?float $subscriptionProratedCredit Prorated credit amount of the subscription.
     */
    #[JsonProperty('subscriptionProratedCredit')]
    public ?float $subscriptionProratedCredit;

    /**
     * @var ?string $subscriptionProratedCreditDisplay Prorated credit display amount of the subscription.
     */
    #[JsonProperty('subscriptionProratedCreditDisplay')]
    public ?string $subscriptionProratedCreditDisplay;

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
     *   addons?: ?array<ProformaInvoiceResponseItemsProposedPlanAddonsItem>,
     *   subscriptionSubtotal?: ?float,
     *   subscriptionSubtotalDisplay?: ?string,
     *   subscriptionTax?: ?float,
     *   subscriptionTaxDisplay?: ?string,
     *   subscriptionTotal?: ?float,
     *   subscriptionTotalDisplay?: ?string,
     *   subscriptionProratedCharge?: ?float,
     *   subscriptionProratedChargeDisplay?: ?string,
     *   subscriptionProratedCredit?: ?float,
     *   subscriptionProratedCreditDisplay?: ?string,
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
        $this->subscriptionProratedCharge = $values['subscriptionProratedCharge'] ?? null;
        $this->subscriptionProratedChargeDisplay = $values['subscriptionProratedChargeDisplay'] ?? null;
        $this->subscriptionProratedCredit = $values['subscriptionProratedCredit'] ?? null;
        $this->subscriptionProratedCreditDisplay = $values['subscriptionProratedCreditDisplay'] ?? null;
    }

    /**
     * @return string
     */
    public function __toString(): string
    {
        return $this->toJson();
    }
}
