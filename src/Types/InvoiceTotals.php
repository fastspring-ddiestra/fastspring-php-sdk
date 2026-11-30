<?php

namespace DFS\Types;

use DFS\Core\Json\JsonSerializableType;
use DFS\Core\Json\JsonProperty;

/**
 * Final calculated totals for the invoice.
 */
class InvoiceTotals extends JsonSerializableType
{
    /**
     * @var ?string $payableTotalDisplay Formatted string showing final total.
     */
    #[JsonProperty('payableTotalDisplay')]
    public ?string $payableTotalDisplay;

    /**
     * @var ?string $subTotalDisplay Formatted string showing subtotal.
     */
    #[JsonProperty('subTotalDisplay')]
    public ?string $subTotalDisplay;

    /**
     * @var ?string $discountTotalDisplay Formatted string showing total discounts.
     */
    #[JsonProperty('discountTotalDisplay')]
    public ?string $discountTotalDisplay;

    /**
     * @var ?string $taxTotalDisplay Formatted string showing total tax.
     */
    #[JsonProperty('taxTotalDisplay')]
    public ?string $taxTotalDisplay;

    /**
     * @var ?string $shippingTotalDisplay Formatted string showing shipping total.
     */
    #[JsonProperty('shippingTotalDisplay')]
    public ?string $shippingTotalDisplay;

    /**
     * @var ?string $taxExemptionReason Reason for tax exemption if applicable.
     */
    #[JsonProperty('taxExemptionReason')]
    public ?string $taxExemptionReason;

    /**
     * @var ?float $payableTotal Final amount due.
     */
    #[JsonProperty('payableTotal')]
    public ?float $payableTotal;

    /**
     * @var ?float $subTotal Subtotal amount before taxes and discounts.
     */
    #[JsonProperty('subTotal')]
    public ?float $subTotal;

    /**
     * @var ?float $discountTotal Total discounts applied.
     */
    #[JsonProperty('discountTotal')]
    public ?float $discountTotal;

    /**
     * @var ?float $taxTotal Total tax amount.
     */
    #[JsonProperty('taxTotal')]
    public ?float $taxTotal;

    /**
     * @var ?float $feesTotal Total fees added.
     */
    #[JsonProperty('feesTotal')]
    public ?float $feesTotal;

    /**
     * @var ?float $shippingTotal Shipping cost.
     */
    #[JsonProperty('shippingTotal')]
    public ?float $shippingTotal;

    /**
     * @var ?float $incomeTotal Income total from this invoice.
     */
    #[JsonProperty('incomeTotal')]
    public ?float $incomeTotal;

    /**
     * @var ?float $payoutFeesTotal Fees deducted before payout.
     */
    #[JsonProperty('payoutFeesTotal')]
    public ?float $payoutFeesTotal;

    /**
     * @var ?float $payoutTaxTotal Taxes deducted before payout.
     */
    #[JsonProperty('payoutTaxTotal')]
    public ?float $payoutTaxTotal;

    /**
     * @var ?float $payoutTotal Final payout total.
     */
    #[JsonProperty('payoutTotal')]
    public ?float $payoutTotal;

    /**
     * @param array{
     *   payableTotalDisplay?: ?string,
     *   subTotalDisplay?: ?string,
     *   discountTotalDisplay?: ?string,
     *   taxTotalDisplay?: ?string,
     *   shippingTotalDisplay?: ?string,
     *   taxExemptionReason?: ?string,
     *   payableTotal?: ?float,
     *   subTotal?: ?float,
     *   discountTotal?: ?float,
     *   taxTotal?: ?float,
     *   feesTotal?: ?float,
     *   shippingTotal?: ?float,
     *   incomeTotal?: ?float,
     *   payoutFeesTotal?: ?float,
     *   payoutTaxTotal?: ?float,
     *   payoutTotal?: ?float,
     * } $values
     */
    public function __construct(
        array $values = [],
    ) {
        $this->payableTotalDisplay = $values['payableTotalDisplay'] ?? null;
        $this->subTotalDisplay = $values['subTotalDisplay'] ?? null;
        $this->discountTotalDisplay = $values['discountTotalDisplay'] ?? null;
        $this->taxTotalDisplay = $values['taxTotalDisplay'] ?? null;
        $this->shippingTotalDisplay = $values['shippingTotalDisplay'] ?? null;
        $this->taxExemptionReason = $values['taxExemptionReason'] ?? null;
        $this->payableTotal = $values['payableTotal'] ?? null;
        $this->subTotal = $values['subTotal'] ?? null;
        $this->discountTotal = $values['discountTotal'] ?? null;
        $this->taxTotal = $values['taxTotal'] ?? null;
        $this->feesTotal = $values['feesTotal'] ?? null;
        $this->shippingTotal = $values['shippingTotal'] ?? null;
        $this->incomeTotal = $values['incomeTotal'] ?? null;
        $this->payoutFeesTotal = $values['payoutFeesTotal'] ?? null;
        $this->payoutTaxTotal = $values['payoutTaxTotal'] ?? null;
        $this->payoutTotal = $values['payoutTotal'] ?? null;
    }

    /**
     * @return string
     */
    public function __toString(): string
    {
        return $this->toJson();
    }
}
