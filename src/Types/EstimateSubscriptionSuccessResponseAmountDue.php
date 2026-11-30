<?php

namespace DFS\Types;

use DFS\Core\Json\JsonSerializableType;
use DFS\Core\Json\JsonProperty;

/**
 * Details of the amount due for the proration.
 */
class EstimateSubscriptionSuccessResponseAmountDue extends JsonSerializableType
{
    /**
     * @var ?float $prorationSubtotal Subtotal amount for the proration.
     */
    #[JsonProperty('prorationSubtotal')]
    public ?float $prorationSubtotal;

    /**
     * @var ?string $prorationSubtotalDisplay Human-readable format of the proration subtotal.
     */
    #[JsonProperty('prorationSubtotalDisplay')]
    public ?string $prorationSubtotalDisplay;

    /**
     * @var ?float $prorationTax Tax amount for the proration.
     */
    #[JsonProperty('prorationTax')]
    public ?float $prorationTax;

    /**
     * @var ?string $prorationTaxDisplay Human-readable format of the proration tax.
     */
    #[JsonProperty('prorationTaxDisplay')]
    public ?string $prorationTaxDisplay;

    /**
     * @var ?float $totalAmountDue Total amount due for the proration.
     */
    #[JsonProperty('totalAmountDue')]
    public ?float $totalAmountDue;

    /**
     * @var ?string $totalAmountDueDisplay Human-readable format of the total amount due.
     */
    #[JsonProperty('totalAmountDueDisplay')]
    public ?string $totalAmountDueDisplay;

    /**
     * @var ?int $nextChargeDate Date of the next charge in epoch milliseconds.
     */
    #[JsonProperty('nextChargeDate')]
    public ?int $nextChargeDate;

    /**
     * @var ?string $nextChargeDateDisplay Human-readable format of the next charge date.
     */
    #[JsonProperty('nextChargeDateDisplay')]
    public ?string $nextChargeDateDisplay;

    /**
     * @var ?string $nextChargeDateDisplayIso8601 ISO 8601 format of the next charge date.
     */
    #[JsonProperty('nextChargeDateDisplayISO8601')]
    public ?string $nextChargeDateDisplayIso8601;

    /**
     * @var ?float $nextChargeAmount Amount of the next charge.
     */
    #[JsonProperty('nextChargeAmount')]
    public ?float $nextChargeAmount;

    /**
     * @var ?string $nextChargeAmountDisplay Human-readable format of the next charge amount.
     */
    #[JsonProperty('nextChargeAmountDisplay')]
    public ?string $nextChargeAmountDisplay;

    /**
     * @param array{
     *   prorationSubtotal?: ?float,
     *   prorationSubtotalDisplay?: ?string,
     *   prorationTax?: ?float,
     *   prorationTaxDisplay?: ?string,
     *   totalAmountDue?: ?float,
     *   totalAmountDueDisplay?: ?string,
     *   nextChargeDate?: ?int,
     *   nextChargeDateDisplay?: ?string,
     *   nextChargeDateDisplayIso8601?: ?string,
     *   nextChargeAmount?: ?float,
     *   nextChargeAmountDisplay?: ?string,
     * } $values
     */
    public function __construct(
        array $values = [],
    ) {
        $this->prorationSubtotal = $values['prorationSubtotal'] ?? null;
        $this->prorationSubtotalDisplay = $values['prorationSubtotalDisplay'] ?? null;
        $this->prorationTax = $values['prorationTax'] ?? null;
        $this->prorationTaxDisplay = $values['prorationTaxDisplay'] ?? null;
        $this->totalAmountDue = $values['totalAmountDue'] ?? null;
        $this->totalAmountDueDisplay = $values['totalAmountDueDisplay'] ?? null;
        $this->nextChargeDate = $values['nextChargeDate'] ?? null;
        $this->nextChargeDateDisplay = $values['nextChargeDateDisplay'] ?? null;
        $this->nextChargeDateDisplayIso8601 = $values['nextChargeDateDisplayIso8601'] ?? null;
        $this->nextChargeAmount = $values['nextChargeAmount'] ?? null;
        $this->nextChargeAmountDisplay = $values['nextChargeAmountDisplay'] ?? null;
    }

    /**
     * @return string
     */
    public function __toString(): string
    {
        return $this->toJson();
    }
}
